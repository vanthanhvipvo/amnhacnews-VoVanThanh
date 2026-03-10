<x-guest-layout>
    <div
        class="flex justify-center items-center min-h-screen bg-gradient-to-br from-indigo-200 via-purple-200 to-pink-200 animate-fade-in">
        <div
            class="bg-white shadow-2xl rounded-3xl p-10 w-full max-w-lg transition-all duration-500 transform hover:scale-[1.02]">
            <!-- Session Status -->
            <x-auth-session-status class="mb-6" :status="session('status')" />

            <h2 class="text-4xl font-extrabold text-center text-indigo-700 mb-8">Đăng nhập tài khoản</h2>

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <!-- Email Address -->
                <div>
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input id="email"
                        class="block mt-1 w-full rounded-2xl shadow-inner border-gray-300 focus:border-indigo-600 focus:ring-indigo-600 transition-all duration-300"
                        type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-3" />
                </div>

                <!-- Password -->
                <div>
                    <x-input-label for="password" :value="__('Password')" />
                    <x-text-input id="password"
                        class="block mt-1 w-full rounded-2xl shadow-inner border-gray-300 focus:border-pink-600 focus:ring-pink-600 transition-all duration-300"
                        type="password" name="password" required autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-3" />
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox"
                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-600"
                            name="remember">
                        <span class="ms-2 text-sm text-gray-700">{{ __('Remember me') }}</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-sm text-indigo-700 hover:text-indigo-900 underline focus:outline-none focus:ring-2 focus:ring-indigo-500 rounded transition"
                            href="{{ route('password.request') }}">
                            {{ __('Forgot your password?') }}
                        </a>
                    @endif
                </div>

                <!-- Login Button -->
                <div class="flex justify-center">
                    <x-primary-button
                        class="w-full py-4 text-lg font-semibold bg-indigo-700 hover:bg-indigo-800 rounded-2xl shadow-lg transition-all duration-400 ease-in-out">
                        {{ __('Log in') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
