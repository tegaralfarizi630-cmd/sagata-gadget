@extends('layouts.admin')

@section('title', 'Tambah Profil')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold">Tambah Profil Perusahaan</h3>
    <p class="text-secondary">Masukkan informasi SAGATA GADGET.</p>
</div>

<div class="content-card">

    <form action="{{ route('admin.company-profiles.store') }}"
          method="POST" enctype="multipart/form-data">

        @csrf

        @include('admin.company-profiles.form')

        <div class="d-flex gap-2 mt-4">
            <button class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan Profil
            </button>

            <a href="{{ route('admin.company-profiles.index') }}"
               class="btn btn-light border">
                Batal
            </a>
        </div>

    </form>

</div>

@endsection
