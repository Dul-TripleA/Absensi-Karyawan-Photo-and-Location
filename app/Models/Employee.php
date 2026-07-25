<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'employee_code',
        'user_id',
        'division_id',
        'base_location',
        'phone',
        'join_date',
        'photo',
        'birth_date',
        'address',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'join_date' => 'date',
        'birth_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    /**
     * Relasi ke tabel users
     */
}
