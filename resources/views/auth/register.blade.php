
<x-guest-layout>

    <div class="mb-6 text-center">

        <a href="/" class="text-3xl font-bold text-indigo-600">
            MyFlipbook
        </a>

        <h2 class="text-xl font-semibold mt-5 text-gray-800">
            Create Your Account
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            Start publishing your digital books.
        </p>

    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>

            <x-input-label for="name" value="Full Name" />

            <x-text-input
                id="name"
                class="block mt-1 w-full"
                type="text"
                name="name"
                :value="old('name')"
                required
                autofocus
                autocomplete="name"
                placeholder="Enter your full name"
            />

            <x-input-error :messages="$errors->get('name')" class="mt-2" />

        </div>

        <!-- Email -->
        <div class="mt-4">

            <x-input-label for="email" value="Email Address" />

            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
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
                autocomplete="new-password"
                placeholder="Create a password"
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />

        </div>

        <!-- Confirm Password -->
        <div class="mt-4">

            <x-input-label
                for="password_confirmation"
                value="Confirm Password"
            />

            <x-text-input
                id="password_confirmation"
                class="block mt-1 w-full"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Confirm your password"
            />

            <x-input-error
                :messages="$errors->get('password_confirmation')"
                class="mt-2"
            />

        </div>

        <!-- Submit -->
        <div class="mt-6">

            <button type="submit"
                class="w-full py-3 rounded-lg bg-indigo-600
                text-white font-semibold hover:bg-indigo-700 transition">
                Create Account
            </button>

        </div>

    </form>

    <div class="text-center mt-6 text-sm text-gray-500">

        Already have an account?

        <a href="{{ route('login') }}"
           class="text-indigo-600 font-semibold hover:underline">
            Login
        </a>

    </div>

</x-guest-layout>
