<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AI Face Verification - TEST VERSION</title>

    <script src="{{ asset('face_api/face-api.min.js') }}"></script>
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/sweetalert2@11.js') }}"></script>

    @vite('resources/css/app.css')

    <style>
        body { background: #0f172a; font-family: sans-serif; color: #f8fafc; padding: 20px; }
        .camera-box { border: 3px solid #3b82f6; border-radius: 20px; overflow: hidden; max-width: 640px; margin: 20px auto; position: relative; }
        video { width: 100%; display: block; }
        canvas { position: absolute; top: 0; left: 0; width: 100%; height: 100%; }
        .status { text-align: center; font-size: 24px; font-weight: bold; margin: 20px; padding: 20px; background: #1e293b; border-radius: 10px; }
        .log { background: #1e293b; padding: 15px; border-radius: 10px; margin: 20px auto; max-width: 800px; max-height: 400px; overflow-y: auto; font-family: monospace; font-size: 12px; }
        .log div { margin: 5px 0; }
        .success { color: #10b981; }
        .error { color: #ef4444; }
        .warning { color: #f59e0b; }
        .info { color: #60a5fa; }
        .employee-data { background: #1e293b; padding: 20px; border-radius: 10px; margin: 20px auto; max-width: 600px; }
        .employee-data h3 { color: #60a5fa; margin-bottom: 15px; }
        .data-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #334155; }
        .data-label { color: #94a3b8; }
        .data-value { color: #fff; font-weight: bold; }
    </style>
</head>

<body>

<h1 style="text-align: center; color: #60a5fa;">🔍 FACE DETECTION TEST MODE</h1>

<div class="status" id="status">INITIALIZING...</div>

<div class="camera-box">
    <video id="video" autoplay muted></video>
    <canvas id="overlay"></canvas>
</div>

<div class="employee-data" id="employeeData" style="display: none;">
    <h3>✅ EMPLOYEE DATA</h3>
    <div class="data-row">
        <span class="data-label">NAME:</span>
        <span class="data-value" id="empName">-</span>
    </div>
    <div class="data-row">
        <span class="data-label">DEPARTMENT:</span>
        <span class="data-value" id="empDept">-</span>
    </div>
    <div class="data-row">
        <span class="data-label">POSITION:</span>
        <span class="data-value" id="empPos">-</span>
    </div>
    <div class="data-row">
        <span class="data-label">ID NUMBER:</span>
        <span class="data-value" id="empId">-</span>
    </div>
    <div class="data-row">
        <span class="data-label">TIME:</span>
        <span class="data-value" id="empTime">-</span>
    </div>
</div>

<div class="log" id="log"></div>

<script>
let faceMatcher = null;
let isProcessing = false;

function log(msg, type = 'info') {
    const logDiv = document.getElementById('log');
    const time = new Date().toLocaleTimeString();
    const className = type;
    const entry = `<div class="${className}">[${time}] ${msg}</div>`;
    logDiv.innerHTML = entry + logDiv.innerHTML;
    console.log(`[${type.toUpperCase()}] ${msg}`);
}

function updateStatus(msg) {
    document.getElementById('status').textContent = msg;
}

async function init() {
    try {
        const video = document.getElementById('video');
        const canvas = document.getElementById('overlay');
        const ctx = canvas.getContext('2d');

        log('Starting camera...', 'info');
        updateStatus('🎥 Starting camera...');
        
        const stream = await navigator.mediaDevices.getUserMedia({ 
            video: {
                width: { ideal: 640 },
                height: { ideal: 480 }
            }
        });
        video.srcObject = stream;
        log('✅ Camera started', 'success');

        log('Loading face-api models...', 'info');
        updateStatus('📦 Loading models...');
        
        await faceapi.nets.tinyFaceDetector.loadFromUri('/face_api/models');
        log('✓ TinyFaceDetector loaded', 'success');
        
        await faceapi.nets.faceLandmark68Net.loadFromUri('/face_api/models');
        log('✓ FaceLandmark68Net loaded', 'success');
        
        await faceapi.nets.faceRecognitionNet.loadFromUri('/face_api/models');
        log('✓ FaceRecognitionNet loaded', 'success');

        log('Fetching face descriptors...', 'info');
        updateStatus('📡 Loading face database...');
        
        const response = await fetch('/face/fetch-descriptors');
        const data = await response.json();
        
        log(`Received ${data.length} descriptor(s)`, 'info');

        if (data.length === 0) {
            log('❌ No face descriptors found!', 'error');
            updateStatus('❌ NO FACE DATA - REGISTER FIRST!');
            return;
        }

        const labeledDescriptors = [];
        
        for (let item of data) {
            if (item.descriptor && Array.isArray(item.descriptor) && item.descriptor.length === 128) {
                const descriptor = new Float32Array(item.descriptor);
                labeledDescriptors.push(
                    new faceapi.LabeledFaceDescriptors(
                        item.employee_id.toString(),
                        [descriptor]
                    )
                );
                log(`✓ Loaded face for employee ${item.employee_id}`, 'success');
            }
        }

        if (labeledDescriptors.length === 0) {
            log('❌ No valid descriptors!', 'error');
            updateStatus('❌ INVALID FACE DATA!');
            return;
        }

        // ✅ THRESHOLD 0.65
        faceMatcher = new faceapi.FaceMatcher(labeledDescriptors, 0.65);
        log(`✅ FaceMatcher ready with ${labeledDescriptors.length} face(s), threshold: 0.65`, 'success');
        updateStatus('✅ READY - SHOW YOUR FACE');

        video.addEventListener('play', () => {
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            log(`Canvas size: ${canvas.width}x${canvas.height}`, 'info');

            // ✅ DETECTION LOOP - Setiap 300ms (agresif!)
            setInterval(async () => {
                
                if (isProcessing) return;

                try {
                    // ✅ TinyFaceDetector dengan threshold RENDAH (0.3 = sangat sensitif!)
                    const detection = await faceapi
                        .detectSingleFace(video, new faceapi.TinyFaceDetectorOptions({ 
                            inputSize: 224,
                            scoreThreshold: 0.3  // SANGAT SENSITIF!
                        }))
                        .withFaceLandmarks()
                        .withFaceDescriptor();

                    ctx.clearRect(0, 0, canvas.width, canvas.height);

                    if (!detection) {
                        updateStatus('⏳ WAITING FOR FACE...');
                        return;
                    }

                    log('👤 Face detected!', 'success');
                    updateStatus('👤 FACE DETECTED - MATCHING...');

                    // Draw detection box
                    const resized = faceapi.resizeResults(detection, {
                        width: canvas.width,
                        height: canvas.height
                    });
                    faceapi.draw.drawDetections(canvas, resized);

                    // Match face
                    const match = faceMatcher.findBestMatch(detection.descriptor);
                    
                    log(`🎯 Match: ${match.label}, Distance: ${match.distance.toFixed(3)}`, 'info');

                    if (match.label === 'unknown') {
                        log(`❌ Not recognized (distance ${match.distance.toFixed(3)} > 0.65)`, 'warning');
                        updateStatus('❌ FACE NOT RECOGNIZED');
                        return;
                    }

                    // ✅ FACE RECOGNIZED!
                    log(`✅ RECOGNIZED! Employee ID: ${match.label}`, 'success');
                    updateStatus(`✅ RECOGNIZED! Employee ${match.label}`);

                    isProcessing = true;

                    // Fetch employee data
                    const empRes = await fetch(`/face/employee-info/${match.label}`);
                    const empData = await empRes.json();

                    // Display employee data
                    document.getElementById('empName').textContent = empData.name;
                    document.getElementById('empDept').textContent = empData.department;
                    document.getElementById('empPos').textContent = empData.position || 'N/A';
                    document.getElementById('empId').textContent = empData.id_number;
                    document.getElementById('empTime').textContent = new Date().toLocaleTimeString();
                    document.getElementById('employeeData').style.display = 'block';

                    log(`📋 Employee: ${empData.name}`, 'success');

                    // Store attendance
                    const attRes = await fetch('/attendance/store', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            employee_id_number: match.label,
                            type: 'in'
                        })
                    });

                    const attResult = await attRes.json();
                    log(`💾 Attendance: ${attResult.message}`, attRes.ok ? 'success' : 'error');

                    Swal.fire({
                        icon: 'success',
                        title: '✅ Success!',
                        text: `Welcome ${empData.name}!`,
                        timer: 2000,
                        showConfirmButton: false
                    });

                    // Reset after 5 seconds
                    setTimeout(() => {
                        isProcessing = false;
                        document.getElementById('employeeData').style.display = 'none';
                        updateStatus('✅ READY - SHOW YOUR FACE');
                        log('🔄 Ready for next scan', 'info');
                    }, 5000);

                } catch (err) {
                    log(`❌ Error: ${err.message}`, 'error');
                    console.error(err);
                }

            }, 300); // Setiap 300ms (sangat cepat!)

        });

    } catch (err) {
        log(`❌ Fatal error: ${err.message}`, 'error');
        updateStatus('❌ ERROR - CHECK CONSOLE');
        console.error(err);
    }
}

init();
</script>

</body>
</html>