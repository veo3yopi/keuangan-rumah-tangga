<?php

namespace App\Livewire\Transactions;

use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Index extends Component
{
    use WithFileUploads;
    use WithPagination;

    public bool $open = false;

    public string $account_id = '';
    public ?string $category_id = null;
    public string $type = 'expense';
    public string $amount = '';
    public ?string $description = null;
    public string $transaction_date = '';
    public $receipt;

    public function mount(): void
    {
        $this->transaction_date = now()->format('Y-m-d');
        $firstAccount = Account::query()->orderBy('name')->value('id');
        $this->account_id = $firstAccount ? (string) $firstAccount : '';
    }

    protected function rules(): array
    {
        return [
            'account_id' => ['required', 'exists:accounts,id'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'type' => ['required', Rule::in(['income', 'expense', 'transfer'])],
            'amount' => ['required', 'numeric'],
            'description' => ['nullable', 'string'],
            'transaction_date' => ['required', 'date'],
            'receipt' => ['nullable', 'image', 'max:2048'],
        ];
    }

    public function save(): void
    {
        $data = $this->validate();

        $transaction = Transaction::create($data);

        if ($this->receipt) {
            $transaction->clearMediaCollection('receipt');
            $transaction->addMedia($this->receipt->getRealPath())
                ->usingName(pathinfo($this->receipt->getClientOriginalName(), PATHINFO_FILENAME))
                ->usingFileName($this->receipt->getClientOriginalName())
                ->toMediaCollection('receipt');
        }

        $this->reset(['open', 'category_id', 'type', 'amount', 'description', 'receipt']);
        $this->transaction_date = now()->format('Y-m-d');
        $this->dispatch('transaction-saved');
    }

    public function delete(string $id): void
    {
        $transaction = Transaction::query()->findOrFail($id);
        $transaction->delete();

        $this->resetPage();
    }

    public function getAccountsProperty()
    {
        return Account::query()->orderBy('name')->get();
    }

    public function getCategoriesProperty()
    {
        return Category::query()->orderBy('name')->get();
    }

    public function getTransactionsProperty()
    {
        return Transaction::query()
            ->with(['account', 'category', 'user'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('created_at')
            ->paginate(10);
    }

    public function render()
    {
        return view('livewire.transactions.index')
            ->layout('components.app.layout');
    }
}
