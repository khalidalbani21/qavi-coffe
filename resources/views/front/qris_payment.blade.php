<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Transaksi Berhasil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('images/logo.jpeg') }}" type="image/jpeg">
</head>
<body class="bg-light">
<div class="container my-5">
    <div class="card mx-auto text-center" style="max-width:720px;">
        <div class="card-body">
            @php $order = request('order'); @endphp

            @if(request('ok') && $order)
                <h3 class="text-success">Transaksi Berhasil</h3>
                <p class="lead">Terima kasih! Pesanan <strong>{{ $order }}</strong> telah diterima dan diproses.</p>
                <a href="{{ route('front.index') }}" class="btn btn-primary">Kembali ke Beranda</a>
            @else
                <h3 class="text-warning">Status Pembayaran</h3>
                @if($order)
                    <p>Order <strong>{{ $order }}</strong> sedang menunggu konfirmasi pembayaran.</p>
                    <a href="{{ route('front.index') }}" class="btn btn-secondary">Kembali ke Beranda</a>
                @else
                    <p>Order tidak ditemukan.</p>
                    <a href="{{ route('front.index') }}" class="btn btn-secondary">Kembali ke Beranda</a>
                @endif
            @endif
        </div>
    </div>
</div>
</body>
</html>