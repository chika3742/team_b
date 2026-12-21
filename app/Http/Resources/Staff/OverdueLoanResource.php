<?php

namespace App\Http\Resources\Staff;

use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Loan
 */
class OverdueLoanResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'loan_id' => $this->id,
            'book_title' => $this->bookItem->book->title,
            'days_overdue' => (int) $this->due_date->startOfDay()->diffInDays(today()),
            'user_name' => $this->user->name,
            'user_card_id' => $this->user->user_card_id,
        ];
    }
}
