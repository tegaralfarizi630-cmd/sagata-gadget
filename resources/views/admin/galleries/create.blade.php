@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Tambah Foto Galeri</h3>
        <p class="text-muted">Tambahkan dokumentasi atau foto SAGATA GADGET.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.galleries.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                @include('admin.galleries.form')

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        Simpan Foto
                    </button>

                    <a href="{{ route('admin.galleries.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
