<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Contract extends Model
{
    use HasUuids, HasFactory;

    protected $table = 'contracts';

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'tenant_id',
        'room_id',
        'property_id',
        'contract_number',
        'start_date',
        'end_date',
        'duration_months',
        'monthly_rent_agreed',
        'deposit_amount',
        'admin_fee',
        'contract_file_url',
        'digital_signature_status',
        'signed_at',
        'renewal_reminded_at',
        'status',
        'termination_reason'
    ];

    protected $dates = [
        'start_date',
        'end_date',
        'signed_at',
        'renewal_reminded_at',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'monthly_rent_agreed' => 'decimal:2',
        'deposit_amount' => 'decimal:2',
        'admin_fee' => 'decimal:2',
        'digital_signature_status' => 'string',
        'status' => 'string'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->id = Str::uuid7();
        });
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id', 'id');
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class, 'room_id', 'id');
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class, 'property_id', 'id');
    }
}
