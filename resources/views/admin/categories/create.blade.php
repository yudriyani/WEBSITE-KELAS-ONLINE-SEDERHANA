<div>
   @extends('layouts.admin')
@section('title', 'Tambah Kategori')
@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">Tambah Kategori</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.categories.store') }}">
            @csrf
            @include('admin.categories._form')
        </form>
    </div>
</div>
@endsection
</div>
