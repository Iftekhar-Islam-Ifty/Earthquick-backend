<?php

namespace App\Http\Controllers;

use App\Mail\RthquickNotice;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;
use Throwable;

class AdminEmailChallengeController extends Controller
{
    private const CODE_LIFETIME_SECONDS = 600;

    public function show(Request $request): View|RedirectResponse
    {
        $admin = $this->admin($request);
        if (! $admin->hasVerifiedEmail()) {
            return redirect()->route('verification.notice');
        }
        if ($admin->admin_email_challenge_completed_at) {
            return redirect()->route('admin.dashboard');
        }

        $deliveryError = null;
        if (! $request->session()->has('admin.email_code_hash')
            || (int) $request->session()->get('admin.email_code_expires_at', 0) <= time()) {
            $deliveryError = $this->sendCode($request, $admin);
        }

        return view('auth.admin-email-challenge', compact('deliveryError'));
    }

    public function resend(Request $request): RedirectResponse
    {
        $admin = $this->admin($request);
        if (! $admin->hasVerifiedEmail()) {
            return redirect()->route('verification.notice');
        }
        if ($admin->admin_email_challenge_completed_at) {
            return redirect()->route('admin.dashboard');
        }

        $error = $this->sendCode($request, $admin);
        return $error ? back()->withErrors(['code' => $error])
            : back()->with('status', 'A new code has been sent. The previous code is no longer valid.');
    }

    public function verify(Request $request): RedirectResponse
    {
        $admin = $this->admin($request);
        if (! $admin->hasVerifiedEmail()) {
            return redirect()->route('verification.notice');
        }
        if ($admin->admin_email_challenge_completed_at) {
            return redirect()->route('admin.dashboard');
        }

        $key = 'admin-email-code-verify:'.$admin->id.'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors(['code' => 'Too many attempts. Try again in '.RateLimiter::availableIn($key).' seconds.']);
        }

        $request->validate(['code' => ['required', 'regex:/^\d{6}$/']]);
        $hash = $request->session()->get('admin.email_code_hash');
        $expiresAt = (int) $request->session()->get('admin.email_code_expires_at', 0);
        if (! is_string($hash) || $expiresAt <= time()) {
            $request->session()->forget(['admin.email_code_hash', 'admin.email_code_expires_at']);
            return back()->withErrors(['code' => 'This code expired. Request a new code.']);
        }
        if (! Hash::check($request->input('code'), $hash)) {
            RateLimiter::hit($key, self::CODE_LIFETIME_SECONDS);
            return back()->withErrors(['code' => 'The code is incorrect.']);
        }

        $admin->forceFill(['admin_email_challenge_completed_at' => now()])->save();
        RateLimiter::clear($key);
        $request->session()->forget(['admin.email_code_hash', 'admin.email_code_expires_at']);
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    private function sendCode(Request $request, User $admin): ?string
    {
        $key = 'admin-email-code-send:'.$admin->id.'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 3)) {
            return 'Too many code requests. Try again in '.RateLimiter::availableIn($key).' seconds.';
        }

        RateLimiter::hit($key, self::CODE_LIFETIME_SECONDS);
        $code = (string) random_int(100000, 999999);
        try {
            // Deliver directly: an access code must never wait in the retry outbox.
            Mail::to($admin->email)->send(new RthquickNotice(
                'Your Rthquick admin access code',
                "Your one-time admin access code is {$code}. It expires in 10 minutes. If you did not sign in, change your password.",
                'admin_access_code'
            ));
        } catch (Throwable $exception) {
            Log::warning('Admin access code delivery failed', ['admin_id' => $admin->id, 'exception' => $exception::class]);
            return 'The code could not be sent. Check the mail connection and try again.';
        }

        $request->session()->put([
            'admin.email_code_hash' => Hash::make($code),
            'admin.email_code_expires_at' => time() + self::CODE_LIFETIME_SECONDS,
        ]);
        return null;
    }

    private function admin(Request $request): User
    {
        abort_unless($request->user()?->is_admin, 403);
        return $request->user();
    }
}
