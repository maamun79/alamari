<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Client, HeroSlide, Inquiry, ManpowerRole, Service};

class DashboardController extends Controller
{
    public function index()
    {
        $missing = collect(['address' => 'Head office address', 'phone' => 'Telephone', 'email' => 'Public email address', 'notify_email' => 'Email address for new inquiries'])
            ->filter(fn ($label, $key) => blank(setting($key)));

        return view('admin.dashboard', [
            'unread'  => Inquiry::whereNull('read_at')->count(),
            'latest'  => Inquiry::latest()->take(5)->get(),
            'missing' => $missing,
            'counts'  => [
                ['Homepage slides', HeroSlide::where('is_active', true)->count(), 'admin.slides.index'],
                ['Services', Service::where('is_active', true)->count(), 'admin.services.index'],
                ['Manpower roles', ManpowerRole::count(), 'admin.manpower.index'],
                ['Client logos', Client::where('is_active', true)->count(), 'admin.clients.index'],
            ],
        ]);
    }
}
