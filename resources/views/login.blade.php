<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Instant Check</title>
    @vite('resources/css/app.css')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-[#f0f7ff] to-[#e0e7ff] min-h-screen flex items-center justify-center p-4 relative overflow-hidden">
    
    <div class="bg-white rounded-[2rem] shadow-2xl w-full max-w-md p-10 border border-gray-100 z-10">
        <div class="text-center mb-8">
            <div class="flex justify-center items-center gap-2 mb-2">
                <div class="w-8 h-8 rounded-full border-4 border-blue-600 flex items-center justify-center">
                    <div class="w-2 h-4 border-r-4 border-b-4 border-blue-600 rotate-45 mb-1"></div>
                </div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-800 uppercase">
                    INSTANT <span class="text-blue-500 font-semibold">CHECK</span>
                </h1>
            </div>
            <p class="text-gray-600 text-lg">Login ke Instant Check</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-400 text-red-700 p-4 rounded mb-6 text-sm">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login.action') }}" class="space-y-6">
            @csrf
            
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-blue-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                    </svg>
                </div>
                <input type="email" name="email" value="{{ old('email') }}" required 
                    class="w-full pl-12 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all text-sm"
                    placeholder="Username">
                <p class="mt-1 text-[10px] text-gray-400 ml-1 italic">Masukkan email/username anda</p>
            </div>

            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-blue-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                    </svg>
                </div>
                <input type="password" name="password" required 
                    class="w-full pl-12 pr-12 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all text-sm"
                    placeholder="Password">
                <div class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 cursor-pointer hover:text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </div>
                <p class="mt-1 text-[10px] text-gray-400 ml-1 italic">Masukkan password anda</p>
            </div>

            <button type="submit" 
                class="w-full bg-blue-600 text-white py-3.5 rounded-xl font-bold shadow-lg hover:bg-blue-700 transition transform active:scale-[0.98]">
                Login
            </button>
        </form>

        <div class="mt-6 flex justify-between items-center text-xs">
            <a href="/" class="text-gray-500 hover:text-blue-600 transition">← Kembali</a>
            <a href="#" class="text-blue-600 hover:underline">Lupa password?</a>
        </div>
    </div>
</body>
</html>