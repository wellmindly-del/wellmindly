<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class UniversityMiddleware
{
    public function handle($request, Closure $next)
    {
        $user = Auth::guard('university')->user();

        if (!$user) {
            return redirect()->route('university.login');
        }

        // 🔥 case-insensitive + trim safe check
        if (strtolower(trim($user->role)) !== 'university') {
            Auth::guard('university')->logout();
			  $request->session()->flush();  // flush session to prevent crossover
        $request->session()->regenerate();
            return redirect()->route('university.login')
                ->withErrors(['email' => 'You cannot access this page.']);
        }

        return $next($request);
    }
}
