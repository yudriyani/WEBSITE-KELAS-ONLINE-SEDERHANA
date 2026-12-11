@extends('layouts.landing')
@section('title', $course->title)

@section('content')
<div class="container py-4">

    <nav class="crumbs" aria-label="breadcrumb">
        <a href="{{ route('home') }}">Beranda</a>
        <span class="sep">/</span>
        <a href="{{ route('home') }}#kelas">Kelas</a>
        <span class="sep">/</span>
        <span class="current">{{ $course->title }}</span>
    </nav>

    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="detail-cover mb-4">
                @if ($course->image)
                    <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->title }}">
                @else
                    <div class="thumb-fallback" style="background: linear-gradient(135deg,#6366f1,#8b5cf6)">
                        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($course->title, 0, 1)) }}
                    </div>
                @endif
            </div>

            <span class="chip active mb-3">{{ $course->category->name }}</span>
            <h1 class="fw-bold h2">{{ $course->title }}</h1>

            <div class="d-flex align-items-center gap-2 my-3">
                <span class="avatar">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($course->instructor, 0, 1)) }}</span>
                <span class="text-muted">Instruktur: <strong class="text-body">{{ $course->instructor }}</strong></span>
            </div>

            <a href="#daftar" class="btn btn-primary d-lg-none w-100 mb-4">Daftar Kelas Ini</a>

            <h2 class="h5 fw-bold mt-4">Tentang Kelas</h2>
            <p class="text-muted" style="line-height: 1.8;">{!! nl2br(e($course->description)) !!}</p>
        </div>

        <div class="col-lg-5">
            <div class="sticky-card p-4" id="daftar">
                <p class="text-muted small mb-1">Harga</p>
                <p class="display-6 fw-bold mb-3 {{ $course->isFree() ? 'text-success' : '' }}">
                    {{ $course->isFree() ? 'Gratis' : 'Rp ' . number_format($course->price, 0, ',', '.') }}
                </p>

                <hr>

                <h2 class="h5 fw-bold mb-3">Daftar Kelas Ini</h2>

                <form method="POST" action="{{ route('courses.register', $course) }}" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-medium">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                               class="form-control @error('name') is-invalid @enderror" placeholder="Nama kamu">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror" placeholder="nama@gmail.com">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium">Nomor Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone') }}"
                               class="form-control @error('phone') is-invalid @enderror" placeholder="081234567890">
                        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <button class="btn btn-primary btn-lg w-100">Daftar Sekarang</button>
                </form>
            </div>
        </div>
    </div>

    @if ($related->isNotEmpty())
        <hr class="my-5">
        <h2 class="h4 fw-bold mb-3">Kelas lain di kategori {{ $course->category->name }}</h2>
        <div class="row g-4">
            @foreach ($related as $item)
                <div class="col-12 col-md-6 col-lg-4">
                    <a href="{{ route('courses.show', $item) }}" class="course-card d-block text-decoration-none text-reset h-100 p-3">
                        <h3 class="h6 fw-bold mb-1">{{ $item->title }}</h3>
                        <p class="small text-muted mb-2">{{ $item->instructor }}</p>
                        <span class="price {{ $item->isFree() ? 'free' : '' }}">
                            {{ $item->isFree() ? 'Gratis' : 'Rp ' . number_format($item->price, 0, ',', '.') }}
                        </span>
                    </a>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

@push('scripts')
    @if ($errors->any() || session('success'))
        <script>
            document.getElementById('daftar')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
        </script>
    @endif
@endpush