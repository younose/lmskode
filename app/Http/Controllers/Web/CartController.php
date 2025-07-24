<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Course;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Notification;
use Midtrans\Snap;

class CartController extends Controller
{
    public function __construct()
    {
        // Konfigurasi Midtrans
        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$clientKey = env('MIDTRANS_CLIENT_KEY');
        Config::$isProduction = env('MIDTRANS_IS_PRODUCTION');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function index()
    {
        $cartItems = Cart::with('course')->where('user_id', Auth::id())->get();

        $originalPrice = $cartItems->sum('price');

        // Tambahkan discounted_price ke setiap item
        $cartItems = $cartItems->map(function ($item) {
            $item->discounted_price = (float) $item->price;
            return $item;
        });

        $totalPrice = $originalPrice;

        return inertia('Web/Cart', [
            'cartItems' => $cartItems->values(),
            'originalPrice' => $originalPrice,
            'totalPrice' => $totalPrice,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate(['course_id' => 'required|exists:courses,id']);
        $course = Course::findOrFail($request->course_id);

        if (Cart::where('user_id', Auth::id())->where('course_id', $course->id)->exists()) {
            return redirect()->back()->with('error', 'Course sudah ada di keranjang');
        }

        Cart::create([
            'user_id' => Auth::id(),
            'course_id' => $course->id,
            'price' => $course->discount_price ?? $course->price,
        ]);

        return redirect()->route('cart.index')->with('success', 'Course ditambahkan ke keranjang');
    }

    public function destroy($id)
    {
        $cartItem = Cart::where('user_id', Auth::id())->where('id', $id)->firstOrFail();
        $cartItem->delete();

        return redirect()->route('cart.index')->with('success', 'Course dihapus');
    }

    public function checkout(Request $request)
    {
        $user = Auth::user();
        $cartItems = Cart::with('course')->where('user_id', $user->id)->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong, tidak bisa checkout.');
        }

        // Generate invoice yang unik
        $invoice = 'INV-' . strtoupper(Str::random(8));

        // Menghitung total harga
        $totalPrice = $cartItems->sum('price');

        // Membuat transaksi baru
        $transaction = Transaction::create([
            'user_id' => $user->id,
            'invoice' => $invoice,
            'status' => 'pending',
            'grand_total' => $totalPrice,
            'payment_gateway' => 'midtrans',  // Menyimpan jenis pembayaran Midtrans
            'snap_url' => null,  // Menyimpan Snap URL dari Midtrans nanti
            'paid_at' => null,
        ]);

        // Membuat detail transaksi untuk setiap kursus dalam keranjang
        foreach ($cartItems as $cartItem) {
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'course_id' => $cartItem->course_id,
                'price' => $cartItem->price,
            ]);
        }

        // Menyiapkan data untuk Midtrans
        $midtransTransaction = [
            'transaction_details' => [
                'order_id' => $invoice,
                'gross_amount' => $totalPrice,
            ],
            'customer_details' => [
                'first_name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ],
            'enabled_payments' => ['credit_card', 'bank_transfer'],
        ];

        try {
            // Mengirim permintaan ke Midtrans dan mendapatkan Snap Token
            $transactionResponse = Snap::createTransaction($midtransTransaction);

            // Dapatkan URL pembayaran dari respons Midtrans
            $paymentUrl = $transactionResponse->redirect_url;

            // Update transaksi dengan Snap URL dari Midtrans
            $transaction->snap_url = $paymentUrl;
            $transaction->save();

            // Menghapus keranjang setelah checkout
            Cart::where('user_id', $user->id)->delete();

            return redirect()->route('member.transactions.index')->with('success', 'Checkout berhasil. Silakan lanjutkan pembayaran di: ' . $paymentUrl);
        } catch (\Exception $e) {
            return redirect()->route('cart.index')->with('error', 'Gagal melakukan checkout: ' . $e->getMessage());
        }
    }


    public function callback(Request $request)
    {
        try {
            // Buat instance notification Midtrans
            $notification = new Notification();

            // Ambil data dari notification
            $orderId = $notification->order_id;
            $transactionStatus = $notification->transaction_status;
            $paymentType = $notification->payment_type;
            $fraudStatus = $notification->fraud_status ?? null;

            // Log untuk debugging (opsional)
            Log::info('Midtrans Callback', [
                'order_id' => $orderId,
                'transaction_status' => $transactionStatus,
                'payment_type' => $paymentType,
                'fraud_status' => $fraudStatus
            ]);

            // Cari transaksi berdasarkan invoice
            $transaction = Transaction::where('invoice', $orderId)->first();

            if (!$transaction) {
                Log::error('Transaction not found for order_id: ' . $orderId);
                return response()->json(['status' => 'error', 'message' => 'Transaction not found'], 404);
            }

            // Handle berbagai status pembayaran
            if ($transactionStatus == 'capture') {
                if ($paymentType == 'credit_card') {
                    if ($fraudStatus == 'challenge') {
                        // Set status transaksi menjadi pending jika ada challenge
                        $this->updateTransactionStatus($transaction, 'pending');
                    } else {
                        // Set status transaksi menjadi success jika tidak ada fraud
                        $this->updateTransactionStatus($transaction, 'success');
                    }
                }
            } elseif ($transactionStatus == 'settlement') {
                // Pembayaran berhasil (untuk bank transfer, e-wallet, dll)
                $this->updateTransactionStatus($transaction, 'success');
            } elseif ($transactionStatus == 'pending') {
                // Pembayaran pending (menunggu)
                $this->updateTransactionStatus($transaction, 'pending');
            } elseif ($transactionStatus == 'deny') {
                // Pembayaran ditolak
                $this->updateTransactionStatus($transaction, 'failed');
            } elseif ($transactionStatus == 'expire') {
                // Pembayaran kadaluarsa
                $this->updateTransactionStatus($transaction, 'expired');
            } elseif ($transactionStatus == 'cancel') {
                // Pembayaran dibatalkan
                $this->updateTransactionStatus($transaction, 'failed');
            }

            return response()->json(['status' => 'success'], 200);
        } catch (\Exception $e) {
            Log::error('Midtrans Callback Error: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Update status transaksi
     */
    private function updateTransactionStatus($transaction, $status)
    {
        $transaction->status = $status;

        // Jika pembayaran berhasil, set paid_at
        if ($status == 'success') {
            $transaction->paid_at = now();
        }

        $transaction->save();

        Log::info('Transaction status updated', [
            'invoice' => $transaction->invoice,
            'status' => $status,
            'user_id' => $transaction->user_id
        ]);
    }
}
