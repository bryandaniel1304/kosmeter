<?php

namespace App\Models;

use Database\Factories\TenantFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tenant extends Model
{
    /** @use HasFactory<TenantFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'id_card_number',
        'emergency_contact',
        'note',
    ];

    public function leases(): HasMany
    {
        return $this->hasMany(Lease::class);
    }
}
