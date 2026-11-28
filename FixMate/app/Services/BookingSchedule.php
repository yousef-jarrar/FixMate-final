<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\RecurringAvailability;
use App\Models\User;
use App\Models\VendorService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class BookingSchedule
{
    public function durationMinutes(VendorService $offer): int
    {
        return max(5, (int) ($offer->duration_minutes ?: 60));
    }

    public function lockParticipants(array $participantIds): void
    {
        User::query()->whereKey($participantIds)->orderBy('id')->lockForUpdate()->get(['id']);
    }

    public function hasConflict(array $participantIds, string $date, string $start, string $end, ?int $approvingBookingId = null): bool
    {
        $query = $this->blockingBookings($participantIds)->overlapping($date, $start, $end);
        if ($approvingBookingId !== null) {
            // Older pending requests can overlap. Only the first can be approved.
            $query->whereKeyNot($approvingBookingId)->where('status', '!=', 'pending');
        }

        return $query->lockForUpdate()->exists();
    }

    public function findWindow(VendorService $offer, string $windowId, Carbon $start, Carbon $end): ?RecurringAvailability
    {
        $window = RecurringAvailability::whereKey($windowId)
            ->where('vendor_id', $offer->vendor_id)
            ->where('is_active', true)
            ->first();
        if (! $window || ! $start->isFuture() || ! $end->isSameDay($start)
            || $start->dayOfWeek !== (int) $window->day_of_week) {
            return null;
        }

        [$opens, $closes] = $this->windowBounds($window, $start);

        return $start->gte($opens) && $end->lte($closes) ? $window : null;
    }

    private function blockingBookings(array $participantIds): Builder
    {
        return Booking::query()->forScheduleParticipants($participantIds)->blockingSlot();
    }

    private function windowBounds(RecurringAvailability $window, Carbon $date): array
    {
        return [
            $date->copy()->setTimeFromTimeString($window->start_time),
            $date->copy()->setTimeFromTimeString($window->end_time),
        ];
    }

    public function availableDays(VendorService $vendorService, Carbon $firstDate, Carbon $lastDate, ?int $customerId): array
    {
        $durationMinutes = $this->durationMinutes($vendorService);

        $windows = RecurringAvailability::where('vendor_id', $vendorService->vendor_id)
            ->where('is_active', true)
            ->get()
            ->groupBy('day_of_week');

        $participants = $customerId ? [$vendorService->vendor_id, $customerId] : [$vendorService->vendor_id];
        $taken = $this->blockingBookings($participants)
            ->whereBetween('booking_date', [$firstDate, $lastDate])
            ->orderBy('start_time')
            ->get()
            ->groupBy(fn (Booking $booking) => $booking->booking_date->toDateString());

        $days = [];
        $nextMinute = now(Booking::SCHEDULE_TIMEZONE)->startOfMinute()->addMinute();

        for ($date = $firstDate->copy(); $date->lte($lastDate); $date = $date->copy()->addDay()) {
            $ranges = [];

            foreach ($windows->get($date->dayOfWeek, []) as $window) {
                [$windowStart, $windowEnd] = $this->windowBounds($window, $date);
                $cursor = $windowStart->ceilMinute()->max($nextMinute);
                $appendRange = function (Carbon $end) use (&$ranges, &$cursor, $durationMinutes, $window) {
                    $lastStart = $end->copy()->subMinutes($durationMinutes);
                    if ($cursor->lte($lastStart)) {
                        $ranges[] = ['from' => $cursor->format('H:i'), 'to' => $lastStart->format('H:i'), 'window' => $window->id];
                    }
                };

                foreach ($taken->get($date->toDateString(), []) as $booking) {
                    $start = $date->copy()->setTimeFromTimeString($booking->start_time);
                    if ($start->gte($windowEnd)) {
                        break;
                    }
                    $appendRange($start);
                    $cursor = $cursor->max($date->copy()->setTimeFromTimeString($booking->end_time)->ceilMinute());
                }
                $appendRange($windowEnd);
            }

            $days[] = [
                'date' => $date,
                'ranges' => $ranges,
            ];
        }

        return $days;
    }
}
