<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New {{ ucfirst($type) }} registration</title>
</head>
<body style="margin:0;padding:0;background:#f2f5fa;font-family:Arial,Helvetica,sans-serif;color:#172033;">
    <div style="display:none;max-height:0;overflow:hidden;">A new Flovide account has been registered.</div>
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background:#f2f5fa;">
        <tr><td align="center" style="padding:32px 16px;">
            <table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0" style="width:100%;max-width:600px;background:#fff;border:1px solid #e3e9f2;border-radius:12px;">
                @include('email.partials.brand-logo')
                <tr><td style="padding:24px 32px;background:#173b70;border-radius:12px 12px 0 0;color:#fff;"><p style="margin:0;font-size:20px;font-weight:bold;">Flovide</p><p style="margin:6px 0 0;color:#d9e7fa;font-size:13px;">ADMINISTRATION</p></td></tr>
                <tr><td style="padding:30px 32px;font-size:14px;line-height:1.6;">
                    <h1 style="margin:0 0 12px;font-size:23px;color:#172033;">New {{ ucfirst($type) }} registration</h1>
                    <p style="margin:0 0 18px;">A new {{ $type }} account was registered on Flovide.</p>
                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-collapse:collapse;background:#f7f9fc;border:1px solid #e1e8f2;">
                        <tr><td style="padding:11px;border-bottom:1px solid #e1e8f2;color:#69758a;">Name</td><td style="padding:11px;border-bottom:1px solid #e1e8f2;">{{ $account->firstname ?? '' }} {{ $account->lastname ?? '' }}@if($type === 'business' && !empty($account->business_name)) ({{ $account->business_name }})@endif</td></tr>
                        <tr><td style="padding:11px;border-bottom:1px solid #e1e8f2;color:#69758a;">Email</td><td style="padding:11px;border-bottom:1px solid #e1e8f2;">{{ $account->email }}</td></tr>
                        <tr><td style="padding:11px;border-bottom:1px solid #e1e8f2;color:#69758a;">Phone</td><td style="padding:11px;border-bottom:1px solid #e1e8f2;">{{ $account->person_phone ?? 'N/A' }}</td></tr>
                        <tr><td style="padding:11px;border-bottom:1px solid #e1e8f2;color:#69758a;">Country</td><td style="padding:11px;border-bottom:1px solid #e1e8f2;">{{ $account->country ?? $account->countries_id ?? 'N/A' }}</td></tr>
                        @if($type === 'business')
                            <tr><td style="padding:11px;border-bottom:1px solid #e1e8f2;color:#69758a;">Business type</td><td style="padding:11px;border-bottom:1px solid #e1e8f2;">{{ $account->business_type ?? 'N/A' }}</td></tr>
                            <tr><td style="padding:11px;border-bottom:1px solid #e1e8f2;color:#69758a;">Industry</td><td style="padding:11px;border-bottom:1px solid #e1e8f2;">{{ $account->industry ?? 'N/A' }}</td></tr>
                        @endif
                        <tr><td style="padding:11px;color:#69758a;">Registered</td><td style="padding:11px;">{{ now()->format('d M Y, h:i A') }}</td></tr>
                    </table>
                    <p style="margin:18px 0 0;color:#59677c;">Automated administrative notification.</p>
                </td></tr>
                <tr><td style="padding:15px 32px;border-top:1px solid #e8edf4;color:#69758a;font-size:12px;">&copy; {{ date('Y') }} Flovide</td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
