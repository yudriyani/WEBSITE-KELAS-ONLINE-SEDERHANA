@extends('layouts.admin')
@section('title', 'Tambah Kelas')

@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">Tambah Kelas</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.courses.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.courses._form')
        </form>
    </div>
</div>
@endsection