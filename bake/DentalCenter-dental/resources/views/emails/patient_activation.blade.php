<!DOCTYPE html>
<html lang="{{ app()->getLocale() === 'ar' ? 'ar' : 'en' }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('mail.activation_subject', ['name' => $patient->name]) }}</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #f5f7fa; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 40px auto; background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.06); }
        .header { background: #1e3a5f; padding: 32px 24px; text-align: center; }
        .header h1 { color: #fff; margin: 0; font-size: 22px; font-weight: 700; }
        .body { padding: 32px 24px; }
        .body p { color: #4a5568; line-height: 1.7; margin: 0 0 16px; font-size: 15px; }
        .btn { display: inline-block; background: #1e3a5f; color: #fff !important; text-decoration: none; padding: 14px 36px; border-radius: 12px; font-weight: 700; font-size: 15px; margin: 16px 0; }
        .btn:hover { background: #2b4f7a; }
        .footer { padding: 24px; text-align: center; border-top: 1px solid #e2e8f0; }
        .footer p { color: #a0aec0; font-size: 13px; margin: 0; }
        .note { font-size: 13px; color: #718096; margin-top: 16px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>{{ __('mail.activation_heading') }}</h1>
        </div>
        <div class="body">
            <p>{{ __('mail.activation_hello', ['name' => $patient->name]) }}</p>
            <p>{{ __('mail.activation_body') }}</p>
            <div style="text-align: center;">
                <a href="{{ $activationUrl }}" class="btn">{{ __('mail.activation_button') }}</a>
            </div>
            <p class="note">{{ __('mail.activation_expiry') }}</p>
            <p class="note">{{ __('mail.activation_ignore') }}</p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. {{ __('mail.all_rights') }}</p>
        </div>
    </div>
</body>
</html>
