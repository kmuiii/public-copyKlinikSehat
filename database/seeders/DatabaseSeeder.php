<?php
namespace Database\Seeders;

use App\Models\User;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Specialization;
use App\Models\Schedule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@kliniksehat.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $specs = [
            'Umum', 'Anak', 'Gigi', 'Jantung', 'Kulit & Kelamin'
        ];
        $specializations = [];
        foreach ($specs as $spec) {
            $specializations[] = Specialization::create(['name' => $spec]);
        }

        $doctors_data = [
            ['Dr. Ahmad Fauzi, Sp.U',   'ahmad.fauzi@kliniksehat.id',   0, '100001', 'Dokter umum berpengalaman 10 tahun.', 100000],
            ['Dr. Sari Dewi, Sp.A',     'sari.dewi@kliniksehat.id',     1, '100002', 'Spesialis anak dengan pengalaman 8 tahun.', 150000],
            ['drg. Budi Santoso',       'budi.santoso@kliniksehat.id',  2, '100003', 'Dokter gigi konsultan.', 120000],
            ['Dr. Hendra W, Sp.JP',     'hendra.w@kliniksehat.id',      3, '100004', 'Spesialis jantung dan pembuluh darah.', 200000],
            ['Dr. Maya Lestari, Sp.KK', 'maya.lestari@kliniksehat.id',  4, '100005', 'Spesialis kulit dan kelamin.', 175000],
        ];

        $doctors = [];
        foreach ($doctors_data as $dd) {
            $user = User::create([
                'name' => $dd[0],
                'email' => $dd[1],
                'password' => Hash::make('password'),
                'role' => 'doctor',
                'email_verified_at' => now(),
            ]);
            $doctors[] = Doctor::create([
                'user_id' => $user->id,
                'specialization_id' => $specializations[$dd[2]]->id,
                'license_number' => $dd[3],
                'bio' => $dd[4],
                'consultation_fee' => $dd[5],
            ]);
        }

        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'];
        foreach ($doctors as $i => $doctor) {
            foreach (array_slice($days, 0, 3 + ($i % 3)) as $day) {
                Schedule::create([
                    'doctor_id' => $doctor->id,
                    'day_of_week' => $day,
                    'start_time' => '08:00:00',
                    'end_time' => '12:00:00',
                    'quota' => 10,
                    'is_active' => true,
                ]);
            }
            Schedule::create([
                'doctor_id' => $doctor->id,
                'day_of_week' => $days[$i % 5],
                'start_time' => '13:00:00',
                'end_time' => '17:00:00',
                'quota' => 8,
                'is_active' => true,
            ]);
        }

        $patients_data = [
            ['Budi Raharjo',    'budi.raharjo@email.com',    'L', '1990-05-15', '081234567890', 'Jl. Merdeka No.1'],
            ['Siti Aminah',     'siti.aminah@email.com',     'P', '1985-08-20', '081234567891', 'Jl. Sudirman No.5'],
            ['Eko Prasetyo',    'eko.prasetyo@email.com',    'L', '1995-03-10', '081234567892', 'Jl. Diponegoro No.3'],
            ['Rina Wahyuni',    'rina.wahyuni@email.com',    'P', '2000-11-25', '081234567893', 'Jl. Pahlawan No.7'],
            ['Doni Firmansyah', 'doni.firmansyah@email.com', 'L', '1978-07-04', '081234567894', 'Jl. Veteran No.9'],
        ];

        foreach ($patients_data as $i => $pd) {
            $user = User::create([
                'name' => $pd[0],
                'email' => $pd[1],
                'password' => Hash::make('password'),
                'role' => 'patient',
                'email_verified_at' => now(),
            ]);
            Patient::create([
                'user_id' => $user->id,
                'patient_code' => 'P-' . str_pad($i + 1, 5, '0', STR_PAD_LEFT),
                'birth_date' => $pd[3],
                'gender' => $pd[2],
                'phone' => $pd[4],
                'address' => $pd[5],
            ]);
        }
    }
}