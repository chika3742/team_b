<?php

namespace App\Http\Controllers\Staff;

use App\Enums\BookStatus;
use App\Enums\MaterialType;
use App\Http\Controllers\Controller;
use App\Http\Resources\Staff\BookCollection;
use App\Models\Book;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BooksController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): BookCollection
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'material_type' => ['nullable', Rule::enum(MaterialType::class)],
            'facility_id' => ['nullable', 'integer'],
            'status' => ['nullable', Rule::enum(BookStatus::class)],
        ]);

        return new BookCollection(Book::query()
            ->when($validated['q'] ?? null, fn (Builder $query, string $keyword) => $query->search($keyword))
            ->when($validated['material_type'] ?? null, fn (Builder $query, string $materialType) => $query->where('material_type', $materialType))
            ->when($validated['facility_id'] ?? null, fn (Builder $query, string $facilityId) => $query->whereRelation('items', 'current_facility_id', $facilityId))
            ->when($validated['status'] ?? null, fn (Builder $query, string $status) => $status === BookStatus::Available->value
                ? $query->whereHas('availableItems')
                : $query->whereDoesntHave('availableItems'))
            ->with(['items.currentFacility', 'items.activeLoan', 'items.activeReservation'])
            ->withCount([
                'waitingReservations',
                'availableItems',
            ])
            ->paginate(20)
            ->withQueryString());
    }
}
