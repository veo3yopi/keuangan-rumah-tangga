<x-app.layout>
    <x-app.section-header title="Edit Target Tabungan" subtitle="Perbarui target tabungan." />
    <x-app.card class="mt-4" padding="p-6">
        <form class="space-y-4" method="POST" action="{{ route('app.saving-goals.update', $savingGoal) }}">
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
        <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
            <x-app.button class="w-full sm:w-auto">Update</x-app.button>
        </div>
        </form>
    </x-app.card>
</x-app.layout>
