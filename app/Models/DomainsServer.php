<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DomainsServer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'start_date',
        'expiration_date',
        'domain_ownership',
        'domain_amount',
        'phone',
        'client_id',
        'server_ownership',
        'server_expiration',
        'server_amount',
    ];

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }
}
