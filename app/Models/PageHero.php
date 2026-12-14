<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** The banner at the top of an inner page. One row per page; pages cannot be added or removed. */
class PageHero extends Model
{
    protected $fillable = ['page', 'title', 'title_outline', 'lead', 'image', 'image_position'];

    /**
     * The pages that have a banner, with the approved mockup text.
     * Used to seed the table and as the fallback if a row is missing.
     */
    public const PAGES = [
        'about' => ['name' => 'About', 'title' => 'Built on', 'title_outline' => 'people.', 'lead' => 'A Saudi general contractor combining industrial construction with qualified manpower supply.', 'image' => 'assets/img/crew-walking.jpg', 'image_position' => 'center 60%'],
        'services' => ['name' => 'Services', 'title' => 'Our', 'title_outline' => 'disciplines.', 'lead' => 'Contracting, manpower & equipment, construction and building systems — delivered by one accountable team.', 'image' => 'assets/img/pipes-lowangle.jpg', 'image_position' => 'center 70%'],
        'manpower' => ['name' => 'Manpower & Equipment', 'title' => '{roles} categories.', 'title_outline' => 'Ready to mobilise.', 'lead' => 'Organised into {groups} workforce groups — including Aramco Approved and Non-Aramco categories and TUV-certified operators, riggers and scaffolders.', 'image' => 'assets/img/crew-walking.jpg', 'image_position' => 'center 55%'],
        'clients' => ['name' => 'Clients', 'title' => 'Clients &', 'title_outline' => 'partners.', 'lead' => 'Organisations listed under “Our Clients” in the AACC company profile.', 'image' => 'assets/img/refinery-aerial.jpg', 'image_position' => 'center 40%'],
        'contact' => ['name' => 'Contact Us', 'title' => 'Let’s', 'title_outline' => 'talk.', 'lead' => 'Business enquiries, requests for proposal and manpower requests.', 'image' => 'assets/img/refinery-night.jpg', 'image_position' => 'center 60%'],
    ];

    public function getRouteKeyName(): string
    {
        return 'page';
    }

    public static function for(string $page): self
    {
        return static::firstWhere('page', $page)
            ?? new static(['page' => $page] + collect(static::PAGES[$page] ?? [])->except('name')->all());
    }

    public function pageName(): string
    {
        return static::PAGES[$this->page]['name'] ?? ucfirst($this->page);
    }

    /** Replace live counts, e.g. {roles} → 38, so numbers stay correct when manpower changes. */
    public function fill_in(?string $text): ?string
    {
        if ($text === null || ! str_contains($text, '{')) {
            return $text;
        }

        return strtr($text, [
            '{roles}'  => (string) ManpowerRole::count(),
            '{groups}' => (string) ManpowerGroup::count(),
        ]);
    }
}
