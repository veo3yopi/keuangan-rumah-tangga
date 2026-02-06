<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Account;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index()
    {
        $accounts = Account::query()->orderBy('name')->get();

        return view('app.accounts.index', compact('accounts'));
    }

    public function create()
    {
        return view('app.accounts.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['nullable', 'string', 'max:50'],
            'current_balance' => ['required', 'numeric'],
        ]);

        Account::create($data);

        return redirect()->route('app.accounts.index');
    }

    public function edit(Account $account)
    {
        return view('app.accounts.edit', compact('account'));
    }

    public function update(Request $request, Account $account)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['nullable', 'string', 'max:50'],
            'current_balance' => ['required', 'numeric'],
        ]);

        $account->update($data);

        return redirect()->route('app.accounts.index');
    }

    public function destroy(Account $account)
    {
        $account->delete();

        return redirect()->route('app.accounts.index');
    }
}
