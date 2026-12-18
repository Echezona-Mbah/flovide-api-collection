<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Interac collection email mismatch</title>
</head>
<body style="margin:0;padding:0;background:#f2f5fa;font-family:Arial,Helvetica,sans-serif;color:#172033;">
    <div style="display:none;max-height:0;overflow:hidden;">A transaction needs manual review.</div>
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background:#f2f5fa;">
        <tr><td align="center" style="padding:32px 16px;">
            <table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0" style="width:100%;max-width:600px;background:#fff;border:1px solid #e3e9f2;border-radius:12px;">
                @include('email.partials.brand-logo')
                <tr><td style="padding:24px 32px;background:#fff5e8;border-bottom:1px solid #f0dfc7;border-radius:12px 12px 0 0;">
                    <p style="margin:0;color:#173b70;font-size:20px;font-weight:bold;">Flovide</p>
                    <p style="margin:6px 0 0;color:#7a5a2a;font-size:13px;">MANUAL REVIEW REQUIRED</p>
                </td></tr>
                <tr><td style="padding:30px 32px;font-size:15px;line-height:1.7;">
                    <h1 style="margin:0 0 14px;font-size:23px;color:#172033;">Interac collection email mismatch</h1>
                    <p style="margin:0 0 18px;">The email reported for this Interac collection does not match the email on the transaction.</p>
                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-collapse:collapse;background:#f7f9fc;border:1px solid #e1e8f2;">
                        <tr><td style="padding:11px;border-bottom:1px solid #e1e8f2;color:#69758a;">Reference</td><td style="padding:11px;border-bottom:1px solid #e1e8f2;">{{ $reference }}</td></tr>
                        <tr><td style="padding:11px;border-bottom:1px solid #e1e8f2;color:#69758a;">Transaction ID</td><td style="padding:11px;border-bottom:1px solid #e1e8f2;">{{ $transactionId }}</td></tr>
                        <tr><td style="padding:11px;border-bottom:1px solid #e1e8f2;color:#69758a;">Expected email</td><td style="padding:11px;border-bottom:1px solid #e1e8f2;">{{ $expectedEmail }}</td></tr>
                        <tr><td style="padding:11px;color:#69758a;">Received email</td><td style="padding:11px;">{{ $receivedEmail }}</td></tr>
                    </table>
                    <p style="margin:18px 0 0;">The webhook was not applied, the transaction status was left unchanged, and the wallet was not credited. Please review this transaction manually.</p>
                </td></tr>
                <tr><td style="padding:16px 32px;border-top:1px solid #e8edf4;color:#69758a;font-size:12px;">Automated security and payment review notice.</td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
