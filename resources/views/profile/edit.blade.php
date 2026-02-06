<x-app.layout>
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-semibold">Profil</h1>
            <p class="text-sm text-slate-500">Kelola informasi akun dan keamanan.</p>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                @include('profile.partials.update-profile-information-form')
            </div>
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="rounded-2xl bg-white p-6 shadow-sm">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-app.layout>
