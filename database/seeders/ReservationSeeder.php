<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Facility;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReservationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::query()->firstOrFail();
        $books = Book::query()->limit(3)->get();
        $facilities = Facility::query()->limit(3)->get();

        if ($books->count() < 3 || $facilities->isEmpty()) {
            throw new \RuntimeException(
                'ReservationSeeder requires at least three books and one facility. Run BookSeeder and FacilitySeeder first.'
            );
        }

        $reservedAt = now()->subDays(2);
        $notifiedItem = $books[1]->items()->firstOrFail();
        $receivedItem = $books[2]->items()->firstOrFail();

        Reservation::factory()->create([
            'user_id' => $user->id,
            'book_id' => $books[0]->id,
            'receive_facility_id' => $facilities[0]->id,
            'reserved_at' => $reservedAt,
        ]);

        Reservation::factory()->notified()->create([
            'user_id' => $user->id,
            'book_id' => $books[1]->id,
            'receive_facility_id' => $notifiedItem->current_facility_id,
            'book_item_id' => $notifiedItem->id,
            'reserved_at' => $reservedAt,
        ]);

        Reservation::factory()->received()->create([
            'user_id' => $user->id,
            'book_id' => $books[2]->id,
            'receive_facility_id' => $receivedItem->current_facility_id,
            'book_item_id' => $receivedItem->id,
            'reserved_at' => $reservedAt,
            'notified_at' => now()->subDay(),
            'received_at' => now(),
        ]);
    }
}
