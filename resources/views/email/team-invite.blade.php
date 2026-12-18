<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Flovide team invitation</title>
</head>
<body style="margin:0;padding:0;background:#f2f5fa;font-family:Arial,Helvetica,sans-serif;color:#172033;">
    <div style="display:none;max-height:0;overflow:hidden;">You have been invited to join a team on Flovide.</div>
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background:#f2f5fa;">
        <tr><td align="center" style="padding:32px 16px;">
            <table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0" style="width:100%;max-width:600px;background:#fff;border:1px solid #e3e9f2;border-radius:12px;">
                @include('email.partials.brand-logo')
                <tr><td align="center" style="padding:28px 32px;background:#173b70;border-radius:12px 12px 0 0;"><p style="margin:0;color:#fff;font-size:20px;font-weight:bold;">Flovide</p><p style="margin:8px 0 0;color:#d9e7fa;font-size:13px;">TEAM INVITATION</p></td></tr>
                <tr><td align="center" style="padding:32px;font-size:15px;line-height:1.7;">
                    <h1 style="margin:0 0 16px;font-size:24px;color:#172033;">Join the team</h1>
                    <p style="margin:0 0 20px;">Hello, <strong>{{ $ownerName }}</strong> invited you to join their team on Flovide.</p>
                    <p style="margin:0 0 20px;"><a href="{{ $url }}" style="display:inline-block;padding:13px 22px;background:#245c9e;border-radius:6px;color:#fff;text-decoration:none;font-weight:bold;">Accept invitation</a></p>
                    <p style="margin:0 0 8px;color:#59677c;">If the button does not work, copy this address into your browser:</p>
                    <p style="margin:0 0 18px;word-break:break-all;"><a href="{{ $url }}" style="color:#1756a9;">{{ $url }}</a></p>
                    <p style="margin:0;color:#59677c;">If you were not expecting this invitation, you can ignore this email.</p>
                </td></tr>
                <tr><td align="center" style="padding:16px;background:#f8fafc;border-top:1px solid #e8edf4;color:#69758a;font-size:12px;">Flovide team access invitation</td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
