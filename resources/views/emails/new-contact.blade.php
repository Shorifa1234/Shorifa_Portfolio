<x-mail::message>
# New Contact Message

You have received a new message from your portfolio website.

<x-mail::panel>
**Name:** {{ $contact->name }}
**Email:** {{ $contact->email }}
**Date:** {{ $contact->created_at->format('d M Y, h:i A') }}
</x-mail::panel>

**Message:**

{{ $contact->message }}

<x-mail::button :url="url('/admin/contacts/' . $contact->id)" color="primary">
View in Admin Panel
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
