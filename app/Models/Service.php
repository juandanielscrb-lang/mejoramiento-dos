<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    public function soldiers(){
        return $this->belongsToMany(Soldier::class, 'soldier_service');
    }
}
