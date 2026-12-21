<?php

namespace App\Http\Requests;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;

class StoreStaffReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === UserRole::Staff;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'user_card_id' => ['required', 'string', 'exists:users,user_card_id'],
            'identity_verified' => ['required', 'accepted'],
            'book_id' => ['required', 'integer', 'exists:books,id'],
            'receive_facility_id' => ['required', 'integer', 'exists:facilities,id'],
        ];
    }
}
