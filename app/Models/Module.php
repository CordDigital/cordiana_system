<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'status',
        'created_by',
        'updated_by',
    ];

    public function plans(): BelongsToMany
    {
        return $this->belongsToMany(Plan::class, 'module_plan', 'module_id', 'plan_id');
    }
}
