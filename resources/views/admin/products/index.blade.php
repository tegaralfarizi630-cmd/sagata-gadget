@extends('layouts.admin')

@section('title', 'Produk Gadget')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Produk Gadget</h3>
        <p class="text-secondary mb-0">
            Kelola seluruh produk SAGATA GADGET.
        </p>
    </div>

    <a href="{{ route('admin.products.create') }}"
       class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Produk
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="row g-4">

    @forelse($products as $product)

        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100"
                 style="border-radius:16px; overflow:hidden;">

                @if($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}"
                         class="card-img-top"
                         style="height:210px; object-fit:contain; padding:15px;">
                @else
                    <div class="d-flex align-items-center justify-content-center bg-light"
                         style="height:210px;">
                        <i class="bi bi-phone fs-1 text-secondary"></i>
                    </div>
                @endif

                <div class="card-body">

                    <div class="d-flex justify-content-between mb-2">
                        <span class="badge bg-light text-dark">
                            {{ $product->category }}
                        </span>

                        <span class="badge {{ $product->status == 'Tersedia' ? 'bg-success' : 'bg-danger' }}">
                            {{ $product->status }}
                        </span>
                    </div>

                    <h5 class="fw-bold">
                        {{ $product->name }}
                    </h5>

                    <p class="text-secondary small">
                        {{ Str::limit($product->description, 85) }}
                    </p>

                    <h5 class="fw-bold text-primary">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </h5>

                    <p class="small text-secondary">
                        Stok: {{ $product->stock }}
                    </p>

                    <div class="d-flex gap-2 mt-3">

                        <a href="{{ route('admin.products.edit', $product->id) }}"
                           class="btn btn-warning btn-sm flex-fill">
                            <i class="bi bi-pencil"></i> Edit
                        </a>

                        <form action="{{ route('admin.products.destroy', $product->id) }}"
                              method="POST"
                              class="flex-fill"
                              onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm w-100">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </form>

                    </div>

                </div>
            </div>
        </div>

    @empty

        <div class="col-12">
            <div class="bg-white text-center p-5 rounded-4 shadow-sm">
                <i class="bi bi-box-seam fs-1 text-secondary"></i>
                <h5 class="fw-bold mt-3">Belum Ada Produk</h5>
                <p class="text-secondary">
                    Silakan tambahkan produk pertama SAGATA GADGET.
                </p>
            </div>
        </div>

    @endforelse

</div>

@endsection
