@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Laporan Produk</h3>
        <p class="text-muted">
            Lihat ringkasan data produk SAGATA GADGET dan unduh laporan PDF.
        </p>
    </div>

    <div class="row g-4 mb-4">

        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <p class="text-muted mb-2">Total Produk</p>
                    <h2 class="fw-bold">{{ $totalProduk }}</h2>
                    <small class="text-muted">Jumlah produk terdaftar</small>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <p class="text-muted mb-2">Total Stok</p>
                    <h2 class="fw-bold">{{ $totalStok }}</h2>
                    <small class="text-muted">Jumlah seluruh stok produk</small>
                </div>
            </div>
        </div>

    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Data Produk</h5>

                <a href="{{ route('admin.reports.download') }}"
                   class="btn btn-danger">
                    <i class="bi bi-file-earmark-pdf"></i>
                    Download PDF
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($products as $product)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->category }}</td>
                                <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td>{{ $product->stock }}</td>
                                <td>{{ $product->status }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada data produk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>
@endsection
