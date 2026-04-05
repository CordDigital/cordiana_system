<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeavePermission extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'used_hours',
        'remaining_hours',
        'month',
        'leave_reason',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }}
