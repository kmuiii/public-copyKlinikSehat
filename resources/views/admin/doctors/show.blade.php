@extends('layouts.app')
@section('title', 'Detail Dokter')
@section('content')

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="bi bi-person-badge me-2"></i>Detail Dokter</h1>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.doctors.edit', $doctor) }}" class="btn btn-brand">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
        <a href="{{ route('admin.doctors.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body py-4">
                <img src="{{ $doctor->photo_url }}" alt=""
                     class="rounded-circle mb-3" style="width:100px;height:100px;object-fit:cover;border:3px solid var(--brand)">
                <h5 class="fw-bold mb-1">{{ $doctor->user->name }}</h5>
                <span class="badge mb-2" style="background:var(--brand-dark)">{{ $doctor->specialization->name }}</span>
                <div class="text-muted small">{{ $doctor->user->email }}</div>
                <hr>
                <div class="text-muted small">SIP: <strong>{{ $doctor->license_number }}</strong></div>
                <div class="text-muted small mt-1">Tarif: <strong>Rp {{ number_format($doctor->consultation_fee, 0, ',', '.') }}</strong></div>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header">Bio</div>
            <div class="card-body">
                {{ $doctor->bio ?? 'Belum ada bio.' }}
            </div>
        </div>
        <div class="card">
            <div class="card-header">Jadwal Praktik</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead><tr><th>Hari</th><th>Jam</th><th>Kuota</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($doctor->schedules as $schedule)
                        <tr>
                            <td>{{ $schedule->day_label }}</td>
                            <td>{{ $schedule->time_range }}</td>
                            <td>{{ $schedule->quota }}</td>
                            <td>
                                <span class="badge bg-{{ $schedule->is_active ? 'success' : 'secondary' }}">
                                    {{ $schedule->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-muted text-center py-3">Belum ada jadwal</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection