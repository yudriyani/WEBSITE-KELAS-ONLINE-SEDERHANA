<?php

namespace App\Http\Controllers;

use App\Enums\CourseStatus;
use App\Enums\RegistrationStatus;
use App\Http\Requests\StoreRegistrationRequest;
use App\Models\Course;

class CourseRegistrationController extends Controller
{
    public function store(StoreRegistrationRequest $request, Course $course)
    {
        // Hanya kelas published yang boleh didaftar
        abort_unless($course->status === CourseStatus::Published, 404);

        $course->registrations()->create([
            ...$request->validated(),
            'status' => RegistrationStatus::Pending,
        ]);

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Pendaftaran berhasil! Kami akan menghubungi kamu melalui email.');
    }
}