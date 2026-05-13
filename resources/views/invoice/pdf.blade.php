<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #INV{{ str_pad($earning->id, 6, '0', STR_PAD_LEFT) }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 12px;
            color: #222;
            background: #fff;
        }

        .container {
            width: 720px;
            margin: 0 auto;
            padding: 30px 30px 40px;
        }

        /* ── TOP HEADER ── */
        .top-header {
            display: table;
            width: 100%;
            margin-bottom: 6px;
        }
        .top-left {
            display: table-cell;
            vertical-align: middle;
            width: 60%;
        }
        .top-right {
            display: table-cell;
            vertical-align: middle;
            text-align: right;
            width: 40%;
        }

        .logo-row {
            display: table;
            margin-bottom: 4px;
        }
        .logo-box {
            display: table-cell;
            vertical-align: middle;
            width: 56px;
            height: 46px;
            text-align: center;
            font-size: 9px;
            color: #888;
            padding: 4px;
        }
        .site-title-beside-logo {
            display: table-cell;
            vertical-align: middle;
            padding-left: 10px;
            font-size: 22px;
            font-weight: bold;
            color: #1a1a2e;
            letter-spacing: 0.5px;
        }

        .invoice-word {
            font-size: 32px;
            font-weight: bold;
            color: #2e4da0;
            letter-spacing: 2px;
        }

        /* ── FROM / RIGHT META ── */
        .meta-row {
            display: table;
            width: 100%;
            margin-top: 10px;
        }
        .meta-left {
            display: table-cell;
            vertical-align: top;
            width: 55%;
            font-size: 11.5px;
            line-height: 1.7;
            color: #333;
        }
        .meta-right {
            display: table-cell;
            vertical-align: top;
            width: 45%;
        }

        /* ── DATE / INVOICE TABLE (right side) ── */
        .invoice-meta-table {
            width: 100%;
            border-collapse: collapse;
            float: right;
        }
        .invoice-meta-table td {
            padding: 4px 8px;
            font-size: 11.5px;
            border: none;
        }
        .invoice-meta-table td:first-child {
            text-align: right;
            font-weight: bold;
            color: #444;
            width: 50%;
        }
        .invoice-meta-table td:last-child {
            background: #dce6f8;
            border: 1px solid #b0c0e0;
            text-align: center;
            min-width: 100px;
            font-weight: 500;
        }

        /* ── BILL TO SECTION ── */
        .bill-to-header {
            background: #2e4da0;
            color: #fff;
            font-weight: bold;
            font-size: 12px;
            padding: 6px 10px;
            margin-top: 22px;
            margin-bottom: 0;
            letter-spacing: 0.5px;
        }
        .bill-to-body {
            padding: 8px 10px 12px;
            font-size: 11.5px;
            line-height: 1.75;
            color: #333;
            border: 1px solid #dde3f5;
            border-top: none;
        }

        /* ── ITEMS TABLE ── */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 22px;
        }
        .items-table thead tr {
            background: #2e4da0;
            color: #fff;
        }
        .items-table thead th {
            padding: 8px 10px;
            font-size: 11.5px;
            font-weight: bold;
            letter-spacing: 0.3px;
            border: none;
            text-align: left;
        }
        .items-table thead th:not(:first-child) {
            text-align: right;
        }
        .items-table tbody tr {
            border-bottom: 1px solid #e8ecf5;
        }
        .items-table tbody tr:nth-child(even) {
            background: #f5f7fd;
        }
        .items-table tbody tr:nth-child(odd) {
            background: #ffffff;
        }
        .items-table tbody td {
            padding: 8px 10px;
            font-size: 11.5px;
            color: #333;
            border: none;
        }
        .items-table tbody td:not(:first-child) {
            text-align: right;
        }

        /* ── TOTALS + COMMENTS SECTION ── */
        .bottom-section {
            display: table;
            width: 100%;
            margin-top: 10px;
        }
        .bottom-left {
            display: table-cell;
            vertical-align: top;
            width: 55%;
        }
        .bottom-right {
            display: table-cell;
            vertical-align: top;
            width: 45%;
        }

        /* Comments box */
        .comments-header {
            background: #2e4da0;
            color: #fff;
            font-weight: bold;
            font-size: 11.5px;
            padding: 6px 10px;
            letter-spacing: 0.3px;
        }
        .comments-body {
            border: 1px solid #dde3f5;
            border-top: none;
            padding: 8px 10px;
            min-height: 60px;
            font-size: 11px;
            color: #444;
            line-height: 1.7;
        }

        /* Totals table */
        .totals-table {
            width: 100%;
            border-collapse: collapse;
        }
        .totals-table tr td {
            padding: 5px 10px;
            font-size: 11.5px;
            border: none;
        }
        .totals-table tr td:first-child {
            text-align: right;
            color: #444;
            font-weight: 500;
        }
        .totals-table tr td:last-child {
            text-align: right;
            color: #222;
            min-width: 90px;
        }
        .totals-table .total-row td {
            font-size: 13px;
            font-weight: bold;
            border-top: 2px solid #2e4da0;
            color: #2e4da0;
            padding-top: 7px;
        }
        .totals-table .total-row td:last-child {
            color: #2e4da0;
        }

        /* ── PAYABLE LINE ── */
        .payable-line {
            text-align: right;
            font-size: 11px;
            margin-top: 6px;
            color: #444;
        }
        .payable-line strong {
            display: block;
            font-size: 12px;
            color: #1a1a2e;
        }

        /* ── FOOTER ── */
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 11.5px;
            color: #555;
            line-height: 1.9;
        }
        .footer .thank-you {
            font-style: italic;
            font-weight: bold;
            font-size: 13px;
            color: #1a1a2e;
        }

        .separator {
            border: none;
            border-top: 1px solid #dde3f5;
            margin: 6px 0;
        }
    </style>
