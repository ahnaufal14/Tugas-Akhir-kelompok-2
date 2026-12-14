<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Claim extends Model
{
    use HasFactory;

    protected $fillable = [
        'food_surplus_id',
        'penerima_id',
        'jumlah_klaim',
        'status_klaim',
        'tanggal_klaim',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_klaim' => 'integer',
            'tanggal_klaim' => 'datetime',
        ];
    }

    public function foodSurplus(): BelongsTo
    {
        return $this->belongsTo(FoodSurplus::class);
    }

    public function penerima(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penerima_id');
    }

    public function distribution(): HasOne
    {
        return $this->hasOne(Distribution::class);
    }
}
