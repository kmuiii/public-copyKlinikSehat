<?php
namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;

class HistoryController extends Controller
{
    private function patientId(): int
    {
        return auth()->user()->patient->id;
    }

    public function index()
    {
        $appointments = Appointment::with(['doctor.user', 'doctor.specialization', 'schedule', 'medicalRecord'])
            ->where('patient_id', $this->patientId())
            ->where('status', 'done')
            ->orderBy('appointment_date', 'desc')
            ->paginate(10);

        return view('patient.history.index', compact('appointments'));
    }

    public function show(Appointment $appointment)
    {
        abort_if($appointment->patient_id !== $this->patientId(), 403);
        $appointment->load(['doctor.user', 'doctor.specialization', 'schedule', 'medicalRecord']);
        return view('patient.history.show', compact('appointment'));
    }
}