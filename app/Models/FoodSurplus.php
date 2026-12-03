<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FoodSurplus extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'quantity',
        'unit',
        'expired_at',
        'location',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'expired_at' => 'date',
            'quantity' => 'integer',
        ];
    }
}