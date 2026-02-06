<?php

namespace App\Observers;

use App\Models\Account;
use App\Models\Transaction;

class TransactionObserver
{
    public function created(Transaction $transaction): void
    {
        $this->applyDelta($transaction->account, $transaction->type, (float) $transaction->amount, 1);
    }

    public function updated(Transaction $transaction): void
    {
        if (! $transaction->wasChanged(['account_id', 'amount', 'type'])) {
            return;
        }

        $originalAccountId = $transaction->getOriginal('account_id');
        $originalAmount = (float) $transaction->getOriginal('amount');
        $originalType = $transaction->getOriginal('type');

        if ($originalAccountId) {
            $originalAccount = Account::find($originalAccountId);
            if ($originalAccount) {
                $this->applyDelta($originalAccount, $originalType, $originalAmount, -1);
            }
        }

        $this->applyDelta($transaction->account, $transaction->type, (float) $transaction->amount, 1);
    }

    public function deleted(Transaction $transaction): void
    {
        $this->applyDelta($transaction->account, $transaction->type, (float) $transaction->amount, -1);
    }

    private function applyDelta(?Account $account, string $type, float $amount, int $direction): void
    {
        if (! $account) {
            return;
        }

        $delta = match ($type) {
            'income' => $amount,
            'expense' => -$amount,
            default => 0,
        };

        if ($delta === 0.0) {
            return;
        }

        $account->increment('current_balance', $delta * $direction);
    }
}
