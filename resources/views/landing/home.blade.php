@extends('layouts.landing')
@section('title', 'Beranda')

@php
    $gradients = [
        'linear-gradient(135deg,#6366f1,#8b5cf6)',
        'linear-gradient(135deg,#0ea5e9,#6366f1)',
        'linear-gradient(135deg,#14b8a6,#0ea5e9)',
        'linear-gradient(135deg,#f97316,#ec4899)',
    ];
@endphp

@section('content')

<section class="hero">
    <div class="container text-center">
        <span class="hero-pill mb-3">Kelas online untuk semua level</span>
        <h1 class="display-5 mb-3">Belajar Teknologi Lebih Mudah,<br class="d-none d-md-block"> Mulai dari Hari Ini</h1>
        <p class="lead mb-4 mx-auto" style="max-width: 640px; opacity: .9;">
            Pilih kelas yang sesuai kebutuhanmu, belajar bersama instruktur berpengalaman, dan daftar hanya dalam hitungan menit.
        </p>

        <form method="GET" action="{{ route('home') }}#kelas" class="hero-search d-flex gap-2 mx-auto" style="max-width: 620px;">
            @if (request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-lg"
                   placeholder="Cari kelas atau instruktur...">
            <button class="btn btn-primary px-4">Cari</button>
        </form>

        <div class="d-flex justify-content-center gap-5 mt-5">
            <div class="hero-stat"><strong>{{ $totalCourses }}</strong><span>Kelas tersedia</span></div>
            <div class="hero-stat"><strong>{{ $totalCategories }}</strong><span>Kategori</span></div>
        </div>
    </div>
</section>

<section id="kelas" class="container pt-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2 mb-3">
        <div>
            <h2 class="fw-bold mb-1">Daftar Kelas</h2>
            <p class="text-muted mb-0">
                Menampilkan {{ $courses->total() }} kelas
                @if (request('q')) untuk &ldquo;{{ request('q') }}&rdquo; @endif
            </p>
        </div>
        @if (request('q') || request('category'))
            <a href="{{ route('home') }}#kelas" class="btn btn-outline-primary btn-sm">Reset pencarian</a>
        @endif
    </div>

    <div class="chip-scroll mb-4">
        <a href="{{ route('home', array_filter(['q' => request('q')])) }}#kelas"
           class="chip {{ request('category') ? '' : 'active' }}">Semua</a>
        @foreach ($categories as $category)
            <a href="{{ route('home', array_filter(['q' => request('q'), 'category' => $category->id])) }}#kelas"
               class="chip {{ request('category') == $category->id ? 'active' : '' }}">{{ $category->name }}</a>
        @endforeach
    </div>

    <div class="row g-4">
        @forelse ($courses as $course)
            <div class="col-12 col-md-6 col-lg-4">
                <article class="course-card h-100">
                    <a href="{{ route('courses.show', $course) }}" class="text-decoration-none text-reset d-flex flex-column h-100">
                        <div class="thumb">
                            @if ($course->image)
                                <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->title }}">
                            @else
                                <div class="thumb-fallback" style="background: {{ $gradients[$course->category_id % 4] }}">
                                    {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($course->title, 0, 1)) }}
                                </div>
                            @endif
                            <span class="badge-cat">{{ $course->category->name }}</span>
                        </div>

                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <h3 class="h6 fw-bold mb-2">{{ $course->title }}</h3>
                            <p class="text-muted small clamp-3 flex-grow-1">{{ $course->description }}</p>

                            <div class="d-flex align-items-center gap-2 mb-3">
                                <span class="avatar">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($course->instructor, 0, 1)) }}</span>
                                <span class="small text-muted">{{ $course->instructor }}</span>
                            </div>

                            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                <span class="price {{ $course->isFree() ? 'free' : '' }}">
                                    {{ $course->isFree() ? 'Gratis' : 'Rp ' . number_format($course->price, 0, ',', '.') }}
                                </span>
                                <span class="btn btn-primary btn-sm px-3">Lihat Detail</span>
                            </div>
                        </div>
                    </a>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5 bg-white border rounded-4">
                    <p class="h5 mb-2">Kelas tidak ditemukan</p>
                    <p class="text-muted mb-3">Coba kata kunci lain atau pilih kategori yang berbeda.</p>
                    <a href="{{ route('home') }}#kelas" class="btn btn-primary">Lihat semua kelas</a>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-5 d-flex justify-content-center">
        {{ $courses->links() }}
    </div>
</section>

@endsection