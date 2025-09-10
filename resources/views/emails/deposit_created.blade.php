<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deposit Confirmation - Digital Online Product</title>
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
                           Digital Online Product</td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding: 40px 30px;">
                            <h2 style="font-size: 26px; color: #FC8500; margin-bottom: 20px; font-weight: bold;">Hello {{ $name }},</h2>

                            <p style="font-size: 16px; margin-bottom: 25px;">We’re excited to confirm that your deposit request has been successfully created. Here are the details:</p>

                            <table cellpadding="12" cellspacing="0" style="width: 100%; background-color: #fff8f0; border-radius: 6px; margin-bottom: 25px; border: 1px solid #fed7aa;">
                                <tr>
                                    <td style="font-weight: bold; color: #333333; width: 40%;">Amount:</td>
                                    <td style="color: #333333;">₦{{ number_format($amount) }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight: bold; color: #333333; width: 40%;">Bank:</td>
                                    <td style="color: #333333;">{{ $bank_name }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight: bold; color: #333333; width: 40%;">Account Number:</td>
                                    <td style="color: #333333;">{{ $account_number }}</td>
                                </tr>
                            </table>

                            <p style="font-size: 16px; margin-bottom: 25px;">To complete the process, please upload your payment receipt by clicking the button below:</p>

                            <p style="text-align: center; margin-bottom: 25px;">
                                <a href="{{ url('deposit') }}" class="button">Upload Receipt</a>
                            </p>

                            <p style="font-size: 16px; color: #666666;">Thank you for trusting Digital Online Product for your digital needs!</p>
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
                                    <img src="https://cdn-icons-png.flaticon.com/512/733/733547.png" alt="Facebook" style="width: 24px; height: 24px; vertical-align: middle;">
                                </a>
                                <a href="https://twitter.com/digitalonlineproduct" target="_blank" style="margin: 0 12px;">
                                    <img src="https://cdn-icons-png.flaticon.com/512/733/733579.png" alt="Twitter" style="width: 24px; height: 24px; vertical-align: middle;">
                                </a>
                                <a href="https://linkedin.com/company/digitalonlineproduct" target="_blank" style="margin: 0 12px;">
                                    <img src="https://cdn-icons-png.flaticon.com/512/733/733561.png" alt="LinkedIn" style="width: 24px; height: 24px; vertical-align: middle;">
                                </a>
                            </p>
                            <p>Have questions? Reach us at <a href="mailto:support@digitalonlineproduct.com" style="color: #FC8500;">support@digitalonlineproduct.com</a></p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>