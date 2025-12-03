@component('mail::message')
@php
    $logo = isset($settings['firm_logo']) && $settings['firm_logo'] ? asset('storage/' . $settings['firm_logo']) : null;
    $firmName = $settings['firm_name'] ?? 'Law Firm';
@endphp

@if($logo)
<div style="text-align: center; margin-bottom: 30px;">
    <img src="{{ $logo }}" alt="{{ $firmName }}" style="max-height: 80px;">
</div>
@endif

# Event Reminder

Hello {{ $user->name }},

You have an upcoming event:

**Event:** {{ $event->title }}

@if($event->description)
**Description:**  
{{ $event->description }}
@endif

**Date & Time:**  
{{ $event->start_date->format('M d, Y h:i A') }} - {{ $event->end_date->format('h:i A') }}

@if($event->location)
**Location:** {{ $event->location }}
@endif

@if($event->matter)
**Related Matter:** {{ $event->matter->title }}
@endif

@component('mail::button', ['url' => url('/calendar')])
View Calendar
@endcomponent

{{ str_replace('\n', "\n", $settings['mail_signature'] ?? 'Best Regards,\nLaw Firm Management Team') }}

@endcomponent
