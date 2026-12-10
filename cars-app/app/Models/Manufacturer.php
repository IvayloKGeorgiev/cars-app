<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Manufacturer extends Model
{
    protected $fillable = 
    [
        'name', 
        'founded_in'
    ];

    public function cars()
    {
        return $this->hasMany(Car::class);
    }

    public function carModels()
    {
        return $this->hasMany(CarModel::class);
    }


}


