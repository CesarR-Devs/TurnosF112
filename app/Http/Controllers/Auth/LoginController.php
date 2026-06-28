<?php
declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class LoginController extends Controller
{
    public function __construct(private OtpService $otp) {}

    public function show(): Response
    {
        $usernames = User::orderBy('name')->pluck('name', 'username')->toArray();
        return Inertia::render('Auth/Login', ['usernames' => $usernames]);
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt(['username' => $credentials['username'], 'password' => $credentials['password']], false)) {
            return back()->withErrors(['username' => 'Credenciales incorrectas.'])->withInput();
        }

        $user = Auth::user();

        $request->session()->regenerate();

        if (env('DISABLE_2FA', false)) {
            $request->session()->put('two_factor_verified', true);
            return match(true) {
                in_array($user->role, ['doctor','due','tes']) => redirect()->route('staff.welcome'),
                default => redirect()->route('dashboard'),
            };
        }

        // Send OTP
        $this->otp->generate($user);

        $request->session()->put('two_factor_user_id', $user->id);
        $request->session()->forget('two_factor_verified');

        return redirect()->route('two-factor.show');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
