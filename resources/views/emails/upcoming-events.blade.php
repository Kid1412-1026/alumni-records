<x-mail::message>
# {{ $event->title }}

@if ($event->poster)
<img src="{{ asset('storage/' . $event->poster) }}" alt="Event Poster" style="max-width: 100%; height: auto; margin-bottom: 20px;">
@endif

**Date:** {{ \Carbon\Carbon::parse($event->event_date)->format('F j, Y') }}

@if ($event->start_time && $event->end_time)
**Time:** {{ \Carbon\Carbon::parse($event->start_time)->format('g:i A') }} – {{ \Carbon\Carbon::parse($event->end_time)->format('g:i A') }}
@endif

**Location:** {{ $event->location }}

{{ $event->description }}

<x-mail::button :url="url('/events/' . $event->id)">
View Event Details
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
