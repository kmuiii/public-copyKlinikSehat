<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\SpecializationController;
use App\Http\Controllers\Admin\DoctorController as AdminDoctorController;
use App\Http\Controllers\Admin\PatientController as AdminPatientController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Doctor\ScheduleController;
use App\Http\Controllers\Doctor\AppointmentController as DoctorAppointmentController;
use App\Http\Controllers\Doctor\MedicalRecordController;
use App\Http\Controllers\Patient\AppointmentController as PatientAppointmentController;
use App\Http\Controllers\Patient\HistoryController;
use App\Http\Controllers\QueueController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return match(auth()->user()->role) {
        'admin'  => redirect()->route('admin.dashboard'),
        'doctor' => redirect()->route('doctor.dashboard'),
        default  => redirect()->route('patient.dashboard'),
    };
})->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/queue', [QueueController::class, 'index'])->name('queue.index');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    
    Route::resource('specializations', SpecializationController::class);
    Route::resource('doctors', AdminDoctorController::class);
    Route::resource('patients', AdminPatientController::class);
    
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/export', [ReportController::class, 'export'])->name('reports.export');
});

// Doctor Routes
Route::middleware(['auth', 'role:doctor'])->prefix('doctor')->name('doctor.')->group(function () {
    Route::get('/dashboard', function () {
        return view('doctor.dashboard');
    })->name('dashboard');

    Route::resource('schedules', ScheduleController::class);
    
    Route::get('appointments', [DoctorAppointmentController::class, 'index'])->name('appointments.index');
    Route::get('appointments/{appointment}', [DoctorAppointmentController::class, 'show'])->name('appointments.show');
    Route::patch('appointments/{appointment}/update-status', [DoctorAppointmentController::class, 'updateStatus'])->name('appointments.updateStatus');

    Route::get('appointments/{appointment}/medical-records/create', [MedicalRecordController::class, 'create'])->name('medical-records.create');
    Route::post('appointments/{appointment}/medical-records', [MedicalRecordController::class, 'store'])->name('medical-records.store');
    Route::get('medical-records/{record}/edit', [MedicalRecordController::class, 'edit'])->name('medical-records.edit');
    Route::put('medical-records/{record}', [MedicalRecordController::class, 'update'])->name('medical-records.update');
});

// Patient Routes
Route::middleware(['auth', 'role:patient'])->prefix('patient')->name('patient.')->group(function () {
    Route::get('/dashboard', function () {
        return view('patient.dashboard');
    })->name('dashboard');

    Route::get('appointments', [PatientAppointmentController::class, 'index'])->name('appointments.index');
    Route::get('appointments/create', [PatientAppointmentController::class, 'create'])->name('appointments.create');
    Route::post('appointments', [PatientAppointmentController::class, 'store'])->name('appointments.store');
    Route::post('appointments/{appointment}/cancel', [PatientAppointmentController::class, 'cancel'])->name('appointments.cancel');

    Route::get('history', [HistoryController::class, 'index'])->name('history.index');
    Route::get('history/{appointment}', [HistoryController::class, 'show'])->name('history.show');
});

// API endpoint untuk jadwal dokter (dipakai Alpine.js saat booking)
Route::middleware('auth')->get('/api/doctors/{doctor}/schedules', function (\App\Models\Doctor $doctor, \Illuminate\Http\Request $request) {
    $date = $request->query('date');
    if (!$date) return response()->json([]);

    $dayOfWeek = strtolower(\Carbon\Carbon::parse($date)->format('l'));

    $schedules = $doctor->schedules()->where('day_of_week', $dayOfWeek)->where('is_active', true)->get();

    return $schedules->map(function($schedule) use ($date) {
        $booked = $schedule->bookedCount($date);
        $schedule->available = max(0, $schedule->quota - $booked);
        $schedule->is_available = $schedule->isAvailable($date);
        return $schedule;
    });
})->name('api.doctor.schedules');

Route::middleware('auth')->get('/api/schedules/{schedule}/availability', function (\App\Models\Schedule $schedule, \Illuminate\Http\Request $request) {
    $date = $request->query('date');
    $booked = $schedule->bookedCount($date);
    return response()->json([
        'quota' => $schedule->quota,
        'booked' => $booked,
        'available' => max(0, $schedule->quota - $booked),
        'is_available' => $schedule->isAvailable($date),
    ]);
})->name('api.schedule.availability');

require __DIR__.'/auth.php';
