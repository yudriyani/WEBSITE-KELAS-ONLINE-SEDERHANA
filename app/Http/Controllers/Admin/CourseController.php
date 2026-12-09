<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CourseRequest;
use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $courses = Course::with('category')
            ->withCount('registrations')
            ->search($request->q)
            ->when($request->category, fn ($query, $id) => $query->where('category_id', $id))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.courses.index', [
            'courses'    => $courses,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.courses.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(CourseRequest $request)
    {
        $data = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('courses', 'public');
        }

        Course::create($data);

        return redirect()->route('admin.courses.index')
            ->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function edit(Course $course)
    {
        return view('admin.courses.edit', [
            'course'     => $course,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(CourseRequest $request, Course $course)
    {
        $data = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            if ($course->image) {
                Storage::disk('public')->delete($course->image);
            }
            $data['image'] = $request->file('image')->store('courses', 'public');
        }

        $course->update($data);

        return redirect()->route('admin.courses.index')
            ->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(Course $course)
    {
        if ($course->image) {
            Storage::disk('public')->delete($course->image);
        }

        $course->delete();

        return redirect()->route('admin.courses.index')
            ->with('success', 'Kelas berhasil dihapus.');
    }
}