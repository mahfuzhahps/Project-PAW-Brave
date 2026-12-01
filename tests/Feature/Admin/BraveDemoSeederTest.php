<?php

namespace Tests\Feature\Admin;

use App\Models\Event;
use App\Models\Faculty;
use Database\Seeders\BraveDemoSeeder;

class BraveDemoSeederTest extends AdminTestCase
{
    public function test_import_preserves_all_twenty_four_events_and_expected_status_counts(): void
    {
        $admin = $this->admin();

        $this->seed(BraveDemoSeeder::class);

        $this->assertDatabaseCount('events', 24);
        $this->assertDatabaseCount('faculties', 15);
        $this->assertSame(6, Event::query()->where('status', 'pending')->count());
        $this->assertSame(15, Event::query()->where('status', 'approved')->count());
        $this->assertSame(3, Event::query()->where('status', 'rejected')->count());
        $korean = Event::query()->where('demo_key', 'brave-preview-11')->firstOrFail();
        $this->assertNull($korean->registration_url);
        $this->assertSame('rejected', $korean->status);
        $this->assertSame($admin->id, $korean->reviewed_by);
        $this->assertNull(Event::query()->where('demo_key', 'brave-preview-4')->firstOrFail()->faculty_id);
        $this->assertNotNull(Faculty::query()->where('code', 'FILKOM')->first());
    }

    public function test_import_does_not_reset_edits_or_review_decisions_when_repeated(): void
    {
        $this->admin();
        $this->seed(BraveDemoSeeder::class);
        $event = Event::query()->where('demo_key', 'brave-preview-1')->firstOrFail();
        $event->title = 'Judul sudah direvisi admin';
        $event->status = 'approved';
        $event->save();

        $this->seed(BraveDemoSeeder::class);

        $this->assertDatabaseCount('events', 24);
        $this->assertSame('Judul sudah direvisi admin', $event->fresh()->title);
        $this->assertSame('approved', $event->fresh()->status);
    }

    public function test_import_does_not_replace_an_existing_non_demo_event(): void
    {
        $this->admin();
        $original = Event::factory()->create(['title' => 'Acara milik pengguna']);

        $this->seed(BraveDemoSeeder::class);

        $this->assertDatabaseCount('events', 25);
        $this->assertSame('Acara milik pengguna', $original->fresh()->title);
        $this->assertNull($original->fresh()->demo_key);
    }
}
