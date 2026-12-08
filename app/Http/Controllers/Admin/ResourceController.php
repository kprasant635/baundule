<?php

namespace App\Http\Controllers\Admin;

use App\Admin\FormHandler;
use App\Admin\Resource;
use App\Admin\ResourceRegistry;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResourceController extends Controller
{
    /** @return class-string<resource> */
    protected function resource(string $slug): string
    {
        return ResourceRegistry::find($slug);
    }

    protected function record(string $res, $id): Model
    {
        return $res::$model::findOrFail($id);
    }

    public function index(Request $request, string $slug)
    {
        $res = $this->resource($slug);
        $query = $res::query();

        if ($term = trim((string) $request->query('q'))) {
            $query->where(function ($q) use ($res, $term) {
                foreach ($res::$searchable as $col) {
                    $q->orWhere($col, 'like', "%{$term}%");
                }
            });
        }

        $filter = $res::filter();
        if ($filter && $request->filled('filter')) {
            $query->where($filter['name'], $request->query('filter'));
        }

        $items = $query->orderBy($res::$orderBy, $res::$orderDir)->orderByDesc('id')
            ->paginate(20)->withQueryString();

        return view('admin.resource.index', compact('res', 'slug', 'items', 'filter'));
    }

    public function create(string $slug)
    {
        $res = $this->resource($slug);
        abort_unless($res::$canCreate, 403);
        $model = new ($res::$model);

        return view('admin.resource.form', ['res' => $res, 'slug' => $slug, 'model' => $model, 'fields' => $res::formFields(null)]);
    }

    public function store(Request $request, string $slug)
    {
        $res = $this->resource($slug);
        abort_unless($res::$canCreate, 403);

        $model = $this->save($request, $res, new ($res::$model), true);

        return redirect()->route('admin.resource.edit', [$slug, $model->getKey()])
            ->with('success', $res::$singular.' created.');
    }

    public function edit(string $slug, $id)
    {
        $res = $this->resource($slug);
        abort_unless($res::$canEdit, 403);
        $model = $this->record($res, $id);
        $res::opened($model);

        return view('admin.resource.form', ['res' => $res, 'slug' => $slug, 'model' => $model, 'fields' => $res::formFields($model)]);
    }

    public function update(Request $request, string $slug, $id)
    {
        $res = $this->resource($slug);
        abort_unless($res::$canEdit, 403);

        $this->save($request, $res, $this->record($res, $id), false);

        return back()->with('success', $res::$singular.' saved.');
    }

    public function destroy(Request $request, string $slug, $id)
    {
        $res = $this->resource($slug);
        abort_unless($res::$canDelete, 403);
        $model = $this->record($res, $id);

        if ($model->is($request->user())) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        foreach ($res::formFields($model) as $f) {
            $type = $f['type'] ?? 'text';
            if ($type === 'image') {
                FormHandler::deleteFile($model->{$f['name']});
            } elseif ($type === 'gallery') {
                foreach ((array) $model->{$f['name']} as $p) {
                    FormHandler::deleteFile($p);
                }
            }
        }
        $model->delete();

        return redirect()->route('admin.resource.index', $slug)->with('success', $res::$singular.' deleted.');
    }

    /** Bulk actions from the list page: delete or toggle a boolean column. */
    public function bulk(Request $request, string $slug)
    {
        $res = $this->resource($slug);
        $ids = array_filter((array) $request->input('ids', []));
        if (! $ids) {
            return back()->with('error', 'Select at least one row.');
        }

        $action = $request->input('action');
        if ($action === 'delete' && $res::$canDelete) {
            foreach ($res::$model::whereKey($ids)->get() as $m) {
                if (! $m->is($request->user())) {
                    $m->delete();
                }
            }

            return back()->with('success', count($ids).' item(s) deleted.');
        }

        if (preg_match('/^(set|unset):([a-z_]+)$/', (string) $action, $m)) {
            $bools = collect($res::columns())->where('type', 'bool')->pluck('name')->all();
            abort_unless(in_array($m[2], $bools, true), 422);
            $res::$model::whereKey($ids)->update([$m[2] => $m[1] === 'set']);

            return back()->with('success', 'Updated '.count($ids).' item(s).');
        }

        return back();
    }

    /** Download the list (all rows) as CSV, using the resource's columns. */
    public function export(string $slug)
    {
        $res = $this->resource($slug);
        $cols = collect($res::columns())->reject(fn ($c) => ($c['type'] ?? '') === 'image')->values();

        return response()->streamDownload(function () use ($res, $cols) {
            $out = fopen('php://output', 'w');
            fputcsv($out, array_merge(['ID'], $cols->pluck('label')->all()));
            $res::query()->orderBy('id')->chunk(500, function ($rows) use ($out, $cols) {
                foreach ($rows as $row) {
                    $line = [$row->getKey()];
                    foreach ($cols as $c) {
                        $v = data_get($row, $c['name']);
                        $line[] = $v instanceof \DateTimeInterface ? $v->format('Y-m-d H:i') : (is_array($v) ? implode(', ', $v) : (is_bool($v) ? ($v ? 'Yes' : 'No') : $v));
                    }
                    fputcsv($out, $line);
                }
            });
            fclose($out);
        }, $slug.'-'.now()->format('Ymd').'.csv', ['Content-Type' => 'text/csv']);
    }

    protected function save(Request $request, string $res, Model $model, bool $creating): Model
    {
        $fields = $res::formFields($creating ? null : $model);
        $request->validate(array_merge($res::rules($creating ? null : $model), FormHandler::uploadRules($fields)));

        return DB::transaction(function () use ($request, $res, $model, $fields, $creating) {
            [$data, $syncs] = FormHandler::extract($fields, $request, $model, $res::slug());
            $model->forceFill($data)->save();
            foreach ($syncs as $relation => $ids) {
                $model->$relation()->sync($ids);
            }
            $res::saved($model, $request, $creating);

            return $model;
        });
    }
}
