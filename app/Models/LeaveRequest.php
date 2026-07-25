<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeaveRequest extends Model
{
    protected $fillable = [

        'employee_code',
        'leave_type_id',
        'other_leave_type',
        'start_date',
        'end_date',
        'total_days',
        'replacement_employee',
        'emergency_contact',
        'emergency_address',
        'reason',
        'medical_attachment',
        'signature',
        'current_step',
        'status',

    ];

    protected $casts = [

        'start_date'=>'date',
        'end_date'=>'date',

    ];

    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class);
    }

    public function approvals()
    {
        return $this->hasMany(LeaveApproval::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class,'employee_code','employee_code');
    }
}