@component('mail::message')
@php
    $logo = isset($settings['firm_logo']) && $settings['firm_logo'] ? asset('storage/' . $settings['firm_logo']) : null;
    $firmName = $settings['firm_name'] ?? 'Law Firm';
    $firmAddress = $settings['firm_address'] ?? '';
    $firmPhone = $settings['firm_phone'] ?? '';
    $firmEmail = $settings['firm_email'] ?? '';
@endphp

@if($logo)
<div style="text-align: center; margin-bottom: 30px;">
    <img src="{{ $logo }}" alt="{{ $firmName }}" style="max-height: 80px;">
</div>
@endif

# Invoice #{{ $bill->bill_number }}

**{{ $firmName }}**  
@if($firmAddress){{ $firmAddress }}<br>@endif
@if($firmPhone)Phone: {{ $firmPhone }}<br>@endif
@if($firmEmail)Email: {{ $firmEmail }}@endif

---

**Bill To:**  
{{ $bill->client->name }}  
@if($bill->client->email){{ $bill->client->email }}<br>@endif
@if($bill->client->address){{ $bill->client->address }}@endif

**Bill Details:**  
- **Matter:** {{ $bill->matter->title }}  
- **Issue Date:** {{ $bill->issue_date->format('M d, Y') }}  
- **Due Date:** {{ $bill->due_date->format('M d, Y') }}  
- **Status:** {{ ucfirst($bill->status) }}

---

@component('mail::table')
| Description | Quantity | Rate | Amount |
|------------|----------|------|--------|
@foreach($bill->items as $item)
| {{ $item->description }} | {{ $item->quantity }} | ${{ number_format($item->rate, 2) }} | ${{ number_format($item->amount, 2) }} |
@endforeach
| | | **Total:** | **${{ number_format($bill->total_amount, 2) }}** |
@endcomponent

@if($bill->notes)
**Notes:**  
{{ $bill->notes }}
@endif

---

@if($bill->status === 'unpaid' || $bill->status === 'overdue')
@component('mail::button', ['url' => url('/bills/' . $bill->id)])
View Invoice
@endcomponent
@endif

{{ str_replace('\n', "\n", $settings['mail_signature'] ?? 'Best Regards,\nLaw Firm Management Team') }}

@endcomponent
