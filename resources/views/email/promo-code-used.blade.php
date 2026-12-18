<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Promo code used</title>
</head>
<body style="margin:0;padding:0;background:#f2f5fa;font-family:Arial,Helvetica,sans-serif;color:#172033;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background:#f2f5fa;">
        <tr><td align="center" style="padding:32px 16px;">
            <table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0" style="width:100%;max-width:600px;background:#fff;border:1px solid #e3e9f2;border-radius:12px;">
                @include('email.partials.brand-logo')
                <tr><td style="padding:24px 32px;background:#173b70;border-radius:12px 12px 0 0;color:#fff;">
                    <p style="margin:0;font-size:20px;font-weight:bold;">Flovide</p>
                    <p style="margin:6px 0 0;color:#d9e7fa;font-size:13px;">PROMO CODE ALERT</p>
                </td></tr>
                <tr><td style="padding:30px 32px;font-size:14px;line-height:1.6;">
                    <h1 style="margin:0 0 12px;font-size:23px;color:#172033;">A promo code was used</h1>
                    <p style="margin:0 0 18px;">A reward is pending your approval. The transfer fee was waived automatically.</p>
                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-collapse:collapse;background:#f7f9fc;border:1px solid #e1e8f2;">
                        <tr><td style="padding:11px;border-bottom:1px solid #e1e8f2;color:#69758a;">Promo code</td><td style="padding:11px;border-bottom:1px solid #e1e8f2;font-weight:bold;">{{ $redemption->promoCode->code ?? 'N/A' }}</td></tr>
                        <tr><td style="padding:11px;border-bottom:1px solid #e1e8f2;color:#69758a;">Code type</td><td style="padding:11px;border-bottom:1px solid #e1e8f2;">{{ $redemption->promoCode?->is_public ? 'Public - anyone' : 'Account owner' }}</td></tr>
                        <tr><td style="padding:11px;border-bottom:1px solid #e1e8f2;color:#69758a;">Redeemer account</td><td style="padding:11px;border-bottom:1px solid #e1e8f2;">{{ ucfirst($redemption->redeemer_type) }} #{{ $redemption->redeemer_id }}</td></tr>
                        <tr><td style="padding:11px;border-bottom:1px solid #e1e8f2;color:#69758a;">Qualifying transfer</td><td style="padding:11px;border-bottom:1px solid #e1e8f2;">{{ number_format($redemption->transaction_amount, 2) }} {{ $redemption->transaction_currency }}</td></tr>
                        <tr><td style="padding:11px;border-bottom:1px solid #e1e8f2;color:#69758a;">Transaction reference</td><td style="padding:11px;border-bottom:1px solid #e1e8f2;">{{ $redemption->transaction->reference ?? 'N/A' }}</td></tr>
                        <tr><td style="padding:11px;border-bottom:1px solid #e1e8f2;color:#69758a;">Fee waived</td><td style="padding:11px;border-bottom:1px solid #e1e8f2;">{{ number_format($redemption->fee_waived, 2) }} {{ $redemption->transaction_currency }}</td></tr>
                        <tr><td style="padding:11px;border-bottom:1px solid #e1e8f2;color:#69758a;">Pending reward</td><td style="padding:11px;border-bottom:1px solid #e1e8f2;">{{ number_format($redemption->reward_amount, 2) }} {{ $redemption->reward_currency }}</td></tr>
                        <tr><td style="padding:11px;border-bottom:1px solid #e1e8f2;color:#69758a;">Destination wallet</td><td style="padding:11px;border-bottom:1px solid #e1e8f2;">{{ $redemption->rewardBalance->name ?? 'N/A' }} ({{ $redemption->reward_currency }})</td></tr>
                        <tr><td style="padding:11px;color:#69758a;">Used at</td><td style="padding:11px;">{{ $redemption->created_at?->format('d M Y, h:i A') ?? now()->format('d M Y, h:i A') }}</td></tr>
                    </table>
                    <p style="margin:18px 0 0;color:#59677c;">Review and approve or reject the reward from Promo Code Management.</p>
                </td></tr>
                <tr><td style="padding:15px 32px;border-top:1px solid #e8edf4;color:#69758a;font-size:12px;">&copy; {{ date('Y') }} Flovide</td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
