<?php

namespace Database\Seeders;

use App\Enums\BookItemStatus;
use App\Models\BookItem;
use App\Models\Loan;
use App\Models\User;
use Database\Factories\LoanFactory;
use Illuminate\Database\Seeder;

class LoanSeeder extends Seeder
{
    /**
     * Seed returned, active, and overdue loans.
     *
     * Requires users and BookSeeder to run first.
     */
    public function run(): void
    {
        $users = User::all();
        $items = BookItem::all()->shuffle();

        foreach ($items->take(5) as $item) {
            Loan::factory()->returned()->create([
                'book_item_id' => $item->id,
                'user_id' => $users->random()->id,
            ]);
        }

        foreach ($items->slice(5, 4)->values() as $index => $item) {
            Loan::factory()
                ->when($index === 0, fn (LoanFactory $factory) => $factory->overdue())
                ->create([
                    'book_item_id' => $item->id,
                    'user_id' => $users->random()->id,
                ]);

            $item->update(['status' => BookItemStatus::OnLoan]);
        }
    }
}
