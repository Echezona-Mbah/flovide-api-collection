<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Your Flovide sign-in code</title>
</head>
<body style="margin:0;padding:0;background:#edf3f9;font-family:Arial,Helvetica,sans-serif;color:#172033;">
    <div style="display:none;max-height:0;overflow:hidden;">Your one-time Flovide sign-in code expires in five minutes.</div>
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background:#edf3f9;">
        <tr><td align="center" style="padding:32px 16px;">
            <table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0" style="width:100%;max-width:600px;background:#fff;border-radius:10px;border-top:5px solid #173b70;">
                @include('email.partials.brand-logo')
                <tr><td style="padding:26px 32px 0;"><p style="margin:0;color:#173b70;font-size:20px;font-weight:bold;">Flovide <span style="color:#7b8799;font-size:13px;font-weight:normal;">SECURE SIGN-IN</span></p></td></tr>
                <tr><td style="padding:26px 32px 32px;font-size:15px;line-height:1.7;">
                    <h1 style="margin:0 0 14px;font-size:24px;color:#172033;">Your sign-in code</h1>
                    <p style="margin:0 0 14px;">Hello {{ $name }},</p>
                    <p style="margin:0 0 18px;">Use this one-time code to complete your sign-in. It expires in 5 minutes.</p>
                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin:0 0 20px;background:#f5f8fc;border:1px dashed #9cb4d0;border-radius:8px;">
                        <tr><td align="center" style="padding:20px;font-size:30px;font-weight:bold;letter-spacing:7px;color:#173b70;">{{ $otp }}</td></tr>
                    </table>
                    <p style="margin:0 0 12px;color:#59677c;">Flovide staff will never ask you to share this code. If you did not request it, ignore this email.</p>
                    <p style="margin:0;">The Flovide team</p>
                </td></tr>
                <tr><td style="padding:16px 32px;background:#f8fafc;color:#69758a;font-size:12px;">This code is for your Flovide account only.</td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
