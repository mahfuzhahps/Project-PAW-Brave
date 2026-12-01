<?php

namespace Tests\Feature\Admin;

use App\Models\Bookmark;
use App\Models\Event;
use App\Models\InspectionNote;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class AdminEventTest extends AdminTestCase
{
    public function test_list_defaults_to_pending_and_sorts_by_nearest_start(): void
    {
        $admin = $this->admin();
        $late = Event::factory()->create(['title' => 'Acara Akhir', 'start_at' => '2027-03-10 09:00:00']);
        $early = Event::factory()->create(['title' => 'Acara Awal', 'start_at' => '2027-01-10 09:00:00']);
        $approved = Event::factory()->approved()->create(['title' => 'Acara Disetujui']);

        $this->actingAs($admin)->get(route('admin.events.index'))->assertOk()
            ->assertSeeInOrder([$early->title, $late->title])->assertDontSee($approved->title);

        $this->get(route('admin.events.index', ['status' => 'approved']))->assertOk()
            ->assertSee($approved->title)->assertDontSee($early->title);
    }

    public function test_unknown_status_falls_back_to_pending(): void
    {
        $admin = $this->admin();
        $pending = Event::factory()->create();
        $approved = Event::factory()->approved()->create();

        $this->actingAs($admin)->get(route('admin.events.index', ['status' => "approved' OR 1=1"]))
            ->assertOk()->assertSee($pending->title)->assertDontSee($approved->title);
    }

    public function test_approval_persists_and_updates_dashboard_counts(): void
    {
        $this->freezeTime();
        $admin = $this->admin();
        $event = Event::factory()->create();

        $this->actingAs($admin)->patch(route('admin.events.approve', $event))->assertRedirect(route('admin.events.show', $event));

        $saved = $event->fresh();
        $this->assertSame('approved', $saved->status);
        $this->assertSame($admin->id, $saved->reviewed_by);
        $this->assertNotNull($saved->reviewed_at);
        $this->get(route('admin.dashboard'))->assertViewHas('counts', [
            'Pending' => 0, 'Approved' => 1, 'Rejected' => 0,
        ]);
        $this->get(route('admin.events.show', $event))->assertOk()->assertSee('Approved');
        $this->assertTrue(Event::approved()->whereKey($event->id)->exists());
    }

    public function test_approval_requires_registration_link_when_registration_is_required(): void
    {
        $admin = $this->admin();
        $event = Event::factory()->registrationRequired()->create(['registration_url' => null]);

        $this->actingAs($admin)->from(route('admin.events.show', $event))
            ->patch(route('admin.events.approve', $event))->assertSessionHasErrors([
                'registration_url' => 'Event wajib daftar harus memiliki tautan registrasi sebelum disetujui.',
            ]);

        $this->assertSame('pending', $event->fresh()->status);
    }

    public function test_rejection_persists_reason_and_excludes_event_from_public_scope(): void
    {
        $admin = $this->admin();
        $event = Event::factory()->create();

        $this->actingAs($admin)->patch(route('admin.events.reject', $event), [
            'rejection_reason' => 'Tautan registrasi belum dicantumkan.',
        ])->assertRedirect(route('admin.events.show', $event));

        $this->assertSame('rejected', $event->fresh()->status);
        $this->assertSame($admin->id, $event->fresh()->reviewed_by);
        $this->assertFalse(Event::approved()->whereKey($event->id)->exists());
        $this->get(route('admin.events.show', $event))->assertSee('Tautan registrasi belum dicantumkan.');
    }

    public function test_rejection_refuses_blank_reason(): void
    {
        $admin = $this->admin();
        $event = Event::factory()->create();

        $this->actingAs($admin)->from(route('admin.events.show', $event))
            ->patch(route('admin.events.reject', $event), ['rejection_reason' => '   '])
            ->assertSessionHasErrors(['rejection_reason' => 'Alasan penolakan wajib diisi.']);

        $this->assertSame('pending', $event->fresh()->status);
    }

    public function test_stale_review_cannot_replace_an_existing_decision(): void
    {
        $admin = $this->admin();
        $otherAdmin = $this->admin();
        $event = Event::factory()->create();
        $this->actingAs($admin)->patch(route('admin.events.approve', $event))->assertRedirect();

        $this->actingAs($otherAdmin)->from(route('admin.events.show', $event))
            ->patch(route('admin.events.reject', $event), ['rejection_reason' => 'Keputusan kedua.'])
            ->assertSessionHasErrors('review');

        $this->assertSame('approved', $event->fresh()->status);
        $this->assertSame($admin->id, $event->fresh()->reviewed_by);
        $this->assertNull($event->fresh()->rejection_reason);
    }

    public function test_edit_persists_valid_information_and_ignores_review_and_owner_fields(): void
    {
        $admin = $this->admin();
        $event = Event::factory()->create();
        $owner = $event->user_id;
        $payload = $this->eventPayload($event, [
            'title' => 'Judul Baru',
            'status' => 'approved',
            'reviewed_by' => $admin->id,
            'user_id' => $admin->id,
            'demo_key' => 'forged-key',
        ]);

        $this->actingAs($admin)->put(route('admin.events.update', $event), $payload)
            ->assertSessionHasNoErrors()->assertRedirect(route('admin.events.show', $event));

        $saved = $event->fresh();
        $this->assertSame('Judul Baru', $saved->title);
        $this->assertSame($owner, $saved->user_id);
        $this->assertSame('pending', $saved->status);
        $this->assertNull($saved->reviewed_by);
        $this->assertNull($saved->demo_key);
    }

    public function test_edit_validates_missing_registration_link_and_physical_location(): void
    {
        $admin = $this->admin();
        $event = Event::factory()->create();
        $payload = $this->eventPayload($event, ['location' => '', 'requires_registration' => true, 'registration_url' => '']);

        $this->actingAs($admin)->from(route('admin.events.edit', $event))
            ->put(route('admin.events.update', $event), $payload)
            ->assertSessionHasErrors(['location', 'registration_url']);

        $this->assertSame($event->location, $event->fresh()->location);
    }

    public function test_edit_rejects_invalid_session_times_and_registration_deadline(): void
    {
        $admin = $this->admin();
        $event = Event::factory()->registrationRequired()->create();
        $payload = $this->eventPayload($event, [
            'sessions' => [['date' => '2027-02-12', 'time' => '12:00', 'end_time' => '09:00']],
            'registration_deadline' => '2027-02-13',
        ]);

        $this->actingAs($admin)->from(route('admin.events.edit', $event))
            ->put(route('admin.events.update', $event), $payload)
            ->assertSessionHasErrors(['sessions.0.end_time', 'registration_deadline']);
    }

    public function test_sessions_set_the_event_range_without_creating_daily_meetings(): void
    {
        $admin = $this->admin();
        $event = Event::factory()->create();
        $sessions = [
            ['date' => '2027-02-21', 'time' => '09:00', 'end_time' => '12:00'],
            ['date' => '2027-02-14', 'time' => '09:00', 'end_time' => '12:00'],
        ];

        $this->actingAs($admin)->put(route('admin.events.update', $event), $this->eventPayload($event, ['sessions' => $sessions]))
            ->assertSessionHasNoErrors()->assertRedirect();

        $saved = $event->fresh();
        $this->assertSame('2027-02-14', $saved->start_at->toDateString());
        $this->assertSame('2027-02-21', $saved->end_at->toDateString());
        $this->assertCount(2, $saved->sessions);
        $this->get(route('admin.events.show', $event))->assertSee('14 Februari 2027')->assertSee('21 Februari 2027');
    }

    public function test_poster_upload_is_optional_and_can_be_replaced_and_removed(): void
    {
        Storage::fake('public');
        $admin = $this->admin();
        $event = Event::factory()->create();
        $this->actingAs($admin)->put(route('admin.events.update', $event), $this->eventPayload($event, [
            'poster' => UploadedFile::fake()->image('poster.png'),
        ]))->assertSessionHasNoErrors();
        $oldPath = $event->fresh()->poster_path;
        Storage::disk('public')->assertExists($oldPath);

        $this->put(route('admin.events.update', $event), $this->eventPayload($event, [
            'poster' => UploadedFile::fake()->image('poster-baru.jpg'),
        ]))->assertSessionHasNoErrors();
        $newPath = $event->fresh()->poster_path;
        $this->assertNotSame($oldPath, $newPath);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($newPath);

        $this->put(route('admin.events.update', $event), $this->eventPayload($event, ['remove_poster' => true]))
            ->assertSessionHasNoErrors();
        $this->assertNull($event->fresh()->poster_path);
        Storage::disk('public')->assertMissing($newPath);
    }

    public function test_deleting_an_event_removes_its_note_bookmarks_and_poster(): void
    {
        Storage::fake('public');
        $admin = $this->admin();
        $poster = 'event-posters/delete-me.png';
        Storage::disk('public')->put($poster, 'fake image');
        $event = Event::factory()->create(['poster_path' => $poster]);
        $note = InspectionNote::factory()->for($event)->for($admin, 'admin')->create();
        $bookmark = Bookmark::factory()->for($event)->create();

        $this->actingAs($admin)->delete(route('admin.events.destroy', $event))->assertRedirect(route('admin.events.index'));

        $this->assertModelMissing($event);
        $this->assertModelMissing($note);
        $this->assertModelMissing($bookmark);
        Storage::disk('public')->assertMissing($poster);
    }

    public function test_invalid_rejection_type_does_not_break_the_detail_after_redirect(): void
    {
        $admin = $this->admin();
        $event = Event::factory()->create();

        $this->actingAs($admin)->from(route('admin.events.show', $event))
            ->patch(route('admin.events.reject', $event), ['rejection_reason' => ['unexpected']])
            ->assertSessionHasErrors('rejection_reason');

        $this->get(route('admin.events.show', $event))->assertOk();
    }

    public function test_detail_escapes_content_and_does_not_render_javascript_links(): void
    {
        $admin = $this->admin();
        $dangerous = '<script>alert("xss")</script>';
        $event = Event::factory()->rejected()->create([
            'title' => $dangerous,
            'organizer' => $dangerous,
            'description' => $dangerous,
            'audience' => $dangerous,
            'format' => 'hybrid',
            'location' => $dangerous,
            'platform' => $dangerous,
            'schedule_note' => $dangerous,
            'rejection_reason' => $dangerous,
            'requires_registration' => true,
            'registration_url' => 'javascript:alert(1)',
        ]);
        InspectionNote::factory()->for($event)->for($admin, 'admin')->create(['content' => $dangerous]);

        $this->actingAs($admin)->get(route('admin.events.show', $event))->assertOk()
            ->assertSee('&lt;script&gt;', false)->assertDontSee($dangerous, false)
            ->assertDontSee('href="javascript:', false)->assertSee('Tautan registrasi belum valid.');
    }
}
