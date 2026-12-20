<?php

namespace App\Http\Resources;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Book
 */
class BookResource extends JsonResource
{
    /**
     * The key the book is wrapped in, in place of "data".
     *
     * @var string
     */
    public static $wrap = 'book';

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
            'image_url' => $this->image_url,
            'material_type' => $this->material_type,
            'author' => $this->author,
            'publisher' => $this->publisher,
            'isbn' => $this->isbn,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'available_count' => $this->whenHas('available_count'),
            'waiting_count' => $this->whenCounted('waitingReservations'),
            'availability' => $this->whenLoaded('items', fn () => AvailabilityResource::collection(
                $this->items->groupBy('current_facility_id')->sortKeys()->values(),
            )),
        ];
    }
}
