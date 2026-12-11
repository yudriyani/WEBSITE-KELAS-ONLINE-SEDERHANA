<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CourseStatus;
use App\Enums\RegistrationStatus;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Registration;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalCourses'         => Course::count(),
            'publishedCourses'     => Course::published()->count(),
            'draftCourses'         => Course::where('status', CourseStatus::Draft)->count(),
            'totalRegistrations'   => Registration::count(),
            'pendingRegistrations' => Registration::where('status', RegistrationStatus::Pending)->count(),
            'latestRegistrations'  => Registration::with('course')->latest()->take(5)->get(),
        ]);
    }
}