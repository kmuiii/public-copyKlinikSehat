<?php
namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    private function doctorId(): int
    {
        return auth()->user()->doctor->id;
    }

    public function index(Request $request)
    {
        session(['schedules_url' => $request->fullUrl()]);
        $query = Schedule::where('doctor_id', $this->doctorId());
        if ($day = $request->day_of_week) {
            $query->where('day_of_week', $day);
        }
        $schedules = $query->paginate(10)->withQueryString();
        return view('doctor.schedules.index', compact('schedules'));
    }

    public function create()
    {
        return view('doctor.schedules.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'day_of_week' => 'required|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'start_time'  => 'required|date_format:H:i',
            'end_time'    => 'required|date_format:H:i|after:start_time',
            'quota'       => 'required|integer|min:1|max:50',
        ]);

        // Validasi overlap
        $this->validateNoOverlap($request, $this->doctorId());

        Schedule::create([
            'doctor_id'   => $this->doctorId(),
            'day_of_week' => $request->day_of_week,
            'start_time'  => $request->start_time . ':00',
            'end_time'    => $request->end_time . ':00',
            'quota'       => $request->quota,
            'is_active'   => $request->boolean('is_active', true),
        ]);

        return redirect(session('schedules_url', route('doctor.schedules.index')))
            ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Schedule $schedule)
    {
        abort_if($schedule->doctor_id !== $this->doctorId(), 403);
        return view('doctor.schedules.edit', compact('schedule'));
    }

    public function update(Request $request, Schedule $schedule)
    {
        abort_if($schedule->doctor_id !== $this->doctorId(), 403);

        $request->validate([
            'day_of_week' => 'required|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'start_time'  => 'required|date_format:H:i',
            'end_time'    => 'required|date_format:H:i|after:start_time',
            'quota'       => 'required|integer|min:1|max:50',
        ]);

        $this->validateNoOverlap($request, $this->doctorId(), $schedule->id);

        $schedule->update([
            'day_of_week' => $request->day_of_week,
            'start_time'  => $request->start_time . ':00',
            'end_time'    => $request->end_time . ':00',
            'quota'       => $request->quota,
            'is_active'   => $request->boolean('is_active'),
        ]);

        return redirect(session('schedules_url', route('doctor.schedules.index')))
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Schedule $schedule)
    {
        abort_if($schedule->doctor_id !== $this->doctorId(), 403);
        $schedule->delete();
        return back()->with('success', 'Jadwal berhasil dihapus.');
    }

    public function forceDelete($id)
    {
        $schedule = Schedule::withTrashed()->where('doctor_id', $this->doctorId())->findOrFail($id);
        $schedule->forceDelete();
        return back()->with('success', 'Jadwal dihapus permanen.');
    }

    private function validateNoOverlap(Request $request, int $doctorId, ?int $excludeId = null): void
    {
        $start = $request->start_time . ':00';
        $end   = $request->end_time . ':00';

        $query = Schedule::where('doctor_id', $doctorId)
            ->where('day_of_week', $request->day_of_week)
            ->where(function ($q) use ($start, $end) {
                $q->where(function ($q2) use ($start, $end) {
                    $q2->where('start_time', '<', $end)
                       ->where('end_time', '>', $start);
                });
            });

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        if ($query->exists()) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'start_time' => 'Jadwal ini bertabrakan (overlap) dengan jadwal yang sudah ada pada hari tersebut.',
            ]);
        }
    }
}