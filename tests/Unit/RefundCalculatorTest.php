<?php

use App\Domain\Reservation\RefundCalculator;
use App\Models\Customer;
use App\Models\Reservation;
use App\Models\Service;
use Carbon\Carbon;
use Tests\TestCase;

uses(TestCase::class);

test('non premium customers receive 100 percent refund when they cancel more than 24 hours before start', function () {
    $service = new Service(['price' => 100000, 'non_refundable' => false]);
    $customer = new Customer(['is_premium' => false]);
    $reservation = new Reservation([
        'start_at' => Carbon::now()->addHours(30),
        'cancelled_at' => Carbon::now(),
    ]);

    $reservation->setRelation('service', $service);
    $reservation->setRelation('customer', $customer);
    $calculator = new RefundCalculator();
    expect($calculator->calculate($reservation))->toBe(100000);
});

test('non premium customers receive 50 percent refund when they cancel between 24 and 4 hours before start', function () {
    $service = new Service(['price' => 100000, 'non_refundable' => false]);
    $customer = new Customer(['is_premium' => false]);
    $reservation = new Reservation([
        'start_at' => Carbon::now()->addHours(12),
        'cancelled_at' => Carbon::now(),
    ]);

    $reservation->setRelation('service', $service);
    $reservation->setRelation('customer', $customer);

    $calculator = new RefundCalculator();
    expect($calculator->calculate($reservation))->toBe(50000);
});

test('non premium customers receive no refund when they cancel less than 4 hours before start', function () {
    $service = new Service(['price' => 100000, 'non_refundable' => false]);
    $customer = new Customer(['is_premium' => false]);
    $reservation = new Reservation([
        'start_at' => Carbon::now()->addHours(3),
        'cancelled_at' => Carbon::now(),
    ]);

    $reservation->setRelation('service', $service);
    $reservation->setRelation('customer', $customer);

    $calculator = new RefundCalculator();
    expect($calculator->calculate($reservation))->toBe(0);
});

test('premium customers receive 100 percent refund when they cancel more than 4 hours before start', function () {
    $service = new Service(['price' => 100000, 'non_refundable' => false]);
    $customer = new Customer(['is_premium' => true]);
    $reservation = new Reservation([
        'start_at' => Carbon::now()->addHours(8),
        'cancelled_at' => Carbon::now(),
    ]);

    $reservation->setRelation('service', $service);
    $reservation->setRelation('customer', $customer);

    $calculator = new RefundCalculator();
    expect($calculator->calculate($reservation))->toBe(100000);
});

test('premium customers receive 50 percent refund when they cancel between 4 and 1 hours before start', function () {
    $service = new Service(['price' => 100000, 'non_refundable' => false]);
    $customer = new Customer(['is_premium' => true]);
    $reservation = new Reservation([
        'start_at' => Carbon::now()->addHours(2),
        'cancelled_at' => Carbon::now(),
    ]);

    $reservation->setRelation('service', $service);
    $reservation->setRelation('customer', $customer);

    $calculator = new RefundCalculator();
    expect($calculator->calculate($reservation))->toBe(50000);
});

test('premium customers receive no refund when they cancel less than 1 hour before start', function () {
    $service = new Service(['price' => 100000, 'non_refundable' => false]);
    $customer = new Customer(['is_premium' => true]);
    $reservation = new Reservation([
        'start_at' => Carbon::now()->addMinutes(30),
        'cancelled_at' => Carbon::now(),
    ]);

    $reservation->setRelation('service', $service);
    $reservation->setRelation('customer', $customer);

    $calculator = new RefundCalculator();
    expect($calculator->calculate($reservation))->toBe(0);
});

test('non refundable services always return zero refund regardless of premium status', function () {
    $service = new Service(['price' => 100000, 'non_refundable' => true]);
    $customer = new Customer(['is_premium' => true]);
    $reservation = new Reservation([
        'start_at' => Carbon::now()->addHours(48),
        'cancelled_at' => Carbon::now(),
    ]);

    $reservation->setRelation('service', $service);
    $reservation->setRelation('customer', $customer);

    $calculator = new RefundCalculator();
    expect($calculator->calculate($reservation))->toBe(0);
});
