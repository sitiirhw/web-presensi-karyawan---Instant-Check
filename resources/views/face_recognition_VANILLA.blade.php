<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Face Recognition - PURE JS</title>

    <!-- Face API -->
    <script src="{{ asset('face_api/face-api.min.js') }}"></script>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #f8fafc;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
        }
        h1 { 
            color: #60a5fa; 
            margin: 20px 0;
            text-align: center;
            font-size: 2em;
        }
        .status { 
            background: #1e293b;
            padding: 20px 40px;
            border-radius: 12px;
            margin: 20px 0;
            font-size: 1.5em;
            font-weight: bold;
            text-align: center;
            border: 2px solid #3b82f6;
            box-shadow: 0 0 20px rgba(59, 130, 246, 0.3);
        }
        .camera-container {
            position: relative;
            max-width: 640px;
            width: 100%;
            border: 3px solid #3b82f6;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 0 30px rgba(59, 130, 246, 0.5);
        }
        video {
            width: 100%;
            display: block;
        }
        canvas {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }
        .employee-card {
            background: #1e293b;
            padding: 30px;
            border-radius: 16px;
            margin: 20px 0;
            max-width: 600px;
            width: 100%;
            border: 2px solid #10b981;
            display: none;
        }
        .employee-card h2 {
            color: #10b981;
            margin-bottom: 20px;
            text-align: center;
        }
        .data-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #374155;
        }
        .data-label {
            color: #94a3b8;
            font-weight: 500;
        }
        .data-value {
            color: #fff;
            font-weight: bold;
        }
        .log-container {
            background: #1e293b;
            padding: 20px;
            border-radius: 12px;
            margin: 20px 0;
            max-width: 800px;
            width: 100%;
            max-height: 300px;
            overflow-y: auto;
            font-family: 'Courier New', monospace;
            font-size: 13px;
        }
        .log-entry {
            margin: 5px 0;
            padding: 5px;
        }
        .log-success { color: #10b981; }
        .log-error { color: #ef4444; }
        .log-warning { color: #f59e0b; }
        .log-info { color: #60a5fa; }
    </style>
</head>

<body>

<h1>🎯 FACE RECOGNITION SYSTEM</h1>

<div class="status" id="status">INITIALIZING...</div>

<div class="camera-container">
    <video id="video" autoplay muted playsinline></video>
    <canvas id="overlay"></canvas>
</div>

<div class="employee-card" id="employeeCard">
    <h2>✅ EMPLOYEE DETECTED</h2>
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

<div class="log-container" id="logContainer"></div>

<script>
// ===== GLOBAL VARIABLES =====
let faceMatcher = null;
let isProcessing = false;
let detectionActive = true;

const video = document.getElementById('video');
const canvas = document.getElementById('overlay');
const ctx = canvas.getContext('2d');
const status = document.getElementById('status');
const logContainer = document.getElementById('logContainer');
const employeeCard = document.getElementById('employeeCard');

// ===== HELPER FUNCTIONS =====
function log(message, type = 'info') {
    const entry = document.createElement('div');
    entry.className = `log-entry log-${type}`;
    const time = new Date().toLocaleTimeString();
    entry.textContent = `[${time}] ${message}`;
    logContainer.insertBefore(entry, logContainer.firstChild);
    console.log(`[${type.toUpperCase()}] ${message}`);
}

function updateStatus(text) {
    status.textContent = text;
}

// ===== MAIN INITIALIZATION =====
async function init() {
    try {
        log('Starting Face Recognition System...', 'info');
        
        // 1. Check face-api
        if (typeof faceapi === 'undefined') {
            log('ERROR: face-api.js not loaded!', 'error');
            updateStatus('❌ ERROR: face-api not loaded');
            return;
        }
        log('✅ face-api.js loaded', 'success');
        
        // 2. Start camera
        log('Starting camera...', 'info');
        updateStatus('📷 Starting camera...');
        
        const stream = await navigator.mediaDevices.getUserMedia({ 
            video: { 
                width: { ideal: 640 }, 
                height: { ideal: 480 } 
            } 
        });
        video.srcObject = stream;
        log('✅ Camera started', 'success');
        
        // 3. Load models
        log('Loading face detection models...', 'info');
        updateStatus('📦 Loading AI models...');
        
        await faceapi.nets.tinyFaceDetector.loadFromUri('/face_api/models');
        log('✅ TinyFaceDetector loaded', 'success');
        
        await faceapi.nets.faceLandmark68Net.loadFromUri('/face_api/models');
        log('✅ FaceLandmark68Net loaded', 'success');
        
        await faceapi.nets.faceRecognitionNet.loadFromUri('/face_api/models');
        log('✅ FaceRecognitionNet loaded', 'success');
        
        // 4. Load face database
        log('Loading face database...', 'info');
        updateStatus('💾 Loading face database...');
        
        const response = await fetch('/face/fetch-descriptors');
        const data = await response.json();
        
        log(`Received ${data.length} face(s) from database`, 'info');
        
        if (data.length === 0) {
            log('ERROR: No faces in database!', 'error');
            updateStatus('❌ NO FACES REGISTERED - GO TO PROFILE PAGE');
            return;
        }
        
        // 5. Create labeled descriptors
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
                log(`✅ Loaded face for employee ${item.employee_id}`, 'success');
            }
        }
        
        if (labeledDescriptors.length === 0) {
            log('ERROR: No valid descriptors!', 'error');
            updateStatus('❌ INVALID FACE DATA');
            return;
        }
        
        // 6. Create face matcher
        faceMatcher = new faceapi.FaceMatcher(labeledDescriptors, 0.65);
        log(`✅ Face matcher ready (${labeledDescriptors.length} faces, threshold: 0.65)`, 'success');
        
        // 7. Wait for video to be ready
        await new Promise(resolve => {
            if (video.readyState >= 2) {
                resolve();
            } else {
                video.addEventListener('loadeddata', resolve, { once: true });
            }
        });
        
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        log(`Canvas initialized: ${canvas.width}x${canvas.height}`, 'info');
        
        // 8. Start detection loop
        updateStatus('✅ READY - PLEASE SHOW YOUR FACE');
        log('🔄 Starting detection loop...', 'success');
        startDetection();
        
    } catch (err) {
        log(`FATAL ERROR: ${err.message}`, 'error');
        updateStatus('❌ SYSTEM ERROR - CHECK CONSOLE');
        console.error(err);
    }
}

// ===== DETECTION LOOP =====
function startDetection() {
    let loopCount = 0;
    
    setInterval(async () => {
        loopCount++;
        
        // Log every 30 iterations to confirm loop is running
        if (loopCount % 30 === 0) {
            log(`Loop iteration #${loopCount}`, 'info');
        }
        
        if (!detectionActive) return;
        if (isProcessing) return;
        
        try {
            // Detect face
            const detection = await faceapi
                .detectSingleFace(video, new faceapi.TinyFaceDetectorOptions({ 
                    inputSize: 224,
                    scoreThreshold: 0.3  // Very sensitive
                }))
                .withFaceLandmarks()
                .withFaceDescriptor();
            
            // Clear canvas
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            
            if (!detection) {
                updateStatus('⏳ WAITING FOR FACE...');
                return;
            }
            
            // Face detected!
            log('👤 Face detected in frame!', 'success');
            updateStatus('🔍 FACE DETECTED - MATCHING...');
            
            // Draw detection box
            const resized = faceapi.resizeResults(detection, {
                width: canvas.width,
                height: canvas.height
            });
            faceapi.draw.drawDetections(canvas, resized);
            
            // Match face
            const match = faceMatcher.findBestMatch(detection.descriptor);
            log(`Match result: ${match.label}, Distance: ${match.distance.toFixed(3)}`, 'info');
            
            if (match.label === 'unknown') {
                log(`Face not recognized (distance ${match.distance.toFixed(3)} > 0.65)`, 'warning');
                updateStatus('❌ FACE NOT RECOGNIZED');
                return;
            }
            
            // ✅ FACE RECOGNIZED!
            log(`✅ RECOGNIZED! Employee ID: ${match.label}`, 'success');
            updateStatus(`✅ WELCOME EMPLOYEE ${match.label}`);
            
            isProcessing = true;
            
            // Fetch employee data
            const empRes = await fetch(`/face/employee-info/${match.label}`);
            const empData = await empRes.json();
            
            // Display employee card
            document.getElementById('empName').textContent = empData.name;
            document.getElementById('empDept').textContent = empData.department;
            document.getElementById('empPos').textContent = empData.position || 'N/A';
            document.getElementById('empId').textContent = empData.id_number;
            document.getElementById('empTime').textContent = new Date().toLocaleTimeString();
            employeeCard.style.display = 'block';
            
            log(`Employee: ${empData.name}`, 'success');
            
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
            log(`Attendance: ${attResult.message}`, attRes.ok ? 'success' : 'error');
            
            // Alert
            alert(`✅ Welcome ${empData.name}!\n\nAttendance recorded successfully.`);
            
            // Reset after 5 seconds
            setTimeout(() => {
                employeeCard.style.display = 'none';
                isProcessing = false;
                updateStatus('✅ READY - PLEASE SHOW YOUR FACE');
                log('🔄 Ready for next scan', 'info');
            }, 5000);
            
        } catch (err) {
            log(`Detection error: ${err.message}`, 'error');
            console.error(err);
        }
        
    }, 300); // Every 300ms - very aggressive!
}

// ===== START =====
window.addEventListener('load', () => {
    log('Page loaded, starting initialization...', 'info');
    init();
});
</script>

</body>
</html>