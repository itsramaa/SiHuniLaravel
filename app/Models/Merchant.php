<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Merchant extends Model
{
    use HasUuids, HasFactory;

    protected $table = 'merchants';

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'user_id',
        'subscription_id',
        'name',
        'slug',
        'email',
        'phone',
        'business_type',
        'tax_id',
        'address',
        'country_code',
        'timezone',
        'logo_url',
        'is_verified',
        'settings'
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'settings' => 'json',
        'country_code' => 'string',
        'timezone' => 'string',
        'business_type' => 'string'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->id = Str::uuid7();
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function properties(): HasMany
    {
        return $this->hasMany(Property::class, 'merchant_id', 'id');
    }

    public function tenants(): HasMany
    {
        return $this->hasMany(Tenant::class, 'merchant_id', 'id');
    }
}
