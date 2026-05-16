<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Wallet Top-Up Invoice</title>
</head>

<body style="background:#f5f7fa;font-family:Arial, sans-serif;">

    <div style="max-width:800px;margin:40px auto;padding:30px;background:#fff;border-radius:10px;">

        <!-- Header (TABLE FIX for PDF) -->
        <table style="width:100%;border-bottom:1px solid #ddd;padding-bottom:10px;margin-bottom:20px;">
            <tr>
                <td>
                    <div style="font-size:24px;font-weight:bold;color:#0d6efd;">OnePg</div>
                    <div style="font-size:14px;color:#555;">Wallet Services</div>
                </td>
                <td style="text-align:right;">
                    <div style="font-size:18px;font-weight:bold;">Invoice</div>
                    <div>Invoice #: {{ $invoice_id }}</div>
                    <div>Date: {{ $date }}</div>
                </td>
            </tr>
        </table>

        <!-- User + Payment (TABLE FIX) -->
        <table style="width:100%;margin-bottom:20px;">
            <tr>
                <td>
                    <div style="font-weight:bold;margin-bottom:5px;">Billed To:</div>
                    <div>{{ $user_name }}</div>
                    <div>{{ $user_email }}</div>
                </td>
                <td style="text-align:right;">
                    <div style="font-weight:bold;margin-bottom:5px;">Payment Details:</div>
                    <div>Method: UPI</div>
                    <div>
                        Status:
                        <span
                            style="
        color:#fff;
        padding:3px 8px;
        border-radius:5px;
        font-size:12px;
        background:
        @if ($status == 'success') #28a745
        @elseif($status == 'failed') #dc3545
        @else #ffc107 @endif;
    ">
                            {{ ucfirst($status) }}
                        </span>
                    </div>
                </td>
            </tr>
        </table>

        <!-- Table -->
        <table style="width:100%;border-collapse:collapse;margin-top:10px;">
            <thead>
                <tr style="background:#f1f3f5;">
                    <th style="border:1px solid #ddd;padding:10px;text-align:left;">#</th>
                    <th style="border:1px solid #ddd;padding:10px;text-align:left;">Description</th>
                    <th style="border:1px solid #ddd;padding:10px;text-align:right;">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="border:1px solid #ddd;padding:10px;">1</td>
                    <td style="border:1px solid #ddd;padding:10px;">Wallet Top-Up</td>
                    <td style="border:1px solid #ddd;padding:10px;text-align:right;">{{ $amount }}</td>
                </tr>
            </tbody>
        </table>

        <!-- Total (RIGHT SIDE FIX) -->
        <table style="width:100%;margin-top:20px;">
            <tr>
                <td style="text-align:right;">
                    <div
                        style="display:inline-block;background:#f1f3f5;padding:15px;border-radius:8px;width:250px;text-align:left;">
                        <div style="margin-bottom:5px;">Subtotal: {{ $amount }}</div>
                        <hr style="border:0;border-top:1px solid #ccc;">
                        <div style="font-weight:bold;">Total: {{ $amount }}</div>
                    </div>
                </td>
            </tr>
        </table>

        <!-- Footer -->
        <div style="text-align:center;margin-top:30px;color:#555;">
            Thank you for using our service!
        </div>

    </div>

</body>

</html>
