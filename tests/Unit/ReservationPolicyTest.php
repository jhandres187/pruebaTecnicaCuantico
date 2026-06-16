<?php

use App\Domain\Reservation\ReservationPolicy;
use App\Domain\Reservation\ReservationStatus;
use App\Models\Customer;
use App\Models\Professional;
use App\Models\Reservation;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

function localBogotaTime(string $dateTime): Carbon
{
    return Carbon::parse($dateTime, 'America/Bogota')->setTimezone('UTC');
}

beforeEach(function () {
    $this->policy = new ReservationPolicy();
    $this->professional = Professional::create(['name' => 'Test Professional']);
    $this->customer = Customer::create(['name' => 'Test Customer']);
    $this->service = Service::create([
        'professional_id' => $this->professional->id,
        'name' => 'Test Service',
        'price' => 100,
        'duration_minutes' => 60,
        'non_refundable' => false,
    ]);
});

it('allows reservations inside business hours from monday to saturday', function () {
    $reservation = Reservation::make([
        'customer_id' => $this->customer->id,
        'professional_id' => $this->professional->id,
        'service_id' => $this->service->id,
        'status' => ReservationStatus::Active->value,
        'start_at' => localBogotaTime('2026-06-16 10:00:00'),
        'end_at' => localBogotaTime('2026-06-16 11:00:00'),
    ]);

    expect($this->policy->canCreate($reservation))->toBeTrue();
});

it('rejects reservations on sunday', function () {
    $reservation = Reservation::make([
        'customer_id' => $this->customer->id,
        'professional_id' => $this->professional->id,
        'service_id' => $this->service->id,
        'status' => ReservationStatus::Active->value,
        'start_at' => localBogotaTime('2026-06-15 10:00:00'),
        'end_at' => localBogotaTime('2026-06-15 11:00:00'),
    ]);

    expect($this->policy->canCreate($reservation))->toBeFalse();
});

it('rejects reservations on colombian holidays', function () {
    $reservation = Reservation::make([
        'customer_id' => $this->customer->id,
        'professional_id' => $this->professional->id,
        'service_id' => $this->service->id,
        'status' => ReservationStatus::Active->value,
        'start_at' => localBogotaTime('2026-11-16 10:00:00'),
        'end_at' => localBogotaTime('2026-11-16 11:00:00'),
    ]);

    expect($this->policy->canCreate($reservation))->toBeFalse();
});

it('rejects reservations outside business hours', function () {
    $reservation = Reservation::make([
        'customer_id' => $this->customer->id,
        'professional_id' => $this->professional->id,
        'service_id' => $this->service->id,
        'status' => ReservationStatus::Active->value,
        'start_at' => localBogotaTime('2026-06-16 06:00:00'),
        'end_at' => localBogotaTime('2026-06-16 07:00:00'),
    ]);

    expect($this->policy->canCreate($reservation))->toBeFalse();
});

it('rejects reservations without at least two hours notice', function () {
    $startAt = Carbon::now('America/Bogota')->addHour()->setTimezone('UTC');

    $reservation = Reservation::make([
        'customer_id' => $this->customer->id,
        'professional_id' => $this->professional->id,
        'service_id' => $this->service->id,
        'status' => ReservationStatus::Active->value,
        'start_at' => $startAt,
        'end_at' => $startAt->copy()->addHour(),
    ]);

    expect($this->policy->canCreate($reservation))->toBeFalse();
});

it('rejects reservations when the professional already has an overlapping active reservation', function () {
    $existingStart = localBogotaTime('2026-06-16 10:00:00');
    Reservation::create([
        'customer_id' => $this->customer->id,
        'professional_id' => $this->professional->id,
        'service_id' => $this->service->id,
        'status' => ReservationStatus::Active->value,
        'start_at' => $existingStart,
        'end_at' => $existingStart->copy()->addHour(),
    ]);

    $reservation = Reservation::make([
        'customer_id' => $this->customer->id,
        'professional_id' => $this->professional->id,
        'service_id' => $this->service->id,
        'status' => ReservationStatus::Active->value,
        'start_at' => localBogotaTime('2026-06-16 10:30:00'),
        'end_at' => localBogotaTime('2026-06-16 11:30:00'),
    ]);

    expect($this->policy->canCreate($reservation))->toBeFalse();
});

it('rejects reservations when the customer already has three active reservations', function () {
    $startAt = localBogotaTime('2026-06-16 08:00:00');

    for ($i = 0; $i < 3; $i++) {
        Reservation::create([
            'customer_id' => $this->customer->id,
            'professional_id' => $this->professional->id,
            'service_id' => $this->service->id,
            'status' => ReservationStatus::Active->value,
            'start_at' => $startAt->copy()->addHours($i * 2),
            'end_at' => $startAt->copy()->addHours($i * 2 + 1),
        ]);
    }

    $reservation = Reservation::make([
        'customer_id' => $this->customer->id,
        'professional_id' => $this->professional->id,
        'service_id' => $this->service->id,
        'status' => ReservationStatus::Active->value,
        'start_at' => localBogotaTime('2026-06-16 14:00:00'),
        'end_at' => localBogotaTime('2026-06-16 15:00:00'),
    ]);

    expect($this->policy->canCreate($reservation))->toBeFalse();
});
