<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class soldier extends Model
{
    use HasFactory;

    public function armycorp(){
        return $this->belongsTo(Armycorp::class);
    }

    public function quarter(){
        return $this->belongsTo(Quarter::class);
    }

    public function company(){
        return $this->belongsTo(Company::class);
    }

    public function services(){
        return $this->belongsToMany(Service::class, 'soldier_service');
    }
}
