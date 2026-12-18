<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verify your Flovide email</title>
</head>
<body style="margin:0;padding:0;background:#f2f5fa;font-family:Arial,Helvetica,sans-serif;color:#172033;">
    <div style="display:none;max-height:0;overflow:hidden;">Use this code to verify your email address.</div>
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background:#f2f5fa;">
        <tr><td align="center" style="padding:32px 16px;">
            <table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0" style="width:100%;max-width:600px;background:#fff;border:1px solid #e3e9f2;border-radius:12px;">
                @include('email.partials.brand-logo')
                <tr><td style="padding:20px 32px;border-bottom:3px solid #2d75c7;"><span style="font-size:20px;font-weight:bold;color:#173b70;">Flovide</span><span style="float:right;padding:5px 10px;background:#eef5ff;border-radius:14px;color:#245a94;font-size:12px;">EMAIL VERIFICATION</span></td></tr>
                <tr><td style="padding:32px;font-size:15px;line-height:1.7;">
                    <h1 style="margin:0 0 18px;font-size:24px;color:#172033;">Verify your email address</h1>
                    <p style="margin:0 0 16px;">Hello {{ $user->business_name ?? $user->first_name ?? $user->name ?? 'there' }},</p>
                    <p style="margin:0 0 18px;">Enter this code in Flovide to finish setting up your account:</p>
                    <p style="margin:0 0 20px;padding:18px;background:#f5f8fc;border:1px solid #dfe8f3;border-radius:8px;text-align:center;font-size:30px;font-weight:bold;letter-spacing:7px;color:#173b70;">{{ $email_verification_otp }}</p>
                    <p style="margin:0 0 12px;color:#59677c;">If you did not create a Flovide account, you can ignore this email.</p>
                    <p style="margin:0;">The Flovide team</p>
                </td></tr>
                <tr><td style="padding:18px 32px;background:#f8fafc;border-top:1px solid #e8edf4;color:#69758a;font-size:12px;">This message was sent to verify an email address for a Flovide account.</td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
