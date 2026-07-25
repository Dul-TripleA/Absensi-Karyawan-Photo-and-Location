<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeaveApproval extends Model
{
    protected $table = 'leave_approvals';
    
    protected $fillable = [

        'leave_request_id',
        'approver_id',
        'step',
        'status',
        'note',
        'approved_at'

    ];

    protected $casts=[

        'approved_at'=>'datetime'

    ];

    public function leaveRequest()
    {
        return $this->belongsTo(LeaveRequest::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class,'approver_id');
    }
}