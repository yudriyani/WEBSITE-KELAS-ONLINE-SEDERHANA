@extends('layouts.landing')
@section('title', $course->title)

@section('content')
<div class="container py-5">
    <a href="{{ route('home') }}#kelas" class="btn btn-link px-0 mb-3">&larr; Kembali ke daftar kelas</a>

    <x-alert />

    <div class="row g-4">
        <div class="col-lg-7">
            @if ($course->image)
                <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->title }}"
                     class="img-fluid rounded mb-4 w-100" style="max-height: 380px; object-fit: cover;">
            @endif

            <span class="badge text-bg-secondary mb-2">{{ $course->category->name }}</span>
            <h1 class="h2">{{ $course->title }}</h1>
            <p class="text-muted">Instruktur: {{ $course->instructor }}</p>

            <h5 class="mt-4">Deskripsi</h5>
            <p>{!! nl2br(e($course->description)) !!}</p>
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Harga</h5>
                    <p class="display-6 mb-4 {{ $course->isFree() ? 'text-success' : '' }}">
                        {{ $course->isFree() ? 'Gratis' : 'Rp ' . number_format($course->price, 0, ',', '.') }}
                    </p>

                    <h5 class="card-title" id="daftar">Daftar Kelas Ini</h5>

                    <form method="POST" action="{{ route('courses.register', $course) }}" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                class="form-control @error('name') is-invalid @enderror">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                class="form-control @error('email') is-invalid @enderror">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor Telepon</label>
                            <input type="text" name="phone" value="{{ old('phone') }}"
                                class="form-control @error('phone') is-invalid @enderror"
                                placeholder="081234567890">
                            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <button class="btn btn-primary w-100">Daftar Sekarang</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection