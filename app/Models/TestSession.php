<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class TestSession extends Model
{
    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_COMPLETED = 'completed';

    protected $fillable = [
        'session_uuid',
        'user_id',
        'preferred_name',
        'gender',
        'work_situation',
        'family_context',
        'current_question_index',
        'status',
        'started_at',
        'completed_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'current_question_index' => 'integer',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (TestSession $session): void {
            if (empty($session->session_uuid)) {
                $session->session_uuid = (string) Str::uuid();
            }

            if (empty($session->started_at)) {
                $session->started_at = now();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'session_uuid';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(TestAnswer::class);
    }

    public function result(): HasOne
    {
        return $this->hasOne(TestResult::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(ReportPayment::class);
    }

    public function paidReportPayment(): HasOne
    {
        return $this->hasOne(ReportPayment::class)->where('status', ReportPayment::STATUS_PAID);
    }

    public function hasPaidPdfAccess(): bool
    {
        if ($this->relationLoaded('paidReportPayment')) {
            return $this->getRelation('paidReportPayment') !== null;
        }

        if ($this->relationLoaded('payments')) {
            return $this->payments->contains(
                fn (ReportPayment $payment): bool => $payment->isPaid()
            );
        }

        return $this->payments()
            ->where('status', ReportPayment::STATUS_PAID)
            ->exists();
    }

    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    public function isInProgress(): bool
    {
        return $this->status === self::STATUS_IN_PROGRESS;
    }
}
