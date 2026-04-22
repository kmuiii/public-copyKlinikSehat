@extends('layouts.app')
@section('title', 'Dashboard Dokter')
@section('content')

@php
    $doctor = auth()->user()->doctor;
    $todayDay = strtolower(\Carbon\Carbon::today()->format('l'));
    $todaySchedules = $doctor->schedules()->where('day_of_week', $todayDay)->where('is_active', true)->get();
    $upcomingAppointments = $doctor->appointments()
        ->where('appointment_date', '>=', today())
        ->whereNotIn('status', ['cancelled'])
        ->count();
    $pendingExamine = $doctor->appointments()
        ->where('appointment_date', '>=', today())
        ->whereIn('status', ['booked', 'checked_in'])
        ->count();
@endphp

<div class="page-header">
    <h1><i class="bi bi-person-badge me-2"></i>Dashboard Dokter</h1>
    <p>Selamat bertugas, {{ auth()->user()->name }} – {{ now()->translatedFormat('l, d F Y') }}</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-calendar-day fs-2" style="color:var(--brand-dark)"></i>
                <div class="fs-3 fw-bold mt-1">{{ $upcomingAppointments }}</div>
                <div class="text-muted small">Total Appointment</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-hourglass-split fs-2" style="color:#e67e22"></i>
                <div class="fs-3 fw-bold mt-1">{{ $pendingExamine }}</div>
                <div class="text-muted small">Menunggu Diperiksa</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-calendar3 fs-2" style="color:#2980b9"></i>
                <div class="fs-3 fw-bold mt-1">{{ $todaySchedules->count() }}</div>
                <div class="text-muted small">Sesi Jadwal Hari Ini</div>
            </div>
        </div>
    </div>
</div>

{{-- Jadwal hari ini --}}
@if($todaySchedules->count())
<div class="card mb-4">
    <div class="card-header"><i class="bi bi-clock me-2"></i>Jadwal Hari Ini</div>
    <div class="card-body">
        <div class="row g-2">
            @foreach($todaySchedules as $schedule)
            <div class="col-md-4">
                <div class="card queue-card bg-light">
                    <div class="card-body py-2">
                        <div class="fw-semibold">{{ $schedule->time_range }}</div>
                        <div class="small text-muted">Kuota: {{ $schedule->bookedCount(today()->toDateString()) }}/{{ $schedule->quota }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

{{-- Appointment hari ini --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-list-ol me-2"></i>Antrian Mendatang</span>
        <a href="{{ route('doctor.appointments.index') }}" class="btn btn-sm btn-brand">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        @php
            $appointments = $doctor->appointments()
                ->with('patient.user')
                ->where('appointment_date', '>=', today())
                ->whereNotIn('status', ['cancelled'])
                ->orderBy('appointment_date')
                ->orderBy('queue_number')
                ->take(5)
                ->get();
        @endphp
        @if($appointments->isEmpty())
            <div class="text-center text-muted py-4">Tidak ada appointment mendatang</div>
        @else
        <table class="table mb-0">
            <thead><tr><th>Tanggal</th><th>Antrian</th><th>Pasien</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach($appointments as $apt)
                <tr>
                    <td class="text-nowrap">{{ $apt->appointment_date->format('d/m/Y') }}</td>
                    <td><span class="queue-number">{{ $apt->queue_number }}</span></td>
                    <td>{{ $apt->patient->user->name }}</td>
                    <td><span class="badge bg-{{ $apt->status_color }}">{{ $apt->status_label }}</span></td>
                    <td>
                        <a href="{{ route('doctor.appointments.show', $apt) }}" class="btn btn-sm btn-outline-info">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>
@endsection