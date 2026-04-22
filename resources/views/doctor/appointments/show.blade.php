@extends('layouts.app')
@section('title', 'Detail Appointment')
@section('content')

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="bi bi-clipboard2-pulse me-2"></i>Detail Appointment</h1>
        <p>{{ $appointment->queue_number }} – {{ $appointment->appointment_date->format('d F Y') }}</p>
    </div>
    <a href="{{ route('doctor.appointments.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="row g-3">
    <div class="col-md-5">
        <div class="card h-100">
            <div class="card-header">Info Pasien</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-5 text-muted">Nama</dt>
                    <dd class="col-7 fw-semibold">{{ $appointment->patient->user->name }}</dd>
                    <dt class="col-5 text-muted">Kode Pasien</dt>
                    <dd class="col-7">{{ $appointment->patient->patient_code }}</dd>
                    <dt class="col-5 text-muted">Tgl Lahir</dt>
                    <dd class="col-7">{{ $appointment->patient->birth_date?->format('d/m/Y') ?? '-' }}</dd>
                    <dt class="col-5 text-muted">Jenis Kelamin</dt>
                    <dd class="col-7">{{ $appointment->patient->gender_label ?? '-' }}</dd>
                    <dt class="col-5 text-muted">Telepon</dt>
                    <dd class="col-7">{{ $appointment->patient->phone ?? '-' }}</dd>
                    <dt class="col-5 text-muted">Keluhan</dt>
                    <dd class="col-7">{{ $appointment->complaint ?? '-' }}</dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        {{-- Update status --}}
        <div class="card mb-3">
            <div class="card-header">Update Status</div>
            <div class="card-body">
                <form method="POST" action="{{ route('doctor.appointments.updateStatus', $appointment) }}" class="d-flex gap-2">
                    @csrf @method('PATCH')
                    <select name="status" class="form-select">
                        @foreach(\App\Models\Appointment::STATUSES as $key => $info)
                            <option value="{{ $key }}" @selected($appointment->status === $key)>{{ $info['label'] }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-brand">Update</button>
                </form>
            </div>
        </div>

        {{-- Rekam Medis --}}
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-file-medical me-2"></i>Rekam Medis</span>
                @if(!$appointment->medicalRecord)
                    <a href="{{ route('doctor.medical-records.create', $appointment) }}" class="btn btn-sm btn-brand">
                        <i class="bi bi-plus me-1"></i>Isi Rekam Medis
                    </a>
                @else
                    <a href="{{ route('doctor.medical-records.edit', $appointment->medicalRecord) }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </a>
                @endif
            </div>
            <div class="card-body">
                @if($appointment->medicalRecord)
                    <dl class="row mb-0">
                        <dt class="col-4 text-muted">Diagnosa</dt>
                        <dd class="col-8">{{ $appointment->medicalRecord->diagnosis }}</dd>
                        <dt class="col-4 text-muted">Resep</dt>
                        <dd class="col-8">{{ $appointment->medicalRecord->prescription ?? '-' }}</dd>
                        <dt class="col-4 text-muted">Catatan</dt>
                        <dd class="col-8">{{ $appointment->medicalRecord->notes ?? '-' }}</dd>
                    </dl>
                @else
                    <p class="text-muted mb-0">Rekam medis belum diisi.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection