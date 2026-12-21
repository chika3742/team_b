<?php

namespace App\Actions;

use App\Models\Book;
use App\Models\Facility;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreateReservation
{
    /**
     * @throws ValidationException
     */
    public function create(
        User $targetUser,
        Book $book,
        Facility $receiveFacility,
        ?Carbon $reservedAt = null,
    ): Reservation {
        return DB::transaction(function () use ($targetUser, $book, $receiveFacility, $reservedAt) {
            User::query()
                ->whereKey($targetUser->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $lockedBook = Book::query()
                ->whereKey($book->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $alreadyReserved = Reservation::query()
                ->where('user_id', $targetUser->getKey())
                ->where('book_id', $lockedBook->getKey())
                ->whereNull('received_at')
                ->exists();

            if ($alreadyReserved) {
                throw ValidationException::withMessages([
                    'book_id' => 'この利用者は同じ図書を予約済みです。',
                ]);
            }

            return Reservation::create([
                'user_id' => $targetUser->getKey(),
                'book_id' => $lockedBook->getKey(),
                'receive_facility_id' => $receiveFacility->getKey(),
                'reserved_at' => $reservedAt ?? now(),
                'notified_at' => null,
                'received_at' => null,
            ]);
        });
    }
}
