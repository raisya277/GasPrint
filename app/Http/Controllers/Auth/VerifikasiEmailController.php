<?php
// GasPrint | Bagian Raisya


namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VerifikasiEmailController extends Controller
{
    /** Halaman "cek email kamu". */
    public function notice(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        if ($user->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        $previewUrl = null;
        if ($this->isPreview() && $user->isCustomer()) {
            $previewUrl = \Illuminate\Support\Facades\URL::temporarySignedRoute(
                'verification.verify', now()->addMinutes(60),
                ['id' => $user->getKey(), 'hash' => sha1($user->getEmailForVerification())]
            );
        }

        return view('auth.verifikasi-email', compact('previewUrl'));
    }

    private function isPreview(): bool
    {
        return app()->environment('local') && config('preview.enabled') && config('mail.default') === 'log';
    }

    /** Link di dalam email mengarah ke sini. */
    public function verify(EmailVerificationRequest $request): RedirectResponse
    {
        $request->fulfill();

        return redirect()->intended(route('dashboard'))->with('sukses', 'Email berhasil diverifikasi. Sekarang kamu bisa memesan.');
    }

    /** Tombol "kirim ulang email verifikasi". */
    public function send(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('sukses', $this->isPreview() ? 'Tautan verifikasi baru sudah siap.' : 'Tautan verifikasi baru sudah dikirim ke email kamu.');
    }
}
