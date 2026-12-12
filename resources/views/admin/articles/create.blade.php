@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h3 class="fw-bold">Tambah Artikel</h3>
        <p class="text-muted">Tambahkan artikel atau berita baru SAGATA GADGET.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.articles.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                @include('admin.articles.form')

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        Simpan Artikel
                    </button>

                    <a href="{{ route('admin.articles.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
