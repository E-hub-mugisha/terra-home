<x-mail::message>
# New website enquiry

**From:** {{ $contactMessage->fullName() }}<br>
**Email:** {{ $contactMessage->email }}<br>
@if ($contactMessage->phone)
**Phone:** {{ $contactMessage->phone }}<br>
@endif
**Subject:** {{ $contactMessage->subjectLabel() }}

<x-mail::panel>
{{ $contactMessage->message }}
</x-mail::panel>

Reply to this email to answer {{ $contactMessage->first_name }} directly.

Sent from the contact form on {{ config('app.name') }}.
</x-mail::message>
