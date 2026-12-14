<?php

namespace App\Http\Controllers\Admin;

use App\Models\ManpowerGroup;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ManpowerController extends CrudController
{
    protected string $model = ManpowerGroup::class;
    protected string $route = 'manpower';
    protected string $title = 'Manpower';
    protected string $singular = 'workforce group';
    protected string $uploadDir = 'manpower';
    protected string $intro = 'Workforce groups and the job roles in each. The total number of roles is shown on the website automatically.';

    protected function query()
    {
        return parent::query()->withCount('roles');
    }

    protected function columns(): array
    {
        return [
            ['', fn ($i) => $this->thumb($i->image)],
            ['Workforce group', fn ($i) => $i->title],
            ['Roles', fn ($i) => $i->roles_count],
            ['Order', fn ($i) => $i->sort],
        ];
    }

    protected function fields(?Model $item): array
    {
        return [
            'title' => ['label' => 'Group name', 'rules' => 'required|max:80'],
            'image' => ['label' => 'Photo', 'type' => 'image', 'rules' => 'required', 'help' => 'Landscape photo. JPG, PNG or WebP, up to 6 MB.'],
            'sort'  => ['label' => 'Order', 'type' => 'number', 'rules' => 'required|integer|min:0|max:999', 'help' => 'Lower numbers come first.'],
            'roles' => ['label' => 'Job roles', 'type' => 'roles', 'rules' => 'nullable|array'],
        ];
    }

    protected function save(Request $request, Model $item): void
    {
        $request->validate([
            'roles'             => 'nullable|array|max:100',
            'roles.*.name'      => 'nullable|string|max:160',
            'roles.*.qualifier' => 'nullable|string|max:80',
        ]);
        parent::save($request, $item);
    }

    protected function beforeSave(Request $request, Model $item): void
    {
        $item->slug ??= Str::slug($item->title).'-'.Str::lower(Str::random(4));
    }

    protected function afterSave(Request $request, Model $item): void
    {
        $item->roles()->delete();
        $n = 0;
        foreach ((array) $request->input('roles', []) as $r) {
            if (filled($r['name'] ?? null)) {
                $item->roles()->create(['name' => trim($r['name']), 'qualifier' => trim($r['qualifier'] ?? '') ?: null, 'sort' => ++$n]);
            }
        }
    }
}
