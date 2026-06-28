<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\OtpCode;
use App\Models\User;

class OtpService
{
    public function generate(User $user, string $purpose = 'verification'): string
    {
        OtpCode::where('user_id', $user->id)
            ->whereNull('used_at')
            ->delete();

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        OtpCode::create([
            'user_id'    => $user->id,
            'code'       => $code,
            'expires_at' => now()->addMinutes(10),
        ]);

        $to = $user->email ?? config('mail.from.address');

        $this->sendNativeMail($to, $code, $user->name, $purpose);

        return $code;
    }

    public function verify(User $user, string $code): bool
    {
        $otp = OtpCode::where('user_id', $user->id)
            ->where('code', $code)
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->first();

        if (!$otp) return false;

        $otp->update(['used_at' => now()]);
        return true;
    }

    private function sendNativeMail(string $to, string $code, string $recipientName, string $purpose): void
    {
        $subject = $purpose === 'reset'
            ? 'Código de restablecimiento del sistema — Turnos F112'
            : 'Código de verificación — Turnos F112';

        $html = view('mail.otp', compact('code', 'recipientName', 'purpose'))->render();

        $from    = config('mail.from.address', 'noreply@turnosf112.app');
        $appName = config('mail.from.name', 'Turnos F112');

        $headers  = "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        $headers .= "From: {$appName} <{$from}>\r\n";
        $headers .= "X-Mailer: PHP/" . PHP_VERSION . "\r\n";

        mail($to, $subject, $html, $headers);
    }
}