<x-guest-layout>
    <div class="relative">

        {{-- Toggle Dark / Light --}}
        <button
            onclick="toggleTheme()"
            class="absolute top-4 right-4 p-2 rounded-lg
                   bg-gray-200 dark:bg-gray-700
                   text-gray-800 dark:text-gray-100
                   hover:scale-105 transition"
            title="Toggle Dark / Light"
        >
            <span class="dark:hidden">🌙</span>
            <span class="hidden dark:inline">☀️</span>
        </button>

        <div class="mb-6 text-center">
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">
                Login KMS Catering
            </h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Masuk untuk mengelola pengetahuan catering
            </p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <!-- Email -->
            <div>
                <x-input-label for="email" value="Email" />
                <x-text-input
                    id="email"
                    class="block mt-1 w-full"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required autofocus
                />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div>
                <x-input-label for="password" value="Password" />
                <x-text-input
                    id="password"
                    class="block mt-1 w-full"
                    type="password"
                    name="password"
                    required
                />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember -->
            <div class="flex items-center justify-between">
                <label class="inline-flex items-center">
                    <input
                        type="checkbox"
                        name="remember"
                        class="rounded border-gray-300 dark:border-gray-700
                               text-indigo-600 shadow-sm
                               focus:ring-indigo-500 dark:focus:ring-indigo-600
                               dark:bg-gray-900"
                    >
                    <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">
                        Remember me
                    </span>
                </label>

                @if (Route::has('password.request'))
                    <a
                        href="{{ route('password.request') }}"
                        class="text-sm text-indigo-600 dark:text-indigo-400
                               hover:underline"
                    >
                        Lupa password?
                    </a>
                @endif
            </div>

            <!-- Button -->
            <div>
                <x-primary-button class="w-full justify-center py-2">
                    Log in
                </x-primary-button>
            </div>
        </form>
    </div>

    {{-- Dark Mode Script --}}
    <script>
        function toggleTheme() {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            }
        }
    </script>
</x-guest-layout>
