<div>
   @extends('layouts.admin')
@section('title', 'Ubah Kategori')

@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">Ubah Kategori</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.categories.update', $category) }}">
            @csrf
            @method('PUT')
            @include('admin.categories._form')
        </form>
    </div>
</div>
@endsection
