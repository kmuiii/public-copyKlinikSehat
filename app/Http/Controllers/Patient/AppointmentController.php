<?php
namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AppointmentController extends Controller
{
    private function patientId(): int
    {
        return auth()->user()->patient->id;
    }

    public function index(Request $request)
    {
        $query = Appointment::with(['doctor.user', 'doctor.specialization', 'schedule'])
            ->where('patient_id', $this->patientId());

        if ($status = $request->status) {
            $query->where('status', $status);
        }

        $appointments = $query->orderBy('appointment_date', 'desc')->paginate(10)->withQueryString();
        $statuses = Appointment::STATUSES;
        return view('patient.appointments.index', compact('appointments', 'statuses'));
    }

    public function create()
    {
        $doctors = Doctor::with(['user', 'specialization'])->has('schedules')->get();
        return view('patient.appointments.create', compact('doctors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'doctor_id'        => 'required|exists:doctors,id',
            'schedule_id'      => 'required|exists:schedules,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'complaint'        => 'nullable|string|max:1000',
        ]);

        $schedule = Schedule::findOrFail($request->schedule_id);

        // Validasi hari sesuai jadwal
        $dayOfWeek = strtolower(\Carbon\Carbon::parse($request->appointment_date)->format('l'));
        if ($schedule->day_of_week !== $dayOfWeek) {
            return back()->withErrors(['appointment_date' => 'Tanggal tidak sesuai hari jadwal dokter.'])->withInput();
        }

        // Validasi kuota
        if (!$schedule->isAvailable($request->appointment_date)) {
            return back()->withErrors(['schedule_id' => 'Kuota sesi ini sudah penuh.'])->withInput();
        }

        // Validasi double booking
        $exists = Appointment::where('doctor_id', $request->doctor_id)
            ->where('patient_id', $this->patientId())
            ->where('appointment_date', $request->appointment_date)
            ->whereNotIn('status', ['cancelled'])
            ->exists();

        if ($exists) {
            return back()->withErrors(['appointment_date' => 'Anda sudah memiliki appointment dengan dokter ini pada tanggal tersebut.'])->withInput();
        }

        DB::transaction(function () use ($request, $schedule) {
            $queueNum = Appointment::generateQueueNumber($request->doctor_id, $request->appointment_date);
            Appointment::create([
                'schedule_id'      => $request->schedule_id,
                'doctor_id'        => $request->doctor_id,
                'patient_id'       => $this->patientId(),
                'appointment_date' => $request->appointment_date,
                'queue_number'     => $queueNum,
                'complaint'        => $request->complaint,
                'status'           => 'booked',
            ]);
        });

        return redirect()->route('patient.appointments.index')
            ->with('success', 'Appointment berhasil dibuat.');
    }

    public function cancel(Appointment $appointment)
    {
        abort_if($appointment->patient_id !== $this->patientId(), 403);
        abort_if(in_array($appointment->status, ['done', 'examined']), 422, 'Tidak bisa membatalkan appointment ini.');

        $appointment->update(['status' => 'cancelled']);
        return back()->with('success', 'Appointment berhasil dibatalkan.');
    }
}