<div style="font-family:sans-serif;max-width:600px;margin:auto;padding:24px;">
    <h2>Consultation Confirmed</h2>
    <p>Hello {{ $consultation->name }},</p>
    <p>Your AI architecture consultation with {{ setting_tr('brand.name', 'en', config('app.name')) }} is confirmed.</p>
    @if($consultation->slot)
        <p><strong>Date:</strong> {{ $consultation->slot->slot_date->format('l, F j, Y') }}<br>
        <strong>Time:</strong> {{ $consultation->slot->start_time }} – {{ $consultation->slot->end_time }} ({{ $consultation->slot->timezone }})</p>
    @endif
    <p><strong>Topic:</strong> {{ $consultation->topic }}</p>
</div>
