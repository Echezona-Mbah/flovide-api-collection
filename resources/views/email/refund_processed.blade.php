<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Refund processed</title>
</head>
<body style="margin:0;padding:0;background:#f2f5fa;font-family:Arial,Helvetica,sans-serif;color:#172033;">
    <div style="display:none;max-height:0;overflow:hidden;">A refund has been returned to your Flovide balance.</div>
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background:#f2f5fa;">
        <tr><td align="center" style="padding:32px 16px;">
            <table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0" style="width:100%;max-width:600px;background:#fff;border:1px solid #e3e9f2;border-radius:12px;">
                @include('email.partials.brand-logo')
                <tr><td style="padding:24px 32px;background:#eaf5ee;border-bottom:1px solid #d6e8da;border-radius:12px 12px 0 0;">
                    <p style="margin:0;color:#23613c;font-size:20px;font-weight:bold;">Flovide</p>
                    <p style="margin:6px 0 0;color:#4f765e;font-size:13px;">REFUND CONFIRMATION</p>
                </td></tr>
                <tr><td style="padding:30px 32px;font-size:15px;line-height:1.7;">
                    <h1 style="margin:0 0 14px;font-size:24px;color:#172033;">Your refund has been processed</h1>
                    <p style="margin:0 0 18px;">A refund has been added to your Flovide balance. Here are the details:</p>
                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-collapse:collapse;background:#f7f9fc;border:1px solid #e1e8f2;">
                        <tr><td style="padding:12px;border-bottom:1px solid #e1e8f2;color:#69758a;">Refund amount</td><td align="right" style="padding:12px;border-bottom:1px solid #e1e8f2;font-weight:bold;">{{ number_format($refundAmount, 2) }} {{ $tx->currency ?? '' }}</td></tr>
                        <tr><td style="padding:12px;border-bottom:1px solid #e1e8f2;color:#69758a;">Updated balance</td><td align="right" style="padding:12px;border-bottom:1px solid #e1e8f2;">{{ number_format($newBalance, 2) }} {{ $tx->currency ?? '' }}</td></tr>
                        <tr><td style="padding:12px;color:#69758a;">Reference</td><td align="right" style="padding:12px;">{{ $tx->reference ?? $tx->order_id ?? 'N/A' }}</td></tr>
                    </table>
                    <p style="margin:18px 0 0;">If you have questions about this transaction, reply to this email to contact Flovide support.</p>
                </td></tr>
                <tr><td style="padding:16px 32px;border-top:1px solid #e8edf4;color:#69758a;font-size:12px;">This is a transaction update for your Flovide account.</td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
