<?php

namespace App\Http\Controllers;

use App\Models\{Client, Feature, HeroSlide, Inquiry, ManpowerGroup, ManpowerRole, Service};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SiteController extends Controller
{
    public function home()
    {
        return view('site.home', [
            'slides'   => HeroSlide::where('is_active', true)->ordered()->get(),
            'services' => Service::where('is_active', true)->where('on_home', true)->ordered()->get(),
            'groups'   => ManpowerGroup::with('roles')->ordered()->get(),
            'features' => Feature::ordered()->get(),
            'clients'  => Client::where('is_active', true)->ordered()->get(),
        ]);
    }

    public function about()
    {
        return view('site.about', ['groups' => ManpowerGroup::withCount('roles')->ordered()->get()]);
    }

    public function services()
    {
        return view('site.services', ['services' => Service::where('is_active', true)->ordered()->get()]);
    }

    public function service(Service $service)
    {
        abort_unless($service->is_active, 404);
        $all = Service::where('is_active', true)->ordered()->get();
        $i = $all->search(fn ($s) => $s->id === $service->id);
        $related = collect([1, 2, 3])->map(fn ($k) => $all[($i + $k) % $all->count()])
            ->reject(fn ($s) => $s->id === $service->id)->unique('id');

        return view('site.service', ['service' => $service, 'number' => $i + 1, 'related' => $related]);
    }

    public function manpower()
    {
        return view('site.manpower', ['groups' => ManpowerGroup::with('roles')->ordered()->get()]);
    }

    public function clients()
    {
        return view('site.clients', ['clients' => Client::where('is_active', true)->ordered()->get()]);
    }

    public function contact()
    {
        return view('site.contact', ['services' => Service::where('is_active', true)->ordered()->pluck('title')]);
    }

    public function send(Request $request)
    {
        // Honeypot: bots fill the hidden "website" field; pretend success.
        if (filled($request->input('website'))) {
            return redirect()->route('contact')->with('sent', true);
        }

        $data = $request->validate([
            'name'    => 'required|string|max:120',
            'company' => 'nullable|string|max:160',
            'email'   => 'required|email|max:160',
            'phone'   => 'nullable|string|max:40',
            'type'    => 'nullable|string|max:60',
            'service' => 'nullable|string|max:160',
            'message' => 'required|string|max:5000',
        ]);

        $inquiry = Inquiry::create($data + ['ip' => $request->ip()]);

        if ($to = setting('notify_email')) {
            try {
                Mail::raw(
                    "New website inquiry\n\n".collect($data)->map(fn ($v, $k) => ucfirst($k).': '.$v)->implode("\n"),
                    fn ($m) => $m->to($to)->replyTo($inquiry->email, $inquiry->name)->subject('Website inquiry: '.($inquiry->type ?: 'General'))
                );
            } catch (\Throwable $e) {
                Log::warning('Inquiry email failed: '.$e->getMessage()); // inquiry is still saved
            }
        }

        return redirect()->route('contact')->with('sent', true);
    }

    /** Total of manpower roles, shown as the headline number. */
    public static function roleCount(): int
    {
        return ManpowerRole::count();
    }
}
