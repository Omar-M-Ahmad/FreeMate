<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ $invoice->invoice_number }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #4f46e5;
            /* Indigo 600 - Modern SaaS color */
            --secondary-color: #f1f5f9;
            --text-color: #1e293b;
            --accent-color: #10b981;
            /* Emerald for success/paid */
        }

        body {
            font-family: 'Cairo', sans-serif;
            background-color: #f8fafc;
            color: var(--text-color);
            margin: 0;
            padding: 40px;
            font-size: 14px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
            overflow: hidden;
        }

        /* Header Design */
        .header {
            background: var(--primary-color);
            color: white;
            padding: 40px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .header .badge {
            background: rgba(255, 255, 255, 0.2);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
        }

        .invoice-meta {
            text-align: left;
        }

        .invoice-meta p {
            margin: 5px 0;
            opacity: 0.9;
        }

        /* Body Layout */
        .content {
            padding: 40px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
        }

        .info-box h3 {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-box p {
            margin: 5px 0;
            font-weight: 600;
        }

        /* Table Design */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        th {
            background: var(--secondary-color);
            padding: 15px;
            text-align: right;
            font-weight: 600;
            color: #475569;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
        }

        tbody tr:hover {
            background-color: #f8fafc;
        }

        /* Totals Design */
        .totals {
            display: flex;
            justify-content: flex-start;
        }

        /* RTL: starts from left, pushes to right visually? No, justify-content: flex-end for RTL */
        .totals-box {
            width: 300px;
        }

        .totals-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .totals-row:last-child {
            border-bottom: none;
        }

        .grand-total {
            background: var(--primary-color);
            color: white;
            margin-top: 10px;
            padding: 15px;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 700;
            display: flex;
            justify-content: space-between;
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 30px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            font-size: 12px;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div>
                <h1>FreeMate</h1>
                <p style="opacity: 0.8; margin-top: 5px;">نظام الفوترة الذكي</p>
            </div>
            <div class="invoice-meta">
                <h2 style="margin: 0 0 10px 0;">فاتورة ضريبية</h2>
                <div class="badge">{{ strtoupper($invoice->status) }}</div>
                <p># {{ $invoice->invoice_number }}</p>
                <p>{{ $invoice->issue_date->format('d M Y') }}</p>
            </div>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="info-grid">
                <div class="info-box">
                    <h3>فاتورة إلى</h3>
                    <p style="font-size: 18px; color: var(--text-color);">{{ $invoice->client->name }}</p>
                    <p style="font-weight: 400; color: #64748b;">{{ $invoice->client->company_name }}</p>
                    <p style="font-weight: 400; color: #64748b;">الرقم الضريبي: {{ $invoice->client->tax_number }}</p>
                </div>
                <div class="info-box" style="text-align: left;">
                    <h3>تفاصيل الدفع</h3>
                    <p>استحقاق: <strong>{{ $invoice->due_date->format('d M Y') }}</strong></p>
                    <p>العملة: <strong>{{ $invoice->currency_code }}</strong></p>
                </div>
            </div>

            <!-- Table -->
            <table>
                <thead>
                    <tr>
                        <th style="width: 50%;">الوصف</th>
                        <th>الكمية</th>
                        <th>السعر</th>
                        <th>الإجمالي</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invoice->items as $item)
                        <tr>
                            <td>{{ $item->description }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ number_format($item->unit_price, 2) }}</td>
                            <td style="font-weight: 600;">{{ number_format($item->total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Totals -->
            <div style="display: flex; justify-content: flex-end;">
                <div class="totals-box">
                    <div class="totals-row">
                        <span>المجموع الفرعي</span>
                        <span>{{ number_format($invoice->sub_total, 2) }}</span>
                    </div>
                    <div class="totals-row">
                        <span>الضريبة (15%)</span>
                        <span>{{ number_format($invoice->tax_amount, 2) }}</span>
                    </div>
                    <div class="grand-total">
                        <span>الإجمالي</span>
                        <span>{{ number_format($invoice->total_amount, 2) }} ر.س</span>
                    </div>
                </div>
            </div>

            @if ($invoice->notes)
                <div style="margin-top: 30px; background: #f1f5f9; padding: 15px; border-radius: 8px;">
                    <strong>ملاحظات:</strong>
                    <p style="margin: 5px 0 0 0; color: #64748b;">{{ $invoice->notes }}</p>
                </div>
            @endif
        </div>

        <!-- Footer -->
        <div class="footer">
            شكراً لتعاملكم معنا.<br>
            تم إنشاء هذه الفاتورة عبر نظام FreeMate
        </div>
    </div>
</body>

</html>
