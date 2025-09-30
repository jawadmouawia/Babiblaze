<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'barber_id',
        'name',
        'price',
        'duration',
    ];

    public function barber()
    {
        return $this->belongsTo(Barber::class);
    }
}
