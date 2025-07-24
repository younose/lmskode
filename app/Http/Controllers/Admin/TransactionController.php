<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $transactions = Transaction::query()
            ->with([
                'user:id,name,email',
                'details.course:id,title,slug'
            ])
            ->select([
                'id',
                'user_id',
                'invoice',
                'status',
                'grand_total',
                'snap_url',
                'payment_gateway',
                'paid_at',
                'created_at'
            ])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('invoice', 'like', "%$search%")
                        ->orWhereHas('user', function ($q) use ($search) {
                            $q->where('name', 'like', "%$search%")
                                ->orWhere('email', 'like', "%$search%");
                        });
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString()
            ->through(fn($transaction) => $this->formatTransaction($transaction));

        return Inertia::render('Admin/Transactions/Index', [
            'transactions' => $transactions,
        ]);
    }

    public function show($invoice)
    {
        $transaction = Transaction::with([
            'user:id,name,email',
            'details.course:id,title,slug'
        ])
            ->select([
                'id',
                'user_id',
                'invoice',
                'status',
                'grand_total',
                'snap_url',
                'payment_gateway',
                'paid_at',
                'created_at'
            ])
            ->where('invoice', $invoice)
            ->firstOrFail();

        return Inertia::render('Admin/Transactions/Show', [
            'transaction' => $this->formatTransaction($transaction),
        ]);
    }

    private function formatTransaction(Transaction $transaction): array
    {
        return [
            'id' => $transaction->id,
            'invoice' => $transaction->invoice,
            'user' => [
                'id' => $transaction->user->id,
                'name' => $transaction->user->name,
                'email' => $transaction->user->email,
            ],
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
                'price' => $detail->price,
            ]),
        ];
    }
}
