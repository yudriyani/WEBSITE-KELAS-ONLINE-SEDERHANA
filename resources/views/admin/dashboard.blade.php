@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="row row-cards mb-4">
    <div class="col-sm-6">
        <div class="card"><div class="card-body">
            <div class="subheader">Jumlah Kelas</div>
            <div class="h1 mb-0">{{ $totalCourses }}</div>
        </div></div>
    </div>
    <div class="col-sm-6">
        <div class="card"><div class="card-body">
            <div class="subheader">Jumlah Pendaftar</div>
            <div class="h1 mb-0">{{ $totalRegistrations }}</div>
        </div></div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3 class="card-title">5 Pendaftar Terbaru</h3></div>
    <div class="table-responsive">
        <table class="table card-table">
            <thead><tr><th>Nama</th><th>Email</th><th>Kelas</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($latestRegistrations as $r)
                <tr>
                    <td>{{ $r->name }}</td>
                    <td>{{ $r->email }}</td>
                    <td>{{ $r->course->title }}</td>
                    <td>{{ $r->status->label() }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted">Belum ada pendaftar.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection