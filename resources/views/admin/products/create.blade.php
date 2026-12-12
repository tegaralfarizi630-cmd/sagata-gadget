@extends('layouts.admin')

@section('title', 'Tambah Produk')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold">Tambah Produk</h3>
    <p class="text-secondary">Masukkan informasi produk gadget.</p>
</div>

<div class="card border-0 shadow-sm rounded-4 p-4">

    <form action="{{ route('admin.products.store') }}"
          method="POST" enctype="multipart/form-data">

        @csrf

        @include('admin.products.form')

        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan Produk
            </button>

            <a href="{{ route('admin.products.index') }}"
               class="btn btn-light border">
                Batal
            </a>
        </div>

    </form>

</div>

@endsection
