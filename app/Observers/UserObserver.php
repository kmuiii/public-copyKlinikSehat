<?php
namespace App\Observers;

use App\Models\User;
use App\Models\Patient;

class UserObserver
{
    public function created(User $user): void
    {
        if ($user->role === 'pasien') {
            $lastCode = Patient::max('patient_code') ?? 'P-00000';
            $num = (int) substr($lastCode, 2);
            Patient::create([
                'user_id' => $user->id,
                'patient_code' => 'P-' . str_pad($num + 1, 5, '0', STR_PAD_LEFT),
            ]);
        }
    }
}