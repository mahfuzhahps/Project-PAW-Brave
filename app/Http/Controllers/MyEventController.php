<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRequest;
use App\Models\Category;
use App\Models\Event;
use App\Models\Faculty;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Throwable;

class MyEventController extends Controller
{
    public function index(Request $request): View
    {
        $userId = $request->user()->id;
        $selectedStatus = $request->query('status', 'all');

        if (! in_array($selectedStatus, ['all', ...Event::STATUSES], true)) {
            $selectedStatus = 'all';
        }

        $totals = Event::query()
            ->where('user_id', $userId)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $counts = [
            'all' => (int) $totals->sum(),
            'pending' => (int) $totals->get('pending', 0),
            'approved' => (int) $totals->get('approved', 0),
            'rejected' => (int) $totals->get('rejected', 0),
        ];

        $events = Event::query()
            ->with(['category', 'faculty'])
            ->where('user_id', $userId)
            ->when(
                $selectedStatus !== 'all',
                fn ($query) => $query->where('status', $selectedStatus)
            )
            ->orderByDesc('created_at')
            ->paginate(9)
            ->withQueryString();

        return view('my-events.index', compact(
            'events',
            'counts',
            'selectedStatus'
        ));
    }

    public function create(): View
    {
        return view('my-events.create', [
            'categories' => Category::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),

            'faculties' => Faculty::query()
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function store(StoreEventRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $posterPath = $request->file('poster')
            ?->store('event-posters', 'public');

        unset($data['poster']);

        $data['poster_path'] = $posterPath;
        $data['requires_registration'] = $request->boolean('requires_registration');
        $data['price_amount'] = $data['fee_type'] === 'gratis'
            ? 0
            : (int) ($data['price_amount'] ?? 0);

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

        try {
            $event = new Event();

            $event->fill($data);
            $event->user_id = $request->user()->id;
            $event->status = 'pending';
            $event->save();
        } catch (Throwable $exception) {
            if ($posterPath !== null) {
                Storage::disk('public')->delete($posterPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('my-events.show', $event)
            ->with(
                'success',
                'Pengajuan event berhasil dikirim dan sedang menunggu pemeriksaan admin.'
            );
    }

    public function show(Request $request, Event $event): View
    {
        abort_unless(
            (int) $event->user_id === (int) $request->user()->id,
            404
        );

        $event->load([
            'category',
            'faculty',
            'inspectionNote',
        ]);

        return view('my-events.show', compact('event'));
    }
}