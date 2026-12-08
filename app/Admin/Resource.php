<?php

namespace App\Admin;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/**
 * Describes one admin-managed model: its list columns, its form fields and its permissions.
 *
 * Field definition keys:
 *   name, label, type (text|email|url|number|textarea|editor|image|gallery|lines|repeater|select|
 *   belongsToMany|checkbox|date|datetime|color|password|readonly), rules, options, col (1-12), help,
 *   columns (repeater: [key => label]), from (slug source field), relation (belongsToMany).
 *
 * Column definition keys: name, label, type (text|image|bool|money|date|badge|relation), relation (dot path).
 */
abstract class Resource
{
    public static string $model;

    public static string $label;

    public static string $singular;

    public static string $icon = 'grid';

    public static array $searchable = ['name'];

    public static array $with = [];

    public static string $orderBy = 'id';

    public static string $orderDir = 'desc';

    public static bool $canCreate = true;

    public static bool $canEdit = true;

    public static bool $canDelete = true;

    /** Optional list filter: ['name' => column, 'label' => .., 'options' => [value => label]] */
    public static function filter(): ?array
    {
        return null;
    }

    abstract public static function fields(): array;

    abstract public static function columns(): array;

    public static function slug(): string
    {
        return array_search(static::class, ResourceRegistry::all(), true);
    }

    public static function query(): Builder
    {
        return static::$model::query()->with(static::$with);
    }

    /** Field list, given the model being edited (null when creating). */
    public static function formFields(?Model $model): array
    {
        return static::fields();
    }

    public static function rules(?Model $model): array
    {
        $rules = [];
        foreach (static::formFields($model) as $f) {
            if (! empty($f['rules'])) {
                $r = $f['rules'];
                if (is_string($r) && $model && str_contains($r, 'unique:')) {
                    $r = preg_replace('/unique:([a-z_]+),([a-z_]+)/', 'unique:$1,$2,'.$model->getKey(), $r);
                }
                $rules[$f['name']] = $r;
            }
        }

        return $rules;
    }

    /** Hook after the model is saved (e.g. send emails). */
    public static function saved(Model $model, Request $request, bool $created): void {}

    /** Hook when the edit page opens (e.g. mark a message read). */
    public static function opened(Model $model): void {}

    public static function title(Model $model): string
    {
        return (string) ($model->name ?? $model->title ?? $model->email ?? '#'.$model->getKey());
    }

    /** Link to the record on the public site, if any. */
    public static function viewUrl(Model $model): ?string
    {
        return null;
    }
}
