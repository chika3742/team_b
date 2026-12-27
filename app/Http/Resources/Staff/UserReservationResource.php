<?php

namespace App\Http\Resources\Staff;

use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Reservation
 */
class UserReservationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'book' => $this->book->only(['id', 'title']),
            'receive_facility' => $this->receiveFacility->only(['id', 'name']),
            'reserved_at' => $this->reserved_at,
        ];
    }
}
