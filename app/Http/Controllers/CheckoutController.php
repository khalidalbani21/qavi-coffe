<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index');
        }
        
        $cart_total = array_sum(array_column($cart, 'subtotal'));
        
        return view('front.checkout', compact('cart', 'cart_total'));
    }
    
    public function process(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:100'
        ]);
        
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index');
        }
        
        $order_code = 'ORD' . time() . rand(100, 999);
        $cart_total = array_sum(array_column($cart, 'subtotal'));

        foreach ($cart as $key => $item) {
            Transaction::create([
                'order_code' => $order_code,
                'product_id' => $item['product_id'],
                'variant_name' => $item['variant_name'] ?? '',
                'customer_name' => $request->customer_name,
                'quantity' => $item['quantity'],
                'total_price' => $item['subtotal'],
                'payment_method' => 'MIDTRANS',
                'status' => 'pending',
                'payment_payload' => json_encode([
                    'order_code' => $order_code,
                    'merchant' => 'Qavi Coffee',
                    'amount' => $cart_total
                ]),
                'transaction_date' => now()
            ]);
        }
        
        // jangan lupa kosongkan cart session
        session()->forget('cart');

        // Generate Midtrans Snap token (require midtrans/midtrans)
        try {
            // set Midtrans config from .env
            Config::$serverKey = env('MIDTRANS_SERVER_KEY');
            Config::$isProduction = env('MIDTRANS_PRODUCTION', false);
            Config::$isSanitized  = true;
            Config::$is3ds = true;

            // build item_details so Midtrans shows product list in transaction
            $item_details = [];
            foreach ($cart as $key => $it) {
                // ensure price & quantity are integers for Midtrans
                $price = (int) round($it['price']);
                $qty = (int) $it['quantity'];
                $item_details[] = [
                    'id' => isset($it['product_id']) ? (string)$it['product_id'] : $key,
                    'price' => $price,
                    'quantity' => $qty,
                    'name' => mb_substr($it['name'] . ($it['variant_name'] ? ' - '.$it['variant_name'] : ''), 0, 50),
                ];
            }

            $params = [
                'transaction_details' => [
                    'order_id' => $order_code,
                    'gross_amount' => (int) $cart_total,
                ],
                'item_details' => $item_details,
                'customer_details' => [
                    'first_name' => $request->customer_name,
                ],
            ];

            $snapToken = Snap::getSnapToken($params);

            // tampilkan view midtrans untuk memanggil snap.pay
            return view('front.midtrans_payment', compact('snapToken', 'order_code', 'cart_total'));
        } catch (\Exception $e) {
            \Log::error('Midtrans error: '.$e->getMessage());
            // jika gagal generate snap token, fallback ke halaman sukses sederhana
            return redirect()->route('checkout.qris.payment', ['order' => $order_code])->with('error', 'Midtrans token generation failed');
        }
    }

    // Midtrans server-to-server notification (webhook)
    public function notification(Request $request)
    {
        // set midtrans config
        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = filter_var(env('MIDTRANS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN);
        Config::$isSanitized = true;
        Config::$is3ds = true;

        try {
            $notif = new \Midtrans\Notification();

            $orderId = $notif->order_id;
            $transactionStatus = $notif->transaction_status;
            $fraudStatus = $notif->fraud_status ?? null;

            // ambil semua transaksi dengan order_code yang sama
            $txs = Transaction::where('order_code', $orderId)->get();
            if ($txs->isEmpty()) {
                return response('Order not found', 404);
            }

            // tentukan status baru berdasarkan midtrans status
            $newStatus = 'pending';
            if ($transactionStatus === 'capture') {
                $newStatus = ($fraudStatus === 'challenge') ? 'pending' : 'paid';
            } elseif ($transactionStatus === 'settlement') {
                $newStatus = 'paid';
            } elseif ($transactionStatus === 'pending') {
                $newStatus = 'pending';
            } elseif (in_array($transactionStatus, ['deny','cancel','expire'])) {
                $newStatus = 'cancelled';
            }

            foreach ($txs as $tx) {
                $tx->status = $newStatus;
                // simpan payload midtrans untuk referensi/debug
                $tx->payment_payload = json_encode($notif);
                $tx->save();
            }

            return response('OK', 200);
        } catch (\Exception $e) {
            \Log::error('Midtrans webhook error: '.$e->getMessage());
            return response('Error', 500);
        }
    }

    // optional: frontend calls this after onSuccess to mark paid (NOT a substitute for webhook)
    public function confirmPayment(Request $request)
    {
        $request->validate(['order' => 'required|string']);
        $order = $request->order;

        $updated = Transaction::where('order_code', $order)->update([
            'status' => 'paid'
        ]);

        return response()->json(['success' => (bool) $updated]);
    }
}