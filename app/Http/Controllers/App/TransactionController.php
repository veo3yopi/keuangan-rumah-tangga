<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::query()
            ->with(['account', 'category', 'user'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('created_at')
            ->get();

        $accounts = Account::query()->orderBy('name')->get();
        $categories = Category::query()->orderBy('name')->get();

        return view('app.transactions.index', compact('transactions', 'accounts', 'categories'));
    }

    public function create()
    {
        $accounts = Account::query()->orderBy('name')->get();
        $categories = Category::query()->orderBy('name')->get();

        return view('app.transactions.create', compact('accounts', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'account_id' => ['required', 'exists:accounts,id'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'type' => ['required', 'in:income,expense,transfer'],
            'amount' => ['required', 'numeric'],
            'description' => ['nullable', 'string'],
            'transaction_date' => ['required', 'date'],
            'receipt' => ['nullable', 'image', 'max:2048'],
        ]);

        $transaction = Transaction::create($data);

        if ($request->hasFile('receipt')) {
            $transaction->clearMediaCollection('receipt');
            $transaction->addMediaFromRequest('receipt')->toMediaCollection('receipt');
        }

        return redirect()->route('app.transactions.index');
    }

    public function edit(Transaction $transaction)
    {
        $accounts = Account::query()->orderBy('name')->get();
        $categories = Category::query()->orderBy('name')->get();

        return view('app.transactions.edit', compact('transaction', 'accounts', 'categories'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $data = $request->validate([
            'account_id' => ['required', 'exists:accounts,id'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'type' => ['required', 'in:income,expense,transfer'],
            'amount' => ['required', 'numeric'],
            'description' => ['nullable', 'string'],
            'transaction_date' => ['required', 'date'],
            'receipt' => ['nullable', 'image', 'max:2048'],
        ]);

        $transaction->update($data);

        if ($request->hasFile('receipt')) {
            $transaction->clearMediaCollection('receipt');
            $transaction->addMediaFromRequest('receipt')->toMediaCollection('receipt');
        }

        return redirect()->route('app.transactions.index');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();

        return redirect()->route('app.transactions.index');
    }
}
