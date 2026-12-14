<?php

namespace App\Http\Controllers\Admin;

use App\Models\HeroSlide;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SlideController extends CrudController
{
    protected string $model = HeroSlide::class;
    protected string $route = 'slides';
    protected string $title = 'Homepage slides';
    protected string $singular = 'slide';
    protected string $uploadDir = 'slides';
    protected string $intro = 'The large rotating banner at the top of the homepage. Each slide also appears as a labelled tab (A, B, C…) under the banner.';

    protected function columns(): array
    {
        return [
            ['', fn ($i) => $this->thumb($i->image)],
            ['Headline', fn ($i) => Str::of($i->title)->replace("\n", ' ').' '.$i->title_outline],
            ['Tab label', fn ($i) => $i->tab_title],
            ['Order', fn ($i) => $i->sort],
            ['Status', fn ($i) => $this->badge($i->is_active)],
        ];
    }

    protected function fields(?Model $item): array
    {
        return [
            'image'          => ['label' => 'Background photo', 'type' => 'image', 'rules' => 'required', 'help' => 'A wide landscape photo, at least 1920 px wide. JPG, PNG or WebP, up to 6 MB.'],
            'image_position' => ['label' => 'Photo focus', 'type' => 'select', 'rules' => 'required', 'options' => ['center top' => 'Top', 'center 35%' => 'Upper middle', 'center' => 'Centre', 'center 65%' => 'Lower middle', 'center bottom' => 'Bottom'], 'help' => 'Which part of the photo stays visible on smaller screens.'],
            'kicker'         => ['label' => 'Small label above headline', 'rules' => 'nullable|max:80', 'help' => 'e.g. Kingdom of Saudi Arabia'],
            'title'          => ['label' => 'Headline', 'type' => 'textarea', 'rows' => 2, 'rules' => 'required|max:80', 'help' => 'Keep it short. Each new line in this box starts a new line on the banner.'],
            'title_outline'  => ['label' => 'Headline — outlined last line', 'rules' => 'nullable|max:40', 'help' => 'Shown as outlined letters under the headline, e.g. “scale.”'],
            'text'           => ['label' => 'Supporting text', 'type' => 'textarea', 'rows' => 3, 'rules' => 'nullable|max:300'],
            'button_label'   => ['label' => 'Button text', 'rules' => 'nullable|max:40', 'help' => 'Leave empty for no main button. A “Contact us” button is always shown.'],
            'button_url'     => ['label' => 'Button link', 'rules' => 'nullable|max:255', 'help' => 'A page on this site, e.g. /services or /manpower'],
            'tab_title'      => ['label' => 'Tab label', 'rules' => 'required|max:40', 'help' => 'Title shown in the bar under the banner.'],
            'tab_text'       => ['label' => 'Tab description', 'rules' => 'nullable|max:80'],
            'sort'           => ['label' => 'Order', 'type' => 'number', 'rules' => 'required|integer|min:0|max:999', 'help' => 'Lower numbers come first.'],
            'is_active'      => ['label' => 'Show this slide on the website', 'type' => 'checkbox'],
        ];
    }
}