</head>
<body>
<div class="container">

    {{-- ── TOP HEADER: Logo + Site Title LEFT | "INVOICE" RIGHT ── --}}
    <div class="top-header">
        <div class="top-left">
            <div class="logo-row">
                <div class="logo-box">
                    {{-- Logo image agar hai to yahan --}}
						@if($logoBase64)
						<img src="{{ $logoBase64 }}" alt="Mindly Logo" style="max-width:120px;">
					@else
                        LOGO
                    @endif
                </div>
                <!--<div class="site-title-beside-logo">
                    {{ get_website_data('websitetitle','text')->data ?? 'Well Mindly' }}
                </div>-->
            </div>
        </div>
        <div class="top-right">
            <div class="invoice-word">INVOICE</div>
        </div>
    </div>

    {{-- ── META ROW: From address LEFT | Invoice details table RIGHT ── --}}
    <div class="meta-row">
        <div class="meta-left">
            <strong>Invoice From:</strong>
            {{ get_website_data('websitetitle','text')->data ?? 'Well Mindly' }}<br>
{{ $siteInfo['address_line1'] ?? '' }}<br>
{{ $siteInfo['address_line2'] ?? '' }}<br>

{{ $siteInfo['billing_city'] ?? '' }},
{{ $siteInfo['billing_state'] ?? '' }}( {{ $siteInfo['billing_country'] ?? ''}} )<br>

        </div>
        <div class="meta-right">
            <table class="invoice-meta-table">
                <tr>
                    <td>DATE</td>
                    <td>{{ $earning->created_at->format('Y/m/d') }}</td>
                </tr>
                <tr>
                    <td>INVOICE</td>
                    <td>INV{{ str_pad($earning->id, 6, '0', STR_PAD_LEFT) }}</td>
                </tr>
                <tr>
                    <td>PHONE</td>
                    <td>{{ $siteInfo['phone'] ?? '' }}</td>
                </tr>
            </table>
        </div>
    </div>

    {{-- ── BILL TO ── --}}
    <div class="bill-to-header">BILL TO</div>
    <div class="bill-to-body">
        <strong>{{ $earning->booking->therapist->name ?? $earning->therapist->name }}</strong><br>
		{{ $earning->therapist->phone ?? '' }}<br>
		<strong>{{ get_website_data('websitetitle','text')->data ?? 'Well Mindly' }}</strong><br>
        {{ $earning->therapist->address_line1 ?? '' }}<br>
        {{ $earning->therapist->address_line2 ?? ($earning->booking->therapist->state ?? '') }}<br>
        {{ $earning->therapist->postal_code ?? ($earning->booking->therapist->city ?? '') }}
    </div>

    {{-- ── ITEMS TABLE ── --}}
    <table class="items-table">
        <thead>
            <tr>
                <th style="width:50%;">DESCRIPTION</th>
                <th style="width:18%;">UNIT PRICE</th>
                <th style="width:12%;">QTY</th>
                <th style="width:20%;">AMOUNT</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $earning->booking->service->service_name ?? 'N/A' }}</td>
                <td>{{ $earning->currency }} {{ number_format($earning->therapist_fee, 2) }}</td>
                <td>1</td>
                <td>{{ $earning->currency }} {{ number_format($earning->therapist_fee, 2) }}</td>
            </tr>
            {{-- Empty rows for visual spacing like the image --}}
            @for($i = 0; $i < 2; $i++)
            <tr>
                <td style="height:20px;">&nbsp;</td>
                <td></td>
                <td></td>
                <td style="color:#aaa;">-</td>
            </tr>
            @endfor  
        </tbody>
    </table>

    {{-- ── BOTTOM: Comments LEFT | Totals RIGHT ── --}}
    <div class="bottom-section">
        <div class="bottom-left" style="padding-right: 20px;">
            <div class="comments-header">OTHER COMMENTS</div>
            <div class="comments-body">
    1.{{ $siteInfo['comment1'] ?? '' }}<br>
	2.{{ $siteInfo['comment2'] ?? '' }}<br>
	3.{{ $siteInfo['comment3'] ?? '' }}<br>
	4.{{ $siteInfo['comment4'] ?? '' }}<br>
			
                <!--1. Total payment due in 30 days<br>
                2. Please include the invoice number on your check-->
            </div>
        </div>
        <div class="bottom-right">
            <table class="totals-table">
                <tr>
                    <td>Subtotal</td>
                    <td>{{ $earning->currency }} {{ number_format($earning->therapist_fee, 2) }}</td>
                </tr>
                <tr>
                    <td>Taxable</td>
                    <td>-</td>
                </tr>
                <tr>
                    <td>Tax rate</td>
                    <td>0.00%</td>
                </tr>
                <tr>
                    <td>Tax due</td>
                    <td>-</td>
                </tr>
                <tr>
                    <td>Other</td>
                    <td>-</td>
                </tr>
                <tr class="total-row">
                    <td>TOTAL</td>
                    <td>{{ $earning->currency }} {{ number_format($earning->therapist_fee, 2) }}</td>
                </tr>
            </table>
            <div class="payable-line">
                Make all checks payable to<br>
                <strong>{{ get_website_data('websitetitle','text')->data ?? 'Well Mindly' }}</strong>
            </div>
        </div>
    </div>

    <div style="clear:both;"></div>

    {{-- ── FOOTER ── --}}
    <div class="footer">
       Thank you for your trust. Subject to our Terms & Conditions.
<br>
        {{ get_website_data('websitetitle','text')->data ?? 'Well Mindly' }}, {{ $siteInfo['phone'] ?? '' }}<br>
        <span class="thank-you"> Thank you for your trust.!</span>
    </div>

</div>
</body>
</html>