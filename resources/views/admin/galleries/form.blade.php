<div class="mb-3">
    <label class="form-label fw-semibold">Judul Foto</label>

    <input type="text"
           name="title"
           class="form-control @error('title') is-invalid @enderror"
           value="{{ old('title', $gallery->title ?? '') }}"
           placeholder="Contoh: Koleksi Smartphone Terbaru"
           required>

    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Deskripsi</label>

    <textarea name="description"
              rows="4"
              class="form-control @error('description') is-invalid @enderror"
              placeholder="Masukkan deskripsi foto...">{{ old('description', $gallery->description ?? '') }}</textarea>

    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Upload Foto</label>

    <input type="file"
           name="image"
           class="form-control @error('image') is-invalid @enderror"
           accept="image/*"
           {{ isset($gallery) ? '' : 'required' }}>

    @error('image')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    @if(isset($gallery) && $gallery->image)
        <div class="mt-3">
            <p class="text-muted small">Foto saat ini:</p>
            <img src="{{ asset('storage/' . $gallery->image) }}"
                 width="180"
                 style="border-radius: 10px; object-fit: cover;">
        </div>
    @endif
</div>
