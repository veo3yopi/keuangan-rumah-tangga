<x-app.layout>
    <div class="space-y-6">
        <x-app.section-header title="Profil" subtitle="Kelola informasi akun dan keamanan." />

        <div class="grid gap-6 lg:grid-cols-2">
            <x-app.card padding="p-6">
                @include('profile.partials.update-profile-information-form')
            </x-app.card>
            <x-app.card padding="p-6">
                @include('profile.partials.update-password-form')
            </x-app.card>
        </div>

        <x-app.card padding="p-6">
            @include('profile.partials.delete-user-form')
        </x-app.card>
    </div>
</x-app.layout>
