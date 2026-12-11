@php
    $course = $course ?? null;
    $isFree = (int) old('price', $course?->price ?? 0) === 0;
    $currentStatus = old('status', $course?->status?->value ?? 'draft');
    $hasImage = (bool) $course?->image;
@endphp

<style>
    /* Hilangkan ikon silang bawaan saat error, cukup garis merah dan pesan */
    .form-control.is-invalid { background-image: none; padding-right: .75rem; }
    .form-select.is-invalid {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23667085' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e");
        background-repeat: no-repeat; background-position: right .75rem center; background-size: 16px 12px;
    }
    .side-sticky { position: sticky; top: 88px; }
    .section-icon { color: #206bc4; margin-right: 8px; font-size: 1.2rem; }

    /* Area unggah gambar */
    .dropzone-box {
        display: flex; align-items: center; justify-content: center; width: 100%; aspect-ratio: 16 / 10; overflow: hidden;
        border: 2px dashed #cbd5e1; border-radius: 12px; background: #f8fafc; color: #667085; cursor: pointer; transition: .15s;
    }
    .dropzone-box:hover { border-color: #206bc4; background: #f0f7ff; color: #206bc4; }
    .dropzone-box.has-error { border-color: #d92d20; background: #fef3f2; }
    .dropzone-box img { width: 100%; height: 100%; object-fit: cover; }

    /* Kartu pilihan status */
    .status-option .form-selectgroup-label { text-align: left; padding: 12px 14px; }
    .status-option .ti { font-size: 1.4rem; }
</style>

<div class="row g-3">

    {{-- Kolom kiri --}}
    <div class="col-lg-8">

        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title"><i class="ti ti-info-circle section-icon"></i>Informasi Kelas</h3>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label required">Judul</label>
                    <input type="text" name="title" value="{{ old('title', $course?->title) }}"
                           class="form-control @error('title') is-invalid @enderror"
                           placeholder="Contoh: Dasar Laravel untuk Pemula">
                    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label required">Deskripsi</label>
                    <textarea name="description" rows="5"
                              class="form-control @error('description') is-invalid @enderror"
                              placeholder="Jelaskan materi dan manfaat kelas ini">{{ old('description', $course?->description) }}</textarea>
                    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="form-label required">Kategori</label>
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

                    <div class="col-md-6">
                        <label class="form-label required">Instruktur</label>
                        <input type="text" name="instructor" value="{{ old('instructor', $course?->instructor) }}"
                               class="form-control @error('instructor') is-invalid @enderror"
                               placeholder="Nama instruktur">
                        @error('instructor') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="ti ti-cash section-icon"></i>Harga</h3>
            </div>
            <div class="card-body">
                <label class="form-check form-switch mb-3">
                    <input type="checkbox" class="form-check-input" id="freeSwitch" @checked($isFree)>
                    <span class="form-check-label">Kelas ini gratis</span>
                </label>

                <label class="form-label required">Harga</label>
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="number" name="price" id="priceInput" min="0" step="1000"
                           value="{{ old('price', $course?->price ?? 0) }}" @readonly($isFree)
                           class="form-control @error('price') is-invalid @enderror" placeholder="Contoh: 150000">
                    @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-hint">Nyalakan saklar di atas untuk kelas gratis (harga otomatis 0).</div>
            </div>
        </div>
    </div>

    {{-- Kolom kanan --}}
    <div class="col-lg-4">
        <div class="side-sticky">

            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="ti ti-photo section-icon"></i>Gambar</h3>
                </div>
                <div class="card-body">
                    <label for="imageInput" class="dropzone-box @error('image') has-error @enderror">
                        <img id="imagePreview" alt="Pratinjau gambar"
                             src="{{ $hasImage ? asset('storage/' . $course->image) : '' }}"
                             class="{{ $hasImage ? '' : 'd-none' }}">
                        <div id="dropHint" class="text-center px-3 {{ $hasImage ? 'd-none' : '' }}">
                            <i class="ti ti-photo-up d-block mb-1" style="font-size: 2.2rem;"></i>
                            <div class="fw-semibold">Klik untuk memilih gambar</div>
                            <div class="small">JPG, PNG, WEBP &middot; maks. 2 MB</div>
                        </div>
                    </label>

                    <input type="file" name="image" id="imageInput" accept="image/*" class="d-none">

                    <div class="d-flex align-items-center gap-2 mt-3">
                        <label for="imageInput" class="btn btn-sm btn-outline-secondary mb-0">
                            <i class="ti ti-upload me-1"></i>{{ $hasImage ? 'Ganti gambar' : 'Pilih gambar' }}
                        </label>
                        <span id="fileName" class="small text-muted text-truncate"></span>
                    </div>

                    @if ($hasImage)
                        <div class="form-hint mt-2">Kosongkan jika tidak ingin mengganti gambar.</div>
                    @endif
                    @error('image') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="ti ti-world-upload section-icon"></i>Publikasi</h3>
                </div>
                <div class="card-body">
                    <div class="form-selectgroup form-selectgroup-boxes d-flex flex-column gap-2 mb-2">
                        <label class="form-selectgroup-item status-option">
                            <input type="radio" name="status" value="draft" class="form-selectgroup-input"
                                   @checked($currentStatus === 'draft')>
                            <span class="form-selectgroup-label d-flex align-items-center">
                                <i class="ti ti-pencil me-3 text-secondary"></i>
                                <span>
                                    <span class="d-block fw-semibold">Draft</span>
                                    <span class="d-block small text-muted">Disimpan, belum tampil di landing page</span>
                                </span>
                            </span>
                        </label>

                        <label class="form-selectgroup-item status-option">
                            <input type="radio" name="status" value="published" class="form-selectgroup-input"
                                   @checked($currentStatus === 'published')>
                            <span class="form-selectgroup-label d-flex align-items-center">
                                <i class="ti ti-world me-3 text-success"></i>
                                <span>
                                    <span class="d-block fw-semibold">Published</span>
                                    <span class="d-block small text-muted">Langsung tampil di landing page</span>
                                </span>
                            </span>
                        </label>
                    </div>
                    @error('status') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="card-footer d-flex gap-2">
                    <button class="btn btn-primary flex-fill"><i class="ti ti-device-floppy me-1"></i>Simpan</button>
                    <a href="{{ route('admin.courses.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </div>

        </div>
    </div>
</div>

@push('scripts')
<script>
    // Saklar gratis
    const freeSwitch = document.getElementById('freeSwitch');
    const priceInput = document.getElementById('priceInput');
    freeSwitch.addEventListener('change', () => {
        if (freeSwitch.checked) {
            priceInput.value = 0;
            priceInput.readOnly = true;
        } else {
            priceInput.readOnly = false;
            if (priceInput.value === '0') priceInput.value = '';
            priceInput.focus();
        }
    });

    // Pratinjau gambar
    const imageInput = document.getElementById('imageInput');
    const imagePreview = document.getElementById('imagePreview');
    const dropHint = document.getElementById('dropHint');
    const fileName = document.getElementById('fileName');
    imageInput.addEventListener('change', () => {
        const file = imageInput.files[0];
        if (!file) return;
        imagePreview.src = URL.createObjectURL(file);
        imagePreview.classList.remove('d-none');
        dropHint.classList.add('d-none');
        fileName.textContent = file.name;
    });
</script>
@endpush