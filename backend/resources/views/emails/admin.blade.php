<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="x-apple-disable-message-reformatting">
    <title>New Pending Review</title>
    <!--[if mso]>
    <noscript>
        <xml>
            <o:OfficeDocumentSettings>
                <o:PixelsPerInch>96</o:PixelsPerInch>
            </o:OfficeDocumentSettings>
        </xml>
    </noscript>
    <![endif]-->
    <style>
        /* Reset */
        body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
        img { -ms-interpolation-mode: bicubic; border: 0; height: auto; line-height: 100%; outline: none; text-decoration: none; }
        body { margin: 0; padding: 0; width: 100% !important; height: 100% !important; }

        /* Email Styles */
        .email-wrapper { background-color: #f4f5f7; padding: 40px 20px; }
        .email-container { max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08); }
        .email-header { background-color: #1a56db; padding: 32px 40px; text-align: center; }
        .email-header h1 { color: #ffffff; font-size: 22px; font-weight: 700; margin: 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; }
        .email-body { padding: 40px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #333333; line-height: 1.6; }
        .email-body p { margin: 0 0 16px; font-size: 15px; }
        .car-badge { display: inline-block; background-color: #eef2ff; color: #1a56db; padding: 6px 14px; border-radius: 20px; font-weight: 600; font-size: 14px; margin: 8px 0 16px; }
        .alert-box { background-color: #fef3c7; color: #92400e; padding: 16px 24px; border-radius: 6px; border-left: 4px solid #f59e0b; margin: 16px 0; }
        .email-footer { background-color: #f9fafb; padding: 24px 40px; text-align: center; border-top: 1px solid #e5e7eb; }
        .email-footer p { margin: 0; font-size: 12px; color: #9ca3af; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; line-height: 1.5; }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
            <tr>
                <td align="center">
                    <div class="email-container">
                        {{-- Header --}}
                        <div class="email-header">
                            <h1>caReview — Admin</h1>
                        </div>

                        {{-- Body --}}
                        <div class="email-body">
                            <p>Hello Admin,</p>

                            <div class="alert-box">
                                <strong>🔔 New Review Pending Approval</strong>
                            </div>

                            <p>User <strong>{{ $userName }}</strong> has submitted a new review for:</p>

                            <div style="text-align: center;">
                                <span class="car-badge">{{ $make }} {{ $model }} ({{ $year }})</span>
                            </div>

                            <p>Please log in to the admin panel to approve or decline this review.</p>

                            <p style="margin-bottom: 0;">
                                Best regards,<br>
                                <strong>caReview System</strong>
                            </p>
                        </div>

                        {{-- Footer --}}
                        <div class="email-footer">
                            <p>
                                This is an automated notification from caReview.<br>
                                &copy; {{ date('Y') }} caReview. All rights reserved.
                            </p>
                        </div>
                    </div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
