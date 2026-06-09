@extends('layouts.app')

@section('title', 'Virtual Photobooth')

@section('content')
<div class="container" style="max-width: 1000px;">
    <h2>Studio Virtual Photobooth</h2>
    <p style="font-size: 18px; color: #6d5238; margin-bottom: 25px;">Izinkan akses kamera, pilih filter klasik Anda, dan abadikan senyuman terbaik!</p>
    
    <div class="booth-grid">
        <!-- Kamera & Kontrol -->
        <div class="camera-section">
            <div class="video-container">
                <video id="webcam" autoplay playsinline></video>
                <div id="countdown-overlay"></div>
                <div id="flash-overlay"></div>
            </div>
            
            <!-- Panel Kontrol -->
            <div class="controls-panel">
                <div class="control-group">
                    <label><i class="fa-solid fa-wand-magic-sparkles"></i> Pilih Filter:</label>
                    <select id="filter-select">
                        <option value="none">Normal (Tanpa Filter)</option>
                        <option value="sepia">Sepia Klasik (Abad 19)</option>
                        <option value="grayscale">Monokrom (Hitam Putih)</option>
                        <option value="warm">Vintage Warm (Hangat Retro)</option>
                    </select>
                </div>

                <div class="control-group">
                    <label><i class="fa-solid fa-images"></i> Mode Cetak:</label>
                    <select id="mode-select">
                        <option value="strip">4-Panel Film Strip (Klasik Gantung)</option>
                        <option value="single">Single Polaroid (Instan Card)</option>
                    </select>
                </div>

                <div style="margin-top: 20px; display: flex; gap: 10px;">
                    <button id="snap-btn" class="action-btn" style="flex: 1;"><i class="fa-solid fa-camera"></i> Ambil Foto!</button>
                    <button id="restart-btn" class="action-btn" style="background: #a34e36; display: none;"><i class="fa-solid fa-rotate-left"></i> Ulangi</button>
                </div>
            </div>
        </div>
        
        <!-- Hasil Foto -->
        <div class="preview-section">
            <h3>Hasil Cetak Vintage</h3>
            <div id="canvas-holder">
                <div id="placeholder-message">
                    <p style="color: #8a7155; font-style: italic; margin-top: 50px;">
                        <i class="fa-solid fa-receipt" style="font-size: 50px; display: block; margin-bottom: 15px; opacity: 0.7;"></i>
                        Foto Anda akan muncul di sini setelah dipotret...
                    </p>
                </div>
            </div>
            
            <!-- Upload & Simpan -->
            <div id="upload-panel" style="display: none; margin-top: 20px;">
                <hr>
                <form id="upload-form">
                    <div style="margin-bottom: 15px;">
                        <input type="text" id="photo-title" placeholder="Tuliskan pesan / judul foto di sini..." style="width: 100%; max-width: 400px; margin: 0 auto;">
                    </div>
                    <div style="margin-bottom: 15px; font-size: 18px; color: #5a4634;">
                        <label style="cursor: pointer;">
                            <input type="checkbox" id="is-public" checked style="width: auto; margin-right: 8px;">
                            Bagikan ke Galeri Publik
                        </label>
                    </div>
                    
                    <div style="display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
                        <button type="submit" id="upload-btn" class="action-btn" style="background: #5a4634;"><i class="fa-solid fa-cloud-arrow-up"></i> Simpan ke Galeri</button>
                        <button type="button" id="download-btn" class="action-btn" style="background: #8b6b4a;"><i class="fa-solid fa-download"></i> Unduh Foto</button>
                    </div>
                </form>
                <div id="upload-status" style="margin-top: 15px; font-weight: bold; font-family: 'Special Elite', cursive; color: #5a4634;"></div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Grid Layout */
    .booth-grid {
        display: grid;
        grid-template-columns: 1.1fr 0.9fr;
        gap: 30px;
        margin-top: 20px;
        text-align: left;
    }
    @media(max-width: 768px) {
        .booth-grid {
            grid-template-columns: 1fr;
        }
    }
    
    .video-container {
        position: relative;
        width: 100%;
        aspect-ratio: 4/3;
        background: #2b2118;
        border-radius: 20px;
        border: 8px solid #d8c3a5;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    
    #webcam {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transform: scaleX(-1); /* Mirror effect */
    }
    
    #countdown-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        display: none;
        justify-content: center;
        align-items: center;
        font-family: 'Special Elite', cursive;
        font-size: 100px;
        color: #fff8ef;
        z-index: 10;
        text-shadow: 0 4px 15px rgba(0,0,0,0.8);
    }
    
    #flash-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: white;
        opacity: 0;
        pointer-events: none;
        z-index: 20;
    }
    
    .controls-panel {
        background: #fff8ef;
        border: 2px solid #d8c3a5;
        border-radius: 20px;
        padding: 20px;
        margin-top: 20px;
    }
    
    .control-group {
        margin-bottom: 15px;
        display: flex;
        flex-direction: column;
    }
    
    .control-group label {
        font-family: 'Special Elite', cursive;
        font-size: 16px;
        color: #5a4634;
        margin-bottom: 8px;
    }
    
    .control-group select {
        width: 100%;
        margin: 0;
        border: 1px solid #d8c3a5;
        border-radius: 8px;
        padding: 10px;
        font-family: 'Cormorant Garamond', serif;
        font-weight: bold;
        font-size: 18px;
    }
    
    .action-btn {
        background: #8b6b4a;
        color: white;
        border: none;
        padding: 12px 25px;
        border-radius: 12px;
        font-size: 18px;
        font-family: 'Special Elite', cursive;
        cursor: pointer;
        transition: 0.3s;
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }
    
    .action-btn:hover {
        background: #6d5238;
        transform: translateY(-2px);
    }
    
    #canvas-holder {
        background: #fff8ef;
        border: 2px dashed #d8c3a5;
        border-radius: 20px;
        padding: 15px;
        min-height: 480px;
        display: flex;
        justify-content: center;
        align-items: center;
        overflow: auto;
        box-shadow: inset 0 2px 10px rgba(0,0,0,0.05);
    }
    
    #canvas-holder canvas {
        max-width: 100%;
        max-height: 550px;
        height: auto;
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }
    
    #placeholder-message {
        text-align: center;
        padding: 40px;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const video = document.getElementById('webcam');
    const filterSelect = document.getElementById('filter-select');
    const modeSelect = document.getElementById('mode-select');
    const snapBtn = document.getElementById('snap-btn');
    const restartBtn = document.getElementById('restart-btn');
    const canvasHolder = document.getElementById('canvas-holder');
    const countdownOverlay = document.getElementById('countdown-overlay');
    const flashOverlay = document.getElementById('flash-overlay');
    
    const uploadPanel = document.getElementById('upload-panel');
    const uploadForm = document.getElementById('upload-form');
    const uploadStatus = document.getElementById('upload-status');
    const uploadBtn = document.getElementById('upload-btn');
    const downloadBtn = document.getElementById('download-btn');
    const placeholderMessage = document.getElementById('placeholder-message');

    let stream = null;
    let capturedFrames = [];
    let generatedCanvas = null;

    // Web Audio Context for synthetic camera sounds
    let audioCtx = null;

    function initAudio() {
        if (!audioCtx) {
            audioCtx = new (window.AudioContext || window.webkitAudioContext)();
        }
        if (audioCtx.state === 'suspended') {
            audioCtx.resume();
        }
    }

    function playBeep() {
        initAudio();
        const osc = audioCtx.createOscillator();
        const gain = audioCtx.createGain();
        osc.connect(gain);
        gain.connect(audioCtx.destination);
        osc.frequency.setValueAtTime(800, audioCtx.currentTime); // Pitch
        gain.gain.setValueAtTime(0.15, audioCtx.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.15);
        osc.start();
        osc.stop(audioCtx.currentTime + 0.15);
    }

    function playShutter() {
        initAudio();
        // Generate white noise for mechanical click
        const bufferSize = audioCtx.sampleRate * 0.12;
        const buffer = audioCtx.createBuffer(1, bufferSize, audioCtx.sampleRate);
        const data = buffer.getChannelData(0);
        for (let i = 0; i < bufferSize; i++) {
            data[i] = Math.random() * 2 - 1;
        }
        const noise = audioCtx.createBufferSource();
        noise.buffer = buffer;

        const filter = audioCtx.createBiquadFilter();
        filter.type = 'bandpass';
        filter.frequency.value = 1200;

        const gain = audioCtx.createGain();
        gain.gain.setValueAtTime(0.35, audioCtx.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.1);

        noise.connect(filter);
        filter.connect(gain);
        gain.connect(audioCtx.destination);

        noise.start();
        noise.stop(audioCtx.currentTime + 0.12);
    }

    // Start video stream
    async function startCamera() {
        try {
            stream = await navigator.mediaDevices.getUserMedia({
                video: { width: 640, height: 480 },
                audio: false
            });
            video.srcObject = stream;
        } catch (err) {
            console.error("Camera access error:", err);
            canvasHolder.innerHTML = `
                <div style="color: #a34e36; font-family: 'Special Elite', cursive; text-align: center; padding: 20px;">
                    <i class="fa-solid fa-triangle-exclamation" style="font-size: 40px; margin-bottom: 10px;"></i>
                    <p>Gagal mengakses kamera webcam Anda.</p>
                    <p style="font-size: 14px; margin-top: 5px;">Pastikan browser Anda diizinkan untuk membuka kamera.</p>
                </div>
            `;
        }
    }

    // Add filter reflection on Live Video
    filterSelect.addEventListener('change', function() {
        const filter = filterSelect.value;
        if (filter === 'sepia') {
            video.style.filter = 'sepia(1) contrast(1.1) brightness(0.9)';
        } else if (filter === 'grayscale') {
            video.style.filter = 'grayscale(1) contrast(1.2)';
        } else if (filter === 'warm') {
            video.style.filter = 'sepia(0.2) saturate(1.4) hue-rotate(-10deg) brightness(0.95)';
        } else {
            video.style.filter = 'none';
        }
    });

    // Capture frame on virtual canvas
    function captureFrame() {
        const tempCanvas = document.createElement('canvas');
        tempCanvas.width = 640;
        tempCanvas.height = 480;
        const ctx = tempCanvas.getContext('2d');

        // Flip horizontally to match mirror preview
        ctx.translate(640, 0);
        ctx.scale(-1, 1);
        ctx.drawImage(video, 0, 0, 640, 480);
        ctx.setTransform(1, 0, 0, 1, 0, 0); // reset

        // Apply filters to pixel data
        const filter = filterSelect.value;
        const imgData = ctx.getImageData(0, 0, 640, 480);
        const data = imgData.data;

        if (filter === 'sepia') {
            for (let i = 0; i < data.length; i += 4) {
                const r = data[i], g = data[i+1], b = data[i+2];
                data[i]     = (r * 0.393) + (g * 0.769) + (b * 0.189);
                data[i+1]   = (r * 0.349) + (g * 0.686) + (b * 0.168);
                data[i+2]   = (r * 0.272) + (g * 0.534) + (b * 0.131);
            }
            ctx.putImageData(imgData, 0, 0);
        } else if (filter === 'grayscale') {
            for (let i = 0; i < data.length; i += 4) {
                const r = data[i], g = data[i+1], b = data[i+2];
                const gray = 0.299 * r + 0.587 * g + 0.114 * b;
                data[i] = data[i+1] = data[i+2] = gray;
            }
            ctx.putImageData(imgData, 0, 0);
        } else if (filter === 'warm') {
            for (let i = 0; i < data.length; i += 4) {
                data[i]     = Math.min(255, data[i] * 1.12); // warming
                data[i+2]   = data[i+2] * 0.88;             // cooling blue
            }
            ctx.putImageData(imgData, 0, 0);
        }

        return tempCanvas;
    }

    // Flash animation
    function triggerFlash() {
        flashOverlay.style.opacity = '1';
        setTimeout(() => {
            flashOverlay.style.opacity = '0';
        }, 150);
    }

    // Main trigger btn
    snapBtn.addEventListener('click', async function() {
        initAudio();
        snapBtn.disabled = true;
        filterSelect.disabled = true;
        modeSelect.disabled = true;
        
        capturedFrames = [];
        const mode = modeSelect.value;

        if (mode === 'single') {
            // Single Capture
            let count = 3;
            countdownOverlay.style.display = 'flex';
            countdownOverlay.textContent = count;
            playBeep();

            const interval = setInterval(() => {
                count--;
                if (count > 0) {
                    countdownOverlay.textContent = count;
                    playBeep();
                } else {
                    clearInterval(interval);
                    countdownOverlay.style.display = 'none';
                    playShutter();
                    triggerFlash();
                    
                    const frame = captureFrame();
                    capturedFrames.push(frame);
                    compilePolaroid();
                }
            }, 1000);
        } else {
            // 4-Panel Film Strip
            let photoNum = 1;
            
            const takePhoto = () => {
                let count = 3;
                countdownOverlay.style.display = 'flex';
                countdownOverlay.textContent = `${photoNum}/4 (${count})`;
                playBeep();

                const interval = setInterval(() => {
                    count--;
                    if (count > 0) {
                        countdownOverlay.textContent = `${photoNum}/4 (${count})`;
                        playBeep();
                    } else {
                        clearInterval(interval);
                        countdownOverlay.style.display = 'none';
                        playShutter();
                        triggerFlash();

                        const frame = captureFrame();
                        capturedFrames.push(frame);
                        
                        if (photoNum < 4) {
                            photoNum++;
                            // Delay 1.5s before taking next photo to let user prepare pose
                            setTimeout(takePhoto, 1200);
                        } else {
                            compileFilmStrip();
                        }
                    }
                }, 1000);
            };

            takePhoto();
        }
    });

    // Rounded rectangle helper
    function drawRoundedRect(ctx, x, y, width, height, radius) {
        ctx.beginPath();
        ctx.moveTo(x + radius, y);
        ctx.lineTo(x + width - radius, y);
        ctx.quadraticCurveTo(x + width, y, x + width, y + radius);
        ctx.lineTo(x + width, y + height - radius);
        ctx.quadraticCurveTo(x + width, y + height, x + width - radius, y + height);
        ctx.lineTo(x + radius, y + height);
        ctx.quadraticCurveTo(x, y + height, x, y + height - radius);
        ctx.lineTo(x, y + radius);
        ctx.quadraticCurveTo(x, y, x + radius, y);
        ctx.closePath();
        ctx.fill();
    }

    // Polaroid compilation
    function compilePolaroid() {
        const canvas = document.createElement('canvas');
        canvas.width = 600;
        canvas.height = 720;
        const ctx = canvas.getContext('2d');

        // White photo paper background
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, 600, 720);

        // Photo bounds
        const img = capturedFrames[0];
        ctx.drawImage(img, 35, 35, 530, 530 * (3/4)); // aspect ratio 4:3

        // Polaroid inner shadow/border
        ctx.strokeStyle = '#e2dfd5';
        ctx.lineWidth = 3;
        ctx.strokeRect(35, 35, 530, 530 * (3/4));

        // Add some handwritten style text / date at bottom
        ctx.fillStyle = '#2b2118';
        ctx.font = '28px "Special Elite", cursive';
        ctx.textAlign = 'center';
        
        const dateStr = new Date().toLocaleDateString('id-ID', {
            year: 'numeric', month: 'long', day: 'numeric'
        });
        ctx.fillText('Vintage Moment', 300, 610);
        
        ctx.font = '20px "Cormorant Garamond", serif';
        ctx.fillText(dateStr, 300, 655);

        // Render to DOM
        canvasHolder.innerHTML = '';
        canvasHolder.appendChild(canvas);
        generatedCanvas = canvas;

        showUploadPanel();
    }

    // 4-Panel Film Strip compilation
    function compileFilmStrip() {
        const canvas = document.createElement('canvas');
        canvas.width = 440;
        canvas.height = 1420;
        const ctx = canvas.getContext('2d');

        // Film strip background (very dark brown/almost black)
        ctx.fillStyle = '#110d0a';
        ctx.fillRect(0, 0, 440, 1420);

        // Draw sprocket holes on both edges
        ctx.fillStyle = '#f4e7d3'; // background showing through
        for (let y = 20; y < 1400; y += 45) {
            // Left sprocket holes
            drawRoundedRect(ctx, 15, y, 14, 25, 4);
            // Right sprocket holes
            drawRoundedRect(ctx, 440 - 29, y, 14, 25, 4);
        }

        // Draw 4 photos vertically
        const photoWidth = 340;
        const photoHeight = 255;
        const xOffset = 50; // centering
        const yStart = 45;
        const gap = 60;

        for (let i = 0; i < 4; i++) {
            const img = capturedFrames[i];
            const yOffset = yStart + i * (photoHeight + gap);
            
            // Draw white photo frame behind it
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(xOffset - 8, yOffset - 8, photoWidth + 16, photoHeight + 16);
            
            // Draw photo
            ctx.drawImage(img, xOffset, yOffset, photoWidth, photoHeight);
            
            // Draw photo border
            ctx.strokeStyle = '#bfa588';
            ctx.lineWidth = 1;
            ctx.strokeRect(xOffset, yOffset, photoWidth, photoHeight);
            
            // Write frame index (like vintage film counts 1A, 2A...)
            ctx.fillStyle = '#8b6b4a';
            ctx.font = '14px "Special Elite", cursive';
            ctx.fillText((i+1) + 'A', xOffset - 32, yOffset + 120);
        }

        // Write film strip branding at the very bottom
        ctx.fillStyle = '#8b6b4a';
        ctx.textAlign = 'center';
        ctx.font = '18px "Special Elite", cursive';
        ctx.fillText('★ VINTAGE FILM STRIP ★', 220, 1340);
        
        ctx.font = '14px "Cormorant Garamond", serif';
        ctx.fillStyle = '#5a4634';
        const year = new Date().getFullYear();
        ctx.fillText(`ANNO DOMINI ${year} - MEMORIES PRESERVED`, 220, 1370);

        // Render to DOM
        canvasHolder.innerHTML = '';
        canvasHolder.appendChild(canvas);
        generatedCanvas = canvas;

        showUploadPanel();
    }

    function showUploadPanel() {
        uploadPanel.style.display = 'block';
        restartBtn.style.display = 'inline-block';
        snapBtn.style.display = 'none';
    }

    // Reset camera state
    restartBtn.addEventListener('click', function() {
        canvasHolder.innerHTML = '';
        canvasHolder.appendChild(placeholderMessage);
        uploadPanel.style.display = 'none';
        restartBtn.style.display = 'none';
        snapBtn.style.display = 'inline-block';
        
        snapBtn.disabled = false;
        filterSelect.disabled = false;
        modeSelect.disabled = false;
        uploadStatus.innerHTML = '';
        uploadBtn.disabled = false;
        document.getElementById('photo-title').value = '';
    });

    // Download photo locally
    downloadBtn.addEventListener('click', function() {
        if (!generatedCanvas) return;
        const link = document.createElement('a');
        link.download = `vintage_photobooth_${Date.now()}.png`;
        link.href = generatedCanvas.toDataURL('image/png');
        link.click();
    });

    // Upload via AJAX
    uploadForm.addEventListener('submit', function(e) {
        e.preventDefault();
        if (!generatedCanvas) return;

        uploadBtn.disabled = true;
        uploadStatus.style.color = '#5a4634';
        uploadStatus.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Memproses dan mengeringkan cetakan kertas vintage...';

        const imageDataUrl = generatedCanvas.toDataURL('image/png');
        const title = document.getElementById('photo-title').value;
        const isPublic = document.getElementById('is-public').checked;
        const filterUsed = filterSelect.value;

        // Perform AJAX Request via fetch (built-in, avoids library dependency issues)
        fetch("{{ route('booth.upload') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                image: imageDataUrl,
                title: title,
                filter_type: filterUsed,
                is_public: isPublic
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                uploadStatus.style.color = '#5a4634';
                uploadStatus.innerHTML = `
                    <div style="background: #f0f7f2; border: 1px solid #8b6b4a; border-radius: 10px; padding: 15px; text-align: center;">
                        <i class="fa-solid fa-circle-check" style="font-size: 24px; color: #8b6b4a; display: block; margin-bottom: 5px;"></i>
                        Foto Anda berhasil dicetak & digantung di Galeri!
                        <a href="{{ route('gallery') }}" style="display: block; margin-top: 8px; text-decoration: underline; color: #5a4634;">Lihat Galeri Foto</a>
                    </div>
                `;
            } else {
                uploadBtn.disabled = false;
                uploadStatus.style.color = '#a34e36';
                uploadStatus.textContent = 'Gagal menyimpan: ' . data.message;
            }
        })
        .catch(err => {
            uploadBtn.disabled = false;
            uploadStatus.style.color = '#a34e36';
            uploadStatus.innerHTML = '<i class="fa-solid fa-triangle-exclamation"></i> Terjadi kesalahan jaringan. Gagal mengunggah foto.';
            console.error("Upload error:", err);
        });
    });

    // Start webcam on load
    startCamera();
});
</script>
@endsection
