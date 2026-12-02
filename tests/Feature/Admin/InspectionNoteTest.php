<?php

namespace Tests\Feature\Admin;

use App\Models\Event;
use App\Models\InspectionNote;
use Illuminate\Database\UniqueConstraintViolationException;

class InspectionNoteTest extends AdminTestCase
{
    public function test_note_can_be_created_read_updated_deleted_and_recreated(): void
    {
        $admin = $this->admin();
        $event = Event::factory()->create();

        $this->actingAs($admin)->post(route('admin.events.notes.store', $event), ['content' => 'Periksa informasi penyelenggara.'])
            ->assertRedirect(route('admin.events.show', $event));
        $note = $event->inspectionNote()->firstOrFail();
        $this->assertSame($admin->id, $note->admin_id);
        $this->get(route('admin.events.show', $event))->assertSee('Periksa informasi penyelenggara.');
        $this->get(route('admin.events.notes.edit', $event))->assertSee('Periksa informasi penyelenggara.');

        $this->put(route('admin.events.notes.update', $event), ['content' => 'Informasi penyelenggara sudah diperjelas.'])
            ->assertRedirect(route('admin.events.show', $event));
        $this->assertSame('Informasi penyelenggara sudah diperjelas.', $note->fresh()->content);

        $this->delete(route('admin.events.notes.destroy', $event))->assertRedirect(route('admin.events.show', $event));
        $this->assertModelMissing($note);
        $this->get(route('admin.events.show', $event))->assertSee('Belum ada catatan pemeriksaan.');
        $this->assertModelExists($event);

        $this->post(route('admin.events.notes.store', $event), ['content' => 'Catatan baru.'])->assertRedirect();
        $this->assertSame(1, $event->inspectionNote()->count());
    }

    public function test_blank_notes_are_rejected(): void
    {
        $admin = $this->admin();
        $event = Event::factory()->create();

        $this->actingAs($admin)->from(route('admin.events.notes.create', $event))
            ->post(route('admin.events.notes.store', $event), ['content' => '   '])
            ->assertSessionHasErrors(['content' => 'Catatan pemeriksaan wajib diisi.']);

        $this->assertDatabaseCount('inspection_notes', 0);
    }

    public function test_an_existing_note_cannot_be_overwritten_by_creating_another(): void
    {
        $admin = $this->admin();
        $event = Event::factory()->create();
        $note = InspectionNote::factory()->for($event)->for($admin, 'admin')->create(['content' => 'Catatan asli.']);

        $this->actingAs($admin)->from(route('admin.events.notes.create', $event))
            ->post(route('admin.events.notes.store', $event), ['content' => 'Catatan pengganti.'])
            ->assertSessionHasErrors('content');

        $this->assertSame('Catatan asli.', $note->fresh()->content);
        $this->assertDatabaseCount('inspection_notes', 1);
    }

    public function test_parent_event_controls_note_identity_and_author(): void
    {
        $admin = $this->admin();
        $event = Event::factory()->create();
        $otherEvent = Event::factory()->create();
        $otherNote = InspectionNote::factory()->for($otherEvent)->create(['content' => 'Milik event lain.']);

        $this->actingAs($admin)->post(route('admin.events.notes.store', $event), [
            'content' => 'Catatan event ini.',
            'event_id' => $otherEvent->id,
            'admin_id' => $otherNote->admin_id,
            'id' => $otherNote->id,
        ])->assertRedirect();

        $saved = $event->inspectionNote()->firstOrFail();
        $this->assertSame($admin->id, $saved->admin_id);
        $this->assertSame($event->id, $saved->event_id);
        $this->assertSame('Milik event lain.', $otherNote->fresh()->content);
    }

    public function test_event_serialization_does_not_expose_private_inspection_notes(): void
    {
        $event = Event::factory()->create();
        InspectionNote::factory()->for($event)->create(['content' => 'Catatan hanya untuk admin.']);

        $serialized = $event->load('inspectionNote')->toArray();

        $this->assertArrayNotHasKey('inspection_note', $serialized);
        $this->assertArrayNotHasKey('inspectionNote', $serialized);
        $this->assertArrayNotHasKey('demo_key', $serialized);
    }

    public function test_database_prevents_two_notes_for_the_same_event(): void
    {
        $event = Event::factory()->create();
        InspectionNote::factory()->for($event)->create();

        $this->expectException(UniqueConstraintViolationException::class);

        InspectionNote::factory()->for($event)->create();
    }

    public function test_invalid_note_type_does_not_break_the_form_after_redirect(): void
    {
        $admin = $this->admin();
        $event = Event::factory()->create();

        $this->actingAs($admin)->from(route('admin.events.notes.create', $event))
            ->post(route('admin.events.notes.store', $event), ['content' => ['unexpected']])
            ->assertSessionHasErrors('content');

        $this->get(route('admin.events.notes.create', $event))->assertOk();
    }

    public function test_updating_an_absent_note_returns_not_found(): void
    {
        $admin = $this->admin();
        $event = Event::factory()->create();

        $this->actingAs($admin)->put(route('admin.events.notes.update', $event), ['content' => 'Catatan baru.'])->assertNotFound();
    }
}
