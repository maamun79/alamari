<?php

namespace App\Http\Controllers\Admin;

use App\Models\Client;
use Illuminate\Database\Eloquent\Model;

class ClientController extends CrudController
{
    protected string $model = Client::class;
    protected string $route = 'clients';
    protected string $title = 'Client logos';
    protected string $singular = 'client';
    protected string $uploadDir = 'clients';
    protected string $intro = 'Logos shown on the homepage and on the Clients page.';

    protected function columns(): array
    {
        return [
            ['', fn ($i) => $this->thumb($i->logo)],
            ['Client', fn ($i) => $i->name],
            ['Order', fn ($i) => $i->sort],
            ['Status', fn ($i) => $this->badge($i->is_active)],
        ];
    }

    protected function fields(?Model $item): array
    {
        return [
            'name'      => ['label' => 'Client name', 'rules' => 'required|max:120'],
            'logo'      => ['label' => 'Logo', 'type' => 'image', 'rules' => 'required', 'help' => 'PNG with a transparent background works best. Up to 6 MB.'],
            'sort'      => ['label' => 'Order', 'type' => 'number', 'rules' => 'required|integer|min:0|max:999', 'help' => 'Lower numbers come first.'],
            'is_active' => ['label' => 'Show this logo on the website', 'type' => 'checkbox'],
        ];
    }
}
