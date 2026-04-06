<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mf extends Model
{
    protected $fillable = ['mf_name'];

    public function cars()
    {
        return $this->hasMany(Car::class, 'mf_id');
    }
}
