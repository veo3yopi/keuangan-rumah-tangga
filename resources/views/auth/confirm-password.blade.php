<x-guest-layout>
    <div class="mb-4 text-sm text-slate-600">
        Konfirmasi password sebelum melanjutkan.
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="mt-1"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <x-primary-button class="w-full rounded-xl bg-slate-900 px-4 py-2">
            Konfirmasi
        </x-primary-button>
    </form>
</x-guest-layout>
