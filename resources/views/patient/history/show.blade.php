@extends('layouts.app')
@section('title', 'Detail Riwayat')
@section('content')

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="bi bi-file-medical me-2"></i>Detail Kunjungan</h1>
        <p>{{ $appointment->appointment_date->format('d F Y') }}</p>
    </div>
    <a href="{{ route('patient.history.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="row g-3">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header">Informasi Kunjungan</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-5 text-muted">No. Antrian</dt>
                    <dd class="col-7 fw-bold" style="color:var(--brand-dark)">{{ $appointment->queue_number }}</dd>
                    <dt class="col-5 text-muted">Dokter</dt>
                    <dd class="col-7">{{ $appointment->doctor->user->name }}</dd>
                    <dt class="col-5 text-muted">Spesialisasi</dt>
                    <dd class="col-7">{{ $appointment->doctor->specialization->name }}</dd>
                    <dt class="col-5 text-muted">Tanggal</dt>
                    <dd class="col-7">{{ $appointment->appointment_date->format('d/m/Y') }}</dd>
                    <dt class="col-5 text-muted">Sesi</dt>
                    <dd class="col-7">{{ $appointment->schedule->time_range }}</dd>
                    <dt class="col-5 text-muted">Keluhan</dt>
                    <dd class="col-7">{{ $appointment->complaint ?? '-' }}</dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card">
            <div class="card-header"><i class="bi bi-file-medical me-2"></i>Rekam Medis</div>
            <div class="card-body">
                @if($appointment->medicalRecord)
                <dl class="row mb-0">
                    <dt class="col-4 text-muted">Diagnosa</dt>
                    <dd class="col-8">{{ $appointment->medicalRecord->diagnosis }}</dd>
                    <dt class="col-4 text-muted">Resep Obat</dt>
                    <dd class="col-8" style="white-space:pre-wrap">{{ $appointment->medicalRecord->prescription ?? '-' }}</dd>
                    <dt class="col-4 text-muted">Catatan</dt>
                    <dd class="col-8">{{ $appointment->medicalRecord->notes ?? '-' }}</dd>
                </dl>
                @else
                <p class="text-muted mb-0">Rekam medis belum tersedia.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection