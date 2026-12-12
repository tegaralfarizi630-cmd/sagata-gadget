<div class="mb-3">
    <label class="form-label fw-semibold">Judul Artikel</label>
    <input type="text"
           name="title"
           class="form-control @error('title') is-invalid @enderror"
           value="{{ old('title', $article->title ?? '') }}"
           placeholder="Masukkan judul artikel"
           required>

    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Isi Artikel</label>
    <textarea name="content"
              rows="8"
              class="form-control @error('content') is-invalid @enderror"
              placeholder="Tuliskan isi artikel..."
              required>{{ old('content', $article->content ?? '') }}</textarea>

    @error('content')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Gambar Artikel</label>
    <input type="file"
           name="image"
           class="form-control @error('image') is-invalid @enderror"
           accept="image/*">

    @error('image')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    @if(isset($article) && $article->image)
        <div class="mt-2">
            <img src="{{ asset('storage/' . $article->image) }}"
                 width="150"
                 style="border-radius: 8px;">
        </div>
    @endif
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Status Artikel</label>
    <select name="status" class="form-select" required>
        <option value="draft"
            {{ old('status', $article->status ?? 'draft') == 'draft' ? 'selected' : '' }}>
            Draft
        </option>

        <option value="published"
            {{ old('status', $article->status ?? '') == 'published' ? 'selected' : '' }}>
            Published
        </option>
    </select>
</div>
