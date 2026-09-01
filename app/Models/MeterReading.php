<?php

namespace App\Models;

use Database\Factories\MeterReadingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MeterReading extends Model
{
    /** @use HasFactory<MeterReadingFactory> */
    use HasFactory;

    protected $fillable = [
        'room_id',
        'period_label',
        'reading_value',
        'previous_value',
        'usage_value',
        'photo_path',
        'read_at',
        'source',
        'is_flagged',
        'flag_reason',
        'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
            'is_flagged' => 'boolean',
        ];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
