<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: sans-serif;
            line-height: 1.6;
        }

        .container {
            padding: 20px;
            border: 1px solid #eee;
            border-radius: 5px;
            max-width: 600px;
            margin: auto;
        }

        .button {
            background-color: #4f46e5;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Hello {{ $clientName }},</h2>
        <p>Please find attached your invoice <strong>#{{ $invoice->invoice_number }}</strong>.</p>

        <p>
            <strong>Amount Due:</strong> {{ number_format($invoice->total_amount, 2) }} {{ $invoice->currency_code }}<br>
            <strong>Due Date:</strong> {{ $invoice->due_date->format('d M Y') }}
        </p>

        <p>You can view your invoice history anytime by logging into your portal.</p>

        <p>Thank you for your business!</p>

        <p>Regards,<br>{{ $companyName }}</p>
    </div>
</body>

</html>