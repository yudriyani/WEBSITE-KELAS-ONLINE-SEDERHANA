@extends('layouts.admin')
@section('title', 'Tambah Kelas')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h2 class="mb-0">Tambah Kelas</h2>
        <div class="text-muted">Isi data kelas, lalu simpan.</div>
    </div>
    <a href="{{ route('admin.courses.index') }}" class="btn btn-outline-secondary">
        <i class="ti ti-arrow-left me-1"></i>Kembali
    </a>
</div>

<form method="POST" action="{{ route('admin.courses.store') }}" enctype="multipart/form-data" novalidate>
    @csrf
    @include('admin.courses._form')
</form>
@endsection