<?php

namespace App\Http\Requests;

use App\Models\Event;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'mahasiswa';
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'requires_registration' => $this->boolean('requires_registration'),
        ]);
    }

    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'organizer' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'required',
                'string',
                'max:15000',
            ],

            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')
                    ->where(fn ($query) => $query->where('is_active', true)),
            ],

            'faculty_id' => [
                'nullable',
                'integer',
                'exists:faculties,id',
            ],

            'start_at' => [
                'required',
                'date_format:Y-m-d\TH:i',
            ],

            'end_at' => [
                'nullable',
                'date_format:Y-m-d\TH:i',
                'after:start_at',
            ],

            'date_label' => [
                'required',
                Rule::in([
                    'Tanggal event',
                    'Periode kegiatan',
                    'Periode pameran',
                    'Periode lomba',
                    'Periode seleksi',
                ]),
            ],

            'schedule_note' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'format' => [
                'required',
                Rule::in(Event::FORMATS),
            ],

            'location' => [
                'nullable',
                'required_if:format,luring,hybrid',
                'string',
                'max:255',
            ],

            'platform' => [
                'nullable',
                'required_if:format,daring,hybrid',
                'string',
                'max:255',
            ],

            'meeting_url' => [
                'nullable',
                'url:http,https',
                'max:2048',
            ],

            'fee_type' => [
                'required',
                Rule::in(['gratis', 'berbayar']),
            ],

            'price_amount' => [
                'exclude_if:fee_type,gratis',
                'required',
                'integer',
                'min:1',
            ],

            'audience' => [
                'required',
                'string',
                'max:255',
            ],

            'requires_registration' => [
                'required',
                'boolean',
            ],

            'registration_url' => [
                Rule::excludeIf(fn (): bool => ! $this->boolean('requires_registration')),
                Rule::requiredIf(fn (): bool => $this->boolean('requires_registration')),
                'nullable',
                'url:http,https',
                'max:2048',
            ],

            'registration_deadline' => [
                Rule::excludeIf(fn (): bool => ! $this->boolean('requires_registration')),
                'nullable',
                'date_format:Y-m-d',
            ],

            'poster' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $lastDate = substr(
                    $this->input('end_at') ?: $this->input('start_at'),
                    0,
                    10
                );

                if (
                    $this->boolean('requires_registration')
                    && $this->filled('registration_deadline')
                    && $this->input('registration_deadline') > $lastDate
                ) {
                    $validator->errors()->add(
                        'registration_deadline',
                        'Batas pendaftaran tidak boleh melewati akhir kegiatan.'
                    );
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            '*.required' => ':attribute wajib diisi.',
            'location.required_if' => 'Lokasi wajib diisi untuk event luring atau hybrid.',
            'platform.required_if' => 'Platform wajib diisi untuk event daring atau hybrid.',
            'registration_url.required' => 'Tautan registrasi wajib diisi jika peserta harus mendaftar.',
            'registration_url.url' => 'Tautan registrasi harus berupa URL http atau https yang valid.',
            'meeting_url.url' => 'Tautan pertemuan harus berupa URL http atau https yang valid.',
            'end_at.after' => 'Waktu selesai harus setelah waktu mulai.',
            'price_amount.min' => 'Biaya event berbayar minimal Rp1.',
            'poster.image' => 'Poster harus berupa gambar.',
            'poster.mimes' => 'Poster harus berformat JPG, JPEG, PNG, atau WEBP.',
            'poster.max' => 'Ukuran poster maksimal 4 MB.',
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'Judul event',
            'organizer' => 'Penyelenggara',
            'description' => 'Deskripsi',
            'category_id' => 'Kategori',
            'faculty_id' => 'Fakultas',
            'start_at' => 'Waktu mulai',
            'end_at' => 'Waktu selesai',
            'audience' => 'Peserta',
            'date_label' => 'Keterangan jadwal',
            'price_amount' => 'Biaya',
        ];
    }
}