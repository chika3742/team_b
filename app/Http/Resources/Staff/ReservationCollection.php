<?php

namespace App\Http\Resources\Staff;

use Illuminate\Http\Resources\Json\ResourceCollection;

class ReservationCollection extends ResourceCollection
{
    /**
     * The key the reservations are wrapped in, in place of "data".
     *
     * @var string
     */
    public static $wrap = 'reservations';
}
