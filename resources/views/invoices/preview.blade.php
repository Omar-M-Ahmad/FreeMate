<!DOCTYPE html>
<html lang="{{ $invoice->client->preferred_language ?? 'ar' }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ $invoice->invoice_number }}</title>
    <style>
        /*
           mPDF Config: We use DejaVu Sans which supports Arabic out of the box.
           You can add custom fonts later, but this ensures it works immediately.
        */
        body {
            font-family: 'dejavu sans', sans-serif;
            font-size: 10pt;
            margin: 0;
            padding: 0;
            color: #333;
            line-height: 1.5;
        }

        /* Page Setup */
        @page {
            sheet-size: A4;
            margin: 15mm 15mm 20mm 15mm;
            /* Top Right Bottom Left */
        }

        /* Layout Container */
        .container {
            width: 100%;
        }

        /* Header */
        .header {
            background-color: #4f46e5;
            color: white;
            padding: 25px 30px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-radius: 0 0 10px 10px;
        }

        .header h1 {
            margin: 0;
            font-size: 24pt;
            font-weight: 700;
        }

        .header .sub-text {
            opacity: 0.8;
            font-size: 10pt;
            margin-top: 5px;
        }

        .invoice-meta {
            text-align: {{ $isRtl ? 'left' : 'right' }};
            background: rgba(255, 255, 255, 0.1);
            padding: 10px 15px;
            border-radius: 8px;
        }

        .invoice-meta h2 {
            margin: 0 0 5px 0;
            font-size: 14pt;
        }

        .badge {
            display: inline-block;
            padding: 3px 10px;
            background: #10b981;
            border-radius: 20px;
            font-size: 9pt;
            font-weight: bold;
            margin-bottom: 5px;
        }

        /* Content Body */
        .content {
            padding: 30px 0;
        }

        /* Info Grid (Bill To / Payment Details) */
        .info-grid {
            display: flex;
            justify-content: space-between;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .info-box h3 {
            font-size: 9pt;
            color: #888;
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        .info-box p {
            margin: 3px 0;
            font-size: 11pt;
        }

        /* Table Design */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        th {
            background: #f8fafc;
            padding: 12px;
            text-align: {{ $isRtl ? 'right' : 'left' }};
            font-weight: bold;
            color: #555;
            border-bottom: 2px solid #e2e8f0;
            font-size: 10pt;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 10pt;
        }

        /* Totals Section */
        .totals-container {
            width: 55%;
            margin-{{ $isRtl ? 'left' : 'right' }}: auto;
        }

        .totals-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .totals-label {
            color: #666;
        }

        .totals-value {
            font-weight: 600;
        }

        .grand-total-row {
            background: #4f46e5;
            color: white;
            margin-top: 10px;
            padding: 15px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            font-size: 14pt;
            font-weight: 700;
        }

        /* Notes & Footer */
        .notes-box {
            margin-top: 30px;
            background: #fffbeb;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #fcd34d;
        }

        .notes-title {
            font-weight: bold;
            color: #92400e;
            font-size: 10pt;
            margin-bottom: 5px;
        }

        .notes-text {
            color: #78350f;
            font-size: 10pt;
            margin: 0;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            color: #aaa;
            font-size: 9pt;
            border-top: 1px solid #eee;
            padding-top: 15px;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div>
                <h1>FreeMate</h1>
                <div class="sub-text">{{ $isRtl ? 'نظام الفوترة الاحترافي' : 'Professional Invoicing' }}</div>
            </div>
            <div class="invoice-meta">
                <h2>{{ $isRtl ? 'فاتورة ضريبية' : 'Tax Invoice' }}</h2>
                <div class="badge">{{ strtoupper($invoice->status) }}</div>
                <div style="margin-top:5px;"># {{ $invoice->invoice_number }}</div>
                <div>{{ $invoice->issue_date->format('d M Y') }}</div>
            </div>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Client & Dates Info -->
            <div class="info-grid">
                <div class="info-box">
                    <h3>{{ $isRtl ? 'فاتورة إلى' : 'Bill To' }}</h3>
                    <p style="font-size: 13pt; font-weight: bold; color: #111;">{{ $invoice->client->name }}</p>
                    @if ($invoice->client->company_name)
                        <p>{{ $invoice->client->company_name }}</p>
                    @endif
                    @if ($invoice->client->tax_number)
                        <p style="color: #666;">{{ $isRtl ? 'الرقم الضريبي:' : 'VAT No:' }}
                            {{ $invoice->client->tax_number }}</p>
                    @endif
                </div>
                <div class="info-box" style="text-align: {{ $isRtl ? 'left' : 'right' }};">
                    <h3>{{ $isRtl ? 'تفاصيل الدفع' : 'Details' }}</h3>
                    <p>{{ $isRtl ? 'تاريخ الاستحقاق:' : 'Due Date:' }}
                        <strong>{{ $invoice->due_date->format('d M Y') }}</strong>
                    </p>
                    <p>{{ $isRtl ? 'العملة:' : 'Currency:' }} <strong>{{ $invoice->currency_code }}</strong></p>
                </div>
            </div>

            <!-- Items Table -->
            <table>
                <thead>
                    <tr>
                        <th style="width: 45%;">{{ $isRtl ? 'الوصف' : 'Description' }}</th>
                        <th style="width: 15%;">{{ $isRtl ? 'الكمية' : 'Qty' }}</th>
                        <th style="width: 20%;">{{ $isRtl ? 'السعر' : 'Price' }}</th>
                        <th style="width: 20%;">{{ $isRtl ? 'الإجمالي' : 'Total' }}</th>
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
            <div class="totals-container">
                <div class="totals-row">
                    <span class="totals-label">{{ $isRtl ? 'المجموع الفرعي' : 'Sub Total' }}</span>
                    <span class="totals-value">{{ number_format($invoice->sub_total, 2) }}</span>
                </div>
                <div class="totals-row">
                    <span class="totals-label">{{ $isRtl ? 'الضريبة (15%)' : 'VAT (15%)' }}</span>
                    <span class="totals-value">{{ number_format($invoice->tax_amount, 2) }}</span>
                </div>
                <div class="grand-total-row">
                    <span>{{ $isRtl ? 'الإجمالي' : 'Grand Total' }}</span>
                    <span>{{ number_format($invoice->total_amount, 2) }}</span>
                </div>
            </div>

            @if ($invoice->notes)
                <div class="notes-box">
                    <div class="notes-title">{{ $isRtl ? 'ملاحظات' : 'Notes' }}</div>
                    <p class="notes-text">{{ $invoice->notes }}</p>
                </div>
            @endif
        </div>

        <div class="footer">
            {{ $isRtl ? 'شكراً لتعاملكم معنا - تم الإنشاء عبر FreeMate' : 'Thank you for your business - Generated by FreeMate' }}
        </div>
    </div>
</body>

</html>
