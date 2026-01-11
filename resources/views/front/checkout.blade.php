<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Checkout - Qavi Coffee Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="{{ asset('images/logo.jpeg') }}" type="image/jpeg">
</head>
<body>
<div class="container my-5">
    <h1 class="mb-4">Checkout - Konfirmasi Pesanan</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">Ringkasan Pesanan</h5>
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th>Varian</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cart as $id => $item)
                            <tr>
                                <td>{{ $item['name'] }}</td>
                                <td>{{ $item['variant_name'] ?? '-' }}</td>
                                <td>Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                                <td>{{ $item['quantity'] }}</td>
                                <td>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="table-secondary">
                            <td colspan="4" class="text-end"><strong>Total:</strong></td>
                            <td><strong>Rp {{ number_format($cart_total, 0, ',', '.') }}</strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('checkout.process') }}" class="card card-body">
        @csrf
        <h5 class="mb-3">Data Pemesan</h5>

        <div class="mb-3">
            <label for="customer_name" class="form-label">Nama</label>
            <input type="text" id="customer_name" name="customer_name" class="form-control" required value="{{ old('customer_name') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Total Pembayaran</label>
            <input type="text" class="form-control" value="Rp {{ number_format($cart_total, 0, ',', '.') }}" readonly>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('cart.index') }}" class="btn btn-secondary">Kembali ke Keranjang</a>
            <button type="submit" class="btn btn-success">Konfirmasi & Checkout</button>
        </div>
    </form>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>