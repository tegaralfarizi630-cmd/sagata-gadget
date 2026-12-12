@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Galeri</h3>
            <p class="text-muted mb-0">
                Kelola foto dan dokumentasi SAGATA GADGET.
            </p>
        </div>

        <a href="{{ route('admin.galleries.create') }}"
           class="btn btn-primary">
            + Tambah Foto
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row g-4">

        @forelse($galleries as $gallery)

            <div class="col-md-6 col-lg-4 col-xl-3">

                <div class="card border-0 shadow-sm h-100">

                    <img src="{{ asset('storage/' . $gallery->image) }}"
                         class="card-img-top"
                         style="height: 200px; object-fit: cover;"
                         alt="{{ $gallery->title }}">

                    <div class="card-body">

                        <h5 class="fw-bold">
                            {{ $gallery->title }}
                        </h5>

                        <p class="text-muted small">
                            {{ Str::limit($gallery->description, 90) }}
                        </p>

                        <div class="d-flex gap-2 mt-3">

                            <a href="{{ route('admin.galleries.edit', $gallery->id) }}"
                               class="btn btn-warning btn-sm flex-fill">
                                Edit
                            </a>

                            <form action="{{ route('admin.galleries.destroy', $gallery->id) }}"
                                  method="POST"
                                  class="flex-fill"
                                  onsubmit="return confirm('Yakin ingin menghapus foto ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger btn-sm w-100">
                                    Hapus
                                </button>

                            </form>

                        </div>

                    </div>
                </div>

            </div>

        @empty

            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <h5 class="text-muted">Belum Ada Foto Galeri</h5>
                        <p class="text-muted mb-0">
                            Silakan tambahkan foto pertama SAGATA GADGET.
                        </p>
                    </div>
                </div>
            </div>

        @endforelse

    </div>
</div>
@endsection
