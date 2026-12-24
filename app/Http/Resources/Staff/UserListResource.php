<?php

namespace App\Http\Resources\Staff;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin User
 */
class UserListResource extends JsonResource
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
            'user_card_id' => $this->user_card_id,
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'reservation_count' => $this->whenCounted('activeReservations'),
        ];
    }
}
