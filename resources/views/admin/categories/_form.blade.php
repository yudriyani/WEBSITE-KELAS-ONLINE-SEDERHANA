<div>
    <div class="mb-3">
    <label class="form-label">Nama Kategori</label>
    <input type="text" name="name"
           value="{{ old('name', $category->name ?? '') }}"
           class="form-control @error('name') is-invalid @enderror">
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Batal</a>
<button class="btn btn-primary">Simpan</button>
</div>
