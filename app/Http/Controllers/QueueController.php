<?php
namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\Request;

class QueueController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->date;

        $query = Doctor::with(['user', 'specialization']);

        if ($date) {
            $query->whereHas('appointments', fn($q) => $q->where('appointment_date', $date));
        } else {
            $query->has('appointments');
        }

        // Jika dokter yang login, hanya tampilkan antriannya sendiri
        if (auth()->check() && auth()->user()->isDoctor()) {
            $query->where('id', auth()->user()->doctor->id);
        } 
        // Jika selain dokter dan ada filter dokter dari dropdown
        elseif ($request->filled('doctor_id')) {
            $query->where('id', $request->doctor_id);
        }

        $doctors = $query->get();

        $queues = [];
        foreach ($doctors as $doctor) {
            $aptQuery = $doctor->appointments()
                ->with('patient.user')
                ->whereNotIn('status', ['cancelled'])
                ->orderBy('appointment_date')
                ->orderBy('queue_number');

            if ($date) {
                $aptQuery->where('appointment_date', $date);
            }

            $queues[$doctor->id] = $aptQuery->get();
        }

        $allDoctors = [];
        if (auth()->check() && !auth()->user()->isDoctor()) {
            $allDoctors = \App\Models\Doctor::with('user')->get();
        }

        return view('queue.index', compact('doctors', 'queues', 'date', 'allDoctors'));
    }
}