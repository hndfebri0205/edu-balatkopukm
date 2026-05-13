<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Program;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\View\View;

class PageController extends Controller
{
    public function welcome(): View
    {
        $stats = [
            'programs' => Program::count(),
            'classes' => Kelas::count(),
            'mentors' => User::where('role', 'mentor')->count(),
            'participants' => User::where('role', 'peserta')->count(),
        ];

        return view('welcome', [
            'stats' => $stats,
            'testimonials' => Testimonial::with('user')->latest()->limit(3)->get(),
        ]);
    }

    public function home(): View
    {
        return view('home');
    }
}
