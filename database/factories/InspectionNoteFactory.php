<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\InspectionNote;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<InspectionNote> */
class InspectionNoteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'event_id' => Event::factory(),
            'admin_id' => User::factory()->state(['role' => 'admin']),
            'content' => fake()->sentence(),
        ];
    }
}
