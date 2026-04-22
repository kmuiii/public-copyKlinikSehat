@extends('layouts.app')
@section('title', 'Riwayat Kunjungan')
@section('content')

<div class="page-header">
    <h1><i class="bi bi-clock-history me-2"></i>Riwayat Kunjungan</h1>
    <p>Rekam medis dan riwayat pemeriksaan Anda</p>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Dokter</th>
                    <th>Diagnosa</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($appointments as $apt)
                <tr>
                    <td>{{ $apt->appointment_date->format('d/m/Y') }}</td>
                    <td>
                        <div class="fw-semibold">{{ $apt->doctor->user->name }}</div>
                        <div class="small text-muted">{{ $apt->doctor->specialization->name }}</div>
                    </td>
                    <td>{{ Str::limit($apt->medicalRecord?->diagnosis ?? '-', 50) }}</td>
                    <td>
                        <a href="{{ route('patient.history.show', $apt) }}" class="btn btn-sm btn-outline-info">
                            <i class="bi bi-eye me-1"></i>Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada riwayat kunjungan</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $appointments->links() }}</div>
</div>
@endsection