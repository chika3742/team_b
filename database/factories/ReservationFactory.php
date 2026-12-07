<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Facility;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reservation>
 */
class ReservationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'book_id' => Book::factory(),
            'receive_facility_id' => Facility::factory(),
            'reserved_at' => fake()->dateTimeBetween('-30 days', 'now'),
            'notified_at' => null,
            'received_at' => null,
        ];
    }

    /**
     * Indicate that the reservation has been notified.
     */
    public function notified(): static
    {
        return $this->state(fn (array $attributes) => [
            'notified_at' => now(),
        ]);
    }

    /**
     * Indicate that the reserved book has been received.
     */
    public function received(): static
    {
        return $this->state(fn (array $attributes) => [
            'notified_at' => now()->subHour(),
            'received_at' => now(),
        ]);
    }
}
