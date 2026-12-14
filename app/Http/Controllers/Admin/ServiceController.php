<?php

namespace App\Http\Controllers\Admin;

use App\Models\Service;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ServiceController extends CrudController
{
    protected string $model = Service::class;
    protected string $route = 'services';
    protected string $title = 'Services';
    protected string $singular = 'service';
    protected string $uploadDir = 'services';
    protected string $intro = 'Each service has its own page on the website. Services marked “On homepage” also appear in the homepage service carousel.';

    protected function columns(): array
    {
        return [
            ['', fn ($i) => $this->thumb($i->image)],
            ['Service', fn ($i) => $i->title],
            ['Group', fn ($i) => $i->group],
            ['Order', fn ($i) => $i->sort],
            ['Homepage', fn ($i) => $this->badge($i->on_home, 'Yes', 'No')],
            ['Status', fn ($i) => $this->badge($i->is_active)],
        ];
    }

    protected function fields(?Model $item): array
    {
        $icons = collect(discipline_icons())->keys()->mapWithKeys(fn ($k) => [$k => Str::headline($k)])->all();

        return [
            'title'        => ['label' => 'Service name', 'rules' => 'required|max:120'],
            'slug'         => ['label' => 'Web address', 'rules' => ['nullable', 'max:120', 'alpha_dash', Rule::unique('services', 'slug')->ignore($item?->id)], 'help' => 'Used in the page link: /services/<b>web-address</b>. Leave empty to create it from the name.', 'prefix' => url('services').'/'],
            'group'        => ['label' => 'Group', 'type' => 'select', 'rules' => 'required', 'options' => array_combine(Service::GROUPS, Service::GROUPS)],
            'icon'         => ['label' => 'Icon', 'type' => 'icon', 'rules' => 'nullable', 'options' => $icons],
            'image'        => ['label' => 'Photo', 'type' => 'image', 'rules' => 'required', 'help' => 'Landscape photo, at least 1600 px wide. JPG, PNG or WebP, up to 6 MB.'],
            'short'        => ['label' => 'Short description', 'type' => 'textarea', 'rows' => 2, 'rules' => 'required|max:220', 'help' => 'One sentence, shown on service cards.'],
            'intro'        => ['label' => 'Introduction', 'type' => 'textarea', 'rows' => 4, 'rules' => 'nullable|max:1200', 'help' => 'The opening paragraph of the service page.'],
            'scope'        => ['label' => 'Scope of work', 'type' => 'lines', 'rules' => 'nullable|max:3000', 'help' => 'One item per line.'],
            'capabilities' => ['label' => 'Team & capabilities', 'type' => 'lines', 'rules' => 'nullable|max:3000', 'help' => 'One item per line.'],
            'sort'         => ['label' => 'Order', 'type' => 'number', 'rules' => 'required|integer|min:0|max:999', 'help' => 'Lower numbers come first.'],
            'on_home'      => ['label' => 'Show in the homepage service carousel', 'type' => 'checkbox'],
            'is_active'    => ['label' => 'Show this service on the website', 'type' => 'checkbox'],
        ];
    }

    protected function beforeSave(Request $request, Model $item): void
    {
        $item->slug = Str::slug($item->slug ?: $item->title);
        $base = $item->slug; $n = 2;
        while (Service::where('slug', $item->slug)->where('id', '!=', $item->id ?? 0)->exists()) {
            $item->slug = $base.'-'.$n++;
        }
    }
}
