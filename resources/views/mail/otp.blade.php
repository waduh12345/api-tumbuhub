<x-mail::message>
# Hello{{ $user?->name ? ', ' . $user->name : '' }}! 👋

You've requested a verification code to {{ $purpose ?? 'verify your email address' }}.

<x-mail::panel>
<div style="text-align: center;">
<p style="margin: 0; font-size: 14px; color: #6b7280;">Your verification code is:</p>
<p style="margin: 16px 0; font-size: 36px; font-weight: bold; letter-spacing: 8px; color: #111827;">{{ $oneTimePassword->password }}</p>
<p style="margin: 0; font-size: 13px; color: #9ca3af;">This code will expire in <strong>{{ $expiresIn ?? '5' }} minutes</strong></p>
</div>
</x-mail::panel>

**How to use this code:**
1. Go back to the verification page
2. Enter the code above
3. Complete your verification

<x-mail::subcopy>
**Security Notice:** If you didn't request this code, please ignore this email. Someone may have entered your email address by mistake. Do not share this code with anyone.
</x-mail::subcopy>

Thanks,<br>
**{{ config('app.name') }} Team**
</x-mail::message>
