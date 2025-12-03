<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Matter extends Model
{
    protected $fillable = [
        'matter_number',
        'title',
        'practice_area',
        'stage',
        'status',
        'client_id',
        'responsible_lawyer_id',
        'description',
        'opened_date',
        'closed_date',
        'created_by',
    ];

    protected $casts = [
        'opened_date' => 'date',
        'closed_date' => 'date',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Contact::class, 'client_id');
    }

    public function responsibleLawyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsible_lawyer_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function calendarEvents(): HasMany
    {
        return $this->hasMany(CalendarEvent::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    public function bills(): HasMany
    {
        return $this->hasMany(Bill::class);
    }
}
