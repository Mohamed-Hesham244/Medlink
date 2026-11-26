<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">

    <title>MED LINK - Invoice #{{ $invoice->id }}</title>

    <style>
        @page {
            margin: 25px;
        }

   body {
    direction: rtl;
    text-align: right;
    font-family: dejavusans;
}

        .header {
            width: 100%;
            border-bottom: 2px solid #ddd;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }

        .header td {
            vertical-align: top;
        }

        .brand {
            font-size: 25px;
            font-weight: bold;
            color: #0d9488;
        }

        .subtitle {
            color: #777;
            font-size: 11px;
        }

        .invoice-number {
            font-size: 20px;
            font-weight: bold;
            color: #555;
        }

        .badge {
            display: inline-block;
            padding: 7px 15px;
            color: white;
            border-radius: 4px;
            margin-top: 8px;
        }

        .sale {
            background: #198754;
        }

        .buy {
            background: #0d6efd;
        }

        .info-table {
            width: 100%;
            margin-bottom: 25px;
        }

        .info-table td {
            width: 50%;
            vertical-align: top;
            padding: 8px;
        }

        .label {
            color: #777;
            font-size: 11px;
            font-weight: bold;
        }

        .customer-name {
            font-size: 16px;
            font-weight: bold;
            margin: 8px 0;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        .items-table th {
            background: #f1f3f5;
            padding: 12px 7px;
            border: 1px solid #ddd;
            font-size: 11px;
        }

        .items-table td {
            padding: 11px 7px;
            border: 1px solid #ddd;
        }

        .text-center {
            text-align: center;
        }

        .text-left {
            text-align: left;
        }

        .total-label {
            text-align: left;
            font-weight: bold;
            font-size: 14px;
        }

        .total-value {
            color: #0d9488;
            font-size: 17px;
            font-weight: bold;
        }

        .footer {
            border-top: 1px solid #ddd;
            padding-top: 15px;
            color: #777;
            font-size: 11px;
        }

        a {
            color: #0d6efd;
            text-decoration: none;
        }
    </style>
</head>

<body dir="rtl">

    <table class="header">
        <tr>
            <td>
                <div class="brand">MED LINK</div>
                <div class="subtitle">نظام إدارة المخازن</div>
            </td>

            <td class="text-left">
                <div class="invoice-number">
                    INV-#{{ $invoice->id }}
                </div>

                @if($invoice->type == 'sale')
                    <span class="badge sale">فاتورة بيع</span>
                @else
                    <span class="badge buy">فاتورة شراء</span>
                @endif

                <p>
                    التاريخ:
                    {{ $invoice->created_at->format('Y-m-d H:i') }}
                </p>
            </td>
        </tr>
    </table>

    <table class="info-table">
        <tr>
            <td>
                <div class="label">الجهة / العميل:</div>

                <div class="customer-name">
                    {{ $invoice->customer->name ?? '-' }}
                </div>

                <div>
                    {{ $invoice->customer->address ?? '-' }}
                </div>

                <div>
                    هاتف: {{ $invoice->customer->phone ?? '-' }}
                </div>
            </td>

            <td class="text-left">
                <div class="label">تفاصيل الفاتورة:</div>

                @if($invoice->portal_link)
                    <p>
                        رابط البوابة:
                        <a href="{{ $invoice->portal_link }}">
                            {{ $invoice->portal_link }}
                        </a>
                    </p>
                @endif
            </td>
        </tr>
    </table>

    <table class="items-table">

        <thead>
            <tr>
                <th width="5%">#</th>
                <th width="35%">اسم الصنف</th>
                <th width="15%">سعر المفرد</th>
                <th width="10%">الكمية</th>
                <th width="15%">الخصم</th>
                <th width="20%">المجموع الفرعي</th>
            </tr>
        </thead>

        <tbody>

            @foreach($invoice->d_invoice as $item)

                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>

                    <td>{{ $item->items->title ?? '-' }}</td>

                    <td class="text-center">
                        {{ number_format($item->price, 2) }} ج.م
                    </td>

                    <td class="text-center">
                        {{ $item->qty }}
                    </td>

                    <td class="text-center">
                        {{ $item->discount }}%
                    </td>

                    <td class="text-center">
                        {{ number_format(($item->qty * $item->price) - (($item->discount / 100) * ($item->qty * $item->price)), 2) }}
                        ج.م
                    </td>
                </tr>

            @endforeach

        </tbody>

        <tfoot>
            <tr>
                <th colspan="5" class="total-label">
                    المجموع الكلي الصافي:
                </th>

                <th class="total-value text-center">
                    {{ number_format($invoice->total * -1, 2) }} ج.م
                </th>
            </tr>
        </tfoot>

    </table>

    <div class="footer">
        الرقم المرجعي الإلكتروني:
        ID #{{ $invoice->id }}
    </div>

</body>
</html>