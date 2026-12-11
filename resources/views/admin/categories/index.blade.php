@extends('layouts.admin')
@section('title', 'Kategori')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h2 class="mb-0">Kategori</h2>
        <div class="text-muted">Kelompokkan kelas agar mudah dicari pengunjung.</div>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
        <i class="ti ti-plus me-1"></i>Tambah Kategori
    </a>
</div>

<div class="card">
    <div class="card-body border-bottom py-3">
        <form method="GET" class="d-flex gap-2">
            <div class="input-icon flex-fill">
                <span class="input-icon-addon"><i class="ti ti-search"></i></span>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari kategori...">
            </div>
            <button class="btn btn-primary">Cari</button>
            @if (request('q'))
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary" title="Reset">
                    <i class="ti ti-x"></i>
                </a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        <table class="table card-table table-vcenter table-hover">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Jumlah Kelas</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <span class="avatar bg-blue-lt"><i class="ti ti-tag"></i></span>
                            <span class="fw-semibold">{{ $category->name }}</span>
                        </div>
                    </td>
                    <td>
                        <span class="badge {{ $category->courses_count ? 'bg-blue-lt' : 'bg-secondary-lt' }}">
                            {{ $category->courses_count }} kelas
                        </span>
                    </td>
                    <td>
                        <div class="action-group">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="btn-action edit" title="Ubah kategori">
                                <i class="ti ti-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                  onsubmit="return confirm('Hapus kategori &quot;{{ $category->name }}&quot;?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn-action delete" title="Hapus kategori" data-no-lock>
                                    <i class="ti ti-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center text-muted py-5">
                        <i class="ti ti-tags-off fs-1 d-block mb-2"></i>
                        Belum ada kategori yang cocok.
                        <div class="mt-3">
                            <a href="{{ route('admin.categories.create') }}" class="btn btn-sm btn-primary">Tambah Kategori</a>
                        </div>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="text-muted small">
            @if ($categories->total())
                Menampilkan {{ $categories->firstItem() }}&ndash;{{ $categories->lastItem() }} dari {{ $categories->total() }} kategori
            @else
                Tidak ada data
            @endif
        </div>
        {{ $categories->links() }}
    </div>
</div>
@endsection