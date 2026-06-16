<?php

namespace App\Domain\Reservation;

use App\Models\Reservation;

class RefundCalculator
{
    public function calculate(Reservation $reservation): int
    {
        $service = $reservation->service;

        if (! $service || $service->non_refundable) {
            return 0;
        }

        $cancelledAt = $reservation->cancelled_at;
        $startAt = $reservation->start_at;

        if (! $cancelledAt || ! $startAt) {
            return 0;
        }

        $minutesBeforeStart = $cancelledAt->diffInRealMinutes($startAt, false);

        if ($minutesBeforeStart <= 0) {
            return 0;
        }

        $hoursBeforeStart = $minutesBeforeStart / 60;
        $price = $service->price;
        $isPremium = $reservation->customer?->is_premium ?? false;

        if ($isPremium) {
            if ($hoursBeforeStart > 4) {
                return $price;
            }

            if ($hoursBeforeStart >= 1) {
                return (int) round($price * 0.5);
            }

            return 0;
        }

        if ($hoursBeforeStart > 24) {
            return $price;
        }

        if ($hoursBeforeStart >= 4) {
            return (int) round($price * 0.5);
        }

        return 0;
    }
}
