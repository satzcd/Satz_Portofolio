<x-mail::message>
# New Portfolio Inquiry

**From:** {{ $contactMessage->sender_name }} ({{ $contactMessage->sender_email }})  
**Subject:** {{ $contactMessage->subject }}

---

{{ $contactMessage->message }}

<x-mail::button :url="route('admin.messages.show', $contactMessage)">
View in Admin Dashboard
</x-mail::button>

Sent from {{ config('app.name') }}.
</x-mail::message>
