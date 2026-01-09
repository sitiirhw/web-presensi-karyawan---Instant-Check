<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Face-API Loading Test</title>
    
    <!-- Load dari local -->
    <script src="{{ asset('face_api/face-api.min.js') }}"></script>
    
    <style>
        body {
            background: #0f172a;
            color: white;
            font-family: monospace;
            padding: 40px;
            line-height: 1.8;
        }
        .test-result {
            background: #1e293b;
            padding: 20px;
            margin: 10px 0;
            border-radius: 8px;
            border-left: 4px solid #3b82f6;
        }
        .success { border-left-color: #10b981; color: #10b981; }
        .error { border-left-color: #ef4444; color: #ef4444; }
        h1 { color: #60a5fa; }
        code { background: #374151; padding: 2px 6px; border-radius: 4px; }
    </style>
</head>
<body>

<h1>🔍 Face-API Loading Diagnostic Test</h1>

<div id="results"></div>

<script>
const results = document.getElementById('results');

function addResult(title, status, detail) {
    const div = document.createElement('div');
    div.className = `test-result ${status}`;
    div.innerHTML = `
        <strong>${status === 'success' ? '✅' : '❌'} ${title}</strong><br>
        ${detail}
    `;
    results.appendChild(div);
}

// Test 1: Check if face-api is loaded
console.log('=== FACE-API DIAGNOSTIC TEST ===');

if (typeof faceapi === 'undefined') {
    addResult(
        'face-api.js Loading',
        'error',
        'face-api is NOT defined!<br><br>' +
        '<strong>Possible causes:</strong><br>' +
        '1. File <code>public/face_api/face-api.min.js</code> tidak ada<br>' +
        '2. Path salah<br>' +
        '3. File corrupt<br><br>' +
        '<strong>Check:</strong> Buka <code>http://your-domain/face_api/face-api.min.js</code> di browser'
    );
} else {
    addResult(
        'face-api.js Loading',
        'success',
        `face-api loaded successfully!<br>Version: ${faceapi.version || 'Unknown'}`
    );
    
    // Test 2: Check available nets
    const nets = [
        'tinyFaceDetector',
        'ssdMobilenetv1',
        'faceLandmark68Net',
        'faceRecognitionNet'
    ];
    
    let netsStatus = '<strong>Available Networks:</strong><br>';
    nets.forEach(net => {
        const available = faceapi.nets[net] ? '✅' : '❌';
        netsStatus += `${available} ${net}<br>`;
    });
    
    addResult(
        'Face-API Networks',
        'success',
        netsStatus
    );
    
    // Test 3: Check models path
    const modelsPath = '/face_api/models';
    addResult(
        'Models Path',
        'success',
        `Expected models location: <code>${modelsPath}</code><br><br>` +
        'Required files:<br>' +
        '- tiny_face_detector_model-weights_manifest.json<br>' +
        '- tiny_face_detector_model-shard1<br>' +
        '- face_landmark_68_model-weights_manifest.json<br>' +
        '- face_landmark_68_model-shard1<br>' +
        '- face_recognition_model-weights_manifest.json<br>' +
        '- face_recognition_model-shard1 & shard2<br>' +
        '- ssd_mobilenetv1_model-weights_manifest.json<br>' +
        '- ssd_mobilenetv1_model-shard1 & shard2'
    );
    
    // Test 4: Try loading models
    addResult(
        'Model Loading Test',
        'success',
        'Attempting to load models... (check console for results)'
    );
    
    (async () => {
        try {
            console.log('Loading TinyFaceDetector...');
            await faceapi.nets.tinyFaceDetector.loadFromUri('/face_api/models');
            console.log('✅ TinyFaceDetector loaded!');
            
            addResult(
                'TinyFaceDetector',
                'success',
                'Model loaded successfully!'
            );
            
        } catch (err) {
            console.error('❌ Error loading model:', err);
            addResult(
                'TinyFaceDetector',
                'error',
                `Failed to load: ${err.message}<br><br>` +
                'Check:<br>' +
                '1. Files exist in <code>public/face_api/models/</code><br>' +
                '2. File permissions correct<br>' +
                '3. Console for network errors'
            );
        }
    })();
}

// Test 5: Check jQuery
if (typeof jQuery === 'undefined' && typeof $ === 'undefined') {
    addResult(
        'jQuery',
        'error',
        'jQuery not loaded (optional, tapi dipakai di code Anda)'
    );
} else {
    addResult(
        'jQuery',
        'success',
        'jQuery loaded'
    );
}

console.log('=== DIAGNOSTIC TEST COMPLETE ===');
console.log('Check results above, then check your face_api files!');
</script>

<hr style="margin: 40px 0; border-color: #374155;">

<h2 style="color: #60a5fa;">📝 Manual Checks</h2>

<div class="test-result">
    <strong>1. Check if face-api.min.js exists:</strong><br>
    Open in browser: <code>http://your-domain/face_api/face-api.min.js</code><br>
    Should download atau show JavaScript code
</div>

<div class="test-result">
    <strong>2. Check if models exist:</strong><br>
    Open in browser: <code>http://your-domain/face_api/models/tiny_face_detector_model-weights_manifest.json</code><br>
    Should show JSON file
</div>

<div class="test-result">
    <strong>3. Check directory structure:</strong><br>
    <code>
    public/<br>
    └── face_api/<br>
    &nbsp;&nbsp;&nbsp;&nbsp;├── face-api.min.js<br>
    &nbsp;&nbsp;&nbsp;&nbsp;└── models/<br>
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;├── tiny_face_detector_model-*<br>
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;├── face_landmark_68_model-*<br>
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;├── face_recognition_model-*<br>
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;└── ssd_mobilenetv1_model-*
    </code>
</div>

</body>
</html>