@php $course = $course ?? null; @endphp

<div class="row">
    <div class="col-md-8 mb-3">
        <label class="form-label">Judul</label>
        <input type="text" name="title" value="{{ old('title', $course?->title) }}"
               class="form-control @error('title') is-invalid @enderror">
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Kategori</label>
        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
            <option value="">-- Pilih kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(old('category_id', $course?->category_id) == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="description" rows="4"
              class="form-control @error('description') is-invalid @enderror">{{ old('description', $course?->description) }}</textarea>
    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Instruktur</label>
        <input type="text" name="instructor" value="{{ old('instructor', $course?->instructor) }}"
               class="form-control @error('instructor') is-invalid @enderror">
        @error('instructor') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Harga (Rp)</label>
        <input type="number" name="price" min="0" value="{{ old('price', $course?->price ?? 0) }}"
               class="form-control @error('price') is-invalid @enderror">
        <small class="form-hint">Isi 0 jika kelas gratis.</small>
        @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select @error('status') is-invalid @enderror">
            @foreach (\App\Enums\CourseStatus::cases() as $status)
                <option value="{{ $status->value }}"
                    @selected(old('status', $course?->status?->value ?? 'draft') === $status->value)>
                    {{ $status->label() }}
                </option>
            @endforeach
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Gambar (JPG, PNG, WEBP, maks. 2 MB)</label>
    @if ($course?->image)
        <div class="mb-2">
            <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->title }}"
                 class="rounded" style="max-height: 120px;">
        </div>
    @endif
    <input type="file" name="image" accept="image/*"
           class="form-control @error('image') is-invalid @enderror">
    @if ($course?->image)
        <small class="form-hint">Kosongkan jika tidak ingin mengganti gambar.</small>
    @endif
    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<a href="{{ route('admin.courses.index') }}" class="btn btn-outline-secondary">Batal</a>
<button class="btn btn-primary">Simpan</button>