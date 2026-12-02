<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\InspectionNoteRequest;
use App\Models\Event;
use App\Models\InspectionNote;
use Illuminate\Contracts\View\View;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InspectionNoteController extends Controller
{
    public function create(Event $event): View|RedirectResponse
    {
        if ($event->inspectionNote()->exists()) {
            return redirect()->route('admin.events.notes.edit', $event);
        }

        return view('admin.notes.form', ['event' => $event, 'inspectionNote' => null]);
    }

    public function store(InspectionNoteRequest $request, Event $event): RedirectResponse
    {
        try {
            DB::transaction(function () use ($request, $event): void {
                $locked = Event::query()->lockForUpdate()->findOrFail($event->id);

                if ($locked->inspectionNote()->exists()) {
                    throw ValidationException::withMessages(['content' => 'Event ini sudah memiliki catatan. Gunakan Ubah Catatan.']);
                }

                $note = new InspectionNote(['content' => $request->validated('content')]);
                $note->event()->associate($locked);
                $note->admin()->associate($request->user());
                $note->save();
            });
        } catch (UniqueConstraintViolationException $exception) {
            throw ValidationException::withMessages(['content' => 'Event ini sudah memiliki catatan. Gunakan Ubah Catatan.']);
        }

        return redirect()->route('admin.events.show', $event)->with('success', 'Catatan pemeriksaan berhasil ditambahkan.');
    }

    public function edit(Event $event): View
    {
        return view('admin.notes.form', [
            'event' => $event,
            'inspectionNote' => $event->inspectionNote()->firstOrFail(),
        ]);
    }

    public function update(InspectionNoteRequest $request, Event $event): RedirectResponse
    {
        $note = $event->inspectionNote()->firstOrFail();
        $note->content = $request->validated('content');
        $note->save();

        return redirect()->route('admin.events.show', $event)->with('success', 'Catatan pemeriksaan berhasil diperbarui.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->inspectionNote()->firstOrFail()->delete();

        return redirect()->route('admin.events.show', $event)->with('success', 'Catatan pemeriksaan berhasil dihapus.');
    }
}
