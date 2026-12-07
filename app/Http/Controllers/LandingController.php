<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function __invoke(): View
    {
        $services = Service::query()
            ->latest()
            ->get();

        $testimonials = Testimonial::query()
            ->visible()
            ->latest()
            ->take(8)
            ->get();

        return view('welcome', compact('services', 'testimonials'));
    }
}
