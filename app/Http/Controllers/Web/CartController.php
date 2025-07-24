<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Course;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Midtrans\Config;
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
}
