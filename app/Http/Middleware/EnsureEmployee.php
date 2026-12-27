<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureEmployee
{
    public function handle(Request $request, Closure $next): Response
    {
        $employee = auth()->guard('employee')->user();

        if (! $employee) {
            return redirect()->route('employee.login');
        }

        if (! $employee->isActive()) {
            auth()->guard('employee')->logout();

            return redirect()->route('employee.login')->withErrors([
                'login' => 'This employee account is inactive. Contact admin.',
            ]);
        }

        return $next($request);
    }
}
