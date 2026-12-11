@extends('layouts.admin')
@section('title', 'Kelas')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h2 class="mb-0">Kelas</h2>
        <div class="text-muted">Kelola semua kelas yang tampil di landing page.</div>
    </div>
    <a href="{{ route('admin.courses.create') }}" class="btn btn-primary">
        <i class="ti ti-plus me-1"></i>Tambah Kelas
    </a>
</div>

<div class="card">
    <div class="card-body border-bottom py-3">
        <form method="GET" class="row g-2">
            <div class="col-md-6">
                <div class="input-icon">
                    <span class="input-icon-addon"><i class="ti ti-search"></i></span>
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                           placeholder="Cari judul atau instruktur...">
                </div>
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
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-primary flex-fill">Cari</button>
                @if (request('q') || request('category'))
                    <a href="{{ route('admin.courses.index') }}" class="btn btn-outline-secondary" title="Reset">
                        <i class="ti ti-x"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table card-table table-vcenter table-hover">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Deskripsi</th>
                    <th>Kategori</th>
                    <th>Instruktur</th>
                    <th>Harga</th>
                    <th>Gambar</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($courses as $course)
                <tr>
                    <td class="fw-semibold" style="min-width: 140px;">{{ $course->title }}</td>
                    <td class="text-muted" style="min-width: 200px;">
                        {{ \Illuminate\Support\Str::limit($course->description, 55) }}
                    </td>
                    <td><span class="badge bg-blue-lt">{{ $course->category->name }}</span></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="cell-avatar">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($course->instructor, 0, 1)) }}</span>
                            <span class="text-nowrap">{{ $course->instructor }}</span>
                        </div>
                    </td>
                    <td class="text-nowrap">
                        @if ($course->isFree())
                            <span class="badge bg-green-lt">Gratis</span>
                        @else
                            <span class="fw-semibold">Rp {{ number_format($course->price, 0, ',', '.') }}</span>
                        @endif
                    </td>
                    <td>
                        @if ($course->image)
                            <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->title }}" class="thumb-sm">
                        @else
                            <span class="thumb-empty"><i class="ti ti-photo"></i></span>
                        @endif
                    </td>
                    <td>
                        @if ($course->status === \App\Enums\CourseStatus::Published)
                            <span class="badge bg-green-lt"><i class="ti ti-circle-check me-1"></i>{{ $course->status->label() }}</span>
                        @else
                            <span class="badge bg-secondary-lt"><i class="ti ti-pencil me-1"></i>{{ $course->status->label() }}</span>
                        @endif
                    </td>
                    <td>
                        <div class="action-group">
                            <a href="{{ route('admin.courses.registrations.index', $course) }}"
                               class="btn-action view" title="Lihat pendaftar">
                                <i class="ti ti-users"></i>{{ $course->registrations_count }}
                            </a>
                            <a href="{{ route('admin.courses.edit', $course) }}" class="btn-action edit" title="Ubah kelas">
                                <i class="ti ti-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.courses.destroy', $course) }}"
                                  onsubmit="return confirm('Hapus kelas &quot;{{ $course->title }}&quot; beserta pendaftarnya?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn-action delete" title="Hapus kelas" data-no-lock>
                                    <i class="ti ti-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-5">
                        <i class="ti ti-school-off fs-1 d-block mb-2"></i>
                        Belum ada kelas yang cocok.
                        <div class="mt-3">
                            <a href="{{ route('admin.courses.create') }}" class="btn btn-sm btn-primary">Tambah Kelas</a>
                        </div>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="text-muted small">
            @if ($courses->total())
                Menampilkan {{ $courses->firstItem() }}&ndash;{{ $courses->lastItem() }} dari {{ $courses->total() }} kelas
            @else
                Tidak ada data
            @endif
        </div>
        {{ $courses->links() }}
    </div>
</div>
@endsection