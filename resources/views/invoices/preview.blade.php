<!DOCTYPE html>
<html lang="{{ $invoice->client->preferred_language ?? 'ar' }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ $invoice->invoice_number }}</title>
    <style>
        /* Font Settings: DejaVu Sans supports Arabic perfectly in PDF */
        body {
            font-family: 'dejavu sans', sans-serif;
            font-size: 11pt;
            margin: 0;
            padding: 0;
            background-color: #f8fafc;
            color: #334155;
        }

        /* A4 Page Setup */
        @page {
            sheet-size: A4;
            margin: 0;
            /* We handle margins in container for full bleed header */
        }

        .container {
            width: 100%;
            background: white;
            height: 100%;
        }

        /* 1. Header Design (Purple Gradient Feel) */
        .header {
            background-color: #5b21b6;
            /* Deep Purple */
            color: white;
            padding: 25px 40px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .header h1 {
            margin: 0;
            font-size: 22pt;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .header .tagline {
            opacity: 0.8;
            font-size: 9pt;
            margin-top: 2px;
        }

        .invoice-meta {
            text-align: {
                    {
                    $isRtl ? 'left': 'right'
                }
            }

            ;
        }

        .invoice-meta h2 {
            margin: 0 0 5px 0;
            font-size: 16pt;
        }

        .status-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 9pt;
            font-weight: bold;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        /* 2. Content Body */
        .content {
            padding: 30px 40px;
        }

        /* Client Info Grid */
        .info-grid {
            display: flex;
            justify-content: space-between;
            margin-bottom: 25px;
        }

        .info-box h3 {
            font-size: 9pt;
            color: #94a3b8;
            margin-bottom: 6px;
            text-transform: uppercase;
            font-weight: bold;
        }

        .client-name {
            font-size: 13pt;
            font-weight: bold;
            color: #1e293b;
            margin-bottom: 2px;
        }

        .small-text {
            font-size: 10pt;
            color: #64748b;
            margin: 2px 0;
        }

        /* 3. Table Design (Compact) */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        th {
            background: #f1f5f9;
            padding: 10px;

            text-align: {
                    {
                    $isRtl ? 'right': 'left'
                }
            }

            ;
            font-weight: bold;
            color: #475569;
            border-bottom: 2px solid #e2e8f0;
            font-size: 10pt;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 10pt;
        }

        .item-desc {
            color: #1e293b;
            font-weight: 500;
        }

        .item-num {
            color: #64748b;
        }

        /* 4. Totals Design (Clean) */
        .totals-section {
            width: 50%;

            margin- {
                    {
                    $isRtl ? 'left': 'right'
                }
            }

            : auto;
        }

        .totals-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .grand-total-box {
            background: #5b21b6;
            color: white;
            margin-top: 10px;
            padding: 12px;
            border-radius: 6px;
            display: flex;
            justify-content: space-between;
            font-size: 14pt;
            font-weight: bold;
        }

        /* 5. Footer */
        .footer {
            padding: 20px 40px;
            text-align: center;
            color: #cbd5e1;
            font-size: 9pt;
            border-top: 1px solid #f1f5f9;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="container">

        @if($invoice->status === 'paid')
        <div style="
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%) rotate(-30deg);
                font-size: 80pt;
                color: rgba(22, 163, 74, 0.15);
                font-weight: bold;
                border: 10px solid rgba(22, 163, 74, 0.15);
                padding: 20px 50px;
                border-radius: 20px;
                pointer-events: none;
                z-index: 10;
                text-transform: uppercase;
            ">
            PAID
        </div>
        @endif

        <!-- Header -->
        <div class="header">
            <div>
                <div>
                    @php
                    $logo = \App\Models\Setting::get('company_logo');
                    $name = \App\Models\Setting::get('company_name', 'Company Name');
                    @endphp

                    @if($logo)
                    <!-- إذا كان هناك شعار، اعرضه -->
                    <img src="{{ asset('storage/' . $logo) }}" alt="Logo" style="height: 40px; margin-bottom: 5px;">
                    @else
                    <!-- إذا لم يكن هناك شعار، اعرض اسم الشركة -->
                    <h1>{{ $name }}</h1>
                    @endif

                    <div class="tagline">{{ \App\Models\Setting::get('company_address', 'Smart Invoicing') }}</div>
                </div>
            </div>
            <div class="invoice-meta">
                <h2>{{ $isRtl ? 'فاتورة ضريبية' : 'TAX INVOICE' }}</h2>
                <div class="status-badge">{{ strtoupper($invoice->status) }}</div>
                <div style="font-size: 10pt; opacity: 0.9;">
                    <span># {{ $invoice->invoice_number }}</span><br>
                    <span>{{ $invoice->issue_date->format('d F Y') }}</span>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="info-grid">
                <div class="info-box">
                    <h3>{{ $isRtl ? 'فاتورة إلى' : 'Bill To' }}</h3>
                    <div class="client-name">{{ $invoice->client->name }}</div>
                    @if ($invoice->client->company_name)
                    <div class="small-text">{{ $invoice->client->company_name }}</div>
                    @endif
                    <div class="small-text" style="margin-top: 5px;">
                        {{ $isRtl ? 'الرقم الضريبي:' : 'VAT ID:' }} {{ $invoice->client->tax_number ?? 'N/A' }}
                    </div>
                </div>
                <div class="info-box" style="text-align: {{ $isRtl ? 'left' : 'right' }};">
                    <h3>{{ $isRtl ? 'تفاصيل الدفع' : 'Details' }}</h3>
                    <div class="small-text">
                        <strong>{{ $isRtl ? 'تاريخ الاستحقاق:' : 'Due Date:' }}</strong>
                        {{ $invoice->due_date->format('d M Y') }}
                    </div>
                    <div class="small-text">
                        <strong>{{ $isRtl ? 'العملة:' : 'Currency:' }}</strong>
                        {{ $invoice->currency_code }}
                    </div>
                </div>
            </div>

            <!-- Table -->
            <table>
                <thead>
                    <tr>
                        <th style="width: 50%;">{{ $isRtl ? 'الوصف' : 'Description' }}</th>
                        <th>{{ $isRtl ? 'الكمية' : 'Qty' }}</th>
                        <th>{{ $isRtl ? 'السعر' : 'Price' }}</th>
                        <th>{{ $isRtl ? 'الإجمالي' : 'Total' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invoice->items as $item)
                    <tr>
                        <td class="item-desc">{{ $item->description }}</td>
                        <td class="item-num">{{ $item->quantity }}</td>
                        <td class="item-num">{{ number_format($item->unit_price, 2) }}</td>
                        <td style="font-weight: 600;">{{ number_format($item->total, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Totals -->
            <div class="totals-section">
                <div class="totals-row">
                    <span>{{ $isRtl ? 'المجموع الفرعي' : 'Sub Total' }}</span>
                    <span>{{ number_format($invoice->sub_total, 2) }}</span>
                </div>
                <div class="totals-row">
                    <span>{{ $isRtl ? 'الضريبة (15%)' : 'VAT (15%)' }}</span>
                    <span>{{ number_format($invoice->tax_amount, 2) }}</span>
                </div>
                <div class="grand-total-box">
                    <span>{{ $isRtl ? 'الإجمالي' : 'Total Due' }}</span>
                    <span>{{ number_format($invoice->total_amount, 2) }}</span>
                </div>
            </div>

            @if ($invoice->notes)
            <div
                style="margin-top: 25px; background: #fffbeb; padding: 10px; border-left: 3px solid #f59e0b; font-size: 10pt;">
                <strong>{{ $isRtl ? 'ملاحظات:' : 'Notes:' }}</strong> {{ $invoice->notes }}
            </div>
            @endif
        </div>

        <!-- Bank Details Section -->
        @php
        $bankName = \App\Models\Setting::get('bank_name');
        $iban = \App\Models\Setting::get('iban');
        @endphp

        @if($bankName || $iban)
        <div style="margin-top: 30px; padding: 15px; border-top: 1px dashed #e2e8f0; text-align: {{ $isRtl ? 'right' : 'left' }};">
            <h3 style="font-size: 12pt; font-weight: bold; color: #475569; margin-bottom: 5px;">
                {{ $isRtl ? 'تفاصيل الدفع البنكية' : 'Bank Payment Details' }}
            </h3>
            @if($bankName)
            <p style="margin: 2px 0; font-size: 10pt;">
                <strong>{{ $isRtl ? 'البنك:' : 'Bank:' }}</strong> {{ $bankName }}
            </p>
            @endif
            @if($iban)
            <p style="margin: 2px 0; font-size: 10pt;">
                <strong>{{ $isRtl ? 'رقم الآيبان (IBAN):' : 'IBAN:' }}</strong> {{ $iban }}
            </p>
            @endif>
            @if(\App\Models\Setting::get('bank_account'))
            <p style="margin: 2px 0; font-size: 10pt;">
                <strong>{{ $isRtl ? 'رقم الحساب:' : 'Account No:' }}</strong> {{ \App\Models\Setting::get('bank_account') }}
            </p>
            @endif
        </div>
        @endif

        <div class="footer">
            {{ $isRtl ? 'شكراً لتعاملكم معنا.' : 'Thank you for your business.' }}<br>
            {{ $isRtl ? 'تم الإنشاء تلقائياً عبر FreeMate' : 'Generated automatically by FreeMate' }}
        </div>
    </div>
</body>

</html>