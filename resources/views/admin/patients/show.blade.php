@extends('layouts.app')
@section('title', 'Detail Pasien')
@section('content')

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="bi bi-person-lines-fill me-2"></i>Detail Pasien</h1>
        <p>{{ $patient->user->name }} — {{ $patient->patient_code }}</p>
    </div>
    <a href="{{ route('admin.patients.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">Info Pribadi</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-5 text-muted">Kode</dt>
                    <dd class="col-7 fw-bold" style="color:var(--brand-dark)">{{ $patient->patient_code }}</dd>
                    <dt class="col-5 text-muted">Nama</dt>
                    <dd class="col-7">{{ $patient->user->name }}</dd>
                    <dt class="col-5 text-muted">Email</dt>
                    <dd class="col-7 small">{{ $patient->user->email }}</dd>
                    <dt class="col-5 text-muted">Tgl Lahir</dt>
                    <dd class="col-7">{{ $patient->birth_date?->format('d/m/Y') ?? '-' }}</dd>
                    <dt class="col-5 text-muted">Jenis Kelamin</dt>
                    <dd class="col-7">{{ $patient->gender_label ?? '-' }}</dd>
                    <dt class="col-5 text-muted">Telepon</dt>
                    <dd class="col-7">{{ $patient->phone ?? '-' }}</dd>
                    <dt class="col-5 text-muted">Alamat</dt>
                    <dd class="col-7">{{ $patient->address ?? '-' }}</dd>
                    <dt class="col-5 text-muted">Terdaftar</dt>
                    <dd class="col-7">{{ $patient->created_at->format('d/m/Y') }}</dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Riwayat Kunjungan</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Antrian</th><th>Dokter</th><th>Tanggal</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($patient->appointments->take(10) as $apt)
                        <tr>
                            <td class="fw-bold" style="color:var(--brand-dark)">{{ $apt->queue_number }}</td>
                            <td>{{ $apt->doctor->user->name }}</td>
                            <td>{{ $apt->appointment_date->format('d/m/Y') }}</td>
                            <td><span class="badge bg-{{ $apt->status_color }}">{{ $apt->status_label }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-muted text-center py-3">Belum ada kunjungan</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection