<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Event> */
class EventFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'faculty_id' => null,
            'title' => fake()->sentence(4),
            'organizer' => 'BEM FILKOM UB',
            'description' => fake()->paragraph(),
            'start_at' => '2027-02-10 09:00:00',
            'end_at' => '2027-02-10 12:00:00',
            'date_label' => 'Tanggal event',
            'sessions' => [],
            'format' => 'luring',
            'location' => 'Auditorium FILKOM UB',
            'fee_type' => 'gratis',
            'price_amount' => 0,
            'audience' => 'Mahasiswa UB',
            'requires_registration' => false,
            'status' => 'pending',
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes): array => ['status' => 'approved']);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'rejected',
            'rejection_reason' => 'Informasi pengajuan belum lengkap.',
        ]);
    }

    public function registrationRequired(): static
    {
        return $this->state(fn (array $attributes): array => [
            'requires_registration' => true,
            'registration_url' => 'https://example.com/registrasi-demo',
        ]);
    }
}
