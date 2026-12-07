<?php

namespace App\Models;

use Database\Factories\PropertyFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Property extends Model
{
    /** @use HasFactory<PropertyFactory> */
    use HasFactory;

    public const TYPES = ['room', 'apartment', 'house'];

    public const FURNISHINGS = ['unfurnished', 'partly', 'fully'];

    public const GENDER_PREFERENCES = ['any', 'male only', 'female only'];

    public const STATUSES = ['available', 'rented'];

    protected $fillable = [
        'landlord_id',
        'title',
        'description',
        'type',
        'price_per_month',
        'state',
        'city',
        'area',
        'bedrooms',
        'bathrooms',
        'furnishing',
        'gender_preference',
        'available_from',
        'status',
        'is_verified',
        'rejection_reason',
        'is_sample',
        'check_phone_confirmed',
        'check_photos_original',
        'check_ownership_sighted',
        'verified_by',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'landlord_id' => 'integer',
            'price_per_month' => 'decimal:2',
            'available_from' => 'date',
            'is_verified' => 'boolean',
            'is_sample' => 'boolean',
            'check_phone_confirmed' => 'boolean',
            'check_photos_original' => 'boolean',
            'check_ownership_sighted' => 'boolean',
            'verified_by' => 'integer',
            'verified_at' => 'datetime',
        ];
    }

    public function landlord(): BelongsTo
    {
        return $this->belongsTo(User::class, 'landlord_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(ListingReport::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class)->orderBy('sort_order');
    }

    public function firstImage(): ?PropertyImage
    {
        return $this->images->first();
    }

    public function rentalRequests(): HasMany
    {
        return $this->hasMany(RentalRequest::class);
    }

    /**
     * Listing fields that require re-verification when changed.
     */
    public const VERIFICATION_FIELDS = ['title', 'price_per_month', 'type', 'state', 'city', 'area'];

    /**
     * Checklist columns an admin must confirm before approving a listing.
     */
    public const VERIFICATION_CHECKS = ['check_phone_confirmed', 'check_photos_original', 'check_ownership_sighted'];

    /**
     * True when this update changes a field that requires re-verification.
     */
    public function changesRequireReverification(array $attributes): bool
    {
        foreach (self::VERIFICATION_FIELDS as $field) {
            if (array_key_exists($field, $attributes) && (string) $this->{$field} !== (string) $attributes[$field]) {
                return true;
            }
        }

        return false;
    }

    /**
     * True when every checklist column has been ticked.
     */
    public function hasAllVerificationChecks(): bool
    {
        foreach (self::VERIFICATION_CHECKS as $check) {
            if (! $this->{$check}) {
                return false;
            }
        }

        return true;
    }

    /**
     * Clear the verification checklist and who/when verified it.
     */
    public function resetVerificationChecks(): void
    {
        $this->fill(array_fill_keys(self::VERIFICATION_CHECKS, false));
        $this->verified_by = null;
        $this->verified_at = null;
    }
}
