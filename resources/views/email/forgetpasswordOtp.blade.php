<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Your Flovide password reset code</title>
</head>
<body style="margin:0;padding:0;background:#f2f5fa;font-family:Arial,Helvetica,sans-serif;color:#172033;">
    <div style="display:none;max-height:0;overflow:hidden;">Use this code to continue resetting your Flovide password.</div>
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background:#f2f5fa;">
        <tr><td align="center" style="padding:32px 16px;">
            <table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0" style="width:100%;max-width:600px;background:#fff;border:1px solid #e3e9f2;border-radius:12px;">
                @include('email.partials.brand-logo')
                <tr><td style="padding:24px 32px;background:#173b70;color:#fff;border-radius:12px 12px 0 0;"><span style="font-size:20px;font-weight:bold;">Flovide</span><span style="float:right;font-size:12px;color:#d9e7fa;">ACCOUNT SECURITY</span></td></tr>
                <tr><td style="padding:32px;font-size:15px;line-height:1.7;">
                    <h1 style="margin:0 0 18px;font-size:24px;color:#172033;">Reset your password</h1>
                    <p style="margin:0 0 16px;">Hello {{ $user->business_name ?? $user->first_name ?? $user->name ?? 'there' }},</p>
                    <p style="margin:0 0 18px;">Use this one-time code to continue resetting your Flovide password:</p>
                    <p style="margin:0 0 20px;padding:18px;background:#f5f8fc;border:1px solid #dfe8f3;border-radius:8px;text-align:center;font-size:30px;font-weight:bold;letter-spacing:7px;color:#173b70;">{{ $forget_verification_otp }}</p>
                    <p style="margin:0 0 12px;color:#59677c;">If you did not request a password reset, ignore this email. Do not share this code with anyone.</p>
                    <p style="margin:0;">The Flovide team</p>
                </td></tr>
                <tr><td style="padding:16px 32px;border-top:1px solid #e8edf4;color:#69758a;font-size:12px;">A password reset was requested for your Flovide account.</td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
