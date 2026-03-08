<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dessert extends Model
{
    use HasFactory;

    protected $table = 'desserts';

    protected $fillable = [
        'name',
        'category',
        'description',
        'price',
        'stock',
        'flavor',
        'size',
        'calories',
        'is_available',
        'image',
        'production_date',
        'expiry_date',
        'origin',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
        'calories' => 'integer',
        'is_available' => 'boolean',
        'production_date' => 'date',
        'expiry_date' => 'date',
    ];
}