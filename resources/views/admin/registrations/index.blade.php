@extends('layouts.admin')
@section('title', 'Pendaftar ' . $course->title)

@section('content')
<div class="card">
    <div class="card-header">
        <div>
            <h3 class="card-title">Pendaftar: {{ $course->title }}</h3>
            <div class="text-muted">{{ $course->category->name }} &middot; {{ $course->instructor }}</div>
        </div>
        <div class="card-actions">
            <a href="{{ route('admin.courses.index') }}" class="btn btn-outline-secondary">Kembali</a>
        </div>
    </div>

    <div class="card-body border-bottom py-3">
        @error('status')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror

        <form method="GET" class="row g-2">
            <div class="col-md-6">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                       placeholder="Cari nama atau email...">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">Semua status</option>
                    @foreach (\App\Enums\RegistrationStatus::cases() as $status)
                        <option value="{{ $status->value }}" @selected(request('status') === $status->value)>
                            {{ $status->label() }}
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
                    <th>Nama</th><th>Email</th><th>Telepon</th>
                    <th>Tanggal Daftar</th><th>Status</th><th>Ubah Status</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($registrations as $registration)
                <tr>
                    <td>{{ $registration->name }}</td>
                    <td>{{ $registration->email }}</td>
                    <td>{{ $registration->phone }}</td>
                    <td>{{ $registration->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <span class="badge {{ $registration->status->color() }}">
                            {{ $registration->status->label() }}
                        </span>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.registrations.update', $registration) }}"
                              class="d-flex gap-2">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="form-select form-select-sm">
                                @foreach (\App\Enums\RegistrationStatus::cases() as $status)
                                    <option value="{{ $status->value }}"
                                        @selected($registration->status === $status)>
                                        {{ $status->label() }}
                                    </option>
                                @endforeach
                            </select>
                            <button class="btn btn-sm btn-primary">Simpan</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted">Belum ada pendaftar.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer">{{ $registrations->links() }}</div>
</div>
@endsection