<?php

namespace App\Http\Resources\Staff;

use App\Enums\BookStatus;
use App\Http\Resources\AvailabilityResource;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Book
 */
class BookResource extends JsonResource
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
            'title' => $this->title,
            'author' => $this->author,
            'image_url' => $this->image_url,
            'available_count' => $this->available_items_count,
            'waiting_count' => $this->waiting_reservations_count,
            'status' => $this->available_items_count > 0 ? BookStatus::Available : BookStatus::OnLoan,
            'availability' => AvailabilityResource::collection(
                $this->items->groupBy('current_facility_id')->sortKeys()->values(),
            ),
        ];
    }
}
