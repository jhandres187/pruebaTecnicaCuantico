<?php

use App\Domain\Reservation\RefundCalculator;
use App\Domain\Reservation\ReservationPolicy;
use App\Domain\Reservation\ReservationService;
use App\Domain\Reservation\ReservationStatus;
use App\Models\Customer;
use App\Models\Professional;
use App\Models\Reservation;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

beforeEach(function () {
    $this->reservationService = new ReservationService(
        new ReservationPolicy(),
        new RefundCalculator()
    );

    $this->professional = Professional::create(['name' => 'Test Professional']);
    $this->customer = Customer::create(['name' => 'Test Customer']);
    $this->service = Service::create([
        'professional_id' => $this->professional->id,
        'name' => 'Test Service',
        'price' => 200,
        'duration_minutes' => 60,
        'non_refundable' => false,
    ]);
});

it('creates a reservation when the request meets business rules', function () {
    $startAt = Carbon::now('America/Bogota')->addHours(3);

    $reservation = $this->reservationService->create(
        $this->customer,
        $this->service,
        $this->professional,
        $startAt
    );

    expect($reservation)->toBeInstanceOf(Reservation::class);
    expect($reservation->status)->toBe(ReservationStatus::Active->value);
    expect($reservation->start_at->setTimezone('America/Bogota')->format('Y-m-d H:i:s'))->toBe($startAt->format('Y-m-d H:i:s'));
    expect($reservation->end_at->setTimezone('America/Bogota')->format('Y-m-d H:i:s'))->toBe($startAt->copy()->addMinutes($this->service->duration_minutes)->format('Y-m-d H:i:s'));
    expect($reservation->exists)->toBeTrue();
});

it('cancels a reservation and stores the refund amount', function () {
    $startAt = Carbon::now('America/Bogota')->addHours(30);

    $reservation = Reservation::create([
        'customer_id' => $this->customer->id,
        'professional_id' => $this->professional->id,
        'service_id' => $this->service->id,
        'status' => ReservationStatus::Active->value,
        'start_at' => $startAt,
        'end_at' => $startAt->copy()->addMinutes($this->service->duration_minutes),
    ]);

    $updated = $this->reservationService->cancel($reservation);

    expect($updated->status)->toBe(ReservationStatus::Cancelled->value);
    expect($updated->refund_amount)->toBe($this->service->price);
    expect($updated->cancelled_at)->not->toBeNull();
});

it('lists customer reservations inside a date range', function () {
    $first = Reservation::create([
        'customer_id' => $this->customer->id,
        'professional_id' => $this->professional->id,
        'service_id' => $this->service->id,
        'status' => ReservationStatus::Active->value,
        'start_at' => Carbon::parse('2026-06-16 10:00:00', 'America/Bogota'),
        'end_at' => Carbon::parse('2026-06-16 11:00:00', 'America/Bogota'),
    ]);

    Reservation::create([
        'customer_id' => $this->customer->id,
        'professional_id' => $this->professional->id,
        'service_id' => $this->service->id,
        'status' => ReservationStatus::Active->value,
        'start_at' => Carbon::parse('2026-07-01 10:00:00', 'America/Bogota'),
        'end_at' => Carbon::parse('2026-07-01 11:00:00', 'America/Bogota'),
    ]);

    $results = $this->reservationService->list(
        $this->customer,
        Carbon::parse('2026-06-15 00:00:00', 'America/Bogota'),
        Carbon::parse('2026-06-20 23:59:59', 'America/Bogota')
    );

    expect($results)->toHaveCount(1);
    expect($results->first()->id)->toBe($first->id);
});

it('throws when reservation does not meet business rules', function () {
    $startAt = Carbon::now('America/Bogota')->addMinutes(30);

    $this->expectException(LogicException::class);

    $this->reservationService->create(
        $this->customer,
        $this->service,
        $this->professional,
        $startAt
    );
});
