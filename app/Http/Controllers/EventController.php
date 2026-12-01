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
            ->where('status', 'approved')

            // Pencarian berdasarkan judul, deskripsi, atau penyelenggara
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('organizer_name', 'like', "%{$search}%");
                });
            })

            // Filter kategori
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category_id', $request->category);
            })

            // Filter fakultas
            ->when($request->filled('faculty'), function ($query) use ($request) {
                $query->where('faculty_id', $request->faculty);
            })

            // Filter format event
            ->when($request->filled('format'), function ($query) use ($request) {
                $query->where('format', $request->format);
            })

            // Filter biaya
            ->when($request->filled('fee_type'), function ($query) use ($request) {
                $query->where('fee_type', $request->fee_type);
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

    public function show(Event $event)
    {
        abort_unless($event->status === 'approved', 404);

        $event->load([
            'category',
            'faculty',
            'user',
        ]);

        return view('events.show', compact('event'));
    }
}