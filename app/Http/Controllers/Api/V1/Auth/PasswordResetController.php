<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\OtpNotification;
use Illuminate\Http\Request;
use Spatie\OneTimePasswords\Models\OneTimePassword;

class PasswordResetController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        // Send otp email
        $user = User::where('email', $request->email)->first();
        $oneTimePassword = $user->createOneTimePassword(5); // 5 minutes validity
        $user->notify(
            new OtpNotification(
                oneTimePassword: $oneTimePassword,
                subject: 'OTP for Password Reset',
            )
        );

        return $this->responseWithSuccess('Password reset OTP sent to your email.');
    }

    public function validateOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'otp' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::where('email', $request->email)->first();

        // Validate OTP
        $result = OneTimePassword::query()
            ->where('authenticatable_type', User::class)
            ->where('authenticatable_id', $user->id)
            ->where('password', $request->otp)
            ->where('expires_at', '>', now())
            ->first();

        if ($result) {
            $result->delete();

            // Update password
            $user->password = bcrypt($request->password);
            $user->save();

            return $this->responseWithSuccess('Password reset successfully.');
        }

        return $this->responseWithError('Invalid or expired OTP.', 400);
    }

    public function resendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        // Resend OTP email
        $user = User::where('email', $request->email)->first();
        $oneTimePassword = $user->createOneTimePassword(5); // 5 minutes validity
        $user->notify(
            new OtpNotification(
                oneTimePassword: $oneTimePassword,
                subject: 'OTP for Password Reset',
            )
        );

        return $this->responseWithSuccess('OTP resent successfully.');
    }
}
