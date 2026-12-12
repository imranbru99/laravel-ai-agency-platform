<div style="font-family:sans-serif;max-width:600px;margin:auto;padding:24px;">
    {!! nl2br(e($draft->body)) !!}
    <hr style="margin-top:24px;border:none;border-top:1px solid #e2e8f0;">
    <p style="font-size:12px;color:#64748b;">{{ setting_tr('brand.name', 'en', config('app.name')) }} &middot; {{ setting('contact.email') }}</p>
</div>
