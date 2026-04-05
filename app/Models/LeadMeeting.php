<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadMeeting extends Model
{
    use HasFactory;

        protected $fillable = [
            'lead_id',
            'description',
            'time',
            'user_id',
            'meeting_result',
        ];

        public function lead()
        {
            return $this->belongsTo(Lead::class);
        }

        public function user()
        {
            return $this->belongsTo(User::class);
        }

        public function getLeadMeetingUser()
        {
            return $this->hasOne('App\Models\User', 'id', 'user_id');
        }
}
