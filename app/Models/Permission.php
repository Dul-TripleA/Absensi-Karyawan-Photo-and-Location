<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $fillable = [
        'employee_code',
        'leave_type',
        'start_date',
        'end_date',
        'total_days',
        'reason',
        'replacement_employee',
        'emergency_contact',
        'emergency_address',
        'other_leave_type',
        'status',
        'checked_by',
        'approved_at',
        'rejection_reason',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'approved_at' => 'datetime',
    ];
}
