<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Shared list / create / edit / delete screens.
 * Each child declares its model, labels and form fields; the views are generic.
 *
 * Field types: text, textarea, lines (one item per line), image, select, checkbox, number, url.
 */
abstract class CrudController extends Controller
{
    protected string $model;      // Eloquent class
    protected string $route;      // route name prefix, e.g. "services"
    protected string $title;      // plural, e.g. "Services"
    protected string $singular;   // e.g. "service"
    protected string $intro = ''; // help shown above the list
    protected string $uploadDir = 'misc';

    /** Form fields: name => [label, type, rules, help, options] */
    abstract protected function fields(?Model $item): array;

    /** List columns: [label, callback(item) => string|HtmlString] */
    abstract protected function columns(): array;

    protected function query()
    {
        return ($this->model)::query()->orderBy('sort')->orderBy('id');
    }

    protected function view(string $name, array $data = [])
    {
        return view("admin.crud.$name", $data + [
            'route' => $this->route, 'title' => $this->title, 'singular' => $this->singular, 'intro' => $this->intro,
        ]);
    }

    public function index()
    {
        return $this->view('index', ['items' => $this->query()->get(), 'columns' => $this->columns()]);
    }

    public function create()
    {
        $item = new $this->model(['sort' => (($this->model)::max('sort') ?? 0) + 1, 'is_active' => true]);
        return $this->view('form', ['item' => $item, 'fields' => $this->fields(null)]);
    }

    public function store(Request $request)
    {
        $item = new $this->model;
        $this->save($request, $item);

        return redirect()->route("admin.$this->route.edit", $item)->with('ok', ucfirst($this->singular).' created.');
    }

    public function edit(string $id)
    {
        $item = $this->find($id);
        return $this->view('form', ['item' => $item, 'fields' => $this->fields($item)]);
    }

    public function update(Request $request, string $id)
    {
        $item = $this->find($id);
        $this->save($request, $item);

        return redirect()->route("admin.$this->route.edit", $item)->with('ok', 'Changes saved.');
    }

    public function destroy(string $id)
    {
        $item = $this->find($id);
        $this->deleteUpload($item);
        $item->delete();

        return redirect()->route("admin.$this->route.index")->with('ok', ucfirst($this->singular).' deleted.');
    }

    protected function find(string $id): Model
    {
        return (new $this->model)->resolveRouteBinding($id) ?? abort(404);
    }

    protected function save(Request $request, Model $item): void
    {
        $fields = $this->fields($item->exists ? $item : null);
        $rules = [];
        foreach ($fields as $name => $f) {
            $rules[$name] = $f['rules'] ?? 'nullable';
            if (($f['type'] ?? '') === 'image') {
                $rules[$name] = ($item->exists || ! str_contains($rules[$name], 'required') ? 'nullable|' : 'required|')
                    .'image|mimes:jpg,jpeg,png,webp|max:6144';
            }
        }
        $data = $request->validate($rules, [], collect($fields)->map(fn ($f) => strtolower($f['label']))->all());

        foreach ($fields as $name => $f) {
            $type = $f['type'] ?? 'text';
            if ($type === 'image') {
                if ($request->hasFile($name)) {
                    $this->deleteUpload($item, $name);
                    $item->$name = $this->upload($request->file($name));
                }
            } elseif ($type === 'roles') {
                continue;
            } elseif ($type === 'checkbox') {
                $item->$name = $request->boolean($name);
            } elseif ($type === 'lines') {
                $item->$name = implode("\n", lines($data[$name] ?? ''));
            } else {
                $item->$name = $data[$name] ?? null;
            }
        }
        $this->beforeSave($request, $item);
        $item->save();
        $this->afterSave($request, $item);
    }

    protected function beforeSave(Request $request, Model $item): void {}
    protected function afterSave(Request $request, Model $item): void {}

    protected function upload($file): string
    {
        $dir = 'uploads/'.$this->uploadDir;
        $name = Str::random(20).'.'.strtolower($file->getClientOriginalExtension());
        $file->move(public_path($dir), $name);

        return "$dir/$name";
    }

    /** Remove an uploaded file (never the bundled design images in assets/). */
    protected function deleteUpload(Model $item, ?string $field = null): void
    {
        foreach ($field ? [$field] : array_keys(array_filter($this->fields($item), fn ($f) => ($f['type'] ?? '') === 'image')) as $f) {
            $path = $item->$f;
            if ($path && str_starts_with($path, 'uploads/') && is_file(public_path($path))) {
                @unlink(public_path($path));
            }
        }
    }

    /** Helper: a small thumbnail for list columns. */
    protected function thumb(?string $path): \Illuminate\Support\HtmlString
    {
        return new \Illuminate\Support\HtmlString($path ? '<img class="thumb" src="'.e(asset($path)).'" alt="">' : '<span class="thumb thumb--none"></span>');
    }

    protected function badge(bool $on, string $yes = 'Shown', string $no = 'Hidden'): \Illuminate\Support\HtmlString
    {
        return new \Illuminate\Support\HtmlString('<span class="badge '.($on ? 'badge--on' : 'badge--off').'">'.($on ? $yes : $no).'</span>');
    }
}
