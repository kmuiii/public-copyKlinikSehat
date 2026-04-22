@extends('layouts.app')
@section('title', 'Tambah Jadwal')
@section('content')

<div class="page-header">
    <h1><i class="bi bi-calendar-plus me-2"></i>Tambah Jadwal Praktik</h1>
</div>

@if ($errors->has(''))
<div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="card" style="max-width:500px">
    <div class="card-header">Form Jadwal</div>
    <div class="card-body">
        <form method="POST" action="{{ route('doctor.schedules.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Hari *</label>
                <select name="day_of_week" class="form-select @error('day_of_week') is-invalid @enderror">
                    <option value="">Pilih hari</option>
                    @foreach(\App\Models\Schedule::DAYS as $val => $label)
                        <option value="{{ $val }}" @selected(old('day_of_week') == $val)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('day_of_week')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row g-3 mb-3">
                <div class="col-6">
                    <label class="form-label fw-semibold">Jam Mulai *</label>
                    <input type="time" name="start_time" class="form-control @error('start_time') is-invalid @enderror" value="{{ old('start_time', '08:00') }}">
                    @error('start_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-6">
                    <label class="form-label fw-semibold">Jam Selesai *</label>
                    <input type="time" name="end_time" class="form-control @error('end_time') is-invalid @enderror" value="{{ old('end_time', '12:00') }}">
                    @error('end_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Kuota Pasien *</label>
                <input type="number" name="quota" class="form-control @error('quota') is-invalid @enderror" value="{{ old('quota', 10) }}" min="1" max="50">
                @error('quota')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <div class="form-check">
                    <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1" @checked(old('is_active', true))>
                    <label class="form-check-label" for="is_active">Jadwal Aktif</label>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-brand">Simpan</button>
                <a href="{{ session('schedules_url', route('doctor.schedules.index')) }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection