@extends('layouts.app')
@section('title', 'Edit Dokter')
@section('content')

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="bi bi-pencil-square me-2"></i>Edit Dokter</h1>
        <p>{{ $doctor->user->name }}</p>
    </div>
    <a href="{{ route('admin.doctors.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="card" style="max-width:700px">
    <div class="card-header">Form Edit Dokter</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.doctors.update', $doctor) }}" enctype="multipart/form-data">
            @csrf @method('PUT')

            <h6 class="fw-bold text-muted mb-3">Akun Login</h6>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nama Lengkap *</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $doctor->user->name) }}">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email *</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $doctor->user->email) }}">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Password Baru <span class="text-muted small">(kosongkan jika tidak diubah)</span></label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                           autocomplete="new-password">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <h6 class="fw-bold text-muted mb-3">Profil Dokter</h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Spesialisasi *</label>
                    <select name="specialization_id" class="form-select @error('specialization_id') is-invalid @enderror">
                        <option value="">Pilih spesialisasi</option>
                        @foreach($specializations as $spec)
                            <option value="{{ $spec->id }}"
                                    @selected(old('specialization_id', $doctor->specialization_id) == $spec->id)>
                                {{ $spec->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('specialization_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">No. SIP *</label>
                    <input type="text" name="license_number" class="form-control @error('license_number') is-invalid @enderror"
                           value="{{ old('license_number', $doctor->license_number) }}">
                    @error('license_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tarif Konsultasi (Rp) *</label>
                    <input type="number" name="consultation_fee" class="form-control @error('consultation_fee') is-invalid @enderror"
                           value="{{ old('consultation_fee', $doctor->consultation_fee) }}" min="0">
                    @error('consultation_fee')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Foto Profil</label>
                    @if($doctor->photo)
                    <div class="mb-2 d-flex align-items-center gap-2">
                        <img src="{{ asset('storage/' . $doctor->photo) }}" alt=""
                             class="rounded-circle" style="width:48px;height:48px;object-fit:cover">
                        <span class="text-muted small">Foto saat ini</span>
                    </div>
                    @endif
                    <input type="file" name="photo" class="form-control @error('photo') is-invalid @enderror"
                           accept="image/jpeg,image/png">
                    <div class="form-text">JPG/PNG, max 2MB. Kosongkan jika tidak ingin mengganti.</div>
                    @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Bio</label>
                    <textarea name="bio" class="form-control @error('bio') is-invalid @enderror"
                              rows="3">{{ old('bio', $doctor->bio) }}</textarea>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-brand">Simpan</button>
                <a href="{{ session('doctors_url', route('admin.doctors.index')) }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection