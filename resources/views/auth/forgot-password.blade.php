<x-guest-layout>
    <div class="mb-4 text-sm text-slate-600">
        Lupa password? Masukkan email kamu, kami akan kirimkan link reset.
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <x-primary-button class="w-full rounded-xl bg-slate-900 px-4 py-2">
            Kirim Link Reset
        </x-primary-button>
    </form>
</x-guest-layout>
