<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Menampilkan daftar transaksi pengguna.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $perPage = 10;

        $transactions = Transaction::query()
            ->where('user_id', $user->id)
            ->with([
                'details.course:id,title,slug,image'
            ])
            ->select(['id', 'invoice', 'status', 'grand_total', 'snap_url', 'paid_at', 'created_at'])
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->through(fn($transaction) => [
                'id' => $transaction->id,
                'invoice' => $transaction->invoice,
                'status' => $transaction->status,
                'grand_total' => $transaction->grand_total,
                'snap_url' => $transaction->status === 'pending' ? $transaction->snap_url : null,
                'paid_at' => optional($transaction->paid_at)->format('d M Y H:i'),
                'created_at' => $transaction->created_at->format('d M Y H:i'),
                'courses' => $transaction->details->map(fn($detail) => [
                    'course_id' => $detail->course->id,
                    'title' => $detail->course->title,
                    'slug' => $detail->course->slug,
                    'image' => $detail->course->image,
                    'price' => $detail->price,
                ]),
            ]);

        return Inertia::render('Member/Transactions/Index', [
            'transactions' => $transactions,
        ]);
    }


    /**
     * Menampilkan detail transaksi berdasarkan invoice.
     */
    public function show(string $invoice)
    {
        $userId = Auth::id();

        $transaction = Transaction::query()
            ->where('user_id', $userId)
            ->where('invoice', $invoice)
            ->with('details.course:id,title,slug,image')
            ->select([
                'id',
                'invoice',
                'status',
                'grand_total',
                'snap_url',
                'payment_gateway',
                'paid_at',
                'created_at',
            ])
            ->firstOrFail();

        return Inertia::render('Member/Transactions/Show', [
            'transaction' => [
                'id' => $transaction->id,
                'invoice' => $transaction->invoice,
                'status' => $transaction->status,
                'grand_total' => $transaction->grand_total,
                'snap_url' => $transaction->status === 'pending' ? $transaction->snap_url : null,
                'payment_gateway' => $transaction->payment_gateway,
                'paid_at' => optional($transaction->paid_at)->format('d M Y H:i'),
                'created_at' => $transaction->created_at->format('d M Y H:i'),
                'courses' => $transaction->details->map(fn($detail) => [
                    'course_id' => $detail->course->id,
                    'title' => $detail->course->title,
                    'slug' => $detail->course->slug,
                    'image' => $detail->course->image,
                    'price' => $detail->price,
                ]),
            ],
        ]);
    }
}
