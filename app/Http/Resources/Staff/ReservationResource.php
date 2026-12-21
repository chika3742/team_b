<?php

namespace App\Http\Resources\Staff;

use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Reservation
 */
class ReservationResource extends JsonResource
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
            'user_name' => $this->user->name,
            'user_card_id' => $this->user->user_card_id,
            'book_title' => $this->book->title,
            'book_image_url' => $this->book->image_url,
            'receive_facility_name' => $this->receiveFacility->name,
            'status' => $this->status(),
        ];
    }
}
