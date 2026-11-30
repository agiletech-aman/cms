<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Engineer extends Model
{
    public const LEVELS = ['L1', 'L2'];

    protected $guarded = [];

    public function warehouses()
    {
        return $this->belongsToMany(User::class, 'engineer_warehouse', 'engineer_id', 'user_id');
    }
}
