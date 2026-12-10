<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarModel extends Model
{
    protected $fillable = [ 
        'manufacturer_id', 
        'name'
    ];

    public function cars()
    {
        return $this->hasMany(Car::class);
    }

    public function manufacturer()
    {
        return $this->belongsTo(Manufacturer::class);
    }
}

