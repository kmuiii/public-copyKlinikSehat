@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')

@php
    $totalDoctors       = \App\Models\Doctor::count();
    $totalPatients      = \App\Models\Patient::count();
    $todayAppointments  = \App\Models\Appointment::whereDate('appointment_date', today())->whereNotIn('status',['cancelled'])->count();
    $monthlyDone        = \App\Models\Appointment::whereMonth('appointment_date', now()->month)->where('status','done')->count();
@endphp

<div class="page-header">
    <h1><i class="bi bi-speedometer2 me-2"></i>Dashboard Admin</h1>
    <p>Selamat datang, {{ auth()->user()->name }} – {{ now()->translatedFormat('l, d F Y') }}</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-person-badge fs-2" style="color:var(--brand-dark)"></i>
                <div class="fs-3 fw-bold mt-1">{{ $totalDoctors }}</div>
                <div class="text-muted small">Total Dokter</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-people fs-2" style="color:#2980b9"></i>
                <div class="fs-3 fw-bold mt-1">{{ $totalPatients }}</div>
                <div class="text-muted small">Total Pasien</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-calendar-day fs-2" style="color:#e67e22"></i>
                <div class="fs-3 fw-bold mt-1">{{ $todayAppointments }}</div>
                <div class="text-muted small">Appointment Hari Ini</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-check2-all fs-2" style="color:#27ae60"></i>
                <div class="fs-3 fw-bold mt-1">{{ $monthlyDone }}</div>
                <div class="text-muted small">Selesai Bulan Ini</div>
            </div>
        </div>
    </div>
</div>

{{-- Shortcut links --}}
<div class="row g-3">
    <div class="col-md-4">
        <a href="{{ route('admin.specializations.index') }}" class="card text-decoration-none h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:var(--brand-light)">
                    <i class="bi bi-tags fs-5" style="color:var(--brand-dark)"></i>
                </div>
                <div>
                    <div class="fw-semibold text-dark">Kelola Spesialisasi</div>
                    <div class="text-muted small">Tambah, edit, hapus spesialisasi</div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('admin.doctors.index') }}" class="card text-decoration-none h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:#dbeafe">
                    <i class="bi bi-person-badge fs-5" style="color:#2980b9"></i>
                </div>
                <div>
                    <div class="fw-semibold text-dark">Kelola Dokter</div>
                    <div class="text-muted small">Data profil & foto dokter</div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('admin.reports.index') }}" class="card text-decoration-none h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:#dcfce7">
                    <i class="bi bi-file-earmark-bar-graph fs-5" style="color:#27ae60"></i>
                </div>
                <div>
                    <div class="fw-semibold text-dark">Laporan Kunjungan</div>
                    <div class="text-muted small">Export PDF per dokter</div>
                </div>
            </div>
        </a>
    </div>
</div>
@endsection