<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;
    
    protected $fillable = ['description', 'model', 'produced_on', 'image', 'mf_id'];

    public function manufacturer()
    {
        return $this->belongsTo(Mf::class, 'mf_id');
    }
}
