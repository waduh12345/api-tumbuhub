<x-layouts.auth>
<div class="flex flex-col gap-6">
        <x-ui.auth.header title="You successfully accepted the invitation!" description="You can loggedin with your account credentials." />
        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-6">
            @csrf

            <!-- Email Address -->

            <!-- Password -->
            <div class="relative">
                <p class="block text-sm font-medium text-gray-700 mb-2">
                    Program
                </p>
                <p class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm px-3 py-2 bg-gray-100">
                    {{ $program->title }}
                </p>
                <p class="block text-sm font-medium text-gray-700 mb-2 mt-5">
                    Email
                </p>
                <p class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm px-3 py-2 bg-gray-100">
                    {{ $user->email }}
                </p>
                <p class="block text-sm font-medium text-gray-700 mb-2 mt-5">
                    Default Password
                </p>
                <p class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm px-3 py-2 bg-gray-100">
                    secretpassword
                </p>
                <!-- Note to change password immediately after login -->
                <p class="mt-2 text-sm text-red-600">
                    For security reasons, please change your password immediately after logging in.
                </p>
            </div>
            <div class="flex items-center justify-end">
                <flux:button variant="primary" class="w-full" data-test="login-button" href="{{ config('app.main_url') }}">
                    {{ __('Log in') }}
                </flux:button>
            </div>
        </form>
    </div>
</x-layouts.auth>
