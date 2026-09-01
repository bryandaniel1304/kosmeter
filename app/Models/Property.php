<?php

namespace App\Models;

use Database\Factories\PropertyFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Property extends Model
{
    /** @use HasFactory<PropertyFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'electricity_rate',
        'water_rate',
        'currency_note',
    ];

    protected function casts(): array
    {
        return [
            'electricity_rate' => 'decimal:2',
            'water_rate' => 'decimal:2',
        ];
    }

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }

    public function charges(): HasMany
    {
        return $this->hasMany(Charge::class);
    }
}
