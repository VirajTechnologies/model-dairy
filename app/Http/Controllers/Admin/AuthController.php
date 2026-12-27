<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminOtp;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::guard('web')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::guard('web')->attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Invalid admin email or password.'])->withInput();
        }

        $request->session()->regenerate();
        AuditLog::record('Admin Login', $credentials['email']);

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function showForgot(): View
    {
        return view('admin.forgot-password');
    }

    public function sendOtp(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::query()->where('email', $data['email'])->first();
        if (! $user) {
            return back()->withErrors(['email' => 'No admin account found for this email.'])->withInput();
        }

        $otp = (string) random_int(100000, 999999);
        AdminOtp::query()->where('email', $data['email'])->delete();
        AdminOtp::query()->create([
            'email' => $data['email'],
            'otp' => Hash::make($otp),
            'expires_at' => now()->addMinutes(15),
        ]);

        Log::info('Admin password reset OTP', ['email' => $data['email'], 'otp' => $otp]);

        return redirect()
            ->route('admin.password.forgot')
            ->with('otp_email', $data['email'])
            ->with('otp_preview', config('app.debug') ? $otp : null)
            ->with('success', 'Reset OTP generated. Check the log or the on-screen OTP in local mode.');
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'otp' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $record = AdminOtp::query()
            ->where('email', $data['email'])
            ->latest()
            ->first();

        if (! $record || $record->expires_at->isPast() || ! Hash::check($data['otp'], $record->otp)) {
            return back()->withErrors(['otp' => 'Invalid or expired OTP.'])->withInput();
        }

        $user = User::query()->where('email', $data['email'])->firstOrFail();
        $user->update(['password' => $data['password']]);
        $record->delete();
        AuditLog::record('Password Reset', $user->email, 'Admin password updated via OTP', $user->name);

        return redirect()->route('admin.login')->with('success', 'Password updated. Please sign in.');
    }
}
