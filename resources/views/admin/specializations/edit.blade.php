@extends('layouts.app')
@section('title', 'Edit Spesialisasi')
@section('content')

<div class="page-header">
    <h1><i class="bi bi-pencil-square me-2"></i>Edit Spesialisasi</h1>
</div>

<div class="card" style="max-width:480px">
    <div class="card-header">Form Edit Spesialisasi</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.specializations.update', $specialization) }}">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Spesialisasi <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $specialization->name) }}">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-brand">Simpan</button>
                <a href="{{ session('specializations_url', route('admin.specializations.index')) }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection