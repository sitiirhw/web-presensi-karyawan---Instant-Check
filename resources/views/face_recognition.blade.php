<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AI Face Verification | Factory Security</title>

    <!-- REQUIRED -->
    <script src="{{ asset('face_api/face-api.min.js') }}"></script>
    <script src="{{ asset('js/jquery.min.js') }}" onerror="console.warn('jQuery failed to load')"></script>
    <script src="{{ asset('js/sweetalert2@11.js') }}" onerror="console.warn('SweetAlert failed to load')"></script>

    @vite('resources/css/app.css')

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Rajdhani:wght@500;700&display=swap');
        body { background: #0f172a; font-family: 'Rajdhani', sans-serif; color: #f8fafc; }
        .loading-overlay { background: rgba(15, 23, 42, 0.9); backdrop-filter: blur(10px); }
        .camera-box { position: relative; border: 2px solid #3b82f6; box-shadow: 0 0 20px rgba(59, 130, 246, 0.5); border-radius: 20px; overflow: hidden; background: #000; }
        .scan-anim { position: absolute; width: 100%; height: 4px; background: linear-gradient(to bottom, transparent, #3b82f6); box-shadow: 0 0 15px #3b82f6; z-index: 10; animation: scanning 3s infinite ease-in-out; }
        @keyframes scanning { 0% { top: 0%; } 50% { top: 100%; } 100% { top: 0%; } }
        .info-panel { background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(5px); border: 1px solid rgba(255, 255, 255, 0.1); }
        .label-bold { font-family: 'Orbitron', sans-serif; color: #60a5fa; font-size: 0.75rem; letter-spacing: 1px; }
    </style>
</head>

<body class="flex items-center justify-center min-h-screen p-4">
<div style="position:absolute; top:20px; right:20px; display:flex; gap:10px;">
    <a href="{{ route('welcome') }}" style="
        background:#3b82f6;
        padding:10px 18px;
        border-radius:10px;
        font-weight:bold;
        color:white;
        text-decoration:none;
    ">⬅ Home</a>

    <a href="{{ route('attendance.history') }}" style="
        background:#22c55e;
        padding:10px 18px;
        border-radius:10px;
        font-weight:bold;
        color:white;
        text-decoration:none;
    ">📜 Riwayat</a>
</div>



<!-- Loading Overlay -->
<div class="loading-overlay fixed inset-0 z-[100] flex items-center justify-center" id="loading-overlay">
    <div class="text-center">
        <div class="inline-block w-12 h-12 border-4 border-blue-500 border-t-transparent rounded-full animate-spin"></div>
        <p class="mt-4 font-bold tracking-widest text-blue-400">LOADING AI MODELS...</p>
    </div>
</div>

<div class="w-full max-w-5xl flex flex-col lg:flex-row items-stretch gap-8">

    <!-- CAMERA -->
    <div class="flex-1 flex flex-col items-center">
        <div class="w-full max-w-md">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-black italic tracking-tighter">FACE SCANNER v2.0</h2>
                <span class="text-xs bg-red-500 text-white px-2 py-1 rounded animate-pulse">REC ● LIVE</span>
            </div>

            <div class="camera-box">
                <div class="scan-anim"></div>

                <div id="instruction" class="absolute top-4 left-0 w-full text-center z-20 font-bold text-blue-400 drop-shadow-md">
                    INITIALIZING SYSTEM...
                </div>

                <video id="video" class="w-full aspect-square object-cover" autoplay muted playsinline></video>
                <canvas id="overlay" class="absolute top-0 left-0 w-full h-full z-10"></canvas>
            </div>

            <div class="mt-6 flex items-center justify-between">
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" id="timeToggle" class="sr-only peer" checked>
                    <div class="w-11 h-6 bg-slate-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                    <span class="ml-3 text-sm font-bold text-slate-300 uppercase">
                        Mode: <span id="time-type">IN</span>
                    </span>
                </label>

                <button id="resetButton"
                        class="bg-slate-700 hover:bg-slate-600 text-white px-6 py-2 rounded-lg font-bold text-xs transition-all uppercase tracking-widest">
                    Reset Scan
                </button>
            </div>
        </div>
    </div>

    <!-- INFO PANEL -->
    <div class="w-full lg:w-80 info-panel p-6 rounded-3xl flex flex-col gap-6">
        <h3 class="text-center font-black text-slate-400 border-b border-slate-700 pb-2">DATA IDENTIFIKASI</h3>

        <div class="space-y-4">
            <div>
                <p class="label-bold">NAMA KARYAWAN</p>
                <p id="student-name" class="text-xl font-bold text-white truncate">SCAN WAJAH...</p>
            </div>
            <div>
                <p class="label-bold">UNIT / AREA</p>
                <p id="student-strand" class="text-lg font-bold text-slate-300">N/A</p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="label-bold">POSITION</p>
                    <p id="student-position" class="font-bold text-slate-300">N/A</p>
                </div>
                <div>
                    <p class="label-bold">NIK / ID</p>
                    <p id="student-id" class="font-bold text-slate-300">N/A</p>
                </div>
            </div>

            <div class="bg-blue-600/20 p-4 rounded-xl border border-blue-500/30">
                <p class="label-bold text-blue-400">TIMESTAMP</p>
                <p id="time-in" class="text-lg font-black text-blue-300">--:--</p>
            </div>
        </div>

        <div class="mt-auto text-center">
            <p class="text-[10px] text-slate-500 leading-tight">
                PASTIKAN PENCAHAYAAN CUKUP<br>SISTEM AI AKAN MENCATAT LOG OTOMATIS
            </p>
        </div>
    </div>
</div>

<!-- ✅ SCRIPT -->
<script>
// ===== SECURITY CONFIGURATION =====
const FACE_MATCHER_THRESHOLD = 0.30;
const MAX_ALLOWED_DISTANCE = 0.25;
const DETECTION_INTERVAL = 300;

let faceMatcher = null;
let scanning = true;
let lastScanTime = 0;

const video = document.getElementById("video");
const canvas = document.getElementById("overlay");
const ctx = canvas.getContext("2d");

async function init() {
    try {
        const stream = await navigator.mediaDevices.getUserMedia({
            video: { width: { ideal: 640 }, height: { ideal: 480 } }
        });
        video.srcObject = stream;

        await faceapi.nets.tinyFaceDetector.loadFromUri('/face_api/models');
        await faceapi.nets.ssdMobilenetv1.loadFromUri('/face_api/models');
        await faceapi.nets.faceRecognitionNet.loadFromUri('/face_api/models');
        await faceapi.nets.faceLandmark68Net.loadFromUri('/face_api/models');

        document.getElementById('loading-overlay').style.display = 'none';
        document.getElementById('instruction').textContent = "SISTEM SIAP - SILAKAN SCAN WAJAH";

        const descriptors = await loadFaceDescriptors();

        if (!descriptors || descriptors.length === 0) {
            document.getElementById('instruction').textContent = "BELUM ADA DATA WAJAH. REGISTER DI PROFIL!";
            return;
        }

        faceMatcher = new faceapi.FaceMatcher(descriptors, FACE_MATCHER_THRESHOLD);

        startDetection();

    } catch (err) {
        console.error(err);
        document.getElementById('instruction').textContent = "ERROR: KAMERA/MODEL TIDAK DITEMUKAN";
    }
}

async function loadFaceDescriptors() {
    try {
        const response = await fetch('/face/fetch-descriptors');
        const data = await response.json();

        if (!data || data.length === 0) return [];

        return data.map(item => {
            return new faceapi.LabeledFaceDescriptors(
                item.employee_id.toString(),
                [new Float32Array(item.descriptor)]
            );
        });
    } catch (err) {
        console.error(err);
        return [];
    }
}

function startDetection() {
    const startLoop = () => {
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;

        setInterval(async () => {
            if (!scanning || !faceMatcher) return;

            const now = Date.now();
            if (now - lastScanTime < 500) return;

            const detection = await faceapi
                .detectSingleFace(video, new faceapi.TinyFaceDetectorOptions({
                    inputSize: 224,
                    scoreThreshold: 0.3
                }))
                .withFaceLandmarks()
                .withFaceDescriptor();

            ctx.clearRect(0, 0, canvas.width, canvas.height);

            if (!detection) {
                document.getElementById('instruction').textContent = "SCAN WAJAH...";
                return;
            }

            const match = faceMatcher.findBestMatch(detection.descriptor);

            if (match.label === "unknown" || match.distance > MAX_ALLOWED_DISTANCE) {
                document.getElementById('instruction').textContent = "WAJAH TIDAK TERDAFTAR ❌";
                return;
            }

            scanning = false;
            lastScanTime = now;

            document.getElementById('instruction').textContent = "WAJAH DIKENALI ✅";

            await fetchEmployeeInfo(match.label);
            await storeAttendance(match.label);

            setTimeout(() => {
                scanning = true;
                document.getElementById('instruction').textContent = "SISTEM SIAP - SILAKAN SCAN WAJAH";
            }, 5000);

        }, DETECTION_INTERVAL);
    };

    if (video.readyState >= 2) {
        startLoop();
    } else {
        video.addEventListener('loadeddata', startLoop, { once: true });
    }
}

async function fetchEmployeeInfo(employeeId) {
    const res = await fetch(`/face/employee-info/${employeeId}`);
    const data = await res.json();

    document.getElementById('student-name').textContent = data.name;
    document.getElementById('student-id').textContent = data.id_number;
    document.getElementById('student-strand').textContent = data.department;
    document.getElementById('student-position').textContent = data.position ?? "N/A";
    document.getElementById('time-in').textContent = new Date().toLocaleTimeString();
}

/**
 * ✅ FIX UTAMA: employee_id + type harus IN/OUT
 */
async function storeAttendance(employeeId) {
    try {
        const mode = document.getElementById('timeToggle').checked ? 'IN' : 'OUT';

        const res = await fetch("/attendance/store", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                employee_id: employeeId,
                type: mode
            })
        });

        const result = await res.json();

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: res.ok ? "success" : "error",
                title: res.ok ? "✅ Presensi Berhasil" : "❌ Presensi Gagal",
                text: result.message ?? "Terjadi error",
                timer: 2500,
                showConfirmButton: false
            });
        } else {
            alert(result.message ?? "Terjadi error");
        }
    } catch (err) {
        console.error('❌ Error storing attendance:', err);
    }
}

document.getElementById("resetButton").addEventListener('click', function () {
    scanning = true;
    document.getElementById('student-name').textContent = "SCAN WAJAH...";
    document.getElementById('student-strand').textContent = "N/A";
    document.getElementById('student-position').textContent = "N/A";
    document.getElementById('student-id').textContent = "N/A";
    document.getElementById('time-in').textContent = "--:--";
    document.getElementById('instruction').textContent = "SISTEM SIAP - SILAKAN SCAN WAJAH";
});

document.getElementById('timeToggle').addEventListener('change', function () {
    document.getElementById('time-type').textContent = this.checked ? 'IN' : 'OUT';
});

// Start system
init();
</script>

</body>
</html>
