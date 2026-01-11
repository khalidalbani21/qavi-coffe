<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Midtrans Payment - {{ $order_code }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('images/logo.jpeg') }}" type="image/jpeg">
</head>
<body class="bg-light">
<div class="container my-5">
    <div class="card mx-auto" style="max-width:720px;">
        <div class="card-body text-center">
            <h4 class="card-title">Pembayaran Midtrans</h4>
            <p>Order: <strong>{{ $order_code }}</strong></p>
            <p>Total: <strong>Rp {{ number_format($cart_total,0,',','.') }}</strong></p>

            <p class="text-muted">Anda akan diarahkan ke widget Midtrans. Setelah pembayaran selesai, Anda akan diarahkan ke halaman konfirmasi.</p>

            <div class="my-4">
                <button id="payButton" class="btn btn-success">Pay Now</button>
                <a href="{{ route('front.index') }}" class="btn btn-secondary ms-2">Batal</a>
            </div>
        </div>
    </div>
</div>

<!-- Midtrans Snap JS (sandbox) -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>

<script>
    // debug: tunjukkan client key & snap token agar mudah dicek di console
    console.log('MIDTRANS_CLIENT_KEY (rendered):', document.querySelector('script[data-client-key]')?.getAttribute('data-client-key'));
    console.log('snapToken:', "{{ $snapToken }}");
</script>
<script>
    const snapToken = "{{ $snapToken }}";
    const payBtn = document.getElementById('payButton');
    const orderCode = "{{ $order_code }}";

    async function confirmOnServer(order) {
        try {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const res = await fetch("{{ route('checkout.confirm') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ order: order })
            });
            return await res.json();
        } catch (err) {
            console.error('confirmOnServer error', err);
            return { success: false };
        }
    }

    function redirectToSuccess(order) {
        window.location.href = "{{ route('checkout.qris.payment') }}?order=" + encodeURIComponent(order) + "&ok=1";
    }

    function handleResult(result) {
        console.log('midtrans result', result);
        // di demo, setelah onSuccess/onPending kita konfirmasi ke server agar status berubah
        confirmOnServer(orderCode).then(resp => {
            // redirect ke halaman sukses/konfirmasi
            redirectToSuccess(orderCode);
        }).catch(() => {
            redirectToSuccess(orderCode);
        });
    }

    payBtn.addEventListener('click', function () {
        snap.pay(snapToken, {
            onSuccess: function(result){ console.log('success', result); handleResult(result); },
            onPending: function(result){ console.log('pending', result); handleResult(result); },
            onError: function(result){ console.error('error', result); alert('Pembayaran gagal. Cek console.'); },
            onClose: function(){ console.log('customer closed the popup without finishing the payment'); }
        });
    });
</script>
</body>
</html>