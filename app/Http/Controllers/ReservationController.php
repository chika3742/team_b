<?php

namespace App\Http\Controllers;

use App\Actions\CreateReservation;
use App\Http\Requests\StoreReservationRequest;
use App\Http\Requests\StoreStaffReservationRequest;
use App\Models\Book;
use App\Models\Facility;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

class ReservationController extends Controller
{
    public function store(StoreReservationRequest $request, CreateReservation $createReservation): RedirectResponse
    {
        $reservation = $createReservation->create(
            $request->user(),
            Book::findOrFail($request->integer('book_id')),
            Facility::findOrFail($request->integer('receive_facility_id')),
        );

        return back()
            ->with('status', '予約を登録しました。')
            ->with('reservation_position', $reservation->position);
    }

    public function storeForStaff(
        StoreStaffReservationRequest $request,
        CreateReservation $createReservation,
    ): RedirectResponse {
        $reservation = $createReservation->create(
            User::query()->where('user_card_id', $request->string('user_card_id')->toString())->firstOrFail(),
            Book::findOrFail($request->integer('book_id')),
            Facility::findOrFail($request->integer('receive_facility_id')),
        );

        return back()
            ->with('status', '利用者の代理予約を登録しました。')
            ->with('reservation_position', $reservation->position);
    }
}
