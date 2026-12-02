<?php

namespace Tests\Feature\Admin;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

abstract class AdminTestCase extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Http::preventStrayRequests();
    }

    protected function admin(): User
    {
        return User::factory()->admin()->create();
    }

    /** @return array<string, mixed> */
    protected function eventPayload(Event $event, array $changes = []): array
    {
        return array_replace([
            'title' => $event->title,
            'organizer' => $event->organizer,
            'description' => $event->description,
            'category_id' => $event->category_id,
            'faculty_id' => $event->faculty_id,
            'start_at' => $event->start_at->format('Y-m-d\TH:i'),
            'end_at' => $event->end_at?->format('Y-m-d\TH:i'),
            'date_label' => $event->date_label,
            'sessions' => $event->sessions ?? [],
            'schedule_note' => $event->schedule_note,
            'format' => $event->format,
            'location' => $event->location,
            'platform' => $event->platform,
            'meeting_url' => $event->meeting_url,
            'fee_type' => $event->fee_type,
            'price_amount' => $event->price_amount,
            'audience' => $event->audience,
            'requires_registration' => $event->requires_registration,
            'registration_url' => $event->registration_url,
            'registration_deadline' => $event->registration_deadline?->toDateString(),
        ], $changes);
    }
}
