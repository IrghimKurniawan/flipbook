
<x-guest-layout>

    <div class="mb-6 text-center">

        <a href="/" class="text-3xl font-bold text-indigo-600">
            MyFlipbook
        </a>

        <h2 class="text-xl font-semibold mt-5 text-gray-800">
            Welcome Back
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            Login to manage your digital books.
        </p>

    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div>
            <x-input-label for="email" value="Email Address" />

            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
                placeholder="Enter your email"
            />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">

            <x-input-label for="password" value="Password" />

            <x-text-input
                id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Enter your password"
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />

        </div>

        <!-- Remember -->
        <div class="block mt-4">

            <label for="remember_me" class="inline-flex items-center">

                <input
                    id="remember_me"
                    type="checkbox"
                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                    name="remember"
                >

                <span class="ms-2 text-sm text-gray-600">
                    Remember me
                </span>

            </label>

        </div>

        <!-- Submit -->
        <div class="mt-6">

            <button type="submit"
                class="w-full py-3 rounded-lg bg-indigo-600
                text-white font-semibold hover:bg-indigo-700 transition">
                Login
            </button>

        </div>

    </form>

    <div class="text-center mt-6 text-sm text-gray-500">

        Don't have an account?

        <a href="{{ route('register') }}"
           class="text-indigo-600 font-semibold hover:underline">
            Register
        </a>

    </div>

</x-guest-layout>
