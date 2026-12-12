@extends('layouts.admin')

@section('title', 'Edit Profil')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold">Edit Profil Perusahaan</h3>
    <p class="text-secondary">Perbarui informasi SAGATA GADGET.</p>
</div>

<div class="content-card">

    <form action="{{ route('admin.company-profiles.update', $companyProfile->id) }}"
          method="POST" enctype="multipart/form-data">

        @csrf
        @method('PUT')

        @include('admin.company-profiles.form')

        <div class="d-flex gap-2 mt-4">
            <button class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan Perubahan
            </button>

            <a href="{{ route('admin.company-profiles.index') }}"
               class="btn btn-light border">
                Batal
            </a>
        </div>

    </form>

</div>

@endsection
