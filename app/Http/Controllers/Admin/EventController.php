<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Support\AdminEventPresenter;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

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
        $event->load(['category', 'faculty']);

        return view('admin.events.show', [
            'event' => AdminEventPresenter::make($event),
        ]);
    }
}
