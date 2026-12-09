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

                    {{-- Form pendaftaran ditambahkan di langkah berikutnya --}}
                    <div class="alert alert-secondary mb-0">Form pendaftaran segera tersedia.</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection