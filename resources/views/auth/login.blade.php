
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login - eNotarius</title>

    @vite(['resources/css/app.css'])
</head>

<body class="min-h-screen bg-slate-100 flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">

        <div class="text-center mb-8">
            <div class="mx-auto mb-4 w-16 h-16 bg-blue-950 text-white rounded-xl flex items-center justify-center text-2xl font-bold">
                EN
            </div>

            <h1 class="text-2xl font-bold text-slate-900">
                eNotarius
            </h1>

            <p class="text-slate-500 mt-2">
                Sistem Manajemen Kantor Notaris & PPAT
            </p>
        </div>

        <form method="POST" action="{{ route('login.process') }}">
            @csrf

            <div class="mb-5">
                <label for="email" class="block mb-2 font-semibold">
                    Email
                </label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    class="w-full border rounded-lg px-4 py-3"
                >

                @error('email')
                    <p class="text-red-600 text-sm mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="password" class="block mb-2 font-semibold">
                    Password
                </label>

                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    class="w-full border rounded-lg px-4 py-3"
                >
            </div>

            <button
                type="submit"
                class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-3 rounded-lg"
            >
                Masuk ke eNotarius
            </button>
        </form>

        <p class="text-center text-sm text-slate-400 mt-8">
            eNotarius &copy; {{ date('Y') }}
        </p>
    </div>

</body>
</html>
