<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class LoanRequestFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id'    => User::factory(),
            'book_id'    => Book::factory(),
            'status'     => 'pending',
            'reason'     => $this->faker->sentence(),
            'admin_note' => null,
        ];
    }

    public function approved(): static
    {
        return $this->state(['status' => 'approved']);
    }

    public function rejected(): static
    {
        return $this->state(['status' => 'rejected', 'admin_note' => 'Stok habis.']);
    }
}
