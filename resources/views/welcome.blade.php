<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Factory Attendance | Sistem Presensi Karyawan Digital</title>

    <link rel="stylesheet" href="{{ asset('build/assets/app.css') }}">
    <script src="{{ asset('js/scrollreveal.min.js') }}"></script>
    <script>
        ScrollReveal({ reset: true });
    </script>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

    @vite('resources/css/app.css')

    <style>
        /* Mengubah tema warna dari merah ke Biru Industri agar terlihat lebih profesional untuk pabrik */
        .custom-bg {
            background: linear-gradient(27deg, #001f3f 1%, #003366 31%, #00509d 100%);
        }

        .bg-active-nav {
            background: #001f3f;
            color: white;
            transition: all .8s;
        }

        .section-title {
            color: #001f3f;
            font-weight: bold;
        }
    </style>
</head>

<body class="antialiased text-gray-900 transition-all">

    <!-- NAVBAR -->
    <nav class="fixed top-0 left-0 w-full bg-slate-50 transition-all text-black py-2 shadow-md z-50">
        <section class="flex items-center justify-between px-5">
            <div class="font-bold text-xl text-blue-900">
                INSTANT <span class="text-blue-500">CHECK</span>
            </div>

            <ul class="hidden md:flex justify-center items-center space-x-6">
                <li><a href="#home" class="hover:text-blue-700 px-4 py-2">Home</a></li>
                <li><a href="#history" class="hover:text-blue-700 px-4 py-2">Riwayat & Izin</a></li>

                @auth
                    <li><a href="{{ route('profil') }}" class="hover:text-blue-700 px-4 py-2">Profil</a></li>

                    <li>
                        <a target="_blank" href="{{ route('face.recognition') }}"
                            class="bg-blue-900 text-white px-4 py-2 rounded-lg shadow">
                            Scan Wajah
                        </a>
                    </li>

                    <li>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit"
                                class="bg-red-600 text-white px-4 py-2 rounded-lg shadow hover:bg-red-700">
                                Logout
                            </button>
                        </form>
                    </li>
                @else
                    <li>
                        <a href="{{ route('login') }}"
                            class="bg-blue-700 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-800">
                            Login Karyawan
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('login.supervisor') }}"
                            class="bg-green-600 text-white px-4 py-2 rounded-lg shadow hover:bg-green-700">
                            Login Supervisor
                        </a>
                    </li>
                @endauth
            </ul>
        </section>
    </nav>

    <!-- HEADER -->
    <header id="home" class="relative text-white bg-cover bg-center"
        style="background-image: url('{{ asset('images/homepage.jpeg') }}');">

        <section class="absolute inset-0"
            style="background: linear-gradient(90deg, rgba(10,60,150,0.85), rgba(10,60,150,0.35));">
        </section>

        <div class="relative z-10 flex flex-col justify-center min-h-screen px-10 md:px-24 max-w-3xl space-y-6 text-left">
            <h1 class="text-4xl md:text-5xl font-extrabold leading-tight">
                Sistem Presensi<br>Karyawan
            </h1>

            <p class="text-base md:text-lg text-blue-100 max-w-xl">
                Solusi cerdas manajemen kehadiran lantai produksi. <br>
                Pantau kehadiran, izin, dan lembur secara real-time.
            </p>

            <div class="flex items-center space-x-4 mt-6">
                @auth
                    <a href="{{ route('face.recognition') }}"
                        class="bg-white text-blue-900 px-10 py-4 rounded-full font-bold hover:bg-gray-200 transition">
                        SCAN WAJAH SEKARANG
                    </a>
                @else
                    <a href="{{ route('login.employee') }}"
                        class="bg-white text-blue-900 px-10 py-4 rounded-full font-bold hover:bg-gray-200 transition">
                        LOGIN KARYAWAN
                    </a>
                @endauth

                <a href="#history"
                    class="bg-transparent border border-white text-white px-8 py-3 rounded-full font-semibold hover:bg-white hover:text-blue-900 transition">
                    Lihat Riwayat
                </a>
            </div>
        </div>
    </header>

    <!-- SECTION HISTORY -->
    <section id="history" class="py-20 bg-white">
        <div class="container mx-auto px-4 max-w-6xl">

            <!-- TITLE -->
            <h2 class="text-3xl font-bold text-center mb-2">
                Riwayat Kehadiran & Izin
            </h2>

            <p class="text-center text-gray-600 mb-10">
                Berikut adalah data absensi terakhir di sistem
            </p>

            <!-- CARD TABLE -->
            <div class="bg-white rounded-xl shadow-md border overflow-hidden">

                <!-- FILTER BAR -->
                <div class="flex flex-wrap items-center gap-4 p-4 bg-gray-50 border-b">
                    <div>
                        <label class="text-xs text-gray-500 font-semibold">Begin Date</label>
                        <input type="date" value="2025-12-17"
                            class="block mt-1 px-3 py-2 border rounded-md text-sm focus:ring focus:ring-blue-200">
                    </div>

                    <div class="flex-1 min-w-[180px]">
                        <label class="text-xs text-gray-500 font-semibold">Nama</label>
                        <input type="text" placeholder="Nama..."
                            class="block w-full mt-1 px-3 py-2 border rounded-md text-sm focus:ring focus:ring-blue-200">
                    </div>

                    <div>
                        <label class="text-xs text-gray-500 font-semibold">Status</label>
                        <select class="block mt-1 px-3 py-2 border rounded-md text-sm">
                            <option>Any</option>
                            <option>Hadir</option>
                            <option>Izin</option>
                            <option>Alpha</option>
                        </select>
                    </div>

                    <div class="mt-5">
                        <button
                            class="flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-semibold hover:bg-blue-700">
                            🔍 Filter
                        </button>
                    </div>
                </div>

                <!-- TABLE -->
                <div class="overflow-x-auto">
                    <table class="min-w-full table-auto text-sm">
                        <thead>
                            <tr class="bg-white text-gray-600 border-b">
                                <th class="px-6 py-4 font-semibold text-left">Tanggal</th>
                                <th class="px-6 py-4 font-semibold text-left">Nama Karyawan</th>
                                <th class="px-6 py-4 font-semibold text-left">Jam Masuk</th>
                                <th class="px-6 py-4 font-semibold text-left">Jam Keluar</th>
                                <th class="px-6 py-4 font-semibold text-left">Status</th>

                                @auth
                                    @if(Auth::user()->role === 'supervisor')
                                        <th class="px-6 py-4 font-semibold text-left">Aksi</th>
                                    @endif
                                @endauth
                            </tr>
                        </thead>

                        <tbody class="text-gray-700">
                        @forelse($riwayatLatest as $row)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    {{ \Carbon\Carbon::parse($row->date)->format('d/m/Y') }}
                                </td>

                                <td class="px-6 py-4 font-semibold">
                                    {{ $row->employee->name ?? '-' }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $row->time_in ?? '-' }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $row->time_out ?? '-' }}
                                </td>

                                <td class="px-6 py-4">
                                    @if(strtoupper($row->status) == 'HADIR')
                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold uppercase">
                                            HADIR
                                        </span>
                                    @else
                                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold uppercase">
                                            {{ strtoupper($row->status) }}
                                        </span>
                                    @endif
                                </td>

                                @auth
                                    @if(Auth::user()->role === 'supervisor')
                                        <td class="px-6 py-4">
                                            <span class="text-xs text-gray-500 italic">-</span>
                                        </td>
                                    @endif
                                @endauth
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-gray-500 italic">
                                    Belum ada riwayat absensi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    </table>
                </div>
            </div>

            <!-- BUTTON -->
            <div class="mt-8 text-center">
                <a href="{{ route('attendance.history') }}"
                    class="inline-block bg-blue-600 text-white px-6 py-2 rounded-md shadow hover:bg-blue-700">
                    Lihat Semua Riwayat
                </a>
            </div>

            <!-- ABOUT CARD -->
            <div class="mt-20 bg-white rounded-xl shadow-md p-8 flex items-center gap-6">
                <img src="{{ asset('images/homebawah.png') }}" class="w-28 hidden md:block">

                <div>
                    <h3 class="font-bold text-lg mb-2">Tentang Instant Check</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Instant Check adalah aplikasi otomatis sistem digital
                        yang memudahkan pencatatan kehadiran karyawan secara real-time
                        tanpa proses manual. Dengan memanfaatkan teknologi face recognition,
                        aplikasi ini mampu mencatat waktu masuk dan pulang secara akurat, aman,
                        dan transparan.
                    </p>
                </div>
            </div>

            <!-- FOOTER -->
            <div class="mt-12 text-center text-sm text-gray-400">
                <p>&copy; {{ date('Y') }} Factory Attendance System. All rights reserved.</p>
            </div>

        </div>
    </section>

    <!-- FOOTER SECTION -->
    <footer class="custom-bg text-white text-center py-10" id="about">
        <div class="max-w-4xl mx-auto px-4">
            <h2 class="text-lg font-bold">Tentang Instant Check</h2>
            <p class="text-sm mt-2 opacity-80">
                Aplikasi ini dirancang untuk mempermudah manajemen SDM di lingkungan pabrik, memastikan data kehadiran
                terekam secara transparan menggunakan teknologi Face Recognition.
            </p>
        </div>

        <div class="mt-6 text-sm text-gray-400">
            <p>&copy; {{ date('Y') }} Instant Check System. All rights reserved.</p>
        </div>
    </footer>

    <!-- SCRIPT -->
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script>
        $(document).ready(function () {
            $(window).scroll(function () {
                if ($(this).scrollTop() > 30) {
                    $('nav').addClass('bg-active-nav');
                } else {
                    $('nav').removeClass('bg-active-nav');
                }
            });
        });

        ScrollReveal().reveal('.container', { delay: 300 });
    </script>

</body>
</html>
