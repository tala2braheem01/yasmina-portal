<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Policy extends Model
{
protected $fillable = [
    'user_id',
    'customer_name',
    'customer_email',
    'customer_phone',
    'short_address',
    'unit_number',
    'property_cost',
    'contents_cost',
    'insurance_provider',
    'premium',
    'yasmina_policy_id',
    'payment_link',
    'status',
    'personal_details',
    'building_details',
    'address',
    'iban',
    'start_date',
    'policy_url',
    'invoice_url',
    'provider_policy_id',
    'documents',
];

protected $hidden = [
    'iban',
];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected function casts(): array
{
    return [
        'personal_details' => 'array',
        'building_details' => 'array',
        'address' => 'array',
        'start_date' => 'date',
        'documents' => 'array',
    ];
}
}