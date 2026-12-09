<?php

namespace App\Http\Controllers;

use App\Enums\CourseStatus;
use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index(Request $request)
    {
        $courses = Course::with('category')
            ->published()                 // KF-02: hanya kelas published
            ->search($request->q)         // KF-04: pencarian
            ->when($request->category, fn ($query, $id) => $query->where('category_id', $id)) // KF-05
            ->latest()
            ->paginate(6)                 // KF-06: pagination
            ->withQueryString();

        return view('landing.home', [
            'courses'    => $courses,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    // KF-03: detail kelas
    public function show(Course $course)
    {
        // Kelas draft tidak boleh dibuka lewat URL langsung
        abort_unless($course->status === CourseStatus::Published, 404);

        $course->load('category');

        return view('landing.show', compact('course'));
    }
}