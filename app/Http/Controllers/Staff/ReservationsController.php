<?php

namespace App\Http\Controllers\Staff;

use App\Enums\ReservationStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\Staff\ReservationCollection;
use App\Models\Reservation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReservationsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): ReservationCollection
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['all', ...ReservationStatus::cases()])],
            'facility_id' => ['nullable', 'integer'],
        ]);

        $status = $validated['status'] ?? ReservationStatus::Waiting->value;

        return new ReservationCollection(Reservation::query()
            ->when($validated['q'] ?? null, fn (Builder $query, string $keyword) => $query->where(fn (Builder $query) => $query
                ->whereHas('book', fn (Builder $query) => $query
                    ->whereLike('title', "%{$keyword}%")
                    ->orWhereLike('author', "%{$keyword}%"))
                ->orWhereRelation('user', 'user_card_id', $keyword)))
            ->when($status !== 'all', fn (Builder $query) => $query->ofStatus(ReservationStatus::from($status)))
            ->when($validated['facility_id'] ?? null, fn (Builder $query, string $facilityId) => $query->where('receive_facility_id', $facilityId))
            ->with(['user', 'book', 'receiveFacility'])
            ->orderBy('reserved_at')
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString());
    }
}
