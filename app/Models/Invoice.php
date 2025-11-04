<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Invoice extends Model
{
    use HasUuids, HasFactory;

    protected $table = 'invoices';

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'invoice_number',
        'tenant_id',
        'contract_id', 
        'property_id',
        'billing_period_start',
        'billing_period_end',
        'issue_date',
        'due_date',
        'rent_amount',
        'utility_amount', 
        'other_charges',
        'late_fee',
        'discount_amount',
        'total_amount',
        'paid_amount',
        'status',
        'payment_method',
        'paid_at',
        'notes'
    ];

    protected $dates = [
        'billing_period_start',
        'billing_period_end', 
        'issue_date',
        'due_date',
        'paid_at',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'rent_amount' => 'decimal:2',
        'utility_amount' => 'decimal:2',
        'other_charges' => 'decimal:2', 
        'late_fee' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'status' => 'string',
        'payment_method' => 'string'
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

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class, 'contract_id', 'id');
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class, 'property_id', 'id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'invoice_id', 'id');
    }
}
