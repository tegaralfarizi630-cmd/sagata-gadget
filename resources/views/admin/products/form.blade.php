<div class="row g-3">

    <div class="col-md-6">
        <label class="form-label fw-semibold">Nama Produk *</label>
        <input type="text" name="name"
               class="form-control"
               value="{{ old('name', $product->name ?? '') }}"
               required>
        @error('name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Kategori *</label>
        <select name="category" class="form-select" required>
            <option value="">Pilih Kategori</option>
            @foreach(['Smartphone', 'Laptop', 'Tablet', 'Aksesoris', 'Smartwatch', 'Audio'] as $category)
                <option value="{{ $category }}"
                    @selected(old('category', $product->category ?? '') == $category)>
                    {{ $category }}
                </option>
            @endforeach
        </select>
        @error('category')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-12">
        <label class="form-label fw-semibold">Deskripsi</label>
        <textarea name="description" class="form-control" rows="4">{{ old('description', $product->description ?? '') }}</textarea>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Harga *</label>
        <input type="number" name="price" min="0"
               class="form-control"
               value="{{ old('price', $product->price ?? '') }}"
               required>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Stok *</label>
        <input type="number" name="stock" min="0"
               class="form-control"
               value="{{ old('stock', $product->stock ?? 0) }}"
               required>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Status *</label>
        <select name="status" class="form-select" required>
            <option value="Tersedia"
                @selected(old('status', $product->status ?? 'Tersedia') == 'Tersedia')>
                Tersedia
            </option>
            <option value="Habis"
                @selected(old('status', $product->status ?? '') == 'Habis')>
                Habis
            </option>
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Foto Produk</label>
        <input type="file" name="image"
               class="form-control" accept="image/*">

        @if(isset($product) && $product->image)
            <img src="{{ asset('storage/'.$product->image) }}"
                 width="100" class="mt-3 rounded">
        @endif

        @error('image')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

</div>
