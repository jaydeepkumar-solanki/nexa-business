<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | Nexa Business</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-100 flex items-center justify-center px-4 py-10">

    <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-8">

        {{-- Header --}}
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-indigo-600">
                Nexa Business
            </h1>

            <h2 class="text-xl font-semibold text-gray-800 mt-5">
                Reset Your Password
            </h2>

            <p class="text-sm text-gray-500 mt-2">
                Create a new secure password for your account.
            </p>
        </div>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div
                class="mb-5 rounded-lg bg-red-50 border border-red-200
                        px-4 py-3 text-sm text-red-700">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Reset Password Form --}}
        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            {{-- Reset Token --}}
            <input type="hidden" name="token" value="{{ $token }}">

            {{-- Email --}}
            <div class="mb-5">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                    Email Address
                </label>

                <input type="email" name="email" id="email" value="{{ old('email', $email) }}" required
                    autocomplete="email"
                    class="w-full rounded-lg border border-gray-300
                           px-4 py-3 text-sm text-gray-700
                           focus:border-indigo-500 focus:ring-2
                           focus:ring-indigo-200 focus:outline-none">

                @error('email')
                    <p class="text-sm text-red-600 mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- New Password --}}
            <div class="mb-5">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                    New Password
                </label>

                <input type="password" name="password" id="password" placeholder="Enter new password" required
                    autocomplete="new-password"
                    class="w-full rounded-lg border border-gray-300
                           px-4 py-3 text-sm text-gray-700
                           focus:border-indigo-500 focus:ring-2
                           focus:ring-indigo-200 focus:outline-none">

                @error('password')
                    <p class="text-sm text-red-600 mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Confirm Password --}}
            <div class="mb-6">
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                    Confirm New Password
                </label>

                <input type="password" name="password_confirmation" id="password_confirmation"
                    placeholder="Confirm new password" required autocomplete="new-password"
                    class="w-full rounded-lg border border-gray-300
                           px-4 py-3 text-sm text-gray-700
                           focus:border-indigo-500 focus:ring-2
                           focus:ring-indigo-200 focus:outline-none">
            </div>

            {{-- Submit --}}
            <button type="submit"
                class="w-full bg-indigo-600 hover:bg-indigo-700
                       text-white font-semibold py-3 rounded-lg
                       transition duration-200 focus:outline-none
                       focus:ring-2 focus:ring-indigo-500
                       focus:ring-offset-2">
                Reset Password
            </button>
        </form>

        {{-- Back to Login --}}
        <div class="text-center mt-6">
            <a href="{{ route('login') }}"
                class="text-sm font-medium text-indigo-600
                      hover:text-indigo-800 transition">
                ← Back to Login
            </a>
        </div>

    </div>

</body>

</html>
