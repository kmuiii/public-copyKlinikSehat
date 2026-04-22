@extends('layouts.app')
@section('title', 'Isi Rekam Medis')
@section('content')

<div class="page-header">
    <h1><i class="bi bi-file-medical me-2"></i>Isi Rekam Medis</h1>
    <p>{{ $appointment->patient->user->name }} – {{ $appointment->appointment_date->format('d F Y') }}</p>
</div>

<div class="card" style="max-width:600px">
    <div class="card-header">Form Rekam Medis</div>
    <div class="card-body">
        <div class="alert alert-light border mb-3 small">
            <strong>Keluhan:</strong> {{ $appointment->complaint ?? 'Tidak ada keluhan tercatat' }}
        </div>
        <form method="POST" action="{{ route('doctor.medical-records.store', $appointment) }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Diagnosa *</label>
                <textarea name="diagnosis" class="form-control @error('diagnosis') is-invalid @enderror" rows="3" required>{{ old('diagnosis') }}</textarea>
                @error('diagnosis')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Resep Obat</label>
                <textarea name="prescription" class="form-control @error('prescription') is-invalid @enderror" rows="3">{{ old('prescription') }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Catatan Tambahan</label>
                <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-brand">Simpan & Selesaikan</button>
                <a href="{{ route('doctor.appointments.show', $appointment) }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection