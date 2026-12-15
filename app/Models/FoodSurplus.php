<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    public function claims(): HasMany
    {
        return $this->hasMany(Claim::class);
    }
}
