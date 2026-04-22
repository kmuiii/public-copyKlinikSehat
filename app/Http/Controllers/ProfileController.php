<?php
namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();
        $doctor  = $user->isDoctor()  ? $user->doctor?->load('specialization')  : null;
        $patient = $user->isPatient() ? $user->patient  : null;
        return view('profile.edit', compact('user', 'doctor', 'patient'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $request->validate([
            'name'  => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->fill($request->only('name', 'email'));
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }
        $user->save();

        // Update data tambahan pasien
        if ($user->isPatient() && $user->patient) {
            $request->validate([
                'birth_date' => 'nullable|date|before:today',
                'gender'     => 'nullable|in:L,P',
                'phone'      => 'nullable|string|max:20',
                'address'    => 'nullable|string|max:500',
            ]);
            $user->patient->update($request->only(['birth_date', 'gender', 'phone', 'address']));
        }

        // Update bio & foto dokter
        if ($user->isDoctor() && $user->doctor) {
            $request->validate([
                'bio'   => 'nullable|string',
                'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);
            $data = ['bio' => $request->bio];
            if ($request->hasFile('photo')) {
                if ($user->doctor->photo) {
                    Storage::disk('public')->delete($user->doctor->photo);
                }
                $data['photo'] = $request->file('photo')->store('doctors', 'public');
            }
            $user->doctor->update($data);
        }

        return redirect()->route('profile.edit')->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', Rules\Password::min(8)],
        ]);

        $request->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('profile.edit')->with('success', 'Password berhasil diubah.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();
        Auth::logout();
        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}