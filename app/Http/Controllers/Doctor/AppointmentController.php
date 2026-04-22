<?php
namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    private function doctorId(): int
    {
        return auth()->user()->doctor->id;
    }

    public function index(Request $request)
    {
        $query = Appointment::with(['patient.user', 'schedule'])
            ->where('doctor_id', $this->doctorId());

        if ($date = $request->date) {
            $query->where('appointment_date', $date);
        }

        if ($status = $request->status) {
            $query->where('status', $status);
        }

        $appointments = $query->orderBy('queue_number')->paginate(10)->withQueryString();
        $statuses = Appointment::STATUSES;
        return view('doctor.appointments.index', compact('appointments', 'statuses'));
    }

    public function show(Appointment $appointment)
    {
        abort_if($appointment->doctor_id !== $this->doctorId(), 403);
        $appointment->load(['patient.user', 'schedule', 'medicalRecord']);
        return view('doctor.appointments.show', compact('appointment'));
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        abort_if($appointment->doctor_id !== $this->doctorId(), 403);
        $request->validate(['status' => 'required|in:' . implode(',', array_keys(Appointment::STATUSES))]);
        $appointment->update(['status' => $request->status]);
        return back()->with('success', 'Status appointment diperbarui.');
    }
}