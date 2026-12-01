<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Support\AdminEventPresenter;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totals = Event::query()->selectRaw('status, COUNT(*) AS total')->groupBy('status')->pluck('total', 'status');
        $counts = [
            'Pending' => (int) $totals->get('pending', 0),
            'Approved' => (int) $totals->get('approved', 0),
            'Rejected' => (int) $totals->get('rejected', 0),
        ];
        $pendingEvents = Event::query()->with(['category', 'faculty'])
            ->where('status', 'pending')->orderBy('start_at')->orderBy('id')->get()
            ->map(fn (Event $event): array => AdminEventPresenter::make($event))->all();

        return view('admin.dashboard', compact('counts', 'pendingEvents'));
    }
}
