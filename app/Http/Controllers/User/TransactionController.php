<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'customer_name'  => 'required|string|max:100',
            'payment_method' => 'required|in:cash,dana,bank',
            'cash_given'     => 'required_if:payment_method,cash|nullable|numeric|min:0'
        ]);

        try {
            $transactionData = null;
            $cartItemsData = null;

            DB::transaction(function () use ($request, &$transactionData, &$cartItemsData) {

                $cartItems = Cart::with('product')
                    ->where('user_id', auth()->id())
                    ->get();

                if ($cartItems->isEmpty()) {
                    throw new \Exception('Keranjang kosong');
                }

                $total = $cartItems->sum(fn($item) =>
                    $item->product->price * $item->quantity
                );

                $paymentInfo = match ($request->payment_method) {
                    'dana' => 'Dana : 085774407831',
                    'bank' => 'BCA : 3210987654',
                    'cash' => 'Cash',
                };

                $cashGiven = $request->payment_method === 'cash' ? $request->cash_given : null;
                $change    = $request->payment_method === 'cash' ? max($cashGiven - $total, 0) : null;

                $transaction = Transaction::create([
                    'user_id'        => auth()->id(),
                    'customer_name'  => $request->customer_name,
                    'total'          => $total,
                    'payment_method' => $request->payment_method,
                    'payment_info'   => $paymentInfo,
                    'cash_given'     => $cashGiven,
                    'change'         => $change,
                ]);

                foreach ($cartItems as $item) {
                    TransactionItem::create([
                        'transaction_id' => $transaction->id,
                        'product_id'     => $item->product_id,
                        'quantity'       => $item->quantity,
                        'price'          => $item->product->price,
                    ]);
                }

                Cart::where('user_id', auth()->id())->delete();

                $transactionData = $transaction;
                $cartItemsData   = $cartItems;
            });

            return redirect()
                ->route('user.dashboard', ['step' => 'payment'])
                ->with([
                    'success' => 'Transaksi berhasil 🎉',
                    'transaction_id' => $transactionData->id,
                    'transaction_details' => [
                        'customer_name' => $request->customer_name,
                        'total' => $transactionData->total,
                        'cash_given' => $transactionData->cash_given,
                        'change' => $transactionData->change,
                        'items' => $cartItemsData->map(fn($item) => [
                            'name' => $item->product->name,
                            'quantity' => $item->quantity,
                            'subtotal' => $item->product->price * $item->quantity
                        ])->toArray(),
                    ]
                ]);

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function index()
    {
        $transactions = Transaction::with('items.product')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('user.transactions.index', compact('transactions'));
    }

    public function print(Transaction $transaction)
    {
        if ($transaction->user_id !== auth()->id()) {
            abort(403);
        }

        $pdf = Pdf::loadView('user.transactions.print', compact('transaction'));

        return $pdf->download(
            'struk-'.$transaction->id.'.pdf'
        );
    }
}
