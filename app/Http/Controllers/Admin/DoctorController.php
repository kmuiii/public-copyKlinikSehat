<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Specialization;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        session(['doctors_url' => $request->fullUrl()]);
        $query = Doctor::with(['user', 'specialization']);

        if ($search = $request->search) {
            $query->whereHas('user', fn($q) => $q->where('name', 'like', "%$search%"))
                  ->orWhereHas('specialization', fn($q) => $q->where('name', 'like', "%$search%"));
        }
        if ($spec = $request->specialization_id) {
            $query->where('specialization_id', $spec);
        }

        $doctors = $query->paginate(10)->withQueryString();
        $specializations = Specialization::all();
        return view('admin.doctors.index', compact('doctors', 'specializations'));
    }

    public function create()
    {
        $specializations = Specialization::all();
        return view('admin.doctors.create', compact('specializations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'               => 'required|string|max:100',
            'email'              => 'required|email|unique:users,email',
            'password'           => 'required|min:8',
            'specialization_id'  => 'required|exists:specializations,id',
            'license_number'     => 'required|string|max:30|unique:doctors,license_number',
            'bio'                => 'nullable|string',
            'consultation_fee'   => 'required|numeric|min:0',
            'photo'              => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => 'dokter',
                'email_verified_at' => now(),
            ]);

            $photoPath = null;
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('doctors', 'public');
            }

            Doctor::create([
                'user_id'            => $user->id,
                'specialization_id'  => $request->specialization_id,
                'license_number'     => $request->license_number,
                'bio'                => $request->bio,
                'consultation_fee'   => $request->consultation_fee,
                'photo'              => $photoPath,
            ]);
        });

        return redirect(session('doctors_url', route('admin.doctors.index')))
            ->with('success', 'Dokter berhasil ditambahkan.');
    }

    public function show(Doctor $doctor)
    {
        $doctor->load(['user', 'specialization', 'schedules']);
        return view('admin.doctors.show', compact('doctor'));
    }

    public function edit(Doctor $doctor)
    {
        $specializations = Specialization::all();
        return view('admin.doctors.edit', compact('doctor', 'specializations'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $request->validate([
            'name'               => 'required|string|max:100',
            'email'              => 'required|email|unique:users,email,' . $doctor->user_id,
            'specialization_id'  => 'required|exists:specializations,id',
            'license_number'     => 'required|string|max:30|unique:doctors,license_number,' . $doctor->id,
            'bio'                => 'nullable|string',
            'consultation_fee'   => 'required|numeric|min:0',
            'photo'              => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        DB::transaction(function () use ($request, $doctor) {
            $doctor->user->update(['name' => $request->name, 'email' => $request->email]);

            $data = $request->only(['specialization_id', 'license_number', 'bio', 'consultation_fee']);

            if ($request->hasFile('photo')) {
                if ($doctor->photo) Storage::disk('public')->delete($doctor->photo);
                $data['photo'] = $request->file('photo')->store('doctors', 'public');
            }

            $doctor->update($data);
        });

        return redirect(session('doctors_url', route('admin.doctors.index')))
            ->with('success', 'Data dokter berhasil diperbarui.');
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->delete();
        return back()->with('success', 'Dokter berhasil dihapus.');
    }

    public function forceDelete($id)
    {
        $doctor = Doctor::withTrashed()->findOrFail($id);
        if ($doctor->photo) Storage::disk('public')->delete($doctor->photo);
        $doctor->forceDelete();
        return back()->with('success', 'Dokter dihapus permanen.');
    }
}