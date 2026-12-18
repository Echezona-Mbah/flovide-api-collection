<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome to Flovide</title>
</head>
<body style="margin:0;padding:0;background:#f2f5fa;font-family:Arial,Helvetica,sans-serif;color:#172033;">
    <div style="display:none;max-height:0;overflow:hidden;">Your Flovide account is ready.</div>
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background:#f2f5fa;">
        <tr><td align="center" style="padding:32px 16px;">
            <table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0" style="width:100%;max-width:600px;background:#fff;border:1px solid #e3e9f2;border-radius:12px;">
                @include('email.partials.brand-logo')
                <tr><td style="padding:28px 32px;background:#173b70;border-radius:12px 12px 0 0;">
                    <p style="margin:0;color:#fff;font-size:20px;font-weight:bold;">Flovide</p>
                    <p style="margin:6px 0 0;color:#d9e7fa;font-size:13px;">Your account, ready when you are</p>
                </td></tr>
                <tr><td style="padding:32px;font-size:15px;line-height:1.7;">
                    <h1 style="margin:0 0 18px;font-size:25px;line-height:1.3;color:#172033;">Welcome to Flovide</h1>
                    <p style="margin:0 0 16px;">Hello {{ $user->business_name ?? $user->first_name ?? $user->name ?? 'there' }},</p>
                    <p style="margin:0 0 16px;">Your account is ready. You can now sign in and use Flovide's services.</p>
                    <p style="margin:0;">Thank you,<br>The Flovide team</p>
                </td></tr>
                <tr><td style="padding:18px 32px;border-top:1px solid #e8edf4;color:#69758a;font-size:12px;">&copy; {{ date('Y') }} Flovide</td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
