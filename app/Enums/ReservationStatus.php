<?php

namespace App\Enums;

enum ReservationStatus: string
{
    case Waiting = 'waiting';
    case Available = 'available';
    case Received = 'received';
}
