@extends('layouts.landing')
@section('title', 'Halaman tidak ditemukan')

@section('content')
<div class="container text-center py-5">
    <p class="display-1 fw-bold text-primary mb-0">404</p>
    <h1 class="h4 mb-2">Halaman tidak ditemukan</h1>
    <p class="text-muted mb-4">Kelas atau halaman yang kamu cari tidak tersedia atau sudah dipindahkan.</p>
    <a href="{{ route('home') }}#kelas" class="btn btn-primary">Lihat Semua Kelas</a>
</div>
@endsection