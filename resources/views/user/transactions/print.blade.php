<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Transaksi</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 300px;
            margin: 0 auto;
            padding: 10px;
        }
        h2, h3, h4 {
            text-align: center;
            margin: 5px 0;
        }
        hr {
            border: dashed 1px #000;
        }
        .items {
            margin-top: 10px;
        }
        .item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2px;
        }
        .total {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            margin-top: 5px;
        }
        .footer {
            text-align: center;
            margin-top: 10px;
            font-size: 12px;
        }
        .small {
            font-size: 12px;
        }
    </style>
</head>
<body>

    <h2>CofiArbok Coffee</h2>
    <p class="small" style="text-align:center;">Waktu: {{ $transaction->created_at_wib }} WIB</p>
    <p class="small" style="text-align:center;">Atas Nama: <b>{{ $transaction->customer_name }}</b></p>
    <hr>

    <div class="items">
        @foreach($transaction->items as $item)
        <div class="item">
            <span>{{ $item->product->name }} x{{ $item->quantity }}</span>
            <span>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
        </div>
        @endforeach
    </div>

    <hr>
    <div class="total">
        <span>Total:</span>
        <span>Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
    </div>

    {{-- Uang yang diberikan (jika cash) --}}
    @if($transaction->payment_method === 'cash')
    <div class="total">
        <span>Uang Diberikan:</span>
        <span>Rp {{ number_format($transaction->cash_given ?? 0, 0, ',', '.') }}</span>
    </div>
    <div class="total">
        <span>Kembalian:</span>
        <span>Rp {{ number_format($transaction->change ?? 0, 0, ',', '.') }}</span>
    </div>
    @endif

    <p class="small" style="text-align:center;">Metode Pembayaran: {{ ucfirst($transaction->payment_method) }}</p>
    <hr>
    <div class="footer">
        <p>Terima kasih</p>
        <p>Selamat Menikmati!</p>
    </div>

</body>
</html>
