<x-mail::message>
# You're Invited! 🎉

Hi there,

You've been invited to join **{{ $program->title }}** as an affiliate partner.

<x-mail::panel>
<div style="text-align: center;">
<p style="margin: 0; font-size: 14px; color: #6b7280;">Program Details</p>
<p style="margin: 8px 0; font-size: 18px; font-weight: bold; color: #111827;">{{ $program->title }}</p>
@if($program->sub_title)
<p style="margin: 0; font-size: 13px; color: #6b7280;">{{ $program->sub_title }}</p>
@endif
</div>
</x-mail::panel>

**What you'll get:**
- Access to exclusive marketing materials
- Earn commissions on successful referrals
- Track your performance in real-time

<x-mail::button :url="$acceptUrl" color="primary">
Accept Invitation
</x-mail::button>

<x-mail::subcopy>
If you're having trouble clicking the button, copy and paste this URL into your browser: {{ $acceptUrl }}
</x-mail::subcopy>

Thanks,<br>
**{{ config('app.name') }} Team**
</x-mail::message>
