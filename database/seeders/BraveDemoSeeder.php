<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Event;
use App\Models\Faculty;
use App\Models\User;
use App\Support\AdminPreviewEvents;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class BraveDemoSeeder extends Seeder
{
    private const FACULTIES = [
        'FH' => 'Fakultas Hukum',
        'FEB' => 'Fakultas Ekonomi dan Bisnis',
        'FIA' => 'Fakultas Ilmu Administrasi',
        'FBiPK' => 'Fakultas Bio-Industri Pertanian dan Kehutanan',
        'FAST' => 'Fakultas Sains dan Teknologi Peternakan',
        'FT' => 'Fakultas Teknik',
        'FK' => 'Fakultas Kedokteran',
        'FPIK' => 'Fakultas Perikanan dan Ilmu Kelautan',
        'FSTEM' => 'Fakultas Sains, Teknologi, dan Matematika',
        'FTAB' => 'Fakultas Teknologi Agroindustri dan Biosistem',
        'FISIP' => 'Fakultas Ilmu Sosial dan Ilmu Politik',
        'FIB' => 'Fakultas Ilmu Budaya',
        'FKH' => 'Fakultas Kedokteran Hewan',
        'FILKOM' => 'Fakultas Ilmu Komputer',
        'FKG' => 'Fakultas Kedokteran Gigi',
    ];

    public function run(): void
    {
        $admin = User::query()->where('role', 'admin')->orderBy('id')->first();

        if ($admin === null) {
            throw new RuntimeException('Buat akun admin dahulu dengan php artisan brave:admin.');
        }

        DB::transaction(function () use ($admin): void {
            foreach (self::FACULTIES as $code => $name) {
                Faculty::query()->firstOrCreate(['code' => $code], ['name' => $name]);
            }

            $owner = User::query()->firstOrCreate(
                ['email' => 'penyelenggara-demo@brave.test'],
                ['name' => 'Penyelenggara Demo BRAVE', 'password' => Hash::make(Str::random(64))]
            );

            $faculties = Faculty::query()->pluck('id', 'name');

            foreach (AdminPreviewEvents::all() as $preview) {
                $key = 'brave-preview-'.$preview['id'];

                if (Event::query()->where('demo_key', $key)->exists()) {
                    continue;
                }

                $event = new Event;
                $event->demo_key = $key;

                $category = Category::query()->firstOrCreate(
                    ['name' => $preview['category']],
                    ['is_active' => true]
                );
                $facultyName = $preview['faculty'];

                if ($facultyName !== null && ! $faculties->has($facultyName)) {
                    throw new RuntimeException('Fakultas pada data demo belum dikenali: '.$facultyName);
                }

                $status = strtolower($preview['status']);
                $event->forceFill([
                    'user_id' => $owner->id,
                    'category_id' => $category->id,
                    'faculty_id' => $facultyName === null ? null : $faculties->get($facultyName),
                    'title' => $preview['title'],
                    'organizer' => $preview['organizer'],
                    'description' => $preview['description'],
                    'poster_path' => $preview['poster_path'],
                    'start_at' => CarbonImmutable::parse($preview['date'].' '.$preview['time']),
                    'end_at' => empty($preview['end_time']) ? null : CarbonImmutable::parse(($preview['end_date'] ?? $preview['date']).' '.$preview['end_time']),
                    'date_label' => $preview['date_label'] ?? 'Tanggal event',
                    'sessions' => $preview['sessions'] ?? [],
                    'schedule_note' => $preview['schedule_note'] ?? null,
                    'format' => $preview['format'],
                    'location' => $preview['location'],
                    'platform' => $preview['platform'],
                    'meeting_url' => $preview['meeting_url'],
                    'fee_type' => $preview['fee_type'],
                    'price_amount' => $preview['price_amount'],
                    'audience' => $preview['audience'],
                    'requires_registration' => $preview['requires_registration'],
                    'registration_deadline' => $preview['registration_deadline'],
                    'registration_url' => $preview['registration_url'],
                    'status' => $status,
                    'reviewed_by' => $status === 'pending' ? null : $admin->id,
                    'reviewed_at' => $status === 'pending' ? null : now(),
                    'rejection_reason' => $preview['rejection_reason'],
                ])->save();
            }
        });
    }
}
