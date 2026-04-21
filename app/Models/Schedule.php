<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Schedule extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'doctor_id', 'day_of_week', 'start_time', 'end_time', 'quota', 'is_active'
    ];

    protected $casts = ['is_active' => 'boolean'];

    const DAYS = [
        'monday' => 'Senin',
        'tuesday' => 'Selasa',
        'wednesday' => 'Rabu',
        'thursday' => 'Kamis',
        'friday' => 'Jumat',
        'saturday' => 'Sabtu',
        'sunday' => 'Minggu',
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function getDayLabelAttribute()
    {
        return self::DAYS[$this->day_of_week] ?? $this->day_of_week;
    }

    public function getTimeRangeAttribute()
    {
        return substr($this->start_time, 0, 5) . ' - ' . substr($this->end_time, 0, 5);
    }

    /**
     * Hitung slot yang sudah terpakai pada tanggal tertentu
     */
    public function bookedCount(string $date): int
    {
        return $this->appointments()
            ->where('appointment_date', $date)
            ->whereNotIn('status', ['cancelled', 'no_show'])
            ->count();
    }

    public function isAvailable(string $date): bool
    {
        return $this->is_active && $this->bookedCount($date) < $this->quota;
    }
}