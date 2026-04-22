@extends('layouts.app')
@section('title', 'Antrian Hari Ini')
@section('content')

<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h1><i class="bi bi-list-ol me-2"></i>Antrian Hari Ini</h1>
        <p>{{ $date ? \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') : 'Semua Tanggal' }}</p>
    </div>
    <div class="d-flex gap-2">
        <form method="GET" class="d-flex gap-2">
            @if(auth()->check() && !auth()->user()->isDoctor())
            <select name="doctor_id" class="form-select" style="min-width:150px">
                <option value="">Semua Dokter</option>
                @foreach($allDoctors as $d)
                    <option value="{{ $d->id }}" @selected(request('doctor_id') == $d->id)>{{ $d->user->name }}</option>
                @endforeach
            </select>
            @endif
            <input type="date" name="date" class="form-control" value="{{ $date }}">
            <button class="btn btn-brand">Cari</button>
        </form>
        <button onclick="location.reload()" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-clockwise me-1"></i>Refresh
        </button>
    </div>
</div>

@if($doctors->isEmpty())
<div class="card">
    <div class="card-body text-center py-5 text-muted">
        <i class="bi bi-calendar-x fs-1 mb-3 d-block" style="color:var(--brand)"></i>
        Tidak ada antrian pada tanggal ini.
    </div>
</div>
@endif

<div class="row g-3">
    @foreach($doctors as $doctor)
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center gap-2">
                <img src="{{ $doctor->photo_url }}" class="rounded-circle" style="width:32px;height:32px;object-fit:cover">
                <div>
                    <div class="fw-bold small">{{ $doctor->user->name }}</div>
                    <div style="font-size:.75rem;color:#7BAAA5">{{ $doctor->specialization->name }}</div>
                </div>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            @if(!$date)<th>Tanggal</th>@endif
                            <th>Antrian</th>
                            <th>Pasien</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($queues[$doctor->id] ?? [] as $apt)
                        <tr @class(['table-success' => $apt->status === 'done', 'table-warning' => $apt->status === 'examined'])>
                            @if(!$date)<td>{{ $apt->appointment_date->format('d/m/Y') }}</td>@endif
                            <td><span class="queue-number">{{ $apt->queue_number }}</span></td>
                            <td>{{ $apt->patient->user->name }}</td>
                            <td><span class="badge bg-{{ $apt->status_color }}">{{ $apt->status_label }}</span></td>
                        </tr>
                        @endforeach
                        @if(empty($queues[$doctor->id]) || $queues[$doctor->id]->isEmpty())
                        <tr><td colspan="{{ $date ? 3 : 4 }}" class="text-center text-muted py-2 small">Tidak ada antrian</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
            <div class="card-footer text-muted small">
                Total: {{ ($queues[$doctor->id] ?? collect())->count() }} pasien
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Auto-refresh setiap 30 detik --}}
@push('scripts')
<script>
    setTimeout(() => location.reload(), 30000);
</script>
@endpush
@endsection