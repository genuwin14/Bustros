<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Email Verification</title>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f4f4f4;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f4f4f4; padding: 20px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
                    <!-- Header with Logo/Image -->
                    <tr>
                        <td style="background-color: #2c3e50; padding: 10px;" align="center">
                            <h1 style="color: #fff;">BUSTROS</h1>
                        </td>
                    </tr>

                    <!-- Email Body -->
                    <tr>
                        <td style="padding: 30px;">
                            <h2 style="color: #333333;">Hi there,</h2>
                            <p style="color: #555555; font-size: 16px;">Your verification code is:</p>
                            <p style="font-size: 24px; font-weight: bold; color: #2c3e50; margin: 20px 0;">
                                {{ $code }}
                            </p>
                            <p style="color: #555555;">Thank you for registering with Bustros. If you did not request this code, please ignore this email.</p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #ecf0f1; text-align: center; padding: 20px; font-size: 14px; color: #888;">
                            &copy; {{ date('Y') }} Bustros. All rights reserved.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
