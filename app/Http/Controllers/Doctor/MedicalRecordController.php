<?php
namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\MedicalRecord;
use Illuminate\Http\Request;

class MedicalRecordController extends Controller
{
    private function doctorId(): int
    {
        return auth()->user()->doctor->id;
    }

    public function create(Appointment $appointment)
    {
        abort_if($appointment->doctor_id !== $this->doctorId(), 403);
        abort_if($appointment->medicalRecord, 404, 'Rekam medis sudah ada.');
        $appointment->load(['patient.user', 'schedule']);
        return view('doctor.medical-records.create', compact('appointment'));
    }

    public function store(Request $request, Appointment $appointment)
    {
        abort_if($appointment->doctor_id !== $this->doctorId(), 403);
        abort_if($appointment->medicalRecord, 422, 'Rekam medis sudah ada.');

        $request->validate([
            'diagnosis'    => 'required|string',
            'prescription' => 'nullable|string',
            'notes'        => 'nullable|string',
        ]);

        MedicalRecord::create([
            'appointment_id' => $appointment->id,
            'diagnosis'      => $request->diagnosis,
            'prescription'   => $request->prescription,
            'notes'          => $request->notes,
        ]);

        $appointment->update(['status' => 'done']);

        return redirect()->route('doctor.appointments.show', $appointment)
            ->with('success', 'Rekam medis berhasil disimpan.');
    }

    public function edit(MedicalRecord $record)
    {
        abort_if($record->appointment->doctor_id !== $this->doctorId(), 403);
        $record->load('appointment.patient.user');
        return view('doctor.medical-records.edit', compact('record'));
    }

    public function update(Request $request, MedicalRecord $record)
    {
        abort_if($record->appointment->doctor_id !== $this->doctorId(), 403);

        $request->validate([
            'diagnosis'    => 'required|string',
            'prescription' => 'nullable|string',
            'notes'        => 'nullable|string',
        ]);

        $record->update($request->only(['diagnosis', 'prescription', 'notes']));

        return redirect()->route('doctor.appointments.show', $record->appointment)
            ->with('success', 'Rekam medis berhasil diperbarui.');
    }
}