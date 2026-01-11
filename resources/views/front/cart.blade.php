<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart - Qavi Coffee Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="icon" href="{{ asset('images/logo.jpeg') }}" type="image/jpeg">
</head>
<body>
    <div class="container my-5">
        <h1 class="text-center mb-4">Cart</h1>
        
        @if(!empty($cart))
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>Produk</th>
                            <th>Varian</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cart as $id => $item)
                            <tr id="cart-item-{{ $id }}">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="cart-thumb-wrap me-3">
                                            <img src="{{ asset('images/menu/' . basename($item['image'] ?? 'no-image.png')) }}"
                                                 alt="{{ $item['name'] }}"
                                                 class="cart-thumb"
                                                 onerror="this.onerror=null;this.src='{{ asset('images/no-image.png') }}'">
                                        </div>
                                        <div>
                                            <strong>{{ $item['name'] }}</strong>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $item['variant_name'] ?? '-' }}</td>
                                <td>Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                                <td>
                                    <div class="input-group" style="max-width: 120px;">
                                        <button class="btn btn-outline-secondary decrease-qty" data-id="{{ $id }}" data-price="{{ $item['price'] }}">-</button>
                                        <input type="number" class="form-control text-center qty-input" value="{{ $item['quantity'] }}" min="1" data-id="{{ $id }}" data-price="{{ $item['price'] }}">
                                        <button class="btn btn-outline-secondary increase-qty" data-id="{{ $id }}" data-price="{{ $item['price'] }}">+</button>
                                    </div>
                                </td>
                                <td id="subtotal-{{ $id }}">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                                <td>
                                    <button class="btn btn-danger btn-sm remove-from-cart" data-id="{{ $id }}">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="table-secondary">
                            <td colspan="4" class="text-end"><strong>Total:</strong></td>
                            <td colspan="2"><strong id="total-price">Rp {{ number_format($total, 0, ',', '.') }}</strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            
            <div class="text-end">
                <a href="{{ route('front.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Lanjutkan Belanja
                </a>
                <a href="{{ route('checkout.index') }}" class="btn btn-success">
                    <i class="fas fa-shopping-bag"></i> Checkout
                </a>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
                <h3>Keranjang Belanja Kosong</h3>
                <p class="text-muted">Tambahkan produk ke keranjang untuk melanjutkan</p>
                <a href="{{ route('front.index') }}#menu" class="btn btn-primary">
                    <i class="fas fa-utensils"></i> Lihat Menu
                </a>
            </div>
        @endif
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JS -->
    <script src="{{ asset('js/script.js') }}"></script>
    
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <script>
        // Update JS untuk Laravel routes
        const laravelRoutes = {
            removeFromCart: "{{ route('cart.remove') }}",
            updateCartQuantity: "{{ route('cart.update.quantity') }}"
        };
        
        // Update script untuk menggunakan Laravel routes
        document.addEventListener('DOMContentLoaded', function() {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            // Update remove from cart
            document.querySelectorAll('.remove-from-cart').forEach(button => {
                button.addEventListener('click', function() {
                    const id = this.dataset.id;
                    // langsung lakukan request tanpa konfirmasi dialog
                    fetch(laravelRoutes.removeFromCart, {
                        method: 'POST',
                        headers: { 
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({ id: id })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const row = document.getElementById('cart-item-' + id);
                            if (row) row.remove();
                            updateTotal();
                            if (document.querySelectorAll('tbody tr').length === 0) location.reload();
                        }
                    });
                });
            });
            
            // Update quantity functions
            function updateSubtotal(id, quantity, price) {
                fetch(laravelRoutes.updateCartQuantity, {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ id: id, quantity: quantity })
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        const subtotalEl = document.getElementById('subtotal-' + id);
                        if (subtotalEl) subtotalEl.textContent = 'Rp ' + formatRupiah(data.subtotal);
                        
                        const totalEl = document.getElementById('total-price');
                        if (totalEl) totalEl.textContent = 'Rp ' + formatRupiah(data.cart_total);
                    }
                });
            }
            
            function formatRupiah(angka) {
                return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            }
            
            function updateTotal() {
                let total = 0;
                document.querySelectorAll('[id^="subtotal-"]').forEach(element => {
                    const subtotalText = element.textContent.replace('Rp ', '').replace(/\./g, '');
                    total += parseInt(subtotalText) || 0;
                });
                const totalEl = document.getElementById('total-price');
                if (totalEl) totalEl.textContent = 'Rp ' + formatRupiah(total);
            }
        });
    </script>
</body>
</html>