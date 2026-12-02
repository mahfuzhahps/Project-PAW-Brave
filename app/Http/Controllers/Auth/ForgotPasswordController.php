<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;

class ForgotPasswordController extends Controller
{
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $validated = $request->validate([
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
            ],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.string' => 'Email harus berupa teks.',
            'email.email' => 'Masukkan alamat email dengan format yang benar.',
            'email.max' => 'Email maksimal 255 karakter.',
        ]);

        $status = Password::sendResetLink([
            'email' => trim($validated['email']),
        ]);

        if ($status === Password::RESET_THROTTLED) {
            $message = 'Kamu terlalu sering meminta tautan reset. Coba lagi beberapa saat.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 429);
            }

            return back()
                ->withErrors(['email' => $message])
                ->withInput($request->only('email'));
        }

        $message = 'Jika alamat email tersebut terdaftar, kami akan mengirimkan tautan untuk mengatur ulang password. Periksa inbox dan folder spam.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }

        return back()
            ->with('status', $message)
            ->withInput($request->only('email'));
    }

    public function showResetForm(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function reset(Request $request)
    {
        $validated = $request->validate([
            'token' => [
                'required',
                'string',
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
            ],
            'password' => [
                'required',
                'string',
                PasswordRule::min(8)->letters()->numbers(),
            ],
            'password_confirmation' => [
                'required',
                'string',
                'same:password',
            ],
        ], [
            'token.required' => 'Token reset tidak ditemukan.',

            'email.required' => 'Email wajib diisi.',
            'email.string' => 'Email harus berupa teks.',
            'email.email' => 'Masukkan alamat email dengan format yang benar.',
            'email.max' => 'Email maksimal 255 karakter.',

            'password.required' => 'Password baru wajib diisi.',
            'password.string' => 'Password harus berupa teks.',
            'password_confirmation.required' => 'Konfirmasi password wajib diisi.',
            'password_confirmation.same' => 'Konfirmasi password tidak sesuai.',
        ]);

        $status = Password::reset(
            $request->only(
                'email',
                'password',
                'password_confirmation',
                'token'
            ),
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            $message = 'Password berhasil diperbarui. Silakan masuk menggunakan password baru.';

            if ($request->expectsJson()) {
                $request->session()->flash('status', $message);

                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'redirect' => route('login'),
                ]);
            }

            return redirect()
                ->route('login')
                ->with('status', $message);
        }

        $message = match ($status) {
            Password::INVALID_TOKEN => 'Tautan reset tidak valid atau sudah kedaluwarsa.',
            Password::INVALID_USER => 'Akun tidak dapat ditemukan untuk proses reset.',
            default => 'Password belum berhasil diperbarui. Silakan minta tautan reset yang baru.',
        };

        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => $message,
                'errors' => [
                    'email' => [$message],
                ],
            ], 422);
        }

        return back()
            ->withErrors(['email' => $message])
            ->withInput($request->only('email'));
    }
}