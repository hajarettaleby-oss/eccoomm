<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmation</title>
</head>
<body style="margin:0; padding:0; background-color:#f2f4f6; font-family:Arial, Helvetica, sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="padding:30px 0;">
    <tr>
        <td align="center">

            <!-- Card -->
            <table width="600" cellpadding="0" cellspacing="0"
                   style="background:#ffffff; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.08); padding:30px;">

                <!-- Logo / Title -->
                <tr>
                    <td align="center" style="padding-bottom:20px;">
                        <h1 style="margin:0; color:#2d3748;">
                            🛒 Order Confirmed
                        </h1>
                        <p style="margin:8px 0 0; color:#718096; font-size:14px;">
                            Thank you for shopping with us
                        </p>
                    </td>
                </tr>

                <!-- Message -->
                <tr>
                    <td style="color:#4a5568; font-size:15px; line-height:1.7;">
                        <p>Hello 👋,</p>

                        <p>
                            Your order has been <strong style="color:#38a169;">successfully confirmed</strong>.
                            We are preparing it and you will receive it very soon.
                        </p>

                        <p style="margin:20px 0;">
                            <strong>Order ID:</strong> {{ $data['order_id'] ?? '---' }} <br>
                            <strong>Total:</strong> {{ $data['total'] ?? '0' }} DH
                        </p>
                    </td>
                </tr>

                <!-- Button -->
                <tr>
                    <td align="center" style="padding:25px 0;">
                        <a href="#"
                           style="background:#38a169; color:#ffffff;
                                  padding:14px 28px; text-decoration:none;
                                  border-radius:6px; font-size:14px; display:inline-block;">
                            View My Order
                        </a>
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td align="center" style="border-top:1px solid #e2e8f0; padding-top:20px;">
                        <p style="font-size:12px; color:#a0aec0; margin:0;">
                            This email was sent automatically.<br>
                            © {{ date('Y') }} <strong>Your Shop</strong>
                        </p>
                    </td>
                </tr>

            </table>

        </td>
    </tr>
</table>

</body>
</html>
