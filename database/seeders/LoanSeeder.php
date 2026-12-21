<?php

namespace Database\Seeders;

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
        }

        // 職員トップの「返却期限間近」で、1人が何冊も過ぎている表示と、1冊だけの表示を確かめるため
        $yamada = User::factory()->create(['user_card_id' => '1000101', 'name' => '山田 太郎', 'email' => 'yamada@example.com']);
        $sato = User::factory()->create(['user_card_id' => '1000102', 'name' => '佐藤 花子', 'email' => 'sato@example.com']);
        $overdueLoans = [[$yamada, 7], [$yamada, 3], [$yamada, 1], [$sato, 5]];

        foreach ($items->slice(9, count($overdueLoans))->values() as $index => $item) {
            [$user, $daysOverdue] = $overdueLoans[$index];

            Loan::factory()->create([
                'book_item_id' => $item->id,
                'user_id' => $user->id,
                'loan_date' => now()->subDays(14 + $daysOverdue),
            ]);
        }
    }
}
