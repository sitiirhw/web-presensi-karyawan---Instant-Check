<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil & Register Wajah</title>

    <script src="{{ asset('face_api/face-api.min.js') }}"></script>
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/sweetalert2@11.js') }}"></script>

    @vite('resources/css/app.css')

    <style>
        body {
            background: #0f172a;
            color: white;
            font-family: sans-serif;
            padding: 30px;
        }

        .wrapper {
            max-width: 1100px;
            margin: auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            align-items: start;
        }

        .card {
            background: rgba(30, 41, 59, 0.8);
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 0 20px rgba(59,130,246,0.2);
        }

        label {
            display: block;
            margin-top: 12px;
            margin-bottom: 6px;
            font-weight: bold;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 10px;
            border-radius: 10px;
            border: none;
            outline: none;
            font-size: 14px;

            background: white;     /* warna background input */
            color: #111827;   
        }
        input::placeholder {
            color: #6b7280;        /* warna placeholder abu */
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 18px;
            border-radius: 10px;
            border: none;
            background: #3b82f6;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #2563eb;
        }

        button:disabled {
            background: #64748b;
            cursor: not-allowed;
        }

        video {
            width: 100%;
            max-width: 400px;
            border-radius: 16px;
            border: 3px solid #3b82f6;
        }

        .debug-info {
            margin-top: 15px;
            background: #1e293b;
            padding: 15px;
            border-radius: 12px;
            font-size: 12px;
            font-family: monospace;
        }

        .title {
            text-align: center;
            margin-bottom: 25px;
        }

        .title h2 {
            font-size: 24px;
            font-weight: bold;
        }

        .profile-data {
            background: #111827;
            padding: 14px;
            border-radius: 12px;
            margin-top: 15px;
            font-size: 14px;
        }

        .profile-data p {
            margin: 6px 0;
        }
    </style>
</head>

<body>

    <div class="title">
        <h2>📌 PROFIL & REGISTER WAJAH</h2>
        <p>Isi data diri dulu → lalu register wajah</p>
    </div>

    <div class="wrapper">

        <!-- ✅ PANEL DATA DIRI -->
        <div class="card">

            <h3 style="text-align:center;color:#60a5fa;">🧾 Input Data Diri</h3>

            {{-- ✅ Kalau employee belum ada → tampil form --}}
            @if(!auth()->user()->employee_id || !auth()->user()->employee)

                <form action="{{ route('profil.save') }}" method="POST">
                    @csrf

                    <label>Nama</label>
                    <input type="text" name="name" required>

                    <label>NIK / ID</label>
                    <input type="text" name="employee_code" required>

                    <label>Department</label>
                    <input type="text" name="department" required>

                    <label>Position</label>
                    <input type="text" name="position">

                    <button type="submit">✅ Simpan Data Diri</button>
                </form>

                <script>
                    Swal.fire("⚠️ Isi Data Diri dulu", "Setelah disimpan baru bisa presensi", "warning");
                </script>

            {{-- ✅ Kalau employee sudah ada → tampil data diri --}}
            @else

                <div class="profile-data">
                    <p><b>Nama:</b> {{ auth()->user()->employee->name }}</p>
                    <p><b>NIK:</b> {{ auth()->user()->employee->employee_code }}</p>
                    <p><b>Department:</b> {{ auth()->user()->employee->department }}</p>
                    <p><b>Position:</b> {{ auth()->user()->employee->position ?? '-' }}</p>
                </div>

                <p style="margin-top:10px;text-align:center;color:#22c55e;font-weight:bold;">
                    ✅ Data diri sudah tersimpan.
                </p>

            @endif

        </div>


        <!-- ✅ PANEL REGISTER WAJAH -->
        <div class="card">

            <h3 style="text-align:center;color:#60a5fa;">📸 Register Wajah</h3>

            @if(auth()->user()->employee_id)

                <video id="video" autoplay muted></video>
                <button id="btnSave" disabled>⏳ Loading Models...</button>

                <div class="debug-info" id="debugInfo">
                    <p>⏳ Initializing...</p>
                </div>

            @else
                <p style="color:#f87171;text-align:center;font-weight:bold;">
                    ⚠️ Isi data diri dulu agar bisa register wajah.
                </p>
            @endif

        </div>

    </div>


{{-- ✅ SCRIPT FACE REGISTER --}}
@if(auth()->user()->employee_id)
<script>
    const video = document.getElementById("video");
    const debugInfo = document.getElementById("debugInfo");

    function log(msg) {
        console.log(msg);
        debugInfo.innerHTML += `<p>${msg}</p>`;
    }

    async function startCamera() {
        const stream = await navigator.mediaDevices.getUserMedia({ video: {} });
        video.srcObject = stream;
        log("✅ Camera started");
    }

    async function loadModels() {
        log("📦 Loading models...");
        await faceapi.nets.tinyFaceDetector.loadFromUri('/face_api/models');
        await faceapi.nets.faceRecognitionNet.loadFromUri('/face_api/models');
        await faceapi.nets.faceLandmark68Net.loadFromUri('/face_api/models');
        log("✅ All models loaded");
    }

    async function getDescriptor() {
        log("🔍 Detecting face...");
        const detection = await faceapi
            .detectSingleFace(video, new faceapi.TinyFaceDetectorOptions())
            .withFaceLandmarks()
            .withFaceDescriptor();

        if (!detection) {
            Swal.fire("❌ Wajah tidak terdeteksi", "Pastikan wajah terlihat jelas", "error");
            return null;
        }

        return Array.from(detection.descriptor);
    }

    $("#btnSave").click(async function () {
        const btn = $(this);
        btn.prop("disabled", true).text("⏳ Processing...");

        const descriptor = await getDescriptor();
        if (!descriptor) {
            btn.prop("disabled", false).text("✅ Simpan Wajah");
            return;
        }

        const employeeId = "{{ auth()->user()->employee_id }}";

        const res = await fetch("/face/save-scan", {
            method: "POST",
        headers: {
            "Content-Type": "application/json",
            "Accept": "application/json",
            "X-CSRF-TOKEN": document.querySelector("meta[name='csrf-token']").content
        },

            body: JSON.stringify({
                employee_id: employeeId,
                face_descriptor: descriptor
            })
        });

        const result = await res.json();

        if (!res.ok) {
            Swal.fire("❌ Gagal", result.message, "error");
            btn.prop("disabled", false).text("✅ Simpan Wajah");
            return;
        }

        Swal.fire("✅ Berhasil", result.message, "success")
            .then(() => window.location.href = "/face/recognition");
    });

    (async () => {
        await startCamera();
        await loadModels();
        $("#btnSave").prop("disabled", false).text("✅ Simpan Wajah");
        log("✅ System ready!");
    })();
</script>
@endif

</body>
</html>
