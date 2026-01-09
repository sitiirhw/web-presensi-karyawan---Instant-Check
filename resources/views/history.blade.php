<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Presensi</title>

    @vite('resources/css/app.css')

    <style>
        body { background:#0f172a; color:white; font-family:sans-serif; padding:30px; }
        .container { max-width:1000px; margin:auto; }
        .card { background:#1e293b; padding:20px; border-radius:14px; margin-bottom:25px; }
        table { width:100%; border-collapse:collapse; margin-top:15px; }
        th, td { padding:12px; border-bottom:1px solid rgba(255,255,255,0.1); text-align:left; }
        th { color:#60a5fa; font-size:14px; }
        .badge { padding:4px 10px; border-radius:10px; font-size:12px; font-weight:bold; }
        .pending { background:#facc15; color:#111827; }
        .hadir { background:#22c55e; }
        .ditolak { background:#ef4444; }
    </style>
</head>

<body>
<div class="container">

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <h2 style="font-size:24px;font-weight:bold;">📜 Riwayat Presensi</h2>
        <a href="{{ route('welcome') }}"
           style="background:#3b82f6;padding:10px 18px;border-radius:10px;font-weight:bold;text-decoration:none;color:white;">
            ⬅ Home
        </a>
    </div>

    {{-- ✅ PRESENSI PENDING --}}
    <div class="card">
        <h3 style="font-size:18px;font-weight:bold;color:#facc15;">⏳ Pending (Belum divalidasi Supervisor)</h3>

        @if($pending->count() == 0)
            <p style="margin-top:10px;color:#94a3b8;">Tidak ada data pending.</p>
        @else
            <table>
                <tr>
                    <th>Tanggal</th>
                    <th>Check In</th>
                    <th>Check Out</th>
                    <th>Status</th>
                </tr>
                @foreach($pending as $p)
                <tr>
                    <td>{{ $p->date }}</td>
                    <td>{{ $p->check_in ?? '-' }}</td>
                    <td>{{ $p->check_out ?? '-' }}</td>
                    <td><span class="badge pending">{{ $p->status }}</span></td>
                </tr>
                @endforeach
            </table>
        @endif
    </div>

    {{-- ✅ RIWAYAT VALID --}}
    <div class="card">
        <h3 style="font-size:18px;font-weight:bold;color:#60a5fa;">✅ Riwayat (Sudah divalidasi)</h3>

        @if($histories->count() == 0)
            <p style="margin-top:10px;color:#94a3b8;">Belum ada riwayat presensi.</p>
        @else
            <table>
                <tr>
                    <th>Tanggal</th>
                    <th>Time In</th>
                    <th>Time Out</th>
                    <th>Status</th>
                    <th>Remarks</th>
                </tr>
                @foreach($histories as $h)
                <tr>
                    <td>{{ $h->date }}</td>
                    <td>{{ $h->time_in ?? '-' }}</td>
                    <td>{{ $h->time_out ?? '-' }}</td>

                    <td>
                        @if($h->status == 'Hadir')
                            <span class="badge hadir">{{ $h->status }}</span>
                        @else
                            <span class="badge ditolak">{{ $h->status }}</span>
                        @endif
                    </td>

                    <td style="color:#cbd5e1;">{{ $h->remarks ?? '-' }}</td>
                </tr>
                @endforeach
            </table>
        @endif
    </div>

</div>
</body>
</html>
