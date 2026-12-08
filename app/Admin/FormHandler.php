<?php

namespace App\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Turns submitted admin form data into model attributes, based on field definitions. */
class FormHandler
{
    public const IMAGE_RULE = 'image|mimes:jpg,jpeg,png,gif,webp,svg|max:5120';

    /** Extra validation rules for upload fields. */
    public static function uploadRules(array $fields): array
    {
        $rules = [];
        foreach ($fields as $f) {
            $type = $f['type'] ?? 'text';
            if ($type === 'image') {
                $rules[$f['name'].'_file'] = 'nullable|'.self::IMAGE_RULE;
            } elseif ($type === 'gallery') {
                $rules[$f['name'].'_files.*'] = self::IMAGE_RULE;
            }
        }

        return $rules;
    }

    /**
     * @return array{0: array, 1: array} [attributes, belongsToMany syncs]
     */
    public static function extract(array $fields, Request $request, ?Model $model = null, string $dir = 'uploads'): array
    {
        $data = [];
        $syncs = [];

        foreach ($fields as $f) {
            $name = $f['name'];
            $type = $f['type'] ?? 'text';

            switch ($type) {
                case 'readonly':
                    break;

                case 'checkbox':
                    $data[$name] = $request->boolean($name);
                    break;

                case 'password':
                    if (filled($request->input($name))) {
                        $data[$name] = Hash::make($request->input($name));
                    }
                    break;

                case 'image':
                    $current = $model?->$name;
                    if ($request->hasFile($name.'_file')) {
                        static::deleteFile($current);
                        $data[$name] = static::store($request->file($name.'_file'), $dir);
                    } elseif ($request->boolean($name.'_remove')) {
                        static::deleteFile($current);
                        $data[$name] = null;
                    } elseif ($request->filled($name.'_url')) {
                        $data[$name] = $request->input($name.'_url');
                    }
                    break;

                case 'gallery':
                    $kept = array_values(array_filter((array) $request->input($name.'_keep', [])));
                    foreach ((array) ($model?->$name ?? []) as $old) {
                        if (! in_array($old, $kept, true)) {
                            static::deleteFile($old);
                        }
                    }
                    foreach ((array) $request->file($name.'_files', []) as $file) {
                        $kept[] = static::store($file, $dir);
                    }
                    foreach (lines($request->input($name.'_urls')) as $url) {
                        $kept[] = $url;
                    }
                    $data[$name] = $kept;
                    break;

                case 'lines':
                    $data[$name] = lines($request->input($name));
                    break;

                case 'repeater':
                    $cols = array_keys($f['columns']);
                    $rows = [];
                    foreach ((array) $request->input($name, []) as $row) {
                        $row = array_intersect_key((array) $row, array_flip($cols));
                        if (collect($row)->filter(fn ($v) => filled($v))->isNotEmpty()) {
                            $rows[] = array_merge(array_fill_keys($cols, null), $row);
                        }
                    }
                    $data[$name] = $rows;
                    break;

                case 'belongsToMany':
                    $syncs[$name] = array_values(array_map('intval', array_filter((array) $request->input($name, []))));
                    break;

                case 'slug':
                    $slug = Str::slug($request->input($name) ?: $request->input($f['from'] ?? 'name') ?: Str::random(6));
                    $data[$name] = static::uniqueSlug($model, $name, $slug, $model?->getKey());
                    break;

                case 'number':
                    $v = $request->input($name);
                    $data[$name] = ($v === null || $v === '') ? (str_contains($f['rules'] ?? '', 'nullable') ? null : 0) : $v;
                    break;

                default:
                    $data[$name] = $request->input($name);
            }
        }

        return [$data, $syncs];
    }

    protected static function uniqueSlug(?Model $model, string $col, string $slug, $ignoreId): string
    {
        if (! $model) {
            return $slug; // creating: model class unknown here, caller handles via uniqueness rule
        }
        $base = $slug;
        $i = 2;
        while ($model->newQuery()->where($col, $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    public static function store(UploadedFile $file, string $dir): string
    {
        return $file->store($dir, 'public');
    }

    public static function deleteFile(?string $path): void
    {
        if ($path && ! preg_match('#^(https?:)?//#', $path) && ! str_starts_with($path, '/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
