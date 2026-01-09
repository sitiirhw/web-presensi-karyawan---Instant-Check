<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Wajah</title>

    <script src="{{ asset('face_api/face-api.min.js') }}"></script>
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/sweetalert2@11.js') }}"></script>

    <style>
        body { background:#0f172a; color:white; font-family:sans-serif; text-align:center; padding:20px; }
        video { border:3px solid #3b82f6; border-radius:20px; }
        button { background:#3b82f6; border:none; padding:12px 20px; color:white; font-weight:bold; border-radius:10px; cursor:pointer; margin-top:15px; }
        button:hover { background:#2563eb; }
        button:disabled { background:#64748b; cursor:not-allowed; }
        .debug-info {
            background: #1e293b;
            padding: 15px;
            margin: 20px auto;
            max-width: 600px;
            border-radius: 10px;
            text-align: left;
            font-size: 12px;
            font-family: monospace;
        }
    </style>
</head>

<body>

    <h2>📸 REGISTER WAJAH</h2>
    <p>Pastikan wajah terlihat jelas pada kamera.</p>

    <video id="video" width="350" height="350" autoplay muted></video>

    <br>
    <button id="btnSave" disabled>⏳ Loading Models...</button>

    <div class="debug-info" id="debugInfo">
        <p>⏳ Initializing...</p>
    </div>

    <script>
        const video = document.getElementById("video");
        const debugInfo = document.getElementById("debugInfo");

        function log(msg) {
            console.log(msg);
            debugInfo.innerHTML += `<p>${msg}</p>`;
        }

        async function startCamera(){
            const stream = await navigator.mediaDevices.getUserMedia({ video: {} });
            video.srcObject = stream;
            log("✅ Camera started");
        }

        async function loadModels(){
            log("📦 Loading models...");
            await faceapi.nets.tinyFaceDetector.loadFromUri('/face_api/models');
            await faceapi.nets.faceRecognitionNet.loadFromUri('/face_api/models');
            await faceapi.nets.faceLandmark68Net.loadFromUri('/face_api/models');
            log("✅ All models loaded");
        }

        async function getDescriptor(){
            log("🔍 Detecting face...");

            const detection = await faceapi
                .detectSingleFace(video, new faceapi.TinyFaceDetectorOptions())
                .withFaceLandmarks()
                .withFaceDescriptor();

            if(!detection){
                Swal.fire("❌ Wajah tidak terdeteksi", "Pastikan wajah terlihat jelas", "error");
                log("❌ No face detected");
                return null;
            }

            const descriptorArray = Array.from(detection.descriptor);

            if (descriptorArray.length !== 128) {
                Swal.fire("❌ Error", "Descriptor tidak valid. Coba lagi.", "error");
                log("❌ Invalid descriptor length");
                return null;
            }

            return descriptorArray;
        }

        $("#btnSave").click(async function(){
            const btn = $(this);
            btn.prop('disabled', true).text("⏳ Processing...");

            const descriptor = await getDescriptor();
            if(!descriptor) {
                btn.prop('disabled', false).text("✅ Simpan Wajah");
                return;
            }

            const employeeId = "{{ auth()->user()->employee_id }}";
            log("👤 Employee ID: " + employeeId);

            const res = await fetch("{{ route('face.save') }}", {
                method: "POST",
                headers:{
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    employee_id: employeeId,
                    descriptor: descriptor
                })
            });

            const result = await res.json();

            if(!res.ok){
                Swal.fire("❌ Gagal", result.message, "error");
                btn.prop('disabled', false).text("✅ Simpan Wajah");
                return;
            }

            Swal.fire("✅ Berhasil", result.message, "success")
                .then(()=> window.location.href="{{ route('face.recognition') }}");
        });

        (async ()=>{
            await startCamera();
            await loadModels();
            $("#btnSave").prop('disabled', false).text("✅ Simpan Wajah");
            log("✅ System ready!");
        })();
    </script>
</body>
</html>
