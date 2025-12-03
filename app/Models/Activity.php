<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Activity extends Model
{
    protected $fillable = [
        'type',
        'matter_id',
        'user_id',
        'date',
        'description',
        'billable',
        'hours',
        'amount',
        'tax',
        'category',
    ];

    protected $casts = [
        'date' => 'date',
        'billable' => 'boolean',
        'hours' => 'decimal:2',
        'amount' => 'decimal:2',
        'tax' => 'decimal:2',
    ];

    public function matter(): BelongsTo
    {
        return $this->belongsTo(Matter::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function billItems(): HasMany
    {
        return $this->hasMany(BillItem::class);
    }
}
