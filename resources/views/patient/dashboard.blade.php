@extends('layouts.app')
@section('title', 'Dashboard Pasien')
@section('content')

@php
    $patient = auth()->user()->patient;
    $upcomingAppointments = collect();
    if ($patient) {
        $upcomingAppointments = \App\Models\Appointment::with(['doctor.user', 'doctor.specialization', 'schedule'])
            ->where('patient_id', $patient->id)
            ->where('appointment_date', '>=', today())
            ->whereIn('status', ['booked', 'checked_in'])
            ->orderBy('appointment_date')
            ->take(3)
            ->get();
    }
@endphp

<div class="page-header">
    <h1><i class="bi bi-person-heart me-2"></i>Selamat Datang</h1>
    <p>{{ auth()->user()->name }} | Kode: {{ $patient->patient_code ?? '-' }} | {{ now()->translatedFormat('l, d F Y') }}</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <a href="{{ route('patient.appointments.create') }}" class="card text-decoration-none h-100">
            <div class="card-body text-center py-4">
                <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width:60px;height:60px;background:var(--brand-light)">
                    <i class="bi bi-calendar-plus fs-4" style="color:var(--brand-dark)"></i>
                </div>
                <div class="fw-bold text-dark">Buat Appointment</div>
                <div class="text-muted small">Pilih dokter dan jadwal</div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('patient.appointments.index') }}" class="card text-decoration-none h-100">
            <div class="card-body text-center py-4">
                <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width:60px;height:60px;background:#dbeafe">
                    <i class="bi bi-calendar-check fs-4" style="color:#2980b9"></i>
                </div>
                <div class="fw-bold text-dark">Appointment Saya</div>
                <div class="text-muted small">Lihat status appointment</div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('patient.history.index') }}" class="card text-decoration-none h-100">
            <div class="card-body text-center py-4">
                <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width:60px;height:60px;background:#dcfce7">
                    <i class="bi bi-clock-history fs-4" style="color:#27ae60"></i>
                </div>
                <div class="fw-bold text-dark">Riwayat Kunjungan</div>
                <div class="text-muted small">Rekam medis & diagnosa</div>
            </div>
        </a>
    </div>
</div>

@if($upcomingAppointments->count())
<div class="card">
    <div class="card-header"><i class="bi bi-bell me-2"></i>Appointment Mendatang</div>
    <div class="card-body">
        @foreach($upcomingAppointments as $apt)
        <div class="d-flex align-items-center gap-3 py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
            <div class="text-center" style="min-width:56px">
                <div class="queue-number">{{ $apt->queue_number }}</div>
            </div>
            <div class="flex-grow-1">
                <div class="fw-semibold">{{ $apt->doctor->user->name }}</div>
                <div class="small text-muted">{{ $apt->doctor->specialization->name }} | {{ $apt->appointment_date->format('d/m/Y') }} | {{ $apt->schedule->time_range }}</div>
            </div>
            <span class="badge bg-{{ $apt->status_color }}">{{ $apt->status_label }}</span>
        </div>
        @endforeach
    </div>
</div>
@endif
@endsection