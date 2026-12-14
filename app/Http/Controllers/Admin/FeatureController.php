<?php

namespace App\Http\Controllers\Admin;

use App\Models\Feature;
use Illuminate\Database\Eloquent\Model;

class FeatureController extends CrudController
{
    protected string $model = Feature::class;
    protected string $route = 'features';
    protected string $title = 'Why choose AACC';
    protected string $singular = 'point';
    protected string $intro = 'The numbered points in the “Why choose AACC” section of the homepage. Six points fill the grid neatly.';

    protected function columns(): array
    {
        return [
            ['Point', fn ($i) => $i->title],
            ['Text', fn ($i) => \Illuminate\Support\Str::limit($i->text, 90)],
            ['Order', fn ($i) => $i->sort],
        ];
    }

    protected function fields(?Model $item): array
    {
        return [
            'title' => ['label' => 'Title', 'rules' => 'required|max:60'],
            'text'  => ['label' => 'Text', 'type' => 'textarea', 'rows' => 3, 'rules' => 'required|max:300'],
            'sort'  => ['label' => 'Order', 'type' => 'number', 'rules' => 'required|integer|min:0|max:999', 'help' => 'Lower numbers come first.'],
        ];
    }
}
