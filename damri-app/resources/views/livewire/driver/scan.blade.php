<div class="position-relative bg-white rounded-4 overflow-hidden d-flex flex-column align-items-center"
    style="height: 100vh;">

    <!-- Camera Viewport -->
    <div id="reader" class="position-absolute top-0 start-0 w-100 h-100 bg-dark" style="object-fit: cover; z-index: 1;">
    </div>

    <!-- UI Overlay -->
    <div class="position-absolute top-0 start-0 w-100 h-100 d-flex flex-column"
        style="z-index: 10; pointer-events: none;">

        <!-- Premium Scanner Overlay (Dimmed background with hole) -->
        <div class="scanner-overlay d-flex flex-column align-items-center justify-content-center">
            <!-- Header back button needs to be outside or have higher z-index -->

            <!-- Target Area -->
            <div class="scan-target-wrapper">
                <div class="scan-target-box">
                    <div class="scan-corner top-left"></div>
                    <div class="scan-corner top-right"></div>
                    <div class="scan-corner bottom-left"></div>
                    <div class="scan-corner bottom-right"></div>

                    <!-- Scanning Line Animation -->
                    <div class="scan-line"></div>
                </div>
            </div>

            <!-- Text removed per user request -->
        </div>

        <!-- Header back button (Safe area) -->
        <div class="position-absolute top-0 start-0 w-100 p-3 d-flex justify-content-between"
            style="z-index: 200; pointer-events: auto;">
            <a href="{{ route('driver.home') }}" class="btn-circle-scan shadow-sm">
                <i class="bi bi-arrow-left fs-5"></i>
            </a>
            <div class="d-flex gap-2">
                <button id="gallery-btn" class="btn-circle-scan shadow-sm">
                    <i class="bi bi-image fs-5"></i>
                </button>
                <input type="file" id="qr-input-file" accept="image/*" class="d-none">
                <div id="flash-btn" class="btn-circle-scan shadow-sm text-dark cursor-pointer">
                    <i class="bi bi-lightning-fill fs-5"></i>
                </div>
            </div>
        </div>

        <!-- Bottom Brand -->
        <div class="position-absolute bottom-0 w-100 bg-white py-2 text-center border-top" style="z-index: 200;">
            <span class="text-primary small fw-medium">Powered by</span>
            <img src="{{ asset('img/qris_fix.jpg') }}" alt="QRIS" style="height: 18px;" class="ms-1">
        </div>
    </div>

    <!-- Library & Styles -->
    <style>
        .scanner-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 50;
            pointer-events: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .scan-target-box {
            position: relative;
            width: 260px;
            height: 260px;
            z-index: 60;
            /* Dimmed Mask Effect */
            box-shadow: 0 0 0 2000px rgba(0, 0, 0, 0.6);
            border-radius: 24px;
        }

        .scan-corner {
            position: absolute;
            width: 35px;
            height: 35px;
            border: 5px solid #0d6efd;
            /* Blue */
            border-radius: 12px;
            z-index: 100;
        }

        .top-left {
            top: -2px;
            left: -2px;
            border-right: none;
            border-bottom: none;
        }

        .top-right {
            top: -2px;
            right: -2px;
            border-left: none;
            border-bottom: none;
        }

        .bottom-left {
            bottom: -2px;
            left: -2px;
            border-right: none;
            border-top: none;
        }

        .bottom-right {
            bottom: -2px;
            right: -2px;
            border-left: none;
            border-top: none;
        }

        .scan-line {
            position: absolute;
            top: 10%;
            left: 5%;
            width: 90%;
            height: 2px;
            background: linear-gradient(to right, transparent, #0d6efd, transparent);
            box-shadow: 0 0 10px #0d6efd;
            animation: scan-move 2s infinite linear;
            z-index: 80;
        }

        @keyframes scan-move {
            0% {
                top: 10%;
                opacity: 0;
            }

            5% {
                opacity: 1;
            }

            95% {
                opacity: 1;
            }

            100% {
                top: 90%;
                opacity: 0;
            }
        }

        .btn-circle-scan {
            width: 45px;
            height: 45px;
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #333;
            text-decoration: none;
            cursor: pointer;
        }

        /* Essential: Hide Library UI */
        #reader__scan_region,
        #reader__scan_region * {
            border: none !important;
            box-shadow: none !important;
            outline: none !important;
        }

        #reader__dashboard {
            display: none !important;
        }

        #reader video {
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
        }
    </style>

    <script src="https://unpkg.com/html5-qrcode"></script>
    <script>
        document.addEventListener('livewire:initialized', () => {
            const html5QrCode = new Html5Qrcode("reader");
            const qrCodeSuccessCallback = (decodedText, decodedResult) => {
                html5QrCode.stop().then(() => {
                    // Extract ID if it looks like a URL
                    let id = decodedText;
                    if (decodedText.includes('/')) {
                        const parts = decodedText.split('/');
                        id = parts[parts.length - 1] || parts[parts.length - 2];
                    }
                    window.location.href = `/driver/verify/${id}`;
                }).catch(err => {
                    console.error("Stop failed", err);
                    window.location.href = `/driver/verify/${decodedText}`;
                });
            };

            const config = { fps: 10 }; // Removed qrbox config to kill default white border

            // Flash/Torch handling
            const flashBtn = document.getElementById('flash-btn');
            let isFlashOn = false;

            flashBtn.addEventListener('click', () => {
                isFlashOn = !isFlashOn;
                html5QrCode.applyVideoConstraints({
                    advanced: [{ torch: isFlashOn }]
                }).catch(err => {
                    console.warn("Flash not supported on this device/browser", err);
                    isFlashOn = !isFlashOn; // Revert state
                });
            });

            // File input handling
            const fileInput = document.getElementById('qr-input-file');
            const galleryBtn = document.getElementById('gallery-btn');

            galleryBtn.addEventListener('click', () => fileInput.click());

            fileInput.addEventListener('change', e => {
                if (e.target.files.length == 0) return;

                const imageFile = e.target.files[0];
                html5QrCode.scanFile(imageFile, true)
                    .then(qrCodeSuccessCallback)
                    .catch(err => {
                        alert("QR Code tidak ditemukan di gambar ini. Pastikan gambar jelas dan berisi QR Code bukti pembayaran.");
                        console.error("Error scanning file", err);
                    });
            });

            // Wait a bit to ensure DOM is ready
            setTimeout(() => {
                html5QrCode.start({ facingMode: "environment" }, config, qrCodeSuccessCallback)
                    .catch(err => {
                        console.error("Unable to start scanning", err);
                        // If camera fails, still show the gallery button
                    });
            }, 500);
        });
    </script>
</div>
