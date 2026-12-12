@extends('layouts.admin')

@section('title', 'Profil Perusahaan')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Profil Perusahaan</h3>
        <p class="text-secondary mb-0">
            Kelola informasi perusahaan SAGATA GADGET.
        </p>
    </div>

    <a href="{{ route('admin.company-profiles.create') }}"
       class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Profil
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="content-card">

    <h5 class="fw-bold mb-4">Daftar Profil Perusahaan</h5>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Logo</th>
                    <th>Nama Perusahaan</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($profiles as $profile)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            @if($profile->logo)
                                <img src="{{ asset('storage/'.$profile->logo) }}"
                                     width="55" height="55"
                                     style="object-fit:contain">
                            @else
                                <i class="bi bi-building fs-3 text-secondary"></i>
                            @endif
                        </td>

                        <td class="fw-semibold">
                            {{ $profile->company_name }}
                        </td>

                        <td>{{ $profile->email ?? '-' }}</td>
                        <td>{{ $profile->phone ?? '-' }}</td>

                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.company-profiles.edit', $profile->id) }}"
                                   class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('admin.company-profiles.destroy', $profile->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus profil ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-secondary">
                            <i class="bi bi-building fs-1 d-block mb-2"></i>
                            Belum ada data profil perusahaan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
