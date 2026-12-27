<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::guard('employee')->check()) {
            return redirect()->route('employee.home');
        }

        return view('employee.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'login' => ['required', 'string'],
            'pin' => ['required', 'string'],
        ]);

        $login = trim($data['login']);
        $digits = digits_only($login);

        $employee = Employee::query()
            ->where(function ($query) use ($login, $digits) {
                $query->where('emp_code', $login)
                    ->orWhere('username', $login)
                    ->orWhere('phone', $login);

                if ($digits !== '') {
                    $query->orWhere('phone', $digits);
                }
            })
            ->first();

        if (! $employee || ! Hash::check($data['pin'], $employee->pin)) {
            return back()->withErrors(['login' => 'Invalid employee ID / mobile or PIN.'])->withInput();
        }

        if (! $employee->isActive()) {
            return back()->withErrors(['login' => 'This account is inactive. Contact admin.'])->withInput();
        }

        Auth::guard('employee')->login($employee, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('employee.home'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('employee')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('employee.login');
    }
}
