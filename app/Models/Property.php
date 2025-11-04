<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Property extends Model
{
    use HasUuids, HasFactory;

    protected $table = 'properties';

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'merchant_id',
        'name',
        'address',
        'city',
        'postal_code',
        'property_type',
        'total_units',
        'latitude',
        'longitude',
        'contact_phone',
        'contact_email',
        'status'
    ];

    protected $casts = [
        'total_units' => 'integer',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'property_type' => 'string',
        'status' => 'string'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->id = Str::uuid7();
        });
    }

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class, 'property_id', 'id');
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class, 'property_id', 'id');
    }
}
