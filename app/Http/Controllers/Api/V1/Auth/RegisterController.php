<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\OtpNotification;
use Illuminate\Http\Request;
use Spatie\OneTimePasswords\Models\OneTimePassword;

class RegisterController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|numeric|unique:users,phone',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|string|in:owner,sales,user',
        ]);

        $status = $request->role === 'owner' ? \App\Enums\UserStatusEnum::INACTIVE : \App\Enums\UserStatusEnum::ACTIVE;

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'referral' => randomString(),
            'password' => bcrypt($request->password),
            'status' => $status,
        ]);

        // Assign default role
        $user->syncRoles([$request->role]);

        // Send otp email
        $oneTimePassword = $user->createOneTimePassword(5); // 5 minutes validity
        $user->notify(
            new OtpNotification(
                oneTimePassword: $oneTimePassword,
                subject: 'Verify Your Email',
                purpose: 'verify your email address',
                expiresIn: 5,
            )
        );

        // Save activity
        activity()->performedOn($user)->causedBy($user)->event('Register')->log('Register');

        return $this->responseWithCreated($user);
    }

    public function resendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user->hasVerifiedEmail()) {
            return $this->responseWithError('Email already verified.', 400);
        }

        // Resend OTP email
        $oneTimePassword = $user->createOneTimePassword(5); // 5 minutes validity
        $user->notify(
            new OtpNotification(
                oneTimePassword: $oneTimePassword,
                subject: 'Verify Your Email',
                purpose: 'verify your email address',
                expiresIn: 5,
            )
        );

        return $this->responseWithSuccess('OTP resent successfully.');
    }

    public function validateEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'otp' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user->hasVerifiedEmail()) {
            return $this->responseWithError('Email already verified.', 400);
        }

        // Validate OTP
        $result = OneTimePassword::query()
            ->where('authenticatable_type', User::class)
            ->where('authenticatable_id', $user->id)
            ->where('password', $request->otp)
            ->where('expires_at', '>', now())
            ->first();

        if ($result) {
            $user->markEmailAsVerified();

            $result->delete();

            return $this->responseWithSuccess('Email verified successfully.');
        }

        return $this->responseWithError('Invalid OTP.', 400);
    }
}
