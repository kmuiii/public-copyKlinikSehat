@extends('layouts.app')
@section('title', 'Appointment')
@section('content')

<div class="page-header">
    <h1><i class="bi bi-clipboard2-pulse me-2"></i>Daftar Appointment</h1>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2">
            <div class="col-md-3">
                <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date', today()->toDateString()) }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach($statuses as $key => $info)
                        <option value="{{ $key }}" @selected(request('status') == $key)>{{ $info['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-sm btn-brand">Filter</button>
                <a href="{{ route('doctor.appointments.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th>Antrian</th>
                    <th>Pasien</th>
                    <th>Tanggal</th>
                    <th>Sesi</th>
                    <th>Status</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($appointments as $apt)
                <tr>
                    <td><span class="queue-number">{{ $apt->queue_number }}</span></td>
                    <td>
                        <div class="fw-semibold">{{ $apt->patient->user->name }}</div>
                        <div class="small text-muted">{{ $apt->patient->patient_code }}</div>
                    </td>
                    <td>{{ $apt->appointment_date->format('d/m/Y') }}</td>
                    <td>{{ $apt->schedule->time_range }}</td>
                    <td><span class="badge bg-{{ $apt->status_color }}">{{ $apt->status_label }}</span></td>
                    <td>
                        <a href="{{ route('doctor.appointments.show', $apt) }}" class="btn btn-sm btn-outline-info">
                            <i class="bi bi-eye me-1"></i>Detail
                        </a>
                        {{-- Tombol check-in / examined cepat --}}
                        @if($apt->status === 'booked')
                        <form method="POST" action="{{ route('doctor.appointments.updateStatus', $apt) }}" class="d-inline">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="checked_in">
                            <button class="btn btn-sm btn-outline-primary"><i class="bi bi-box-arrow-in-right"></i></button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada appointment</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $appointments->links() }}</div>
</div>
@endsection