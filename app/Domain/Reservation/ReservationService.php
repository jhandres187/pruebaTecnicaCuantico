<?php

namespace App\Domain\Reservation;

use App\Models\Customer;
use App\Models\Professional;
use App\Models\Reservation;
use App\Models\Service;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Collection;

class ReservationService
{
    public function __construct(
        protected ReservationPolicy $policy,
        protected RefundCalculator $refundCalculator
    ) {
    }

    public function create(Customer $customer, Service $service, Professional $professional, DateTimeInterface $startAt): Reservation
    {
        $professional->reservations()
            ->where('status', ReservationStatus::Active->value)
            ->get();

        $startAt = Carbon::instance($startAt)->setTimezone('UTC');

        $reservation = new Reservation([
            'customer_id' => $customer->id,
            'service_id' => $service->id,
            'professional_id' => $professional->id,
            'status' => ReservationStatus::Active->value,
            'start_at' => $startAt,
            'end_at' => $startAt->copy()->addMinutes($service->duration_minutes),
        ]);

        if (! $this->policy->canCreate($reservation)) {
            throw new \LogicException('La reserva no cumple las reglas de negocio y no puede ser creada.');
        }

        $reservation->save();

        return $reservation;
    }

    public function cancel(Reservation $reservation): Reservation
    {
        $reservation->loadMissing(['service', 'customer']);

        $reservation->cancelled_at = Carbon::now();
        $reservation->status = ReservationStatus::Cancelled->value;
        $reservation->refund_amount = $this->refundCalculator->calculate($reservation);
        $reservation->save();

        return $reservation;
    }

    public function list(Customer $customer, DateTimeInterface $from, DateTimeInterface $to): Collection
    {
        return $customer->reservations()
            ->whereBetween('start_at', [Carbon::instance($from)->setTimezone('UTC'), Carbon::instance($to)->setTimezone('UTC')])
            ->get();
    }
}
