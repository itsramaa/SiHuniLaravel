<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Room extends Model
{
    use HasUuids, HasFactory;

    protected $table = 'rooms';

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'property_id',
        'room_number',
        'floor_number',
        'room_type',
        'capacity',
        'size_sqm',
        'monthly_rent',
        'deposit_amount',
        'facilities',
        'occupancy_status',
        'last_occupied_date'
    ];

    protected $dates = [
        'last_occupied_date',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'floor_number' => 'integer',
        'capacity' => 'integer',
        'size_sqm' => 'decimal:2',
        'monthly_rent' => 'decimal:2',
        'deposit_amount' => 'decimal:2',
        'facilities' => 'array',
        'room_type' => 'string',
        'occupancy_status' => 'string'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->id = Str::uuid7();
        });
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class, 'property_id', 'id');
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class, 'room_id', 'id');
    }
}
