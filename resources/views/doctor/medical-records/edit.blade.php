@extends('layouts.app')
@section('title', 'Edit Rekam Medis')
@section('content')

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="bi bi-file-medical me-2"></i>Edit Rekam Medis</h1>
        <p>{{ $record->appointment->patient->user->name }} — {{ $record->appointment->appointment_date->format('d F Y') }}</p>
    </div>
    <a href="{{ route('doctor.appointments.show', $record->appointment) }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="card" style="max-width:600px">
    <div class="card-header">Form Edit Rekam Medis</div>
    <div class="card-body">
        <form method="POST" action="{{ route('doctor.medical-records.update', $record) }}">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">Diagnosa *</label>
                <textarea name="diagnosis" class="form-control @error('diagnosis') is-invalid @enderror"
                          rows="3" required>{{ old('diagnosis', $record->diagnosis) }}</textarea>
                @error('diagnosis')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Resep Obat</label>
                <textarea name="prescription" class="form-control @error('prescription') is-invalid @enderror"
                          rows="3">{{ old('prescription', $record->prescription) }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Catatan Tambahan</label>
                <textarea name="notes" class="form-control" rows="2">{{ old('notes', $record->notes) }}</textarea>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-brand">Simpan Perubahan</button>
                <a href="{{ route('doctor.appointments.show', $record->appointment) }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection