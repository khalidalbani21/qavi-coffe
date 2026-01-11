<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Transaksi - Qavi Coffee Shop</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}">
    <link rel="icon" href="{{ asset('images/logo.jpeg') }}" type="image/jpeg">
</head>
<body>
    <!-- Header -->
    <header class="header py-3">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-dark">
                <a class="navbar-brand" href="{{ route('admin.dashboard') }}">Qavi<span>Coffee</span></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link text-white" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="{{ route('admin.profile') }}">Profil</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="{{ route('admin.categories') }}">Data Kategori</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="{{ route('admin.products') }}">Data Produk</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="{{ route('admin.transactions') }}">Transaksi</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="{{ route('admin.logout') }}">Keluar</a></li>
                    </ul>
                </div>
            </nav>
        </div>
    </header>

    <!-- Content -->
    <div class="container my-5">
        <h3 class="text-center mb-4">Data Transaksi</h3>
        <div class="card shadow-sm">
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>ID Transaksi</th>
                                <th>Order Code</th>
                                <th>Nama Pelanggan</th>
                                <th>Produk</th>
                                <th>Varian</th>
                                <th>Jumlah</th>
                                <th>Total Harga</th>
                                <th>Tanggal Transaksi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transactions as $index => $transaction)
                                @php
                                    $badgeClass = 'badge bg-secondary';
                                    if ($transaction->status === 'pending') $badgeClass = 'badge bg-warning text-dark';
                                    if ($transaction->status === 'paid') $badgeClass = 'badge bg-success';
                                    if ($transaction->status === 'cancelled') $badgeClass = 'badge bg-danger';
                                @endphp
                                <tr id="tx-row-{{ $transaction->transaction_id }}">
                                    <td>{{ $index + 1 }}</td>
                                    <td>#{{ $transaction->transaction_id }}</td>
                                    <td>{{ $transaction->order_code ?: '-' }}</td>
                                    <td>{{ $transaction->customer_name }}</td>
                                    <td>{{ $transaction->product->product_name ?? '-' }}</td>
                                    <td>{{ $transaction->variant_name }}</td>
                                    <td>{{ $transaction->quantity }}</td>
                                    <td>Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
                                    <td>{{ $transaction->transaction_date->format('d/m/Y H:i') }}</td>
                                    <td><span class="{{ $badgeClass }}" id="tx-status-{{ $transaction->transaction_id }}">{{ ucfirst($transaction->status) }}</span></td>
                                    <td>
                                        @if ($transaction->status === 'pending')
                                            <button class="btn btn-sm btn-success mark-paid" data-id="{{ $transaction->transaction_id }}">Mark Paid</button>
                                            <button class="btn btn-sm btn-danger mark-cancel" data-id="{{ $transaction->transaction_id }}">Cancel</button>
                                        @else
                                            <button class="btn btn-sm btn-secondary btn-disabled" disabled>—</button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="py-3 text-black">
        <div class="container text-center">
            <small>&copy; 2025 - Qavi Coffee Shop</small>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom site JS (includes navbar toggler fallback) -->
    <script src="{{ asset('js/script.js') }}"></script>
    
    <!-- CSRF Token for AJAX (kept here in case scripts need it) -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <script>
    document.addEventListener('DOMContentLoaded', function(){
        function updateStatusUI(id, status) {
            const statusEl = document.getElementById('tx-status-' + id);
            if (!statusEl) return;
            statusEl.textContent = status.charAt(0).toUpperCase() + status.slice(1);
            statusEl.className = 'badge';
            if (status === 'pending') statusEl.classList.add('bg-warning','text-dark');
            else if (status === 'paid') statusEl.classList.add('bg-success');
            else if (status === 'cancelled') statusEl.classList.add('bg-danger');
            
            const row = document.getElementById('tx-row-' + id);
            if (row) {
                row.querySelectorAll('button').forEach(b => b.disabled = true);
            }
        }

        function sendStatus(transaction_id, status) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            fetch("{{ route('admin.transactions.update-status') }}", {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ transaction_id: transaction_id, status: status })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    updateStatusUI(transaction_id, status);
                    alert('Status updated: ' + status);
                } else {
                    alert('Gagal: ' + (data.message || 'Server error'));
                }
            })
            .catch(err => {
                console.error(err);
                alert('Request failed');
            });
        }

        document.querySelectorAll('.mark-paid').forEach(btn => {
            btn.addEventListener('click', function(){
                const id = this.dataset.id;
                if (!confirm('Tandai transaksi ini sebagai DIBAYAR?')) return;
                sendStatus(id, 'paid');
            });
        });

        document.querySelectorAll('.mark-cancel').forEach(btn => {
            btn.addEventListener('click', function(){
                const id = this.dataset.id;
                if (!confirm('Batalkan transaksi ini?')) return;
                sendStatus(id, 'cancelled');
            });
        });
    });
    </script>

    <script>
    // polling sederhana untuk update status otomatis (cek setiap 5 detik)
    (function(){
        const pollUrl = "{{ route('admin.transactions.status') }}";
        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        async function fetchStatuses() {
            try {
                const res = await fetch(pollUrl, { headers: { 'X-CSRF-TOKEN': csrf } });
                const data = await res.json();
                if (!data.success) return;

                data.transactions.forEach(tx => {
                    const statusEl = document.getElementById('tx-status-' + tx.transaction_id);
                    if (!statusEl) return;

                    const current = statusEl.textContent.trim().toLowerCase();
                    if (current !== (tx.status || '').toLowerCase()) {
                        // update UI to reflect new status
                        // reuse existing updateStatusUI if present
                        if (typeof updateStatusUI === 'function') {
                            updateStatusUI(tx.transaction_id, tx.status);
                        } else {
                            // fallback: minimal update
                            statusEl.textContent = tx.status.charAt(0).toUpperCase() + (tx.status || '').slice(1);
                            statusEl.className = 'badge';
                            if (tx.status === 'pending') statusEl.classList.add('bg-warning','text-dark');
                            else if (tx.status === 'paid') statusEl.classList.add('bg-success');
                            else if (tx.status === 'cancelled') statusEl.classList.add('bg-danger');
                            const row = document.getElementById('tx-row-' + tx.transaction_id);
                            if (row) row.querySelectorAll('button').forEach(b => b.disabled = true);
                        }
                    }
                });
            } catch (e) {
                console.error('Polling failed', e);
            }
        }

        // start polling after page load
        window.addEventListener('load', function(){
            // initial fetch + interval
            fetchStatuses();
            setInterval(fetchStatuses, 5000);
        });
    })();
    </script>
</body>
</html>