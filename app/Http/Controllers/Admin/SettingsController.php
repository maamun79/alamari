<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SettingsController extends Controller
{
    /** Each settings screen: key => [label, type, rules, help] */
    private function screens(): array
    {
        return [
            'branding' => [
                'title' => 'Logo & branding',
                'intro' => 'The logo and name shown in the website header, mobile menu and footer, and in this admin panel. Leave a field empty to keep the original AACC version.',
                'fields' => [
                    'logo'       => ['Logo', 'image', 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048', 'Square works best (the current logo is round). PNG with a transparent background, at least 256 × 256 px, up to 2 MB.', ['default' => 'assets/brand/aacc-logo-256.png']],
                    'brand_name' => ['Name beside the logo', 'text', 'nullable|max:30', 'Large text next to the logo. Empty = “AACC”.'],
                    'brand_sub'  => ['Small line under the name', 'text', 'nullable|max:40', 'Empty = “General Contracting”. Write a single dash (-) to show no small line.'],
                    'favicon'    => ['Browser tab icon', 'image', 'nullable|file|mimes:png,ico|max:512', 'The small icon in the browser tab. Square PNG or ICO, 64 × 64 px or larger. If empty, the logo above is used.', ['default' => 'assets/brand/favicon.png']],
                ],
            ],
            'company' => [
                'title' => 'Company & contact details',
                'intro' => 'Shown in the website footer and on the Contact page. Empty fields are simply not shown.',
                'fields' => [
                    'company_name' => ['Company name', 'text', 'required|max:160'],
                    'tagline'      => ['Tagline', 'text', 'nullable|max:200', 'Shown in the footer and in search results.'],
                    'cr_number'    => ['Commercial Registration (C.R.) number', 'text', 'nullable|max:40'],
                    'country'      => ['Country', 'text', 'nullable|max:80'],
                    'address'      => ['Head office address', 'textarea', 'nullable|max:400'],
                    'phone'        => ['Telephone', 'text', 'nullable|max:40'],
                    'email'        => ['Public email address', 'email', 'nullable|email|max:160'],
                    'hours'        => ['Working hours', 'text', 'nullable|max:120', 'e.g. Sunday–Thursday, 8:00–17:00'],
                    'map_embed'    => ['Google Maps embed link', 'url', 'nullable|url|max:2000', 'In Google Maps: Share → Embed a map → copy only the address inside src="…". Leave empty to hide the map.'],
                    'notify_email' => ['Send new inquiries to', 'email', 'nullable|email|max:160', 'Website inquiries are always saved under Inquiries. Add an address here to also receive them by email.'],
                ],
            ],
            'content' => [
                'title' => 'Page text',
                'intro' => 'Text used on the homepage and the About page.',
                'fields' => [
                    'intro'         => ['Company introduction', 'textarea', 'required|max:1200', 'Homepage “Who we are” and About page — first paragraph.'],
                    'intro_2'       => ['Introduction — second paragraph', 'textarea', 'nullable|max:1200'],
                    'intro_3'       => ['Management, quality & safety', 'textarea', 'nullable|max:1200', 'Homepage “Controlled from tender to handover” and About page background.'],
                    'intro_4'       => ['Background — goal', 'textarea', 'nullable|max:1200', 'About page background, second paragraph.'],
                    'mission'       => ['Mission', 'textarea', 'required|max:600'],
                    'vision'        => ['Vision', 'textarea', 'required|max:600'],
                    'expertise'     => ['Fields of expertise', 'lines', 'nullable|max:3000', 'About page list. One item per line.'],
                    'manpower_note' => ['Manpower page note', 'textarea', 'nullable|max:400', 'Shown below the workforce groups on the Manpower page.'],
                ],
            ],
        ];
    }

    public function branding()
    {
        return $this->show('branding');
    }

    public function company()
    {
        return $this->show('company');
    }

    public function content()
    {
        return $this->show('content');
    }

    private function show(string $screen)
    {
        return view('admin.settings', ['screen' => $screen, 'values' => Setting::all_values()] + $this->screens()[$screen]);
    }

    public function save(Request $request)
    {
        $screen = $request->input('_screen');
        abort_unless(isset($this->screens()[$screen]), 404);
        $fields = $this->screens()[$screen]['fields'];

        $data = $request->validate(
            collect($fields)->map(fn ($f) => $f[2])->all(), [],
            collect($fields)->map(fn ($f) => strtolower($f[0]))->all()
        );
        foreach ($fields as $key => $f) {
            if ($f[1] === 'lines') {
                $data[$key] = implode("\n", lines($data[$key] ?? ''));
            } elseif ($f[1] === 'image') {
                $old = Setting::get($key);
                if ($request->hasFile($key)) {
                    $file = $request->file($key);
                    $name = Str::random(20).'.'.strtolower($file->getClientOriginalExtension());
                    $file->move(public_path('uploads/brand'), $name);
                    $data[$key] = 'uploads/brand/'.$name;
                } elseif ($request->boolean($key.'_reset')) {
                    $data[$key] = null;
                } else {
                    unset($data[$key]); // nothing chosen: keep the current image
                    continue;
                }
                if ($old && str_starts_with($old, 'uploads/') && is_file(public_path($old))) {
                    @unlink(public_path($old));
                }
            }
        }
        Setting::put($data);

        return redirect()->route("admin.$screen")->with('ok', 'Changes saved.');
    }
}
