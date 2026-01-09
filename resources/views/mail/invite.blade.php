<x-mail::message>
# You are invited to join {{ $program->title }}

To accept the invitation, visit the link below:

<x-mail::button :url="$acceptUrl">
Accept Invitation
</x-mail::button>

Join now to get started!
</x-mail::message>
