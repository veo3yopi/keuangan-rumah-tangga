<x-app.layout>
    <div>
        <h1 class="text-2xl font-semibold">Edit Target Tabungan</h1>
        <p class="text-sm text-slate-500">Perbarui target tabungan.</p>
    </div>
    <form class="mt-4 max-w-xl space-y-4 rounded-2xl bg-white p-6 shadow-sm" method="POST" action="{{ route('app.saving-goals.update', $savingGoal) }}">
        @csrf
        @method('PUT')
        <div>
            <label class="text-sm">Nama</label>
            <input name="name" value="{{ $savingGoal->name }}" class="mt-1 w-full rounded-xl border px-3 py-2" required>
        </div>
        <div>
            <label class="text-sm">Target</label>
            <input name="target_amount" type="number" step="0.01" value="{{ $savingGoal->target_amount }}" class="mt-1 w-full rounded-xl border px-3 py-2" required>
        </div>
        <div>
            <label class="text-sm">Terkumpul</label>
            <input name="current_amount" type="number" step="0.01" value="{{ $savingGoal->current_amount }}" class="mt-1 w-full rounded-xl border px-3 py-2">
        </div>
        <div>
            <label class="text-sm">Target Tanggal</label>
            <input name="target_date" type="date" value="{{ $savingGoal->target_date?->format('Y-m-d') }}" class="mt-1 w-full rounded-xl border px-3 py-2">
        </div>
        <button class="rounded-xl bg-slate-900 px-4 py-2 text-white">Update</button>
    </form>
</x-app.layout>
