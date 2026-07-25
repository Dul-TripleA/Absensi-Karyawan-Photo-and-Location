<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalWorkflow extends Model
{
    protected $fillable=[

        'leave_type_id',
        'division_id',
        'step'

    ];

    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class);
    }

    public function division()
    {
        return $this->belongsTo(Division::class);
    }
}