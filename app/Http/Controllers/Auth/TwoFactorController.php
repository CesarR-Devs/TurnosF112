<?php
declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class TwoFactorController extends Controller
{
    public function __construct(private OtpService $otp) {}

    public function show(): Response
    {
        return Inertia::render('Auth/TwoFactor');
    }

    public function verify(Request $request)
    {
        $request->validate(['code' => ['required', 'string', 'size:6']]);

        $user = Auth::user();
        if (!$user || !$this->otp->verify($user, $request->code)) {
            return back()->withErrors(['code' => 'Código inválido o expirado.']);
        }

        $request->session()->put('two_factor_verified', true);

        // Redirect by role
        if ($user->isStaff()) {
            return redirect()->route('staff.welcome');
        }
        return redirect()->route('dashboard');
    }
}
