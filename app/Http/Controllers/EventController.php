<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Category;
use App\Models\Faculty;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $events = Event::with(['category', 'faculty', 'user'])
            ->withExists([
                'bookmarks as is_bookmarked' => function ($query) use ($request) {
                    $query->where('user_id', $request->user()?->id);
                },
            ])
            ->where('status', 'approved')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->input('search');

                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('organizer', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category_id', $request->input('category'));
            })
            ->when($request->filled('faculty'), function ($query) use ($request) {
                $query->where('faculty_id', $request->input('faculty'));
            })
            ->when($request->filled('format'), function ($query) use ($request) {
                $query->where('format', $request->input('format'));
            })
            ->when($request->filled('fee_type'), function ($query) use ($request) {
                $feeType = $request->input('fee_type');

                $feeTypes = match ($feeType) {
                    'gratis' => ['gratis', 'free'],
                    'berbayar' => ['berbayar', 'paid'],
                    default => [$feeType],
                };

                $query->whereIn('fee_type', $feeTypes);
            })
            ->orderBy('start_at', 'asc')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $faculties = Faculty::orderBy('name')->get();

        return view('events.index', compact(
            'events',
            'categories',
            'faculties'
        ));
    }

    public function show(Request $request, Event $event)
    {
        abort_unless($event->status === 'approved', 404);

        $event->load([
            'category',
            'faculty',
            'user',
        ]);

        $isBookmarked = $request->user()
            ? $event->bookmarks()->where('user_id', $request->user()->id)->exists()
            : false;

        return view('events.show', compact('event', 'isBookmarked'));
    }
}