<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Instant Check</title>

    @vite('resources/css/app.css')

</head>

<body class="bg-gradient-to-br from-blue-900 to-blue-600 min-h-screen flex items-center justify-center">

    <div class="bg-white rounded-lg shadow-2xl w-full max-w-md p-8">

        <div class="text-center mb-6">

            <h1 class="text-3xl font-bold text-blue-900">INSTANT <span class="text-blue-500">CHECK</span></h1>

            <p class="text-gray-600 mt-2">Silakan login untuk melanjutkan</p>

        </div>



        @if ($errors->any())

            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">

                <ul class="list-disc list-inside">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif



        <form method="POST" action="{{ url('/login') }}">

            @csrf

           

            <div class="mb-4">

                <label class="block text-gray-700 font-semibold mb-2">Email</label>

                <input type="email" name="email" value="{{ old('email') }}" required

                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"

                    placeholder="Masukkan email Anda">

            </div>



            <div class="mb-6">

                <label class="block text-gray-700 font-semibold mb-2">Password</label>

                <input type="password" name="password" required

                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"

                    placeholder="Masukkan password">

            </div>



            <div class="mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="remember"
                        class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <span class="ml-2 text-gray-700">Remember me</span>
                </label>
            </div>

            
            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition duration-300">
                Login
            </button>
        </form>
