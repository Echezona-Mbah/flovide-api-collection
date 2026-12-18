@php
    $isFailed = ($status ?? '') === 'failed';
    $title = $isFailed ? 'Transfer unsuccessful' : 'Transfer completed';
    $introMessage = $status_message ?? ($isFailed
        ? 'Your transfer could not be completed. Review the details below.'
        : 'Your transfer was processed successfully. Review the details below.');
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Flovide transfer update</title>
</head>
<body style="margin:0;padding:0;background:#f2f5fa;font-family:Arial,Helvetica,sans-serif;color:#172033;">
    <div style="display:none;max-height:0;overflow:hidden;">A transfer status update from Flovide.</div>
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background:#f2f5fa;">
        <tr><td align="center" style="padding:32px 16px;">
            <table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0" style="width:100%;max-width:600px;background:#fff;border:1px solid #e3e9f2;border-radius:12px;">
                @include('email.partials.brand-logo')
                <tr><td style="padding:24px 32px;background:{{ $isFailed ? '#8b3131' : '#173b70' }};border-radius:12px 12px 0 0;">
                    <p style="margin:0;color:#fff;font-size:20px;font-weight:bold;">Flovide</p>
                    <p style="margin:6px 0 0;color:#e3ebf7;font-size:13px;">TRANSFER UPDATE</p>
                </td></tr>
                <tr><td style="padding:30px 32px;font-size:15px;line-height:1.7;">
                    <h1 style="margin:0 0 14px;font-size:24px;color:#172033;">{{ $title }}</h1>
                    <p style="margin:0 0 10px;">Hello {{ $name ?? 'there' }},</p>
                    <p style="margin:0 0 18px;">{{ $introMessage }}</p>
                    @if($isFailed && !empty($failure_reason))
                        <p style="margin:0 0 18px;padding:12px;background:#fff4f3;border:1px solid #f2d3cf;border-radius:6px;color:#7a2c25;"><strong>Reason:</strong> {{ $failure_reason }}</p>
                    @endif
                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-collapse:collapse;background:#f7f9fc;border:1px solid #e1e8f2;">
                        <tr><td style="padding:11px;border-bottom:1px solid #e1e8f2;color:#69758a;">Amount sent</td><td align="right" style="padding:11px;border-bottom:1px solid #e1e8f2;font-weight:bold;">{{ $amount_sent ?? 'N/A' }} {{ $sending_currency ?? '' }}</td></tr>
                        <tr><td style="padding:11px;border-bottom:1px solid #e1e8f2;color:#69758a;">Recipient receives</td><td align="right" style="padding:11px;border-bottom:1px solid #e1e8f2;">{{ $recipient_amount ?? 'N/A' }} {{ $recipient_currency ?? '' }}</td></tr>
                        <tr><td style="padding:11px;border-bottom:1px solid #e1e8f2;color:#69758a;">Transfer fee</td><td align="right" style="padding:11px;border-bottom:1px solid #e1e8f2;">{{ $fee ?? 'N/A' }} {{ $sending_currency ?? '' }}</td></tr>
                        <tr><td style="padding:11px;border-bottom:1px solid #e1e8f2;color:#69758a;">Total debited</td><td align="right" style="padding:11px;border-bottom:1px solid #e1e8f2;font-weight:bold;">{{ $total_amount ?? 'N/A' }} {{ $sending_currency ?? '' }}</td></tr>
                        <tr><td style="padding:11px;border-bottom:1px solid #e1e8f2;color:#69758a;">Current balance</td><td align="right" style="padding:11px;border-bottom:1px solid #e1e8f2;">{{ $current_balance ?? 'N/A' }} {{ $sending_currency ?? '' }}</td></tr>
                        <tr><td style="padding:11px;color:#69758a;">Reference</td><td align="right" style="padding:11px;">{{ $reference ?? 'N/A' }}</td></tr>
                    </table>
                    <p style="margin:18px 0 0;">Questions about this transaction? Reply to this email to contact Flovide support.</p>
                </td></tr>
                <tr><td style="padding:16px 32px;border-top:1px solid #e8edf4;color:#69758a;font-size:12px;">This is a transaction update for your Flovide account.</td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
