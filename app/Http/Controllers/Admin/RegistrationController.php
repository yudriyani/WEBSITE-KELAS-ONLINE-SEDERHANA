<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateRegistrationStatusRequest;
use App\Models\Course;
use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    // KF-16: daftar pendaftar per kelas
    public function index(Request $request, Course $course)
    {
        $registrations = $course->registrations()
            ->when($request->q, function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%")
                      ->orWhere('email', 'like', "%{$keyword}%");
                });
            })
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $counts = $course->registrations()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.registrations.index', compact('course', 'registrations', 'counts'));
    }

    // KF-17: ubah status pendaftar
    public function update(UpdateRegistrationStatusRequest $request, Registration $registration)
    {
        $registration->update(['status' => $request->validated('status')]);

        return back()->with('success', 'Status pendaftar berhasil diperbarui.');
    }
}