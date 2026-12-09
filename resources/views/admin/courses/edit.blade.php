@extends('layouts.admin')
@section('title', 'Ubah Kelas')

@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">Ubah Kelas</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.courses.update', $course) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.courses._form')
        </form>
    </div>
</div>
@endsection