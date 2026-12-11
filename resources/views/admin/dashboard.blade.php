@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h2 class="mb-0">Halo, {{ auth()->user()->name }}</h2>
        <div class="text-muted">Ringkasan kelas dan pendaftar hari ini.</div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.courses.create') }}" class="btn btn-primary"><i class="ti ti-plus me-1"></i>Tambah Kelas</a>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-outline-primary"><i class="ti ti-tag me-1"></i>Tambah Kategori</a>
    </div>
</div>

<div class="row row-cards mb-4">
    <div class="col-md-4">
        <a href="{{ route('admin.courses.index') }}" class="card card-link">
            <div class="card-body d-flex align-items-center gap-3">
                <span class="avatar avatar-lg bg-primary-lt"><i class="ti ti-school fs-1"></i></span>
                <div>
                    <div class="subheader">Jumlah Kelas</div>
                    <div class="h1 mb-0">{{ $totalCourses }}</div>
                    <div class="text-muted small">{{ $publishedCourses }} published &middot; {{ $draftCourses }} draft</div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body d-flex align-items-center gap-3">
                <span class="avatar avatar-lg bg-green-lt"><i class="ti ti-users fs-1"></i></span>
                <div>
                    <div class="subheader">Jumlah Pendaftar</div>
                    <div class="h1 mb-0">{{ $totalRegistrations }}</div>
                    <div class="text-muted small">Dari semua kelas</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body d-flex align-items-center gap-3">
                <span class="avatar avatar-lg bg-yellow-lt"><i class="ti ti-clock fs-1"></i></span>
                <div>
                    <div class="subheader">Menunggu Konfirmasi</div>
                    <div class="h1 mb-0">{{ $pendingRegistrations }}</div>
                    <div class="text-muted small">Pendaftar berstatus pending</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3 class="card-title">5 Pendaftar Terbaru</h3></div>
    <div class="table-responsive">
        <table class="table card-table table-vcenter table-hover">
            <thead>
                <tr><th>Nama</th><th>Email</th><th>Kelas</th><th>Status</th><th class="w-1">Aksi</th></tr>
            </thead>
            <tbody>
            @forelse ($latestRegistrations as $r)
                <tr>
                    <td>{{ $r->name }}</td>
                    <td class="text-muted">{{ $r->email }}</td>
                    <td>{{ $r->course->title }}</td>
                    <td><span class="badge {{ $r->status->color() }}">{{ $r->status->label() }}</span></td>
                    <td>
                        <a href="{{ route('admin.courses.registrations.index', $r->course) }}" class="btn btn-sm btn-outline-primary">Kelola</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        <i class="ti ti-inbox fs-1 d-block mb-1"></i>Belum ada pendaftar.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection