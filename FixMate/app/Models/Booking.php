<?php

namespace App\Models;

use App\Models\RecurringAvailability;
use App\Models\RefundRequest;
use App\Models\Review;
use App\Models\VendorService;
use App\Models\WalletTransaction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    public const SCHEDULE_TIMEZONE = 'Asia/Amman';

    public const SLOT_STEP_MINUTES = 30;

    public function scopeForScheduleParticipants(Builder $query, array $userIds): void
    {
        $query->where(fn (Builder $bookings) => $bookings->whereIn('customer_id', $userIds)
            ->orWhereHas('vendorService', fn (Builder $offers) => $offers->whereIn('vendor_id', $userIds)));
    }

    public function scopeOverlapping(Builder $query, string $date, string $start, string $end): void
    {
        $query->whereDate('booking_date', $date)->where('start_time', '<', $end)->where('end_time', '>', $start);
    }

    public function scopeBlockingSlot(\Illuminate\Database\Eloquent\Builder $query): void
    {
        $query->where(function ($bookings) {
            $bookings->whereIn('status', ['pending', 'confirmed', 'paid', 'in_progress', 'completed'])
                ->orWhere(function ($unpaid) {
                    $unpaid->whereIn('status', ['approved', 'awaiting_payment'])
                        ->where(fn ($deadline) => $deadline->whereNull('payment_deadline')
                            ->orWhere('payment_deadline', '>', now()));
                });
        });
    }

    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'customer_id',
        'vendor_service_id',
        'availability_id',
        'booking_date',
        'start_time',
        'end_time',
        'service_name',
        'service_description',
        'visit_area',
        'visit_latitude',
        'visit_longitude',
        'visit_notes',
        'original_price',
        'deposit_amount',
        'status',
        'approved_at',
        'payment_deadline',
        'completed_at',
        'objection_deadline',
        'cancelled_at',
        'cancelled_by',
        'cancellation_penalty',
        'cancellation_refund_amount',
        'cancellation_platform_share',
    ];

    protected $hidden = ['visit_latitude', 'visit_longitude', 'visit_notes'];

    protected $casts = [
        'booking_date' => 'date',
        'deposit_amount' => 'decimal:2',
        'approved_at' => 'datetime',
        'payment_deadline' => 'datetime',
        'customer_completed_at' => 'datetime',
        'vendor_completed_at' => 'datetime',
        'completed_at' => 'datetime',
        'objection_deadline' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function acceptsCompletionConfirmation(): bool
    {
        return $this->isAwaitingCompletion() && $this->scheduledEnd()?->lte(now());
    }

    public function isAwaitingCompletion(): bool
    {
        return in_array($this->status, ['confirmed', 'paid', 'in_progress'], true)
            && $this->payment?->status === 'paid';
    }

    public function acceptsObjection(): bool
    {
        return ($this->status === 'completed' && $this->objection_deadline?->isFuture())
            || ($this->vendor_completed_at !== null && $this->acceptsCompletionConfirmation());
    }

    public function scheduledStart(): ?\Illuminate\Support\Carbon
    {
        return $this->booking_date?->copy()->shiftTimezone(self::SCHEDULE_TIMEZONE)->setTimeFromTimeString($this->start_time);
    }

    public function scheduledEnd(): ?\Illuminate\Support\Carbon
    {
        return $this->booking_date?->copy()->shiftTimezone(self::SCHEDULE_TIMEZONE)->setTimeFromTimeString($this->end_time);
    }

    public function canBeCancelled(): bool
    {
        if (! in_array($this->status, ['pending', 'awaiting_payment', 'approved', 'confirmed', 'paid'], true)
            || $this->customer_completed_at || $this->vendor_completed_at) {
            return false;
        }

        if ($this->deposit_amount !== null && $this->payment?->status === 'paid') {
            return $this->scheduledStart() !== null;
        }

        if (! $this->scheduledStart()?->isFuture()) {
            return false;
        }

        if ($this->payment?->status !== 'paid') {
            return true;
        }

        $paidAt = $this->payment->paid_at ?? $this->payment->created_at;

        return $paidAt !== null && now()->lte($paidAt->copy()->addHours(2));
    }

    public function isLateCancellation(): bool
    {
        return $this->scheduledStart()?->addHour()->lt(now()) ?? false;
    }

    public function acceptsNoShowReport(): bool
    {
        return $this->deposit_amount !== null && in_array($this->status, ['confirmed', 'paid'], true)
            && ! $this->vendor_completed_at && ! $this->customer_completed_at
            && $this->payment?->status === 'paid' && $this->isLateCancellation();
    }

    public function vendorService(): BelongsTo
    {
        return $this->belongsTo(VendorService::class, 'vendor_service_id');
    }

    public function availability(): BelongsTo
    {
        return $this->belongsTo(RecurringAvailability::class, 'availability_id');
    }

    public function cancelledByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class, 'booking_id');
    }

    public function remainingAmount(): float
    {
        return max(0, round((float) $this->original_price - (float) ($this->payment?->amount ?? 0), 2));
    }

    public function canPayBalance(): bool
    {
        return ! $this->trashed() && $this->status === 'completed' && $this->completed_at !== null
            && $this->payment?->status === 'paid' && $this->payment->balance_paid_at === null
            && $this->remainingAmount() > 0;
    }

    public function walletTransactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class, 'booking_id');
    }

    public function refundRequest(): HasOne
    {
        return $this->hasOne(RefundRequest::class, 'booking_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'booking_id');
    }
}
