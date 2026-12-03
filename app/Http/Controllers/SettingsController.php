<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rules\Password as PasswordRule;

class SettingsController extends Controller
{
    public function show(Request $request): View
    {
        return view('account.settings', [
            'user' => $request->user(),
        ]);
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validateWithBag('passwordUpdate', [
            'current_password' => [
                'required',
                'current_password:web',
            ],
            'password' => [
                'required',
                'string',
                'confirmed',
                PasswordRule::min(8)->letters()->numbers(),
            ],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password baru tidak sesuai.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.letters' => 'Password baru wajib mengandung minimal satu huruf.',
            'password.numbers' => 'Password baru wajib mengandung minimal satu angka.',
        ]);

        $user = $request->user();
        $user->password = $validated['password'];
        $user->save();

        return redirect()
            ->route('settings.show')
            ->with('status', 'Password berhasil diperbarui.');
    }

    public function destroy(Request $request)
    {
        $request->validateWithBag('accountDelete', [
            'current_password' => [
                'required',
                'current_password:web',
            ],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi untuk menghapus akun.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
        ]);

        $user = $request->user();

        try {
            DB::transaction(function () use ($user) {
                DB::table('password_reset_tokens')
                    ->where('email', $user->getEmailForPasswordReset())
                    ->delete();

                DB::table('sessions')
                    ->where('user_id', $user->getAuthIdentifier())
                    ->delete();

                $user->delete();
            });
        } catch (QueryException $exception) {
            report($exception);

            return back()->withErrors([
                'current_password' => 'Akun belum dapat dihapus karena masih terhubung dengan data lain. Hubungi pengelola BRAVE.',
            ], 'accountDelete');
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('status', 'Akun BRAVE berhasil dihapus.');
    }
}
