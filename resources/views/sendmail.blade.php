<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Inquiry - B. R. Equipments</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f6f9; margin: 0; padding: 20px; color: #333333;">
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 8px; overflow: hidden; border: 1px solid #e2e8f0; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
        <div style="background: #c81912; padding: 20px 24px; color: #ffffff;">
            <h2 style="margin: 0; font-size: 20px; font-weight: bold; letter-spacing: 0.5px;">B. R. EQUIPMENTS PVT. LTD.</h2>
            <p style="margin: 4px 0 0; font-size: 13px; opacity: 0.9;">New Website Inquiry Received</p>
        </div>
        <div style="padding: 24px;">
            <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
                <tr>
                    <td style="padding: 10px 0; border-bottom: 1px solid #f1f5f9; font-weight: bold; width: 140px; color: #64748b;">Full Name:</td>
                    <td style="padding: 10px 0; border-bottom: 1px solid #f1f5f9; color: #0f172a; font-weight: 600;">{{ $name }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px 0; border-bottom: 1px solid #f1f5f9; font-weight: bold; color: #64748b;">Email Address:</td>
                    <td style="padding: 10px 0; border-bottom: 1px solid #f1f5f9; color: #0f172a;"><a href="mailto:{{ $email }}" style="color: #c81912; text-decoration: none;">{{ $email }}</a></td>
                </tr>
                <tr>
                    <td style="padding: 10px 0; border-bottom: 1px solid #f1f5f9; font-weight: bold; color: #64748b;">Mobile No:</td>
                    <td style="padding: 10px 0; border-bottom: 1px solid #f1f5f9; color: #0f172a;">
                        @if(!empty($phone))
                            <a href="tel:{{ $phone }}" style="color: #c81912; text-decoration: none; font-weight: 600;">{{ $phone }}</a>
                        @else
                            <span style="color: #94a3b8;">Not provided</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="padding: 10px 0; border-bottom: 1px solid #f1f5f9; font-weight: bold; color: #64748b;">Requirement:</td>
                    <td style="padding: 10px 0; border-bottom: 1px solid #f1f5f9; color: #0f172a;">{{ !empty($subject) ? $subject : 'N/A' }}</td>
                </tr>
            </table>

            <div style="margin-top: 20px; padding: 16px; background-color: #f8fafc; border-radius: 6px; border-left: 4px solid #c81912;">
                <div style="font-size: 12px; text-transform: uppercase; font-weight: bold; color: #64748b; margin-bottom: 6px;">Project / Equipment Specifications:</div>
                <div style="font-size: 14px; line-height: 1.6; color: #1e293b; white-space: pre-line;">{{ $msg }}</div>
            </div>

            <div style="margin-top: 24px; text-align: center; font-size: 12px; color: #94a3b8; border-top: 1px solid #f1f5f9; padding-top: 16px;">
                This message was submitted via the contact form on <a href="https://brequipments.com" style="color: #64748b; text-decoration: none;">brequipments.com</a>.
            </div>
        </div>
    </div>
</body>
</html>