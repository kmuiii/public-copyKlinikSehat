<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Appointment::with(['doctor.user', 'patient.user', 'schedule'])
            ->where('status', 'done');

        if ($request->doctor_id) {
            $query->where('doctor_id', $request->doctor_id);
        }
        if ($request->date_from) {
            $query->where('appointment_date', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $query->where('appointment_date', '<=', $request->date_to);
        }

        $appointments = $query->orderBy('appointment_date', 'desc')->paginate(10)->withQueryString();
        $doctors = Doctor::with('user')->get();

        return view('admin.reports.index', compact('appointments', 'doctors'));
    }

    public function export(Request $request)
    {
        $query = Appointment::with(['doctor.user', 'doctor.specialization', 'patient.user', 'schedule', 'medicalRecord'])
            ->where('status', 'done');

        if ($request->doctor_id) {
            $query->where('doctor_id', $request->doctor_id);
        }
        if ($request->date_from) {
            $query->where('appointment_date', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $query->where('appointment_date', '<=', $request->date_to);
        }

        $appointments = $query->orderBy('appointment_date', 'desc')->get();
        $doctor = $request->doctor_id ? Doctor::with('user', 'specialization')->find($request->doctor_id) : null;

        $pdf = Pdf::loadView('admin.reports.pdf', compact('appointments', 'doctor', 'request'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-kunjungan-' . now()->format('Y-m-d') . '.pdf');
    }
}