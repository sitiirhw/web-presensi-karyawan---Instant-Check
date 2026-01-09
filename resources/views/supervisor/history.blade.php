<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Presensi</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 min-h-screen">

    <!-- NAVBAR -->
    <nav class="bg-blue-800 p-4 text-white shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">RIWAYAT PRESENSI</h1>

            <!-- ✅ EMPLOYEE balik ke welcome / home -->
            <a href="{{ route('welcome') }}"
               class="bg-gray-500 px-4 py-2 rounded hover:bg-gray-600 transition font-semibold">
                Kembali
            </a>
        </div>
    </nav>

    <!-- CONTENT -->
    <div class="container mx-auto mt-10 p-4">
        <h2 class="text-2xl font-bold text-gray-800 mb-2">Riwayat Presensi</h2>
        <p class="text-gray-600 mb-6">Data presensi yang sudah divalidasi</p>
        <hr class="mb-6">

        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b font-semibold text-gray-700">
                Data Presensi
            </div>

            <div class="p-6 overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-gray-600 uppercase text-sm leading-normal">
                            <th class="py-3 px-6 border">Nama</th>
                            <th class="py-3 px-6 border">Tanggal</th>
                            <th class="py-3 px-6 border">Jam Masuk</th>
                            <th class="py-3 px-6 border">Jam Pulang</th>
                            <th class="py-3 px-6 border text-center">Status</th>
                        </tr>
                    </thead>

                    <tbody class="text-gray-600 text-sm">
                        @forelse($attendances as $attendance)
                            <tr class="border-b border-gray-200 hover:bg-gray-50">
                                <td class="py-3 px-6 border">{{ $attendance->employee->name }}</td>
                                <td class="py-3 px-6 border">{{ $attendance->date }}</td>
                                <td class="py-3 px-6 border">{{ $attendance->time_in ?? '-' }}</td>
                                <td class="py-3 px-6 border">{{ $attendance->time_out ?? '-' }}</td>
                                <td class="py-3 px-6 border text-center">

                                    @if($attendance->status === 'Hadir')
                                        <span class="bg-green-200 text-green-800 py-1 px-3 rounded-full text-xs font-bold uppercase">
                                            HADIR
                                        </span>

                                    @elseif($attendance->status === 'Ditolak')
                                        <span class="bg-red-200 text-red-800 py-1 px-3 rounded-full text-xs font-bold uppercase">
                                            DITOLAK
                                        </span>

                                    @else
                                        <span class="bg-gray-200 text-gray-800 py-1 px-3 rounded-full text-xs font-bold uppercase">
                                            {{ $attendance->status }}
                                        </span>
                                    @endif

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-gray-500 italic">
                                    Belum ada riwayat presensi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>
    </div>

</body>
</html>
