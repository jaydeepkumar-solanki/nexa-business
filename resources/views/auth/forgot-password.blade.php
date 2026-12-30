<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | Nexa Business</title>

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
                Forgot Password?
            </h2>

            <p class="text-sm text-gray-500 mt-2">
                No worries! Enter your registered email address
                and we'll send you a password reset link.
            </p>
        </div>

        {{-- Success Message --}}
        @if (session('status'))
            <div
                class="mb-5 rounded-lg bg-green-50 border border-green-200
                        px-4 py-3 text-sm text-green-700">
                {{ session('status') }}
            </div>
        @endif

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

        {{-- Forgot Password Form --}}
        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="mb-6">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                    Email Address
                </label>

                <input type="email" name="email" id="email" value="{{ old('email') }}"
                    placeholder="Enter your registered email" required autofocus autocomplete="email"
                    class="w-full rounded-lg border border-gray-300
                           px-4 py-3 text-sm text-gray-700
                           focus:border-indigo-500 focus:ring-2
                           focus:ring-indigo-200 focus:outline-none
                           @error('email') border-red-500 @enderror">

                @error('email')
                    <p class="text-sm text-red-600 mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <button type="submit"
                class="w-full bg-indigo-600 hover:bg-indigo-700
                       text-white font-semibold py-3 rounded-lg
                       transition duration-200 focus:outline-none
                       focus:ring-2 focus:ring-indigo-500
                       focus:ring-offset-2">
                Email Password Reset Link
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
