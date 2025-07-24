<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Midtrans\Config;
use Midtrans\Snap;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    public function __construct()
    {
        // Setup konfigurasi Midtrans
        Config::$serverKey = config('midtrans.server_key');
        Config::$clientKey = config('midtrans.client_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

    private function getCartWithDiscounts()
    {
        $cartItems = Cart::with('course')->where('user_id', Auth::id())->get();
        $appliedVoucher = Session::get('applied_voucher');
        $originalPrice = $cartItems->sum('price');
        $discountAmount = $appliedVoucher['discount_amount'] ?? 0;
        $totalPrice = $originalPrice - $discountAmount;

        // Hitung discounted_price per item
        $cartItems = $cartItems->map(function ($item) use ($appliedVoucher, $discountAmount) {
            $item->discounted_price = (float) $item->price;
            if ($appliedVoucher) {
                $eligibleIds = $appliedVoucher['eligible_course_ids'] ?? [];
                if (in_array($item->course_id, $eligibleIds)) {
                    $sumEligible = Cart::where('user_id', Auth::id())->whereIn('course_id', $eligibleIds)->sum('price');
                    if ($sumEligible > 0) {
                        $itemDiscount = ($item->price / $sumEligible) * $discountAmount;
                        $item->discounted_price = max(0, $item->price - $itemDiscount);
                    }
                }
            }
            return $item;
        });

        return [
            'cartItems' => $cartItems->values(),
            'appliedVoucher' => $appliedVoucher,
            'originalPrice' => $originalPrice,
            'discountAmount' => $discountAmount,
            'totalPrice' => $totalPrice,
        ];
    }

    /**
     * Menampilkan halaman checkout.
     */
    public function index()
    {
        $data = $this->getCartWithDiscounts();
        extract($data);

        if ($cartItems->isEmpty()) {
            Log::warning('Checkout diakses dengan keranjang kosong', ['user_id' => Auth::id()]);
            return redirect()->to('/cart')->with('error', 'Keranjang Anda kosong');
        }

        if ($totalPrice <= 0) {
            Log::error('Checkout gagal: Total keranjang nol', [
                'user_id' => Auth::id(),
                'grand_total' => $totalPrice,
            ]);
            return redirect()->to('/cart')->with('error', 'Total keranjang tidak boleh nol');
        }

        Log::info('Menampilkan halaman checkout', [
            'user_id' => Auth::id(),
            'cart_items_count' => $cartItems->count()
        ]);

        return inertia('Web/Checkout', [
            'cartItems'      => $cartItems,
            'appliedVoucher' => $appliedVoucher,
            'originalPrice'  => $originalPrice,
            'couponDiscount' => $discountAmount,
            'totalPrice'     => $totalPrice,
            'midtransClientKey' => config('midtrans.client_key'),
        ]);
    }

    /**
     * Membuat transaksi dan memulai pembayaran Midtrans.
     */
    public function createTransaction(Request $request)
    {
        $data = $this->getCartWithDiscounts();
        extract($data);

        $voucherId = $appliedVoucher['id'] ?? null;
        $grandTotal = max(0, $totalPrice);

        if ($cartItems->isEmpty()) {
            Log::error('Checkout gagal: Keranjang kosong', ['user_id' => Auth::id()]);
            return redirect()->to('/cart')->with('error', 'Keranjang Anda kosong');
        }
        if ($grandTotal <= 0) {
            Log::error('Checkout gagal: Total keranjang nol', [
                'user_id' => Auth::id(),
                'grand_total' => $grandTotal,
            ]);
            return redirect()->to('/cart')->with('error', 'Total keranjang tidak boleh nol');
        }

        // Create transaction
        $invoice = 'INV-' . time() . '-' . Auth::id();
        $transaction = Transaction::create([
            'user_id'        => Auth::id(),
            'invoice'        => $invoice,
            'status'         => 'pending',
            'grand_total'    => $grandTotal,
            'voucher_id'     => $voucherId,
            'discount_amount' => $discountAmount,
            'payment_gateway' => 'midtrans',
        ]);

        // Create transaction details dengan harga discounted jika ada
        foreach ($cartItems as $item) {
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'course_id'      => $item->course_id,
                'price'          => $item->discounted_price ?? $item->price,
            ]);
        }

        // Midtrans Snap - Gunakan discounted_price untuk item_details jika ada
        $params = [
            'transaction_details' => [
                'order_id'     => $invoice,
                'gross_amount' => $grandTotal,
            ],
            'customer_details' => [
                'first_name' => Auth::user()->name,
                'email'      => Auth::user()->email,
            ],
            'item_details' => $cartItems->map(function ($item) {
                return [
                    'id'       => $item->course_id,
                    'price'    => $item->discounted_price ?? $item->price,
                    'quantity' => 1,
                    'name'     => $item->course->title,
                ];
            })->toArray(),
        ];

        try {
            $snapResponse = Snap::createTransaction($params);
            $snapUrl = $snapResponse->redirect_url;
            $snapToken = $snapResponse->token;

            // Simpan Snap URL ke transaksi
            $transaction->update(['snap_url' => $snapUrl]);

            // Bersihkan keranjang setelah transaksi diinisiasi
            Cart::where('user_id', Auth::id())->delete();

            // Bersihkan session voucher (supaya tidak double pakai)
            Session::forget('applied_voucher');

            Log::info('Snap URL dan token dihasilkan, cart dibersihkan', [
                'invoice'    => $invoice,
                'snap_token' => $snapToken,
                'snap_url'   => $snapUrl,
                'user_id'    => Auth::id(),
            ]);

            return inertia('Web/Checkout', [
                'cartItems'      => $cartItems,
                'snapToken'      => $snapToken,
                'snapUrl'        => $snapUrl,
                'transaction'    => $transaction,
                'appliedVoucher' => $appliedVoucher,
                'originalPrice'  => $originalPrice,
                'couponDiscount' => $discountAmount,
                'totalPrice'     => $grandTotal,
                'midtransClientKey' => config('midtrans.client_key'),
            ], ['X-Inertia' => true])->with('success', 'Pembayaran berhasil dimulai');
        } catch (\Exception $e) {
            // Hapus transaksi jika gagal Snap
            TransactionDetail::where('transaction_id', $transaction->id)->delete();
            $transaction->delete();
            Log::error('Gagal menghasilkan Snap URL, transaksi dihapus', [
                'error'  => $e->getMessage(),
                'params' => $params,
                'user_id' => Auth::id(),
            ]);
            return redirect()->to('/cart')->with('error', 'Gagal memulai pembayaran: ' . $e->getMessage());
        }
    }

    /**
     * Membatalkan transaksi jika pembayaran gagal atau ditutup.
     */
    public function cancel(Request $request)
    {
        $request->validate([
            'invoice' => 'required|string',
        ]);

        $transaction = Transaction::where('invoice', $request->invoice)
            ->where('user_id', Auth::id())
            ->where('status', 'pending')
            ->first();

        if ($transaction) {
            // Hapus detail transaksi
            TransactionDetail::where('transaction_id', $transaction->id)->delete();
            // Hapus transaksi
            $transaction->delete();

            Log::info('Transaksi dibatalkan', [
                'invoice' => $request->invoice,
                'user_id' => Auth::id(),
            ]);
            return response()->json(['message' => 'Transaksi dibatalkan']);
        }

        Log::warning('Transaksi tidak ditemukan untuk pembatalan', [
            'invoice' => $request->invoice,
            'user_id' => Auth::id(),
        ]);
        return response()->json(['error' => 'Transaksi tidak ditemukan'], 404);
    }

    /**
     * Callback Midtrans.
     */
    public function callback(Request $request)
    {
        $serverKey = config('midtrans.server_key');
        $hashed = hash('sha512', $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

        if ($hashed !== $request->signature_key) {
            Log::error('Callback Midtrans tidak valid', [
                'order_id'   => $request->order_id,
                'status_code' => $request->status_code,
            ]);
            return response()->json(['error' => 'Tanda tangan tidak valid'], 403);
        }

        $transaction = Transaction::where('invoice', $request->order_id)->firstOrFail();

        switch ($request->transaction_status) {
            case 'capture':
            case 'settlement':
                $transaction->update([
                    'status'  => 'success',
                    'paid_at' => now(),
                ]);
                Log::info('Transaksi berhasil', ['invoice' => $request->order_id]);
                break;
            case 'pending':
                $transaction->update(['status' => 'pending']);
                Log::info('Transaksi tertunda', ['invoice' => $request->order_id]);
                break;
            case 'deny':
            case 'cancel':
            case 'expire':
                TransactionDetail::where('transaction_id', $transaction->id)->delete();
                $transaction->delete();
                Log::info('Transaksi gagal, transaksi dihapus', [
                    'invoice' => $request->order_id,
                    'status'  => $request->transaction_status,
                ]);
                break;
        }

        return response()->json(['message' => 'Notifikasi diproses']);
    }
}
