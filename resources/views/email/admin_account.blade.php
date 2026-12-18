<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin account created</title>
</head>
<body style="margin:0;padding:0;background:#f2f5fa;font-family:Arial,Helvetica,sans-serif;color:#172033;">
    <div style="display:none;max-height:0;overflow:hidden;">Your Flovide administrator account has been created.</div>
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background:#f2f5fa;">
        <tr><td align="center" style="padding:32px 16px;">
            <table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0" style="width:100%;max-width:600px;background:#fff;border:1px solid #e3e9f2;border-radius:12px;">
                @include('email.partials.brand-logo')
                <tr><td style="padding:26px 32px;background:#173b70;border-radius:12px 12px 0 0;color:#fff;"><p style="margin:0;font-size:20px;font-weight:bold;">Flovide</p><p style="margin:6px 0 0;color:#d9e7fa;font-size:13px;">ADMIN ACCOUNT</p></td></tr>
                <tr><td style="padding:30px 32px;font-size:15px;line-height:1.7;">
                    <h1 style="margin:0 0 16px;font-size:24px;color:#172033;">Admin account created</h1>
                    <p style="margin:0 0 16px;">Hello {{ $name }},</p>
                    <p style="margin:0 0 18px;">An administrator account has been created for you on {{ config('app.name', 'Flovide') }}. Sign in with the password provided separately by your administrator.</p>
                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-collapse:collapse;background:#f7f9fc;border:1px solid #e1e8f2;">
                        <tr><td style="padding:11px;border-bottom:1px solid #e1e8f2;color:#69758a;">Name</td><td style="padding:11px;border-bottom:1px solid #e1e8f2;">{{ $name }}</td></tr>
                        <tr><td style="padding:11px;border-bottom:1px solid #e1e8f2;color:#69758a;">Email</td><td style="padding:11px;border-bottom:1px solid #e1e8f2;">{{ $email }}</td></tr>
                        <tr><td style="padding:11px;color:#69758a;">Role</td><td style="padding:11px;">{{ $role }}</td></tr>
                    </table>
                    <p style="margin:18px 0;">Change your password after your first sign-in. Never share your password.</p>
                    <p style="margin:0 0 16px;"><a href="{{ url('/admin/login') }}" style="color:#1756a9;">Open the admin sign-in page</a></p>
                    <p style="margin:0;">If you did not expect this account, contact your system administrator.</p>
                </td></tr>
                <tr><td style="padding:16px 32px;background:#f8fafc;border-top:1px solid #e8edf4;color:#69758a;font-size:12px;">This message was sent because an administrator account was created for you.</td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
