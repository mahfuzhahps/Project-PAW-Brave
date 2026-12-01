<?php

namespace App\Support;

use App\Models\Event;

class AdminEventPresenter
{
    /** @return array<string, mixed> */
    public static function make(Event $event): array
    {
        return [
            'id' => $event->id,
            'title' => $event->title,
            'category' => $event->category->name,
            'organizer' => $event->organizer,
            'faculty' => $event->faculty?->name,
            'date' => $event->start_at->toDateString(),
            'end_date' => ($event->end_at ?? $event->start_at)->toDateString(),
            'date_label' => $event->date_label,
            'time' => $event->start_at->format('H:i'),
            'end_time' => $event->end_at?->format('H:i'),
            'sessions' => $event->sessions ?? [],
            'schedule_note' => $event->schedule_note,
            'status' => ucfirst($event->status),
            'format' => $event->format,
            'location' => $event->location,
            'platform' => $event->platform,
            'meeting_url' => $event->meeting_url,
            'fee_type' => $event->fee_type,
            'price_amount' => $event->price_amount,
            'audience' => $event->audience,
            'requires_registration' => $event->requires_registration,
            'registration_deadline' => $event->registration_deadline?->toDateString(),
            'registration_url' => $event->registration_url,
            'description' => $event->description,
            'poster_path' => $event->poster_path,
            'rejection_reason' => $event->rejection_reason,
            'icon' => match ($event->category->name) {
                'Bazar' => 'picture',
                'Workshop' => 'note',
                default => 'calendar',
            },
            'tone' => match ($event->category->name) {
                'Bazar' => 'gold',
                'Olahraga' => 'green',
                default => 'blue',
            },
        ];
    }
}
