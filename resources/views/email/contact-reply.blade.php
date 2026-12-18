<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $subjectLine }}</title>
</head>
<body style="margin:0;padding:0;background:#edf3f9;font-family:Arial,Helvetica,sans-serif;color:#172033;">
    <div style="display:none;max-height:0;overflow:hidden;">The Flovide team has replied to your enquiry.</div>
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background:#edf3f9;">
        <tr><td align="center" style="padding:32px 16px;">
            <table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0" style="width:100%;max-width:600px;background:#fff;border-radius:10px;border-top:5px solid #173b70;">
                @include('email.partials.brand-logo')
                <tr><td style="padding:24px 32px 0;"><span style="font-size:20px;font-weight:bold;color:#173b70;">Flovide</span><span style="float:right;color:#69758a;font-size:12px;">SUPPORT REPLY</span></td></tr>
                <tr><td style="padding:24px 32px 32px;font-size:15px;line-height:1.7;">
                    <h1 style="margin:0 0 16px;font-size:24px;color:#172033;">{{ $subjectLine }}</h1>
                    <p style="margin:0 0 14px;">Hello {{ $firstName }},</p>
                    <p style="margin:0 0 16px;">The Flovide team has replied to your enquiry:</p>
                    <div style="padding:16px;background:#f6f8fb;border:1px solid #e1e8f2;border-radius:6px;">{!! nl2br(e($messageBody)) !!}</div>
                    <p style="margin:20px 0 0;">Reply to this email if you have any other questions.<br>The Flovide team</p>
                </td></tr>
                <tr><td style="padding:16px 32px;background:#f8fafc;border-top:1px solid #e8edf4;color:#69758a;font-size:12px;">This reply is about your Flovide support enquiry.</td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
