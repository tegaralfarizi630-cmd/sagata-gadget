<div class="row g-3">

    <div class="col-md-6">
        <label class="form-label fw-semibold">Nama Perusahaan *</label>
        <input type="text" name="company_name"
               class="form-control"
               value="{{ old('company_name', $companyProfile->company_name ?? '') }}"
               required>
        @error('company_name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Tagline</label>
        <input type="text" name="tagline"
               class="form-control"
               value="{{ old('tagline', $companyProfile->tagline ?? '') }}">
    </div>

    <div class="col-12">
        <label class="form-label fw-semibold">Deskripsi Perusahaan</label>
        <textarea name="description" class="form-control" rows="4">{{ old('description', $companyProfile->description ?? '') }}</textarea>
    </div>

    <div class="col-12">
        <label class="form-label fw-semibold">Alamat</label>
        <textarea name="address" class="form-control" rows="2">{{ old('address', $companyProfile->address ?? '') }}</textarea>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Nomor Telepon</label>
        <input type="text" name="phone"
               class="form-control"
               value="{{ old('phone', $companyProfile->phone ?? '') }}">
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Email</label>
        <input type="email" name="email"
               class="form-control"
               value="{{ old('email', $companyProfile->email ?? '') }}">
        @error('email')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-12">
        <label class="form-label fw-semibold">Logo Perusahaan</label>
        <input type="file" name="logo"
               class="form-control" accept="image/*">

        @if(isset($companyProfile) && $companyProfile->logo)
            <div class="mt-3">
                <img src="{{ asset('storage/'.$companyProfile->logo) }}"
                     width="100" style="object-fit:contain">
                <p class="text-secondary small mt-1">Logo saat ini</p>
            </div>
        @endif

        @error('logo')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

</div>
