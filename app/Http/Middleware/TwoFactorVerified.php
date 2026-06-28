<?php
declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TwoFactorVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        if (env('DISABLE_2FA', false) || $request->session()->get('two_factor_verified')) {
            return $next($request);
        }
        return redirect()->route('two-factor.show');
    }
}
