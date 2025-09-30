<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barber extends Model
{
  protected $fillable = [
    'id',    
    'name',
        'email',
        'password',
         'specialization',
    ];

    public function services()
    {
        return $this->hasMany(Service::class);
    }
}
