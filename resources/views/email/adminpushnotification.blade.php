<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $subjectTitle }}</title>
</head>
<body style="margin:0;padding:0;background:#f2f5fa;font-family:Arial,Helvetica,sans-serif;color:#172033;">
    <div style="display:none;max-height:0;overflow:hidden;">A message from the Flovide team.</div>
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background:#f2f5fa;">
        <tr><td align="center" style="padding:32px 16px;">
            <table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0" style="width:100%;max-width:600px;background:#fff;border:1px solid #e3e9f2;border-radius:12px;">
                @include('email.partials.brand-logo')
                <tr><td style="padding:22px 32px;border-bottom:1px solid #e8edf4;"><span style="font-size:20px;font-weight:bold;color:#173b70;">Flovide</span><span style="float:right;color:#69758a;font-size:12px;">ANNOUNCEMENT</span></td></tr>
                <tr><td style="padding:30px 32px;font-size:15px;line-height:1.7;">
                    <h1 style="margin:0 0 16px;font-size:24px;color:#172033;">{{ $subjectTitle }}</h1>
                    <p style="margin:0 0 16px;">Hello {{ $business_name }},</p>
                    <div style="padding:16px;background:#f6f8fb;border-left:3px solid #3978b9;white-space:pre-line;">{{ $messageBody }}</div>
                    <p style="margin:20px 0 0;">The Flovide team</p>
                </td></tr>
                <tr><td style="padding:16px 32px;background:#f8fafc;border-top:1px solid #e8edf4;color:#69758a;font-size:12px;">This message is from the Flovide team.</td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
