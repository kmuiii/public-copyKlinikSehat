@extends('layouts.app')
@section('title', 'Laporan Kunjungan')
@section('content')

<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h1><i class="bi bi-file-earmark-bar-graph me-2"></i>Laporan Kunjungan</h1>
        <p>Data kunjungan pasien yang telah selesai</p>
    </div>
    <a href="{{ route('admin.reports.export', request()->query()) }}" class="btn btn-danger">
        <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
    </a>
</div>

{{-- Filter --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small mb-1">Dokter</label>
                <select name="doctor_id" class="form-select form-select-sm">
                    <option value="">Semua Dokter</option>
                    @foreach($doctors as $doc)
                        <option value="{{ $doc->id }}" @selected(request('doctor_id') == $doc->id)>{{ $doc->user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Dari Tanggal</label>
                <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Sampai Tanggal</label>
                <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}">
            </div>
            <div class="col-auto">
                <button class="btn btn-sm btn-brand">Filter</button>
                <a href="{{ route('admin.reports.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0 small">
            <thead>
                <tr>
                    <th>Antrian</th>
                    <th>Tanggal</th>
                    <th>Pasien</th>
                    <th>Dokter</th>
                    <th>Spesialisasi</th>
                    <th>Diagnosa</th>
                </tr>
            </thead>
            <tbody>
                @forelse($appointments as $apt)
                <tr>
                    <td><span class="fw-bold text-brand">{{ $apt->queue_number }}</span></td>
                    <td>{{ $apt->appointment_date->format('d/m/Y') }}</td>
                    <td>{{ $apt->patient->user->name }}</td>
                    <td>{{ $apt->doctor->user->name }}</td>
                    <td>{{ $apt->doctor->specialization->name }}</td>
                    <td>{{ Str::limit($apt->medicalRecord?->diagnosis ?? '-', 40) }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $appointments->links() }}</div>
</div>
@endsection