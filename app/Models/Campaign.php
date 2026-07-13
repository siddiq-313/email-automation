<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Campaign extends Model
{
    protected $fillable = [
        'name',
        'subject',
        'body',
        'interval_minutes',
        'status',

        'current_recipient_index',
        'total_recipients',
        'sent_count',
        'failed_count',

        'next_send_at',
        'last_processed_recipient_id',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'next_send_at' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function recipients(): HasMany
    {
        return $this->hasMany(Recipient::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(EmailLog::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function pendingRecipients()
    {
        return $this->recipients()
            ->where('status', 'pending');
    }

    public function sentRecipients()
    {
        return $this->recipients()
            ->where('status', 'sent');
    }

    public function failedRecipients()
    {
        return $this->recipients()
            ->where('status', 'failed');
    }

    /*
    |--------------------------------------------------------------------------
    | Lifecycle Hooks
    |--------------------------------------------------------------------------
    */

    protected static function boot(): void
    {
        parent::boot();

        // Explicitly delete related recipients and logs on campaign deletion.
        // This is a safety net on top of the DB-level cascadeOnDelete() constraint,
        // ensuring data is always cleaned up regardless of the database engine.
        static::deleting(function (Campaign $campaign) {
            $campaign->logs()->delete();
            $campaign->recipients()->delete();
        });
    }

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function isReady(): bool
    {
        return $this->status === 'ready';
    }

    public function isRunning(): bool
    {
        return $this->status === 'running';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }
}