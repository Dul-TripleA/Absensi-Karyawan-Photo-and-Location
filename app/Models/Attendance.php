<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use HasFactory;

    // Menentukan nama tabel (opsional jika nama tabel sesuai jamak dari model)
    protected $table = 'attendances';

    // Daftarkan kolom yang boleh diisi secara massal (Mass Assignment)
    protected $fillable = [
        'user_id',
        'photo',
        'latitude',
        'longitude',
        'city_name',
        'notes',
        'check_in_time',
        'check_out_time',
        'id_work_type',
        'daily_report',
        'checkout_latitude',
        'checkout_longitude',
        'checkout_city',
        'status',
        'date',
        'country',
        'checkin_status',
        'checkout_status',
        'to_do'
    ];

    /**
     * Relasi Balik: Setiap data absen ini dimiliki oleh satu User (Karyawan)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}