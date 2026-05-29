<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>New Contact Message</title>
</head>
<body style="margin:0;background:#f3f2ef;color:#171326;font-family:Arial,sans-serif;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f3f2ef;padding:32px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="640" cellspacing="0" cellpadding="0" style="max-width:640px;width:100%;background:#ffffff;border:1px solid #171326;">
                    <tr>
                        <td style="padding:24px;border-bottom:1px solid #171326;">
                            <h1 style="margin:0;color:#171326;font-size:24px;line-height:1.1;">New Contact Message</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px;">
                            <p><strong>Name:</strong> {{ $data['name'] }}</p>
                            <p><strong>Email:</strong> {{ $data['email'] }}</p>
                            <p><strong>Subject:</strong> {{ $data['subject'] }}</p>
                            <p style="margin-top:24px;"><strong>Message:</strong></p>
                            <div style="white-space:pre-line;line-height:1.6;">{{ $data['message'] }}</div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
