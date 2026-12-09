<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Registration;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalCourses'        => Course::count(),
            'totalRegistrations'  => Registration::count(),
            'latestRegistrations' => Registration::with('course')->latest()->take(5)->get(),
        ]);
    }
}