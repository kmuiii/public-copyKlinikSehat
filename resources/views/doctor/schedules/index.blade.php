@extends('layouts.app')
@section('title', 'Jadwal Saya')
@section('content')

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="bi bi-calendar3 me-2"></i>Jadwal Praktik</h1>
        <p>Kelola jadwal dan sesi praktik Anda</p>
    </div>
    <a href="{{ route('doctor.schedules.create') }}" class="btn btn-brand">
        <i class="bi bi-plus-lg me-1"></i>Tambah Jadwal
    </a>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="d-flex gap-2">
            <select name="day_of_week" class="form-select" style="max-width:200px">
                <option value="">Semua Hari</option>
                @foreach(\App\Models\Schedule::DAYS as $val => $label)
                    <option value="{{ $val }}" @selected(request('day_of_week') == $val)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="btn btn-brand">Filter</button>
            @if(request('day_of_week'))<a href="{{ route('doctor.schedules.index') }}" class="btn btn-outline-secondary">Reset</a>@endif
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th>Hari</th>
                    <th>Jam</th>
                    <th>Kuota</th>
                    <th>Status</th>
                    <th width="140">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($schedules as $schedule)
                <tr>
                    <td class="fw-semibold">{{ $schedule->day_label }}</td>
                    <td>{{ $schedule->time_range }}</td>
                    <td>{{ $schedule->quota }} pasien/sesi</td>
                    <td>
                        @if($schedule->is_active)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Nonaktif</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('doctor.schedules.edit', $schedule) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route('doctor.schedules.destroy', $schedule) }}" class="d-inline"
                              onsubmit="return confirm('Hapus jadwal ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada jadwal</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $schedules->links() }}</div>
</div>
@endsection