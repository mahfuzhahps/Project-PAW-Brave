<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RejectEventRequest;
use App\Http\Requests\Admin\UpdateEventRequest;
use App\Models\Category;
use App\Models\Event;
use App\Models\Faculty;
use App\Support\AdminEventPresenter;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $selectedStatus = $request->query('status', 'pending');

        if (! in_array($selectedStatus, ['all', ...Event::STATUSES], true)) {
            $selectedStatus = 'pending';
        }

        $events = Event::query()->with(['category', 'faculty'])
            ->when($selectedStatus !== 'all', fn (Builder $query): Builder => $query->where('status', $selectedStatus))
            ->orderBy('start_at')->orderBy('id')->get()
            ->map(fn (Event $event): array => AdminEventPresenter::make($event))->all();

        return view('admin.events.index', compact('events', 'selectedStatus'));
    }

    public function show(Event $event): View
    {
        $event->load(['category', 'faculty', 'inspectionNote.admin']);

        return view('admin.events.show', [
            'event' => AdminEventPresenter::make($event),
            'inspectionNote' => $event->inspectionNote,
        ]);
    }

    public function edit(Event $event): View
    {
        return view('admin.events.edit', [
            'event' => $event,
            'categories' => Category::query()->orderBy('name')->get(),
            'faculties' => Faculty::query()->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateEventRequest $request, Event $event): RedirectResponse
    {
        $data = $request->validated();
        $sessions = array_values($data['sessions'] ?? []);
        $removePoster = (bool) ($data['remove_poster'] ?? false);
        unset($data['poster'], $data['remove_poster']);
        $data['sessions'] = $sessions;
        $data['requires_registration'] = (bool) $data['requires_registration'];
        $data['price_amount'] = $data['fee_type'] === 'gratis' ? 0 : (int) $data['price_amount'];

        if ($data['format'] === 'daring') {
            $data['location'] = null;
        }

        if ($data['format'] === 'luring') {
            $data['platform'] = null;
            $data['meeting_url'] = null;
        }

        if (! $data['requires_registration']) {
            $data['registration_url'] = null;
            $data['registration_deadline'] = null;
        }

        if ($sessions !== []) {
            usort($sessions, fn (array $a, array $b): int => strcmp($a['date'].' '.$a['time'], $b['date'].' '.$b['time']));
            $data['sessions'] = $sessions;
            $data['start_at'] = CarbonImmutable::parse($sessions[0]['date'].' '.$sessions[0]['time']);
            $data['end_at'] = max(array_map(
                fn (array $session): CarbonImmutable => CarbonImmutable::parse($session['date'].' '.$session['end_time']),
                $sessions
            ));
            $data['date_label'] = 'Jadwal pertemuan';
        }

        $oldPoster = $event->poster_path;
        $newPoster = $request->file('poster')?->store('event-posters', 'public');

        if ($newPoster !== null) {
            $data['poster_path'] = $newPoster;
        } elseif ($removePoster) {
            $data['poster_path'] = null;
        }

        try {
            $event->fill($data)->save();
        } catch (Throwable $exception) {
            if ($newPoster !== null) {
                Storage::disk('public')->delete($newPoster);
            }

            throw $exception;
        }

        if (($newPoster !== null || $removePoster) && $oldPoster !== null && str_starts_with($oldPoster, 'event-posters/')) {
            Storage::disk('public')->delete($oldPoster);
        }

        return redirect()->route('admin.events.show', $event)->with('success', 'Informasi event berhasil diperbarui.');
    }

    public function approve(Request $request, Event $event): RedirectResponse
    {
        DB::transaction(function () use ($request, $event): void {
            $locked = Event::query()->lockForUpdate()->findOrFail($event->id);
            $this->ensurePending($locked);
            $this->validateApproval($locked);
            $locked->status = 'approved';
            $locked->reviewed_by = $request->user()->id;
            $locked->reviewed_at = now();
            $locked->rejection_reason = null;
            $locked->save();
        });

        return redirect()->route('admin.events.show', $event)->with('success', 'Pengajuan event berhasil disetujui.');
    }

    public function reject(RejectEventRequest $request, Event $event): RedirectResponse
    {
        $reason = $request->validated('rejection_reason');

        DB::transaction(function () use ($request, $event, $reason): void {
            $locked = Event::query()->lockForUpdate()->findOrFail($event->id);
            $this->ensurePending($locked);
            $locked->status = 'rejected';
            $locked->reviewed_by = $request->user()->id;
            $locked->reviewed_at = now();
            $locked->rejection_reason = $reason;
            $locked->save();
        });

        return redirect()->route('admin.events.show', $event)->with('success', 'Pengajuan event berhasil ditolak.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $poster = $event->poster_path;
        $event->delete();

        if ($poster !== null && str_starts_with($poster, 'event-posters/')) {
            Storage::disk('public')->delete($poster);
        }

        return redirect()->route('admin.events.index')->with('success', 'Event beserta catatan dan bookmark terkait berhasil dihapus.');
    }

    private function ensurePending(Event $event): void
    {
        if ($event->status !== 'pending') {
            throw ValidationException::withMessages(['review' => 'Pengajuan ini sudah diperiksa. Keputusan sebelumnya tetap tersimpan.']);
        }
    }

    private function validateApproval(Event $event): void
    {
        Validator::make($event->attributesToArray(), [
            'title' => ['required', 'string', 'max:255'],
            'organizer' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'format' => ['required', Rule::in(Event::FORMATS)],
            'location' => ['nullable', 'required_if:format,luring,hybrid', 'string'],
            'platform' => ['nullable', 'required_if:format,daring,hybrid', 'string'],
            'fee_type' => ['required', Rule::in(['gratis', 'berbayar'])],
            'price_amount' => ['required', 'integer', $event->fee_type === 'gratis' ? 'in:0' : 'min:1'],
            'audience' => ['required', 'string'],
            'registration_url' => [Rule::requiredIf($event->requires_registration), 'nullable', 'url:http,https'],
        ], [
            'registration_url.required' => 'Event wajib daftar harus memiliki tautan registrasi sebelum disetujui.',
            'registration_url.url' => 'Perbaiki tautan registrasi sebelum menyetujui event.',
        ])->validate();
    }
}
