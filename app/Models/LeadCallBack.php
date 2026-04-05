<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadCallBack extends Model
{
    use HasFactory;

    protected $fillable = [
        'lead_id',
        'description',
        'time',
        'user_id',
        'call_result'
    ];

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }


    public function getLeadCallBackUser()
    {
        return $this->hasOne('App\Models\User', 'id', 'user_id');
    }
}
