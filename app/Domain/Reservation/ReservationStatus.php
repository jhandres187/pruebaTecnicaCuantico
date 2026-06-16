<?php

namespace App\Domain\Reservation;

enum ReservationStatus: string
{
    case Active = 'Active';
    case Cancelled = 'Cancelled';
}
