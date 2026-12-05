<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SavedEventController extends Controller
{
    public function index()
    {
        $categories = \App\Models\Category::orderBy('name')->get(['name']);
        $faculties = \App\Models\Faculty::orderBy('name')->get(['code', 'name']);

        $bookmarks = Bookmark::with([
            'event.category',
            'event.faculty'
        ])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        $events = $bookmarks
            ->filter(fn ($bookmark) => $bookmark->event !== null)
            ->map(function ($bookmark) {
                $event = $bookmark->event;

                return [
                    'id' => $event->id,
                    'bookmark_id' => $bookmark->id,
                    'title' => $event->title,
                    'category' => $event->category?->name ?? '-',
                    'faculty' => $event->faculty?->code
                        ?? $event->faculty?->name
                        ?? '-',
                    'format' => $event->format,

                    'price' => $event->fee_type === 'free'
                        || $event->fee_type === 'gratis'
                        ? 'Gratis'
                        : 'Berbayar',

                    'price_amount' => $event->price_amount,
                    'organizer' => $event->organizer,

                    'date' => $event->start_at?->format('Y-m-d'),
                    'dateLabel' => $event->start_at?->translatedFormat('l, d F Y'),
                    'time' => $event->start_at?->format('H.i') . ' WIB',

                    'location' => $event->location
                        ?? $event->platform
                        ?? '-',

                    'poster' => $event->poster_path,

                    // URL gambar poster yang dapat ditampilkan di browser
                    'poster_url' => $event->poster_path
                        ? asset('storage/' . ltrim($event->poster_path, '/'))
                        : null,

                    // Link pendaftaran dan pertemuan
                    'registration_url' => $event->registration_url,
                    'meeting_url' => $event->meeting_url,

                    'description' => $event->description,
                    'note' => $bookmark->note ?? '',
                ];
            })
            ->values();

        return view('saved-events', compact('events', 'categories', 'faculties'));
    }

    public function store(Request $request, Event $event)
    {
        $bookmark = Bookmark::where('user_id', Auth::id())
            ->where('event_id', $event->id)
            ->first();

        if (!$bookmark) {
            $bookmark = new Bookmark();
            $bookmark->user_id = Auth::id();
            $bookmark->event_id = $event->id;
            $bookmark->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Event berhasil disimpan.',
            'is_saved' => true,
            'bookmark_id' => $bookmark->id,
        ]);
    }

    public function destroy(Event $event)
    {
        $bookmark = Bookmark::where('user_id', Auth::id())
            ->where('event_id', $event->id)
            ->first();

        if (!$bookmark) {
            return response()->json([
                'success' => false,
                'message' => 'Event tidak ditemukan dalam daftar tersimpan.',
            ], 404);
        }

        $bookmark->delete();

        return response()->json([
            'success' => true,
            'message' => 'Event berhasil dihapus dari daftar tersimpan.',
            'is_saved' => false,
        ]);
    }

    public function updateNote(Request $request, Event $event)
    {
        $validated = $request->validate([
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $bookmark = Bookmark::where('user_id', Auth::id())
            ->where('event_id', $event->id)
            ->first();

        if (!$bookmark) {
            return response()->json([
                'success' => false,
                'message' => 'Event belum tersimpan.',
            ], 404);
        }

        $bookmark->update([
            'note' => $validated['note'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Catatan berhasil disimpan.',
            'note' => $bookmark->note,
        ]);
    }
}
