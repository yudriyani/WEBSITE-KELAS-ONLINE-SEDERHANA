@extends('layouts.landing')
@section('title', 'Beranda')

@section('content')

{{-- Hero --}}
<section class="py-5 text-white" style="background: linear-gradient(135deg, #0d6efd, #6610f2);">
    <div class="container py-4 text-center">
        <h1 class="display-5 fw-bold">Belajar Teknologi Lebih Mudah</h1>
        <p class="lead mb-4">Pilih kelas online yang sesuai dengan kebutuhanmu dan mulai belajar hari ini.</p>
        <a href="#kelas" class="btn btn-light btn-lg">Lihat Kelas</a>
    </div>
</section>

{{-- Daftar kelas --}}
<section id="kelas" class="container pt-5">
    <h2 class="mb-4">Daftar Kelas</h2>

    <form method="GET" action="{{ route('home') }}#kelas" class="row g-2 mb-4">
        <div class="col-md-6">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                   placeholder="Cari kelas atau instruktur...">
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
        <div class="col-md-2 d-grid">
            <button class="btn btn-primary">Cari</button>
        </div>
    </form>

    <div class="row g-4">
        @forelse ($courses as $course)
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm">
                    @if ($course->image)
                        <img src="{{ asset('storage/' . $course->image) }}" class="card-img-top"
                             alt="{{ $course->title }}" style="height: 180px; object-fit: cover;">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center text-muted"
                             style="height: 180px;">Tanpa gambar</div>
                    @endif

                    <div class="card-body d-flex flex-column">
                        <span class="badge text-bg-secondary align-self-start mb-2">{{ $course->category->name }}</span>
                        <h5 class="card-title">{{ $course->title }}</h5>
                        <p class="text-muted small mb-2">Instruktur: {{ $course->instructor }}</p>
                        <p class="card-text">{{ \Illuminate\Support\Str::limit($course->description, 90) }}</p>

                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <strong class="{{ $course->isFree() ? 'text-success' : '' }}">
                                {{ $course->isFree() ? 'Gratis' : 'Rp ' . number_format($course->price, 0, ',', '.') }}
                            </strong>
                            <a href="{{ route('courses.show', $course) }}" class="btn btn-outline-primary btn-sm">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info mb-0">Tidak ada kelas yang ditemukan.</div>
            </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $courses->links() }}
    </div>
</section>

@endsection