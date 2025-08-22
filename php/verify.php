<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Certificate | AgroTrust</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2e7d32;
            --primary-dark: #1b5e20;
            --primary-light: #4caf50;
            --secondary-color: #ff9800;
            --text-color: #333;
            --light-gray: #f5f5f5;
            --gray: #e0e0e0;
            --dark-gray: #9e9e9e;
            --white: #ffffff;
            --error-color: #f44336;
            --success-color: #4caf50;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f8f9fa;
            color: var(--text-color);
            line-height: 1.6;
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Header Styles */
        header {
            background-color: var(--white);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .logo img {
            height: 40px;
        }
        
        .logo h1 {
            color: var(--primary-color);
            font-size: 24px;
        }
        
        nav ul {
            display: flex;
            list-style: none;
            gap: 20px;
        }
        
        nav a {
            text-decoration: none;
            color: var(--text-color);
            font-weight: 500;
            padding: 8px 16px;
            border-radius: 4px;
            transition: all 0.3s ease;
        }
        
        nav a:hover {
            color: var(--primary-color);
        }
        
        .btn-login {
            background-color: var(--primary-color);
            color: white !important;
        }
        
        .btn-login:hover {
            background-color: var(--primary-dark);
        }
        
        /* Main Content */
        main {
            padding: 40px 0;
        }
        
        .verify-container {
            background-color: var(--white);
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }
        
        .verify-methods {
            display: flex;
            flex-direction: column;
            padding: 30px;
        }
        
        .method {
            padding: 20px;
            border: 1px solid var(--gray);
            border-radius: 8px;
            margin-bottom: 20px;
            background-color: var(--white);
        }
        
        .method.active {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 2px rgba(46, 125, 50, 0.2);
        }
        
        .method h2 {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            color: var(--primary-color);
        }
        
        .qr-scanner {
            position: relative;
            width: 300px;
            height: 300px;
            margin: 0 auto;
            border: 2px dashed var(--dark-gray);
            border-radius: 8px;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }
        
        #qr-video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }
        
        .scanner-overlay {
            position: absolute;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent 49%, rgba(0, 255, 0, 0.1) 50%, transparent 51%);
            animation: scan 2s linear infinite;
            display: none;
        }
        
        @keyframes scan {
            0% { transform: translateY(-100%); }
            100% { transform: translateY(100%); }
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            transition: background-color 0.3s;
        }
        
        .btn-primary:hover {
            background-color: var(--primary-dark);
        }
        
        .or-divider {
            text-align: center;
            margin: 20px 0;
            position: relative;
        }
        
        .or-divider::before,
        .or-divider::after {
            content: "";
            position: absolute;
            top: 50%;
            width: 40%;
            height: 1px;
            background-color: var(--gray);
        }
        
        .or-divider::before {
            left: 0;
        }
        
        .or-divider::after {
            right: 0;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }
        
        input[type="text"] {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--gray);
            border-radius: 4px;
            font-size: 16px;
        }
        
        /* Verification Result */
        .verification-result {
            padding: 30px;
        }
        
        .result-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--gray);
        }
        
        .result-status {
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
        }
        
        .status-valid {
            background-color: rgba(76, 175, 80, 0.2);
            color: var(--success-color);
        }
        
        .status-invalid {
            background-color: rgba(244, 67, 54, 0.2);
            color: var(--error-color);
        }
        
        .certificate-details {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .certificate-image {
            position: relative;
            border: 1px solid var(--gray);
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            background: linear-gradient(135deg, #f9f9f9 0%, #fff 100%);
        }
        
        .certificate-image img {
            max-width: 100%;
            border: 1px solid var(--gray);
        }
        
        .qr-code-placeholder {
            margin-top: 15px;
            padding: 10px;
            display: inline-block;
            background-color: var(--white);
            border: 1px solid var(--gray);
        }
        
        .certificate-info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        
        .info-item {
            margin-bottom: 15px;
        }
        
        .info-label {
            font-weight: 600;
            display: block;
            color: var(--dark-gray);
            font-size: 14px;
        }
        
        .info-value {
            display: block;
            font-size: 16px;
        }
        
        .blockchain-verification {
            background-color: var(--light-gray);
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        
        .blockchain-info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        
        .block-item {
            margin-bottom: 15px;
        }
        
        .block-label {
            font-weight: 600;
            display: block;
            color: var(--dark-gray);
            font-size: 14px;
        }
        
        .block-value {
            display: block;
            font-family: monospace;
            font-size: 16px;
        }
        
        .additional-actions {
            display: flex;
            justify-content: center;
            gap: 15px;
        }
        
        .btn-secondary {
            background-color: var(--white);
            color: var(--primary-color);
            border: 1px solid var(--primary-color);
            padding: 12px 24px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-secondary:hover {
            background-color: var(--light-gray);
        }
        
        /* Footer */
        footer {
            background-color: var(--primary-dark);
            color: white;
            padding: 20px 0;
            text-align: center;
            margin-top: 40px;
        }
        
        /* Responsive Design */
        @media (max-width: 992px) {
            .certificate-details {
                grid-template-columns: 1fr;
            }
            
            .certificate-info,
            .blockchain-info {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            nav ul {
                justify-content: center;
            }
            
            .additional-actions {
                flex-direction: column;
            }
        }
        
        /* Scanner Styles */
        .scanner-container {
            position: relative;
            width: 100%;
            max-width: 500px;
            margin: 0 auto;
        }
        
        .scan-region {
            position: relative;
            width: 100%;
            height: 300px;
            overflow: hidden;
            border: 2px solid var(--primary-color);
            border-radius: 8px;
        }
        
        .upload-section {
            margin-top: 20px;
            text-align: center;
        }
        
        .file-input {
            display: none;
        }
        
        .file-label {
            display: inline-block;
            padding: 10px 20px;
            background-color: var(--primary-light);
            color: white;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .file-label:hover {
            background-color: var(--primary-color);
        }
    </style>
</head>
<body>
    <header>
        <div class="container header-container">
            <div class="logo">
                <img src="../assets/logob.png" alt="AgroTrust Logo">
                <h1>AgroTrust</h1>
            </div>
            <nav>
                <ul>
                    <li><a href="../index.php">Home</a></li>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="login.php" class="btn-login">Login</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <div class="verify-container">
            <div class="verify-methods">
                <div class="method active" id="method-qr">
                    <h2><i class="fas fa-qrcode"></i> Scan QR Code</h2>
                    <div class="scanner-container">
                        <div class="scan-region">
                            <video id="qr-video" width="100%" height="100%"></video>
                            <div class="scanner-overlay"></div>
                        </div>
                        <div class="scanner-controls" style="text-align: center; margin-top: 20px;">
                            <button id="startScanner" class="btn-primary">Start Scanner</button>
                            <button id="stopScanner" class="btn-secondary" style="display: none;">Stop Scanner</button>
                        </div>
                    </div>
                    <div class="upload-section">
                        <p>Or upload QR code from device</p>
                        <input type="file" id="qrFile" class="file-input" accept="image/*">
                        <label for="qrFile" class="file-label">
                            <i class="fas fa-upload"></i> Upload QR Code
                        </label>
                    </div>
                    <p class="or-divider">OR</p>
                </div>

                <div class="method" id="method-manual">
                    <h2><i class="fas fa-search"></i> Enter Certificate Details</h2>
                    <form id="manualVerifyForm">
                        <div class="form-group">
                            <label for="certificateId">Certificate ID</label>
                            <input type="text" id="certificateId" name="certificateId" placeholder="e.g., AGT-2025-12345" required>
                        </div>
                        <div class="form-group">
                            <label for="productName">Product Name (Optional)</label>
                            <input type="text" id="productName" name="productName">
                        </div>
                        <button type="submit" class="btn-primary">Verify Certificate</button>
                    </form>
                </div>
            </div>

            <div class="verification-result" id="verificationResult" style="display: none;">
                <div class="result-header">
                    <h2>Certificate Verification Result</h2>
                    <div class="result-status status-valid" id="resultStatus">Valid Certificate</div>
                </div>
                
                <div class="certificate-details">
                    <div class="certificate-image">
                        <img src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIzMDAiIGhlaWdodD0iMjAwIiB2aWV3Qm94PSIwIDAgMzAwIDIwMCI+PHJlY3Qgd2lkdGg9IjMwMCIgaGVpZ2h0PSIyMDAiIGZpbGw9IiNmNWY1ZjUiIHN0cm9rZT0iI2UwZTBlMCIgc3Ryb2tlLXdpZHRoPSIyIi8+PHRleHQgeD0iMTUwIiB5PSIxMDAiIGZvbnQtZmFtaWx5PSJBcmlhbCwgc2Fucy1zZXJpZiIgZm9udC1zaXplPSIxOCIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZmlsbD0iIzllOWU5ZSI+Q2VydGlmaWNhdGUgUHJldmlldzwvdGV4dD48L3N2Zz4=" alt="Certificate Template" id="certificateImage">
                        <div class="qr-code-placeholder" id="certificateQr">
                            <img src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI4MCIgaGVpZ2h0PSI4MCIgdmlld0JveD0iMCAwIDI0IDI0IiBmaWxsPSJub25lIiBzdHJva2U9IiM5ZTllOWUiIHN0cm9rZS13aWR0aD0iMSIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIiBzdHJva2UtbGluZWpvaW49InJvdW5kIj48cGF0aCBkPSJNNyAxM2g0TTUgMTdoM00xMSA3aDNNMTcgMTNoLTJNOSA5aDJ2NG0tMiA0aDR2LTRNNCA0aDE2djE2SDRWN3oiLz48L3N2Zz4=" alt="QR Code">
                        </div>
                    </div>
                    
                    <div class="certificate-info">
                        <div class="info-item">
                            <span class="info-label">Certificate ID:</span>
                            <span class="info-value" id="certId">AGT-2025-78945</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Status:</span>
                            <span class="info-value" id="certStatus">Valid</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Issued Date:</span>
                            <span class="info-value" id="issuedDate">15 May 2025</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Expiry Date:</span>
                            <span class="info-value" id="expiryDate">14 May 2026</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Farmer Name:</span>
                            <span class="info-value" id="farmerName">Md. Rahman</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Farm Name:</span>
                            <span class="info-value" id="farmName">Green Valley Organic Farm</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Product:</span>
                            <span class="info-value" id="productNameResult">Organic Mango</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Location:</span>
                            <span class="info-value" id="farmLocation">Rajshahi, Bangladesh</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Blockchain Transaction:</span>
                            <span class="info-value">
                                <a href="#" id="blockchainLink" target="_blank">View on Etherscan</a>
                            </span>
                        </div>
                    </div>
                </div>
                
                <div class="blockchain-verification">
                    <h3>Blockchain Verification</h3>
                    <div class="blockchain-info">
                        <div class="block-item">
                            <span class="block-label">Block Number:</span>
                            <span class="block-value" id="blockNumber">12,345,678</span>
                        </div>
                        <div class="block-item">
                            <span class="block-label">Timestamp:</span>
                            <span class="block-value" id="blockTimestamp">2025-05-15 14:30:22 UTC</span>
                        </div>
                        <div class="block-item">
                            <span class="block-label">File Hash:</span>
                            <span class="block-value" id="fileHash">a1b2c3d4...e5f6g7h8</span>
                        </div>
                        <div class="block-item">
                            <span class="block-label">Hash Match:</span>
                            <span class="block-value" id="hashMatch">Verified</span>
                        </div>
                    </div>
                </div>
                
                <div class="additional-actions">
                    <button class="btn-secondary" id="printCertificate">Print Certificate</button>
                    <button class="btn-secondary" id="downloadCertificate">Download as PDF</button>
                    <button class="btn-primary" id="verifyAnother">Verify Another Certificate</button>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2025 AgroTrust. All rights reserved.</p>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Elements
            const startScannerBtn = document.getElementById('startScanner');
            const stopScannerBtn = document.getElementById('stopScanner');
            const qrVideo = document.getElementById('qr-video');
            const scannerOverlay = document.querySelector('.scanner-overlay');
            const manualVerifyForm = document.getElementById('manualVerifyForm');
            const verificationResult = document.getElementById('verificationResult');
            const verifyAnotherBtn = document.getElementById('verifyAnother');
            const qrFileInput = document.getElementById('qrFile');
            
            // Scanner state
            let scannerActive = false;
            let stream = null;
            
            // Start scanner
            startScannerBtn.addEventListener('click', async function() {
                try {
                    stream = await navigator.mediaDevices.getUserMedia({ 
                        video: { facingMode: "environment" } 
                    });
                    qrVideo.srcObject = stream;
                    qrVideo.play();
                    qrVideo.style.display = 'block';
                    scannerOverlay.style.display = 'block';
                    startScannerBtn.style.display = 'none';
                    stopScannerBtn.style.display = 'inline-block';
                    scannerActive = true;
                    
                    // Simulate QR code detection after 3 seconds
                    setTimeout(() => {
                        if (scannerActive) {
                            simulateQRDetection();
                        }
                    }, 3000);
                } catch (err) {
                    console.error("Error accessing camera:", err);
                    alert("Unable to access camera. Please check permissions.");
                }
            });
            
            // Stop scanner
            stopScannerBtn.addEventListener('click', function() {
                if (stream) {
                    stream.getTracks().forEach(track => track.stop());
                }
                qrVideo.style.display = 'none';
                scannerOverlay.style.display = 'none';
                startScannerBtn.style.display = 'inline-block';
                stopScannerBtn.style.display = 'none';
                scannerActive = false;
            });
            
            // Manual form submission
            manualVerifyForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const certificateId = document.getElementById('certificateId').value;
                
                if (certificateId) {
                    // Simulate verification
                    simulateVerification(certificateId);
                }
            });
            
            // Verify another certificate
            verifyAnotherBtn.addEventListener('click', function() {
                verificationResult.style.display = 'none';
                document.querySelector('.verify-methods').style.display = 'block';
                
                // Reset form
                manualVerifyForm.reset();
                
                // Stop scanner if active
                if (scannerActive) {
                    stopScannerBtn.click();
                }
            });
            
            // File upload handling
            qrFileInput.addEventListener('change', function(e) {
                if (e.target.files && e.target.files[0]) {
                    // Simulate QR processing
                    setTimeout(() => {
                        simulateQRDetection();
                    }, 1000);
                }
            });
            
            // Print certificate
            document.getElementById('printCertificate').addEventListener('click', function() {
                window.print();
            });
            
            // Download certificate
            document.getElementById('downloadCertificate').addEventListener('click', function() {
                alert('PDF download functionality would be implemented here.');
            });
            
            // Simulate QR code detection
            function simulateQRDetection() {
                if (!scannerActive) return;
                
                // Show verification result
                document.querySelector('.verify-methods').style.display = 'none';
                verificationResult.style.display = 'block';
                
                // Fill with sample data
                document.getElementById('certId').textContent = 'AGT-2025-78945';
                document.getElementById('certStatus').textContent = 'Valid';
                document.getElementById('issuedDate').textContent = '15 May 2025';
                document.getElementById('expiryDate').textContent = '14 May 2026';
                document.getElementById('farmerName').textContent = 'Md. Rahman';
                document.getElementById('farmName').textContent = 'Green Valley Organic Farm';
                document.getElementById('productNameResult').textContent = 'Organic Mango';
                document.getElementById('farmLocation').textContent = 'Rajshahi, Bangladesh';
                
                // Stop scanner
                stopScannerBtn.click();
            }
            
            // Simulate verification process
            function simulateVerification(certificateId) {
                // Show verification result
                document.querySelector('.verify-methods').style.display = 'none';
                verificationResult.style.display = 'block';
                
                // Fill with sample data based on ID
                document.getElementById('certId').textContent = certificateId;
                document.getElementById('certStatus').textContent = 'Valid';
                document.getElementById('issuedDate').textContent = '15 May 2025';
                document.getElementById('expiryDate').textContent = '14 May 2026';
                document.getElementById('farmerName').textContent = 'Md. Rahman';
                document.getElementById('farmName').textContent = 'Green Valley Organic Farm';
                document.getElementById('productNameResult').textContent = 'Organic Mango';
                document.getElementById('farmLocation').textContent = 'Rajshahi, Bangladesh';
            }
        });
    </script>
</body>
</html>