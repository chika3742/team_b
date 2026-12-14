<?php

namespace App\Http\Resources;

use App\Models\BookItem;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property Collection<int, BookItem> $resource
 */
class AvailabilityResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $facility = $this->resource->first()->currentFacility;

        return [
            'facility_id' => $facility->id,
            'facility_name' => $facility->name,
            'total_count' => $this->resource->count(),
            'available_count' => $this->resource->filter->isAvailable()->count(),
        ];
    }
}
