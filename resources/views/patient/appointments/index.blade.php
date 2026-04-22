@extends('layouts.app')
@section('title', 'Appointment Saya')
@section('content')

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="bi bi-calendar-check me-2"></i>Appointment Saya</h1>
    </div>
    <a href="{{ route('patient.appointments.create') }}" class="btn btn-brand">
        <i class="bi bi-plus-lg me-1"></i>Buat Baru
    </a>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="d-flex gap-2">
            <select name="status" class="form-select" style="max-width:200px">
                <option value="">Semua Status</option>
                @foreach($statuses as $key => $info)
                    <option value="{{ $key }}" @selected(request('status') == $key)>{{ $info['label'] }}</option>
                @endforeach
            </select>
            <button class="btn btn-brand">Filter</button>
            @if(request('status'))<a href="{{ route('patient.appointments.index') }}" class="btn btn-outline-secondary">Reset</a>@endif
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th>No. Antrian</th>
                    <th>Dokter</th>
                    <th>Tanggal</th>
                    <th>Sesi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($appointments as $apt)
                <tr>
                    <td><span class="queue-number">{{ $apt->queue_number }}</span></td>
                    <td>
                        <div class="fw-semibold">{{ $apt->doctor->user->name }}</div>
                        <div class="small text-muted">{{ $apt->doctor->specialization->name }}</div>
                    </td>
                    <td>{{ $apt->appointment_date->format('d/m/Y') }}</td>
                    <td>{{ $apt->schedule->time_range }}</td>
                    <td><span class="badge bg-{{ $apt->status_color }}">{{ $apt->status_label }}</span></td>
                    <td>
                        @if(in_array($apt->status, ['booked']))
                        <form method="POST" action="{{ route('patient.appointments.cancel', $apt) }}" class="d-inline"
                              onsubmit="return confirm('Batalkan appointment ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-x-circle me-1"></i>Batal</button>
                        </form>
                        @else
                            <span class="text-muted small">–</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada appointment</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $appointments->links() }}</div>
</div>
@endsection