<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Appointment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'schedule_id', 'doctor_id', 'patient_id', 'appointment_date',
        'queue_number', 'complaint', 'status'
    ];

    protected $casts = ['appointment_date' => 'date'];

    const STATUSES = [
        'booked'     => ['label' => 'Terdaftar',    'color' => 'secondary'],
        'checked_in' => ['label' => 'Check-in',     'color' => 'info'],
        'examined'   => ['label' => 'Sedang Diperiksa', 'color' => 'warning'],
        'done'       => ['label' => 'Selesai',      'color' => 'success'],
        'no_show'    => ['label' => 'Tidak Hadir',  'color' => 'dark'],
        'cancelled'  => ['label' => 'Dibatalkan',   'color' => 'danger'],
    ];

    public function schedule()   { return $this->belongsTo(Schedule::class); }
    public function doctor()     { return $this->belongsTo(Doctor::class); }
    public function patient()    { return $this->belongsTo(Patient::class); }
    public function medicalRecord() { return $this->hasOne(MedicalRecord::class); }

    public function getStatusLabelAttribute()
    {
        return self::STATUSES[$this->status]['label'] ?? $this->status;
    }

    public function getStatusColorAttribute()
    {
        return self::STATUSES[$this->status]['color'] ?? 'secondary';
    }

    /**
     * Generate nomor antrian: A-001, A-002, dst. reset per dokter per hari
     */
    public static function generateQueueNumber(int $doctorId, string $date): string
    {
        $last = self::where('doctor_id', $doctorId)
            ->where('appointment_date', $date)
            ->whereNotIn('status', ['cancelled'])
            ->max('queue_number');

        if (!$last) return 'A-001';

        $num = (int) substr($last, 2);
        return 'A-' . str_pad($num + 1, 3, '0', STR_PAD_LEFT);
    }
}