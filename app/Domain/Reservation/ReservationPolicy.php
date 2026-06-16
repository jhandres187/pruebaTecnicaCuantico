<?php

namespace App\Domain\Reservation;

use App\Models\Customer;
use App\Models\Professional;
use App\Models\Reservation;
use Carbon\Carbon;

class ReservationPolicy
{
    public function canCreate(Reservation $reservation): bool
    {
        return $this->hasValidTimeWindow($reservation)
            && $this->hasMinimumAdvanceNotice($reservation)
            && $this->professionalHasNoOverlappingReservation($reservation)
            && $this->customerHasFewerThanMaxActiveReservations($reservation);
    }

    protected function businessTimezone(): string
    {
        return 'America/Bogota';
    }

    protected function hasValidTimeWindow(Reservation $reservation): bool
    {
        if (! $reservation->start_at || ! $reservation->end_at) {
            return false;
        }

        $startAt = $reservation->start_at->copy()->setTimezone($this->businessTimezone());
        $endAt = $reservation->end_at->copy()->setTimezone($this->businessTimezone());

        if (! $startAt->lessThan($endAt)) {
            return false;
        }

        if (! $this->isAcceptableDay($startAt) || ! $this->isAcceptableDay($endAt)) {
            return false;
        }

        return $this->startWithinBusinessHours($startAt) && $this->endWithinBusinessHours($endAt);
    }

    protected function hasMinimumAdvanceNotice(Reservation $reservation): bool
    {
        $startAt = $reservation->start_at;

        if (! $startAt) {
            return false;
        }

        $now = Carbon::now($this->businessTimezone());
        $startAt = $startAt->copy()->setTimezone($this->businessTimezone());

        if (! $now->lessThan($startAt)) {
            return false;
        }

        return $now->diffInRealMinutes($startAt, false) >= 120;
    }

    protected function professionalHasNoOverlappingReservation(Reservation $reservation): bool
    {
        $professional = $this->resolveProfessional($reservation);

        if (! $professional) {
            return false;
        }

        return ! $professional->reservations()
            ->where('status', ReservationStatus::Active->value)
            ->when($reservation->exists, fn ($query) => $query->where('id', '<>', $reservation->id))
            ->where('start_at', '<', $reservation->end_at)
            ->where('end_at', '>', $reservation->start_at)
            ->exists();
    }

    protected function customerHasFewerThanMaxActiveReservations(Reservation $reservation): bool
    {
        $customer = $this->resolveCustomer($reservation);

        if (! $customer) {
            return false;
        }

        $activeCount = $customer->reservations()
            ->where('status', ReservationStatus::Active->value)
            ->when($reservation->exists, fn ($query) => $query->where('id', '<>', $reservation->id))
            ->count();

        return $activeCount < 3;
    }

    protected function resolveProfessional(Reservation $reservation): ?Professional
    {
        return $reservation->professional ?? Professional::find($reservation->professional_id);
    }

    protected function resolveCustomer(Reservation $reservation): ?Customer
    {
        return $reservation->customer ?? Customer::find($reservation->customer_id);
    }

    protected function isAcceptableDay(\DateTimeInterface $date): bool
    {
        if ($date->format('N') === '7') {
            return false;
        }

        return ! in_array($date->format('Y-m-d'), $this->holidayDates(), true);
    }

    protected function holidayDates(): array
    {
        return [
            '2026-01-01',
            '2026-01-12',
            '2026-04-02',
            '2026-04-03',
            '2026-05-01',
            '2026-05-18',
            '2026-06-08',
            '2026-06-15',
            '2026-07-20',
            '2026-08-07',
            '2026-08-17',
            '2026-10-12',
            '2026-11-02',
            '2026-11-16',
            '2026-12-08',
            '2026-12-25',
        ];
    }

    protected function startWithinBusinessHours(\DateTimeInterface $date): bool
    {
        return (int) $date->format('G') >= 7 && (int) $date->format('G') < 19;
    }

    protected function endWithinBusinessHours(\DateTimeInterface $date): bool
    {
        $hour = (int) $date->format('G');
        $minute = (int) $date->format('i');
        $second = (int) $date->format('s');

        return $hour < 19 || ($hour === 19 && $minute === 0 && $second === 0);
    }
}
