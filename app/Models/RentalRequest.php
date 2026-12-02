<?php

namespace App\Models;

use Database\Factories\RentalRequestFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RentalRequest extends Model
{
    /** @use HasFactory<RentalRequestFactory> */
    use HasFactory;

    public const STATUSES = ['pending', 'accepted', 'rejected', 'cancelled'];

    protected $fillable = [
        'property_id',
        'tenant_id',
        'move_in_date',
        'duration_months',
        'message',
        'status',
        'landlord_note',
        'decided_at',
    ];

    protected function casts(): array
    {
        return [
            'property_id' => 'integer',
            'tenant_id' => 'integer',
            'move_in_date' => 'date',
            'duration_months' => 'integer',
            'decided_at' => 'datetime',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUSES[0];
    }
}
