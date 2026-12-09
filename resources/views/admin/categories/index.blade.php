<div>
    @extends('layouts.admin')
@section('title', 'Kategori')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Kategori</h3>
        <div class="card-actions">
            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">Tambah Kategori</a>
        </div>
    </div>

    <div class="card-body border-bottom py-3">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari kategori...">
            <button class="btn btn-outline-primary">Cari</button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table card-table table-vcenter">
            <thead>
                <tr><th>Nama</th><th>Jumlah Kelas</th><th class="w-1">Aksi</th></tr>
            </thead>
            <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->courses_count }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-secondary">Ubah</a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                              class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-center text-muted">Belum ada kategori.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer">{{ $categories->links() }}</div>
</div>
@endsection
</div>
