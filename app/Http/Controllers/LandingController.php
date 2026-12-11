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
            ->published()
            ->search($request->q)
            ->when($request->category, fn ($query, $id) => $query->where('category_id', $id))
            ->latest()
            ->paginate(6)
            ->withQueryString();

        return view('landing.home', [
            'courses'         => $courses,
            'categories'      => Category::orderBy('name')->get(),
            'totalCourses'    => Course::published()->count(),
            'totalCategories' => Category::count(),
        ]);
    }

    public function show(Course $course)
    {
        abort_unless($course->status === CourseStatus::Published, 404);

        $course->load('category');

        $related = Course::with('category')
            ->published()
            ->where('category_id', $course->category_id)
            ->whereKeyNot($course->id)
            ->latest()
            ->take(3)
            ->get();

        return view('landing.show', compact('course', 'related'));
    }
}