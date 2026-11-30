<?php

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
        return $request->user()->hasVerifiedEmail()
            ? redirect()->route('dashboard')
            : view('auth.verifikasi-email');
    }

    /** Link di dalam email mengarah ke sini. */
    public function verify(EmailVerificationRequest $request): RedirectResponse
    {
        $request->fulfill();

        return redirect()->route('dashboard')->with('sukses', 'Email berhasil diverifikasi. Sekarang kamu bisa memesan.');
    }

    /** Tombol "kirim ulang email verifikasi". */
    public function send(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('sukses', 'Link verifikasi baru sudah dikirim ke email kamu.');
    }
}
