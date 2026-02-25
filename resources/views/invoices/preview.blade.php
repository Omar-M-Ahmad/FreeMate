<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ $invoice->invoice_number }}</title>
    <style>
        body {
            font-family: sans-serif;
            padding: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
            border-bottom: 2px solid #000;
            padding-bottom: 20px;
        }

        .info-block {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .totals {
            margin-top: 20px;
            width: 300px;
            margin-left: auto;
        }

        .totals p {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
        }

        .grand-total {
            font-weight: bold;
            font-size: 1.2em;
            border-top: 2px solid #000;
            padding-top: 10px;
        }
    </style>
</head>

<body>
    <div class="header">
        <div>
            <h1>FreeMate</h1>
            <p>شركتك أو اسمك هنا</p>
        </div>
        <div style="text-align: left;">
            <h2>فاتورة ضريبية / Tax Invoice</h2>
            <p><strong>رقم الفاتورة:</strong> {{ $invoice->invoice_number }}</p>
            <p><strong>التاريخ:</strong> {{ $invoice->issue_date->format('Y-m-d') }}</p>
            <p><strong>الحالة:</strong> {{ ucfirst($invoice->status) }}</p>
        </div>
    </div>

    <div class="info-block">
        <h3>فاتورة إلى:</h3>
        <p><strong>{{ $invoice->client->name }}</strong></p>
        <p>{{ $invoice->client->company_name }}</p>
        <p>الرقم الضريبي: {{ $invoice->client->tax_number }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>الوصف</th>
                <th>الكمية</th>
                <th>سعر الوحدة</th>
                <th>الإجمالي</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($invoice->items as $item)
                <tr>
                    <td>{{ $item->description }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->unit_price, 2) }}</td>
                    <td>{{ number_format($item->total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <p><span>المجموع الفرعي:</span> <span>{{ number_format($invoice->sub_total, 2) }}</span></p>
        <p><span>الضريبة (15%):</span> <span>{{ number_format($invoice->tax_amount, 2) }}</span></p>
        <p class="grand-total"><span>الإجمالي:</span> <span>{{ number_format($invoice->total_amount, 2) }} ر.س</span>
        </p>
    </div>
</body>

</html>
