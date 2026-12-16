<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice - {{ $booking->booking_number }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 14px;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
            font-size: 14px;
            line-height: 24px;
            color: #555;
        }
        .invoice-box table {
            width: 100%;
            line-height: inherit;
            text-align: left;
        }
        .invoice-box table td {
            padding: 5px;
            vertical-align: top;
        }
        .invoice-box table tr.top table td {
            padding-bottom: 20px;
        }
        .invoice-box table tr.heading td {
            background: #2563eb;
            color: #fff;
            font-weight: bold;
        }
        .invoice-box table tr.item td {
            border-bottom: 1px solid #eee;
        }
        .invoice-box table tr.item.last td {
            border-bottom: none;
        }
        .invoice-box table tr.total td:nth-child(2) {
            border-top: 2px solid #eee;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #2563eb;
        }
        .invoice-title {
            font-size: 28px;
            font-weight: bold;
            color: #333;
        }
        .status-paid {
            color: #10b981;
            font-weight: bold;
        }
        .status-pending {
            color: #f59e0b;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        {{-- Header --}}
        <table>
            <tr class="top">
                <td>
                    <div class="logo">RentalPro</div>
                    <p style="margin: 5px 0 0 0;">
                        Generic Rental Marketplace<br>
                        Surat, Gujarat<br>
                        GST: 24AABCU9603R1ZM
                    </p>
                </td>
                <td class="text-right">
                    <div class="invoice-title">INVOICE</div>
                    <p>
                        Invoice #: {{ $booking->booking_number }}<br>
                        Date: {{ $booking->created_at->format('d M Y') }}<br>
                        Status: <span class="{{ $booking->payment_status === 'paid' ? 'status-paid' : 'status-pending' }}">
                            {{ ucfirst($booking->payment_status) }}
                        </span>
                    </p>
                </td>
            </tr>
        </table>

        {{-- Customer & Vendor Info --}}
        <table style="margin: 20px 0;">
            <tr>
                <td style="width: 50%;">
                    <strong>Bill To:</strong><br>
                    {{ $booking->customer->name }}<br>
                    {{ $booking->customer->email }}<br>
                    {{ $booking->customer->phone }}<br>
                    {{ $booking->delivery_address }}
                </td>
                <td style="width: 50%;">
                    <strong>Vendor:</strong><br>
                    {{ $booking->vendor->business_name }}<br>
                    {{ $booking->vendor->email }}<br>
                    {{ $booking->vendor->phone }}
                </td>
            </tr>
        </table>

        {{-- Product Details --}}
        <table>
            <tr class="heading">
                <td>Product</td>
                <td class="text-center">Quantity</td>
                <td class="text-right">Unit Price</td>
                <td class="text-right">Amount</td>
            </tr>

            <tr class="item">
                <td>
                    <strong>{{ $booking->product->name }}</strong><br>
                    <small>{{ $booking->product->category->name }}</small>
                </td>
                <td class="text-center">{{ $booking->quantity }}</td>
                <td class="text-right">{{ number_format($booking->price_per_unit, 2) }}</td>
                <td class="text-right">₹{{ number_format($booking->subtotal, 2) }}</td>
            </tr>

            {{-- Additional Charges --}}
            @if($booking->security_deposit > 0)
                <tr class="item">
                    <td colspan="3" class="text-right">Security Deposit (Refundable)</td>
                    <td class="text-right">₹{{ number_format($booking->security_deposit, 2) }}</td>
                </tr>
            @endif

            @if($booking->delivery_charge > 0)
                <tr class="item">
                    <td colspan="3" class="text-right">Delivery Charge</td>
                    <td class="text-right">₹{{ number_format($booking->delivery_charge, 2) }}</td>
                </tr>
            @endif

            @if($booking->platform_fee > 0)
                <tr class="item">
                    <td colspan="3" class="text-right">Platform Fee</td>
                    <td class="text-right">₹{{ number_format($booking->platform_fee, 2) }}</td>
                </tr>
            @endif

            {{-- Tax --}}
            @php
                $taxRate = 18; // GST 18%
                $taxAmount = ($booking->subtotal * $taxRate) / 100;
            @endphp
            <tr class="item">
                <td colspan="3" class="text-right">GST ({{ $taxRate }}%)</td>
                <td class="text-right">₹{{ number_format($taxAmount, 2) }}</td>
            </tr>

            {{-- Total --}}
            <tr class="total">
                <td colspan="3" class="text-right"><strong>Total Amount</strong></td>
                <td class="text-right"><strong>₹{{ number_format($booking->total_amount + $taxAmount, 2) }}</strong></td>
            </tr>
        </table>

        {{-- Rental Period --}}
        <div style="margin: 30px 0; padding: 15px; background: #f9fafb; border-left: 4px solid #2563eb;">
            <strong>Rental Period:</strong><br>
            Start: {{ $booking->start_date->format('d M Y') }}<br>
            End: {{ $booking->end_date->format('d M Y') }}<br>
            Duration: {{ $booking->start_date->diffInDays($booking->end_date) + 1 }} days
        </div>

        {{-- Payment Details --}}
        <div style="margin: 30px 0;">
            <strong>Payment Information:</strong><br>
            Payment Method: {{ ucfirst($booking->payment_method) }}<br>
            @if($booking->payment_transaction_id)
                Transaction ID: {{ $booking->payment_transaction_id }}<br>
            @endif
            @if($booking->paid_at)
                Paid On: {{ $booking->paid_at->format('d M Y h:i A') }}
            @endif
        </div>

        {{-- Footer --}}
        <div style="margin-top: 40px; padding-top: 20px; border-top: 2px solid #eee; text-align: center; color: #999; font-size: 12px;">
            <p>Thank you for choosing RentalPro!</p>
            <p>For any queries, contact us at support@rentalpro.com | +91 98765 43210</p>
            <p>This is a computer-generated invoice.</p>
        </div>
    </div>
</body>
</html>
