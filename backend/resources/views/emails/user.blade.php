<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="x-apple-disable-message-reformatting">
    <title>{{ $status === 'confirmed' ? 'Review Confirmed' : 'Review Update' }}</title>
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
        .status-confirmed { background-color: #d1fae5; color: #065f46; padding: 16px 24px; border-radius: 6px; border-left: 4px solid #10b981; margin: 16px 0; }
        .status-refused { background-color: #fee2e2; color: #991b1b; padding: 16px 24px; border-radius: 6px; border-left: 4px solid #ef4444; margin: 16px 0; }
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
                            <h1>caReview</h1>
                        </div>

                        {{-- Body --}}
                        <div class="email-body">
                            <p>Hello,</p>

                            <p>We have an update regarding your review for:</p>

                            <div style="text-align: center;">
                                <span class="car-badge">{{ $make }} {{ $model }} ({{ $year }})</span>
                            </div>

                            @if($status === 'confirmed')
                                <div class="status-confirmed">
                                    <strong>✅ Review Approved</strong><br>
                                    Your review has been confirmed by our team and is now live on the platform. Thank you for sharing your experience!
                                </div>
                            @else
                                <div class="status-refused">
                                    <strong>❌ Review Not Approved</strong><br>
                                    Unfortunately, your review could not be approved as it did not meet our community guidelines. Please review our policy and feel free to submit a revised review.
                                </div>
                            @endif

                            <p>If you have any questions, feel free to reach out to our support team.</p>

                            <p style="margin-bottom: 0;">
                                Best regards,<br>
                                <strong>The caReview Team</strong>
                            </p>
                        </div>

                        {{-- Footer --}}
                        <div class="email-footer">
                            <p>
                                This is an automated message from caReview.<br>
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
