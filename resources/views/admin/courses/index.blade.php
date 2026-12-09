@extends('layouts.admin')
@section('title', 'Kelas')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Kelas</h3>
        <div class="card-actions">
            <a href="{{ route('admin.courses.create') }}" class="btn btn-primary">Tambah Kelas</a>
        </div>
    </div>

    <div class="card-body border-bottom py-3">
        <form method="GET" class="row g-2">
            <div class="col-md-6">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                       placeholder="Cari judul atau instruktur...">
            </div>
            <div class="col-md-4">
                <select name="category" class="form-select">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-outline-primary w-100">Cari</button>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table card-table table-vcenter">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Deskripsi</th>
                    <th>Kategori</th>
                    <th>Instruktur</th>
                    <th>Harga</th>
                    <th>Gambar</th>
                    <th>Status</th>
                    <th class="w-1">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($courses as $course)
                <tr>
                    <td>{{ $course->title }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($course->description, 60) }}</td>
                    <td>{{ $course->category->name }}</td>
                    <td>{{ $course->instructor }}</td>
                    <td>{{ $course->isFree() ? 'Gratis' : 'Rp ' . number_format($course->price, 0, ',', '.') }}</td>
                    <td>
                        @if ($course->image)
                            <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->title }}"
                                 class="rounded" style="width: 56px; height: 40px; object-fit: cover;">
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge {{ $course->status === \App\Enums\CourseStatus::Published ? 'bg-green-lt' : 'bg-secondary-lt' }}">
                            {{ $course->status->label() }}
                        </span>
                    </td>
                    <td class="text-nowrap">
                        <a href="{{ route('admin.courses.registrations.index', $course) }}"
                           class="btn btn-sm btn-outline-primary">Pendaftar ({{ $course->registrations_count }})</a>
                        <a href="{{ route('admin.courses.edit', $course) }}"
                           class="btn btn-sm btn-outline-secondary">Ubah</a>
                        <form method="POST" action="{{ route('admin.courses.destroy', $course) }}"
                              class="d-inline" onsubmit="return confirm('Hapus kelas ini beserta pendaftarnya?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted">Belum ada kelas.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer">{{ $courses->links() }}</div>
</div>
@endsection