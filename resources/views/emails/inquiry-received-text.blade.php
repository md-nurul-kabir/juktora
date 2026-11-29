{{ $inquiry->type === 'project_brief' ? 'New project brief' : 'New contact message' }} {{ $inquiry->reference }}

Name: {{ $inquiry->name }}
Email: {{ $inquiry->email }}
@if ($inquiry->phone)Phone / WhatsApp: {{ $inquiry->phone }}
@endif
@if ($inquiry->company)Company: {{ $inquiry->company }}
@endif
@foreach ($summary as $label => $value)
{{ $label }}: {{ $value }}
@endforeach
Language: {{ $visitorLocale }}
@if ($inquiry->source_page)Source page: {{ $inquiry->source_page }}
@endif

Message:
{{ $inquiry->message }}

Reply: {{ $replyUrl }}
@if ($visitorWhatsapp)WhatsApp: {{ $visitorWhatsapp }}
@endif
Admin: {{ $adminUrl }}
