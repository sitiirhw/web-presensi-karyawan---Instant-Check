<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Face Recognition - STRICT SECURITY MODE</title>

    <script src="{{ asset('face_api/face-api.min.js') }}"></script>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            background: linear-gradient(135deg, #1a0a0a 0%, #2d1414 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #f8fafc;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
        }
        h1 { 
            color: #ef4444; 
            margin: 20px 0;
            text-align: center;
            font-size: 2em;
            text-shadow: 0 0 10px rgba(239, 68, 68, 0.5);
        }
        .security-badge {
            background: #7f1d1d;
            color: #fca5a5;
            padding: 10px 20px;
            border-radius: 20px;
            font-weight: bold;
            margin-bottom: 20px;
            border: 2px solid #ef4444;
        }
        .status { 
            background: #1e293b;
            padding: 20px 40px;
            border-radius: 12px;
            margin: 20px 0;
            font-size: 1.5em;
            font-weight: bold;
            text-align: center;
            border: 2px solid #ef4444;
            box-shadow: 0 0 20px rgba(239, 68, 68, 0.3);
        }
        .camera-container {
            position: relative;
            max-width: 640px;
            width: 100%;
            border: 3px solid #ef4444;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 0 30px rgba(239, 68, 68, 0.5);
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
            background: #065f46;
            padding: 30px;
            border-radius: 16px;
            margin: 20px 0;
            max-width: 600px;
            width: 100%;
            border: 2px solid #10b981;
            display: none;
        }
        .employee-card h2 {
            color: #6ee7b7;
            margin-bottom: 20px;
            text-align: center;
        }
        .data-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #047857;
        }
        .data-label {
            color: #a7f3d0;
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
            max-height: 400px;
            overflow-y: auto;
            font-family: 'Courier New', monospace;
            font-size: 13px;
            border: 2px solid #475569;
        }
        .log-entry {
            margin: 5px 0;
            padding: 5px;
        }
        .log-success { color: #10b981; font-weight: bold; }
        .log-error { color: #ef4444; font-weight: bold; }
        .log-warning { color: #f59e0b; font-weight: bold; }
        .log-info { color: #60a5fa; }
        .log-critical { color: #fca5a5; background: #7f1d1d; padding: 8px; border-radius: 4px; font-weight: bold; }
    </style>
</head>

<body>

<h1>🔒 STRICT SECURITY MODE</h1>
<div class="security-badge">⚠️ HIGH SECURITY - MAXIMUM THRESHOLD: 0.25</div>

<div class="status" id="status">INITIALIZING SECURITY SYSTEM...</div>

<div class="camera-container">
    <video id="video" autoplay muted playsinline></video>
    <canvas id="overlay"></canvas>
</div>

<div class="employee-card" id="employeeCard">
    <h2>✅ ACCESS GRANTED</h2>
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
    <div class="data-row">
        <span class="data-label">MATCH DISTANCE:</span>
        <span class="data-value" id="empDistance">-</span>
    </div>
</div>

<div class="log-container" id="logContainer"></div>

<script>
// ===== CONFIGURATION =====
const STRICT_THRESHOLD = 0.30;  // FaceMatcher threshold
const MAX_DISTANCE = 0.25;      // Maximum allowed distance
const DETECTION_INTERVAL = 300; // ms

// ===== GLOBAL VARIABLES =====
let faceMatcher = null;
let isProcessing = false;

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
        log('🔒 INITIALIZING STRICT SECURITY SYSTEM...', 'critical');
        log(`⚙️ Config: Threshold=${STRICT_THRESHOLD}, MaxDistance=${MAX_DISTANCE}`, 'info');
        
        // Check face-api
        if (typeof faceapi === 'undefined') {
            log('❌ CRITICAL: face-api.js not loaded!', 'error');
            updateStatus('❌ SYSTEM ERROR');
            return;
        }
        log('✅ face-api.js loaded', 'success');
        
        // Start camera
        updateStatus('📷 Initializing camera...');
        const stream = await navigator.mediaDevices.getUserMedia({ 
            video: { width: { ideal: 640 }, height: { ideal: 480 } } 
        });
        video.srcObject = stream;
        log('✅ Camera initialized', 'success');
        
        // Load models
        updateStatus('📦 Loading AI models...');
        await faceapi.nets.tinyFaceDetector.loadFromUri('/face_api/models');
        log('✅ TinyFaceDetector loaded', 'success');
        
        await faceapi.nets.faceLandmark68Net.loadFromUri('/face_api/models');
        log('✅ FaceLandmark68Net loaded', 'success');
        
        await faceapi.nets.faceRecognitionNet.loadFromUri('/face_api/models');
        log('✅ FaceRecognitionNet loaded', 'success');
        
        // Load face database
        updateStatus('💾 Loading authorized faces...');
        const response = await fetch('/face/fetch-descriptors');
        const data = await response.json();
        
        log(`📊 Received ${data.length} authorized face(s)`, 'info');
        
        if (data.length === 0) {
            log('❌ NO AUTHORIZED FACES IN DATABASE!', 'error');
            updateStatus('❌ NO AUTHORIZED PERSONNEL');
            return;
        }
        
        // Create labeled descriptors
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
                log(`✅ Authorized: Employee ${item.employee_id}`, 'success');
            }
        }
        
        if (labeledDescriptors.length === 0) {
            log('❌ NO VALID FACE DESCRIPTORS!', 'error');
            updateStatus('❌ INVALID DATABASE');
            return;
        }
        
        // Create face matcher with STRICT threshold
        faceMatcher = new faceapi.FaceMatcher(labeledDescriptors, STRICT_THRESHOLD);
        log(`🔒 SECURITY SYSTEM ARMED`, 'critical');
        log(`⚙️ Threshold: ${STRICT_THRESHOLD} | Max Distance: ${MAX_DISTANCE}`, 'critical');
        log(`👤 Authorized Personnel: ${labeledDescriptors.length}`, 'success');
        
        // Wait for video
        await new Promise(resolve => {
            if (video.readyState >= 2) resolve();
            else video.addEventListener('loadeddata', resolve, { once: true });
        });
        
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        
        updateStatus('🔍 READY - SCANNING FOR AUTHORIZED PERSONNEL');
        log('🔄 Detection loop started', 'success');
        startDetection();
        
    } catch (err) {
        log(`❌ FATAL ERROR: ${err.message}`, 'error');
        updateStatus('❌ SYSTEM FAILURE');
        console.error(err);
    }
}

// ===== DETECTION LOOP =====
function startDetection() {
    let loopCount = 0;
    
    setInterval(async () => {
        loopCount++;
        
        if (loopCount % 30 === 0) {
            log(`🔄 System operational - Loop #${loopCount}`, 'info');
        }
        
        if (isProcessing) return;
        
        try {
            const detection = await faceapi
                .detectSingleFace(video, new faceapi.TinyFaceDetectorOptions({ 
                    inputSize: 224,
                    scoreThreshold: 0.3
                }))
                .withFaceLandmarks()
                .withFaceDescriptor();
            
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            
            if (!detection) {
                updateStatus('🔍 SCANNING...');
                return;
            }
            
            log('👤 FACE DETECTED - ANALYZING...', 'warning');
            updateStatus('⚠️ FACE DETECTED - VERIFYING IDENTITY...');
            
            const resized = faceapi.resizeResults(detection, {
                width: canvas.width,
                height: canvas.height
            });
            faceapi.draw.drawDetections(canvas, resized);
            
            const match = faceMatcher.findBestMatch(detection.descriptor);
            const distance = match.distance;
            
            log(`🔍 Analysis: Employee ${match.label}, Distance: ${distance.toFixed(3)}`, 'info');
            
            // STRICT VALIDATION
            if (match.label === 'unknown') {
                log(`❌ UNAUTHORIZED - Unknown face (distance > ${STRICT_THRESHOLD})`, 'error');
                updateStatus('❌ ACCESS DENIED - UNAUTHORIZED');
                return;
            }
            
            // DISTANCE CHECK
            if (distance > MAX_DISTANCE) {
                log(`🚫 ACCESS DENIED - Distance ${distance.toFixed(3)} exceeds limit ${MAX_DISTANCE}`, 'critical');
                log(`⚠️ This could be:`, 'warning');
                log(`   - Different person (impersonation attempt)`, 'warning');
                log(`   - Poor lighting condition`, 'warning');
                log(`   - Camera quality issue`, 'warning');
                updateStatus('🚫 ACCESS DENIED - INSUFFICIENT MATCH');
                
                // Show warning for 3 seconds
                setTimeout(() => {
                    updateStatus('🔍 READY - SCANNING FOR AUTHORIZED PERSONNEL');
                }, 3000);
                return;
            }
            
            // ✅ ACCESS GRANTED!
            log(`✅ ACCESS GRANTED - Employee ${match.label}`, 'success');
            log(`✅ Match Quality: ${distance.toFixed(3)} (Excellent)`, 'success');
            updateStatus(`✅ ACCESS GRANTED - EMPLOYEE ${match.label}`);
            
            isProcessing = true;
            
            // Fetch employee data
            const empRes = await fetch(`/face/employee-info/${match.label}`);
            const empData = await empRes.json();
            
            // Display
            document.getElementById('empName').textContent = empData.name;
            document.getElementById('empDept').textContent = empData.department;
            document.getElementById('empPos').textContent = empData.position || 'N/A';
            document.getElementById('empId').textContent = empData.id_number;
            document.getElementById('empTime').textContent = new Date().toLocaleTimeString();
            document.getElementById('empDistance').textContent = distance.toFixed(3);
            employeeCard.style.display = 'block';
            
            log(`👤 Welcome: ${empData.name}`, 'success');
            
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
            log(`📝 Attendance: ${attResult.message}`, attRes.ok ? 'success' : 'error');
            
            alert(`✅ ACCESS GRANTED\n\nWelcome ${empData.name}!\n\nMatch Distance: ${distance.toFixed(3)}\nAttendance recorded.`);
            
            // Reset after 5 seconds
            setTimeout(() => {
                employeeCard.style.display = 'none';
                isProcessing = false;
                updateStatus('🔍 READY - SCANNING FOR AUTHORIZED PERSONNEL');
                log('🔄 System reset - Ready for next scan', 'info');
            }, 5000);
            
        } catch (err) {
            log(`❌ Detection error: ${err.message}`, 'error');
            console.error(err);
        }
        
    }, DETECTION_INTERVAL);
}

// ===== START =====
window.addEventListener('load', () => {
    log('System starting...', 'info');
    init();
});
</script>

</body>
</html>