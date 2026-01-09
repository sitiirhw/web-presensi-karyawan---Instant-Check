<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Supervisor - Instant Check</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen">
    <nav class="bg-blue-800 p-4 text-white shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">INSTANT CHECK - SUPERVISOR</h1>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="bg-red-500 px-4 py-2 rounded hover:bg-red-600 transition font-semibold">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <div class="container mx-auto mt-10 p-4">
        <h2 class="text-2xl font-bold text-gray-800 mb-2">Dashboard Supervisor</h2>
        <p class="text-gray-600 mb-6">Validasi Kehadiran Karyawan</p>
        <hr class="mb-6">

        {{-- ✅ NOTIFIKASI TAMBAHAN --}}
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(session('info'))
            <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-6 shadow-sm">
                {{ session('info') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6 shadow-sm">
                {{ session('error') }}
            </div>
        @endif


        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b font-semibold text-gray-700">
                Daftar Tunggu Presensi Karyawan
            </div>
            <div class="p-6 overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-gray-600 uppercase text-sm leading-normal">
                            <th class="py-3 px-6 border">Nama Karyawan</th>
                            <th class="py-3 px-6 border">Tanggal</th>
                            <th class="py-3 px-6 border">Jam Scan</th>
                            <th class="py-3 px-6 border text-center">Status</th>
                            <th class="py-3 px-6 border text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 text-sm">
                        @forelse($pendingAttendances as $attendance)
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="py-3 px-6 border">{{ $attendance->employee->name }}</td>
                            <td class="py-3 px-6 border">{{ $attendance->date }}</td>
                            <td class="py-3 px-6 border">{{ $attendance->created_at->format('H:i') }}</td>
                            <td class="py-3 px-6 border text-center">
                                <span class="bg-yellow-200 text-yellow-800 py-1 px-3 rounded-full text-xs font-bold uppercase">
                                    {{ $attendance->status }}
                                </span>
                            </td>

                            {{-- ✅ AKSI (APPROVE / REJECT / DELETE) --}}
                            <td class="py-3 px-6 border text-center flex justify-center gap-2">

                                {{-- APPROVE --}}
                                <form action="{{ route('attendance.validate') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="attendance_id" value="{{ $attendance->id }}">
                                    <input type="hidden" name="action" value="approve">
                                    <button type="submit" class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600 transition text-xs font-bold">
                                        APPROVE
                                    </button>
                                </form>

                                {{-- REJECT --}}
                                <form action="{{ route('attendance.validate') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="attendance_id" value="{{ $attendance->id }}">
                                    <input type="hidden" name="action" value="reject">
                                    <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition text-xs font-bold">
                                        REJECT
                                    </button>
                                </form>

                                {{-- ✅ DELETE (BARU) --}}
                                <form action="{{ route('attendance.delete', $attendance->id) }}" method="POST"
                                      onsubmit="return confirm('Yakin mau hapus data presensi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-gray-700 text-white px-3 py-1 rounded hover:bg-gray-800 transition text-xs font-bold">
                                        DELETE
                                    </button>
                                </form>

                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-gray-500 italic">
                                Tidak ada data presensi yang perlu divalidasi.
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
