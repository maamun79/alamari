<?php

namespace App\Http\Controllers\Admin;

use App\Models\PageHero;
use Illuminate\Database\Eloquent\Model;

/** Edit-only: each inner page has exactly one banner (no add/delete routes). */
class PageHeroController extends CrudController
{
    protected string $model = PageHero::class;
    protected string $route = 'heroes';
    protected string $title = 'Page banners';
    protected string $singular = 'page banner';
    protected string $uploadDir = 'pages';
    protected string $intro = 'The large photo banner at the top of the About, Services, Manpower & Equipment, Clients and Contact Us pages. Individual service pages use the service’s own name, description and photo.';

    public function index()
    {
        $order = array_keys(PageHero::PAGES);
        $items = PageHero::all()->sortBy(fn ($h) => array_search($h->page, $order))->values();

        return $this->view('index', ['items' => $items, 'columns' => $this->columns()]);
    }

    protected function columns(): array
    {
        return [
            ['', fn ($i) => $this->thumb($i->image)],
            ['Page', fn ($i) => $i->pageName()],
            ['Headline', fn ($i) => trim($i->title.' '.$i->title_outline)],
        ];
    }

    protected function fields(?Model $item): array
    {
        $manpower = $item?->page === 'manpower'
            ? ' You can write <b>{roles}</b> for the number of manpower roles and <b>{groups}</b> for the number of workforce groups; they update automatically.'
            : '';

        return [
            'image'          => ['label' => 'Background photo', 'type' => 'image', 'rules' => 'required', 'help' => 'A wide landscape photo, at least 1920 px wide. JPG, PNG or WebP, up to 6 MB.'],
            'image_position' => ['label' => 'Photo focus', 'type' => 'select', 'rules' => 'required', 'options' => ['center top' => 'Top', 'center 40%' => 'Upper middle', 'center' => 'Centre', 'center 60%' => 'Lower middle', 'center bottom' => 'Bottom'] + ($item && ! in_array($item->image_position, ['center top', 'center 40%', 'center', 'center 60%', 'center bottom']) ? [$item->image_position => 'Custom ('.$item->image_position.')'] : []), 'help' => 'Which part of the photo stays visible on smaller screens.'],
            'title'          => ['label' => 'Headline', 'rules' => 'required|max:60', 'help' => 'Keep it short.'.$manpower],
            'title_outline'  => ['label' => 'Headline — outlined second line', 'rules' => 'nullable|max:40', 'help' => 'Shown as outlined letters under the headline, e.g. “people.”'],
            'lead'           => ['label' => 'Supporting text', 'type' => 'textarea', 'rows' => 3, 'rules' => 'nullable|max:300', 'help' => $manpower ? trim($manpower) : null],
        ];
    }

}
