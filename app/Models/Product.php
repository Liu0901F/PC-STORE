<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Chỉ định bảng nếu cần (Dự án cũ dùng bảng products)
    protected $table = 'products';

    protected $fillable = [
        'name',
        'id_type',
        'description',
        'unit_price',
        'promotion_price',
        'image',
        'unit',
        'new'
    ];

    public function type_products()
    {
        return $this->belongsTo(ProductType::class, 'id_type');
    }
}
