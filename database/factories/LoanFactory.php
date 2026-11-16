<?php

namespace Database\Factories;

use App\Enums\BookItemStatus;
use App\Models\BookItem;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<Loan>
 */
class LoanFactory extends Factory
{
    /**
     * Define the model's default state: an active loan within its due date.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'book_item_id' => BookItem::factory()->state(['status' => BookItemStatus::OnLoan]),
            'user_id' => User::factory(),
            'loan_date' => fake()->dateTimeBetween('-13 days'),
            'due_date' => fn (array $attributes) => Carbon::parse($attributes['loan_date'])->addDays(14),
            'returned_date' => null,
        ];
    }

    /**
     * A loan that has already been returned.
     */
    public function returned(): static
    {
        return $this->state(fn () => [
            'book_item_id' => BookItem::factory(),
            'loan_date' => fake()->dateTimeBetween('-3 months', '-15 days'),
            'returned_date' => fn (array $attributes) => fake()->dateTimeBetween($attributes['loan_date'], $attributes['due_date']),
        ]);
    }

    /**
     * An active loan past its due date.
     */
    public function overdue(): static
    {
        return $this->state(fn () => [
            'loan_date' => fake()->dateTimeBetween('-30 days', '-15 days'),
        ]);
    }
}
