@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold">Edit Produk</h3>
    <p class="text-secondary">Perbarui informasi produk gadget.</p>
</div>

<div class="card border-0 shadow-sm rounded-4 p-4">

    <form action="{{ route('admin.products.update', $product->id) }}"
          method="POST" enctype="multipart/form-data">

        @csrf
        @method('PUT')

        @include('admin.products.form')

        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan Perubahan
            </button>

            <a href="{{ route('admin.products.index') }}"
               class="btn btn-light border">
                Batal
            </a>
        </div>

    </form>

</div>

@endsection
