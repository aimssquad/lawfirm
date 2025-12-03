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

# Task Reminder

Hello {{ $task->assignedTo->name }},

You have a task that requires your attention:

**Task:** {{ $task->title }}

@if($task->description)
**Description:**  
{{ $task->description }}
@endif

@if($task->matter)
**Related Matter:** {{ $task->matter->title }}
@endif

**Priority:** {{ ucfirst($task->priority) }}  
**Due Date:** {{ $task->due_date ? $task->due_date->format('M d, Y') : 'No due date' }}  
**Status:** {{ ucfirst($task->status) }}

@component('mail::button', ['url' => url('/tasks')])
View Task
@endcomponent

{{ str_replace('\n', "\n", $settings['mail_signature'] ?? 'Best Regards,\nLaw Firm Management Team') }}

@endcomponent
