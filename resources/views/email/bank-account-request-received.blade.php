<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New bank account request</title>
</head>
<body style="margin:0;padding:0;background:#edf3f9;font-family:Arial,Helvetica,sans-serif;color:#172033;">
    <div style="display:none;max-height:0;overflow:hidden;">A bank account request is ready for administrative review.</div>
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background:#edf3f9;">
        <tr><td align="center" style="padding:32px 16px;">
            <table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0" style="width:100%;max-width:600px;background:#fff;border:1px solid #e3e9f2;border-radius:12px;">
                @include('email.partials.brand-logo')
                <tr><td style="padding:25px 32px;background:#173b70;border-radius:12px 12px 0 0;color:#fff;"><p style="margin:0;font-size:20px;font-weight:bold;">Flovide</p><p style="margin:6px 0 0;color:#d9e7fa;font-size:13px;">ADMIN REVIEW</p></td></tr>
                <tr><td style="padding:30px 32px;font-size:15px;line-height:1.7;">
                    <h1 style="margin:0 0 14px;font-size:23px;color:#172033;">New bank account request</h1>
                    <p style="margin:0 0 18px;">A personal user submitted a request for a Nigerian bank account.</p>
                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-collapse:collapse;background:#f7f9fc;border:1px solid #e1e8f2;">
                        <tr><td style="padding:11px;border-bottom:1px solid #e1e8f2;color:#69758a;">Request ID</td><td style="padding:11px;border-bottom:1px solid #e1e8f2;">#{{ $bankAccountRequest->id }}</td></tr>
                        <tr><td style="padding:11px;border-bottom:1px solid #e1e8f2;color:#69758a;">Name</td><td style="padding:11px;border-bottom:1px solid #e1e8f2;">{{ $bankAccountRequest->personal->first_name }} {{ $bankAccountRequest->personal->last_name }}</td></tr>
                        <tr><td style="padding:11px;border-bottom:1px solid #e1e8f2;color:#69758a;">Email</td><td style="padding:11px;border-bottom:1px solid #e1e8f2;">{{ $bankAccountRequest->personal->email }}</td></tr>
                        <tr><td style="padding:11px;color:#69758a;">Status</td><td style="padding:11px;">{{ ucfirst($bankAccountRequest->status) }}</td></tr>
                    </table>
                    <p style="margin:18px 0 0;">Sign in to the Flovide admin dashboard to review this request.</p>
                </td></tr>
                <tr><td style="padding:16px 32px;border-top:1px solid #e8edf4;color:#69758a;font-size:12px;">Automated notification for Flovide administrators.</td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
