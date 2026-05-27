<x-app-layout>
    <div class="py-10 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto">
        <div class="space-y-8">
            <div class="card p-6 sm:p-8">
                @include('profile.partials.update-profile-information-form')
            </div>
            <div class="card p-6 sm:p-8">
                @include('profile.partials.update-password-form')
            </div>
            <div class="card p-6 sm:p-8">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
