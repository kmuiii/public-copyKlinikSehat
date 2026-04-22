@extends('layouts.app')
@section('title', 'Buat Appointment')
@section('content')

<div class="page-header">
    <h1><i class="bi bi-calendar-plus me-2"></i>Buat Appointment Baru</h1>
</div>

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="card" style="max-width:600px" x-data="appointmentForm()">
    <div class="card-header">Form Booking Appointment</div>
    <div class="card-body">
        <form method="POST" action="{{ route('patient.appointments.store') }}">
            @csrf

            {{-- Step 1: Pilih Dokter --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Pilih Dokter *</label>
                <select name="doctor_id" id="doctor_id" class="form-select @error('doctor_id') is-invalid @enderror"
                        x-model="doctorId" @change="onDoctorChange">
                    <option value="">-- Pilih Dokter --</option>
                    @foreach($doctors as $doctor)
                    <option value="{{ $doctor->id }}" @selected(old('doctor_id') == $doctor->id)>
                        {{ $doctor->user->name }} – {{ $doctor->specialization->name }}
                        (Rp {{ number_format($doctor->consultation_fee, 0, ',', '.') }})
                    </option>
                    @endforeach
                </select>
                @error('doctor_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Step 2: Pilih Tanggal --}}
            <div class="mb-3" x-show="doctorId" x-cloak>
                <label class="form-label fw-semibold">Pilih Tanggal *</label>
                <input type="date" name="appointment_date" id="appointment_date"
                       class="form-control @error('appointment_date') is-invalid @enderror"
                       :min="minDate" x-model="selectedDate" @change="fetchSchedules"
                       value="{{ old('appointment_date') }}">
                @error('appointment_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div x-show="selectedDate !== '' && schedules.length === 0 && !loading" class="text-danger small mt-1" x-cloak>
                    <i class="bi bi-x-circle me-1"></i>Tidak ada jadwal dokter pada hari tersebut.
                </div>
            </div>

            {{-- Step 3: Pilih Sesi Jadwal --}}
            <div class="mb-3" x-show="schedules.length > 0" x-cloak>
                <label class="form-label fw-semibold">Pilih Sesi Jadwal *</label>
                <select name="schedule_id" id="schedule_id" class="form-select @error('schedule_id') is-invalid @enderror"
                        x-model="scheduleId">
                    <option value="">-- Pilih Sesi --</option>
                    <template x-for="s in schedules" :key="s.id">
                        <option :value="s.id" :disabled="!s.is_available" 
                                x-text="`${s.start_time.substring(0,5)} - ${s.end_time.substring(0,5)} (Sisa Slot: ${s.available})`"></option>
                    </template>
                </select>
                @error('schedule_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Keluhan --}}
            <div class="mb-3" x-show="selectedDate" x-cloak>
                <label class="form-label fw-semibold">Keluhan (opsional)</label>
                <textarea name="complaint" class="form-control" rows="3" placeholder="Jelaskan keluhan Anda...">{{ old('complaint') }}</textarea>
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-brand" x-bind:disabled="!scheduleId">
                    <i class="bi bi-calendar-check me-1"></i>Buat Appointment
                </button>
                <a href="{{ route('patient.appointments.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function appointmentForm() {
    return {
        doctorId: '{{ old("doctor_id", "") }}',
        selectedDate: '{{ old("appointment_date", "") }}',
        scheduleId: '{{ old("schedule_id", "") }}',
        schedules: [],
        loading: false,
        minDate: new Date().toISOString().split('T')[0],

        init() {
            if (this.doctorId && this.selectedDate) {
                this.fetchSchedules().then(() => {
                    this.scheduleId = '{{ old("schedule_id", "") }}';
                });
            }
        },

        onDoctorChange() {
            this.schedules = [];
            this.scheduleId = '';
            this.selectedDate = '';
        },

        fetchSchedules() {
            this.schedules = [];
            this.scheduleId = '';
            if (!this.doctorId || !this.selectedDate) return Promise.resolve();
            this.loading = true;
            return fetch(`/api/doctors/${this.doctorId}/schedules?date=${this.selectedDate}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(r => r.json())
            .then(data => { 
                this.schedules = data; 
                this.loading = false;
            });
        }
    }
}
</script>
@endpush