<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Tenant extends Model
{
    use HasUuids, HasFactory;

    protected $table = 'tenants';

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'merchant_id',
        'user_id',
        'full_name',
        'id_card_number', 
        'id_card_photo_url',
        'date_of_birth',
        'gender',
        'occupation',
        'emergency_contact_name',
        'emergency_contact_phone',
        'emergency_contact_relation',
        'status',
        'address',
        'city',
        'country',
        'postal_code'
    ];

    protected $dates = [
        'date_of_birth',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'status' => 'string',
        'gender' => 'string'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->id = Str::uuid7();
        });
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class, 'tenant_id', 'id');
    }
}
