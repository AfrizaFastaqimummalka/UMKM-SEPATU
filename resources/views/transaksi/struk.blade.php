<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Transaksi {{ $transaction->transaction_code }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', 'Courier New', monospace;
            background: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            padding: 20px;
        }

        .receipt {
            background: white;
            width: 320px;
            padding: 24px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            position: relative;
        }

        /* Zigzag top */
        .receipt::before {
            content: '';
            position: absolute;
            top: -12px;
            left: 0;
            right: 0;
            height: 12px;
            background: 
                linear-gradient(135deg, #f5f5f5 25%, transparent 25%),
                linear-gradient(-135deg, #f5f5f5 25%, transparent 25%),
                linear-gradient(135deg, transparent 75%, #f5f5f5 75%),
                linear-gradient(-135deg, transparent 75%, #f5f5f5 75%);
            background-size: 12px 12px;
        }

        /* Zigzag bottom */
        .receipt::after {
            content: '';
            position: absolute;
            bottom: -12px;
            left: 0;
            right: 0;
            height: 12px;
            background: 
                linear-gradient(315deg, #f5f5f5 25%, transparent 25%),
                linear-gradient(-315deg, #f5f5f5 25%, transparent 25%);
            background-size: 12px 12px;
        }

        .store-logo {
            text-align: center;
            margin-bottom: 16px;
        }

        .store-name {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 2px;
            color: #1a1a1a;
        }

        .store-tagline {
            font-size: 10px;
            color: #888;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-top: 2px;
        }

        .store-address {
            font-size: 10px;
            color: #666;
            text-align: center;
            margin-bottom: 16px;
        }

        .divider {
            border: none;
            border-top: 1px dashed #ccc;
            margin: 12px 0;
        }

        .divider-solid {
            border: none;
            border-top: 2px solid #1a1a1a;
            margin: 12px 0;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            color: #555;
            margin-bottom: 4px;
        }

        .info-row span:last-child {
            font-weight: 600;
            color: #1a1a1a;
            text-align: right;
        }

        .trx-code {
            text-align: center;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 2px;
            color: #1a1a1a;
            background: #f8f8f8;
            padding: 8px;
            border-radius: 4px;
            margin-bottom: 12px;
        }

        .items-header {
            display: grid;
            grid-template-columns: 1fr auto auto;
            gap: 8px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #888;
            margin-bottom: 8px;
        }

        .item-row {
            margin-bottom: 8px;
        }

        .item-name {
            font-size: 11px;
            font-weight: 600;
            color: #1a1a1a;
        }

        .item-sku {
            font-size: 9px;
            color: #aaa;
        }

        .item-calc {
            display: flex;
            justify-content: space-between;
            font-size: 10px;
            color: #666;
            margin-top: 2px;
        }

        .item-subtotal {
            font-weight: 700;
            color: #1a1a1a;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            margin-bottom: 4px;
            color: #555;
        }

        .summary-row.total {
            font-size: 16px;
            font-weight: 700;
            color: #1a1a1a;
            margin-top: 4px;
        }

        .summary-row.change {
            color: #16a34a;
            font-weight: 700;
        }

        .payment-badge {
            display: inline-block;
            background: #1a1a1a;
            color: white;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1px;
            padding: 3px 8px;
            border-radius: 2px;
            margin-top: 4px;
        }

        .footer {
            text-align: center;
            margin-top: 16px;
            font-size: 10px;
            color: #888;
        }

        .thank-you {
            font-size: 13px;
            font-weight: 700;
            color: #1a1a1a;
            text-align: center;
            margin-bottom: 4px;
        }

        .barcode-area {
            text-align: center;
            margin: 12px 0;
            font-size: 9px;
            letter-spacing: 3px;
            color: #1a1a1a;
            font-weight: 700;
        }

        /* Print styles */
        @media print {
            body { background: white; padding: 0; }
            .receipt { box-shadow: none; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>

    <div>
        <!-- Tombol print (tidak ikut print) -->
        <div class="no-print" style="text-align: center; margin-bottom: 20px;">
            <button onclick="window.print()" style="
                background: #f59e0b;
                color: #000;
                border: none;
                padding: 12px 28px;
                border-radius: 8px;
                font-weight: 700;
                font-size: 14px;
                cursor: pointer;
                margin-right: 10px;
            ">🖨️ Cetak Struk</button>
            <button onclick="window.close()" style="
                background: #334155;
                color: #fff;
                border: none;
                padding: 12px 20px;
                border-radius: 8px;
                font-weight: 600;
                font-size: 14px;
                cursor: pointer;
            ">✕ Tutup</button>
        </div>

        <!-- Struk -->
        <div class="receipt">
            <!-- Header Toko -->
            <div class="store-logo">
                <div class="store-name">👟 SHOEMASTER</div>
                <div class="store-tagline">Point of Sale — Toko Sepatu</div>
            </div>

            <div class="store-address">
                Jl. Sepatu Indah No. 1, Indonesia<br>
                Telp: (021) 1234-5678
            </div>

            <hr class="divider-solid">

            <!-- Kode Transaksi -->
            <div class="trx-code">{{ $transaction->transaction_code }}</div>

            <!-- Info Transaksi -->
            <div class="info-row">
                <span>Tanggal</span>
                <span>{{ $transaction->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <div class="info-row">
                <span>Kasir</span>
                <span>{{ $transaction->cashier->name ?? '-' }}</span>
            </div>
            @if($transaction->customer_name)
            <div class="info-row">
                <span>Pelanggan</span>
                <span>{{ $transaction->customer_name }}</span>
            </div>
            @endif
            @if($transaction->customer_phone)
            <div class="info-row">
                <span>No. HP</span>
                <span>{{ $transaction->customer_phone }}</span>
            </div>
            @endif

            <hr class="divider">

            <!-- Items Header -->
            <div class="items-header">
                <span>Item</span>
                <span style="text-align:center;">Qty</span>
                <span style="text-align:right;">Subtotal</span>
            </div>

            <!-- Items -->
            @foreach($transaction->items as $item)
            <div class="item-row">
                <div class="item-name">{{ $item->product_name }}</div>
                <div class="item-sku">{{ $item->product_sku }}</div>
                <div class="item-calc">
                    <span>{{ $item->quantity }} × Rp {{ number_format($item->unit_price, 0, ',', '.') }}</span>
                    <span class="item-subtotal">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                </div>
            </div>
            @endforeach

            <hr class="divider">

            <!-- Summary -->
            <div class="summary-row">
                <span>Subtotal</span>
                <span>Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
            </div>
            @if($transaction->discount > 0)
            <div class="summary-row">
                <span>Diskon</span>
                <span style="color: #dc2626;">- Rp {{ number_format($transaction->discount, 0, ',', '.') }}</span>
            </div>
            @endif
            @if($transaction->tax > 0)
            <div class="summary-row">
                <span>Pajak</span>
                <span>Rp {{ number_format($transaction->tax, 0, ',', '.') }}</span>
            </div>
            @endif

            <hr class="divider-solid">

            <div class="summary-row total">
                <span>TOTAL</span>
                <span>Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
            </div>

            <hr class="divider">

            <div class="summary-row">
                <span>Bayar</span>
                <span>Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</span>
            </div>
            <div class="summary-row change">
                <span>Kembalian</span>
                <span>Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
            </div>

            <!-- Metode Pembayaran -->
            <div style="margin-top: 8px;">
                <div style="font-size: 10px; color: #888;">Metode Pembayaran</div>
                <span class="payment-badge">{{ strtoupper($transaction->payment_method) }}</span>
            </div>

            <hr class="divider">

            <!-- Barcode-style code -->
            <div class="barcode-area">
                ||| {{ str_split($transaction->transaction_code, 3)[0] ?? '' }} ||| {{ str_split($transaction->transaction_code, 3)[1] ?? '' }} ||| {{ str_split($transaction->transaction_code, 3)[2] ?? '' }} |||
            </div>

            <hr class="divider">

            <!-- Footer -->
            <div class="thank-you">Terima Kasih! 🙏</div>
            <div class="footer">
                Simpan struk ini sebagai bukti pembelian<br>
                Barang yang sudah dibeli tidak dapat dikembalikan<br>
                <br>
                <strong>ShoeMaster POS</strong> — {{ date('Y') }}
            </div>
        </div>
    </div>

</body>
</html>
