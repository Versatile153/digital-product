<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt Confirmation - Digital Online Product</title>
    <style>
        /* Reset styles for email clients */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', Helvetica, sans-serif;
            line-height: 1.6;
            color: #333333;
            background-color: #f5f5f5;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            max-width: 600px;
        }
        a {
            color: #FC8500;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        .container {
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .button {
            display: inline-block;
            padding: 12px 28px;
            background-color: #FC8500;
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }
        .button:hover {
            background-color: #e67600;
        }
    </style>
</head>
<body>
    <!-- Main Wrapper -->
    <table align="center" cellpadding="0" cellspacing="0" style="background-color: #f5f5f5; padding: 30px;">
        <tr>
            <td>
                <!-- Container -->
                <table class="container" cellpadding="0" cellspacing="0">
                    <!-- Header -->
                    <tr>
                        <td style="background-color: #FC8500; padding: 25px; text-align: center;">
                            Digital Online Product
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding: 40px 30px;">
                            <h2 style="font-size: 26px; color: #FC8500; margin-bottom: 20px; font-weight: bold;">Hello {{ $name }},</h2>

                            <p style="font-size: 16px; margin-bottom: 25px;">Great news! We’ve received your payment receipt for the deposit of <strong>₦{{ number_format($amount, 2) }}</strong>.</p>

                            <p style="font-size: 16px; margin-bottom: 25px;">Our team is reviewing it now, and we’ll notify you as soon as it’s processed. This usually takes 1-2 business days.</p>

                            <p style="font-size: 16px; margin-bottom: 25px;">If you have any questions in the meantime, feel free to reach out to us!</p>

                            <p style="text-align: center; margin-bottom: 25px;">
                                <a href="{{ url('/contact/digital') }}" class="button">Contact Support</a>
                            </p>

                            <p style="font-size: 16px; color: #666666;">Thank you for your trust in Digital Online Product!</p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #fff8f0; padding: 25px; text-align: center; font-size: 13px; color: #666666; border-top: 1px solid #fed7aa;">
                            <p style="margin-bottom: 10px; font-weight: bold;">Digital Online Product</p>
                            <p style="margin-bottom: 15px;">© {{ date('Y') }} Digital Online Product. All rights reserved.</p>
                            <p style="margin-bottom: 15px;">
                                <a href="{{ url('/contact/digital') }}" style="color: #FC8500; margin: 0 10px;">Contact Us</a> | 
                                <a href="{{ url('/privacy/digital') }}" style="color: #FC8500; margin: 0 10px;">Privacy Policy</a> | 
                                <a href="{{ url('/terms/digital') }}" style="color: #FC8500; margin: 0 10px;">Terms of Service</a>
                            </p>
                            <p style="margin-bottom: 15px;">
                                <a href="https://facebook.com/digitalonlineproduct" target="_blank" style="margin: 0 12px;">
                                    <img src="{{ asset('images/facebook.png') }}" alt="Facebook" style="width: 24px; height: 24px; vertical-align: middle;">
                                </a>
                                <a href="https://twitter.com/digitalonlineproduct" target="_blank" style="margin: 0 12px;">
                                    <img src="{{ asset('images/twitter.png') }}" alt="Twitter" style="width: 24px; height: 24px; vertical-align: middle;">
                                </a>
                                <a href="https://linkedin.com/company/digitalonlineproduct" target="_blank" style="margin: 0 12px;">
                                    <img src="{{ asset('images/linkedin.png') }}" alt="LinkedIn" style="width: 24px; height: 24px; vertical-align: middle;">
                                </a>
                            </p>
                            <p>Need assistance? Email us at <a href="mailto:support@digitalonlineproduct.com" style="color: #FC8500;">support@digitalonlineproduct.com</a></p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>