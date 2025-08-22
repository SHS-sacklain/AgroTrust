<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Product | AgroTrust</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2ecc71;
            --secondary: #3498db;
            --dark: #2c3e50;
            --light: #ecf0f1;
            --danger: #e74c3c;
            --warning: #f39c12;
            --success: #27ae60;
            --gray: #7f8c8d;
            --sidebar-width: 250px;
            --header-height: 70px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }

        /* Dashboard Layout */
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: var(--sidebar-width);
            background-color: var(--dark);
            color: white;
            padding: 20px 0;
            transition: all 0.3s ease;
        }

        .profile {
            text-align: center;
            padding: 20px;
            border-bottom: 1px solid #34495e;
        }

        .profile img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--primary);
            margin-bottom: 15px;
        }

        .profile h3 {
            margin-bottom: 5px;
            font-size: 18px;
        }

        .profile p {
            font-size: 12px;
            color: #bdc3c7;
        }

        .dashboard-nav ul {
            list-style: none;
            padding: 0;
            margin: 20px 0;
        }

        .dashboard-nav li {
            padding: 12px 20px;
            cursor: pointer;
            transition: background-color 0.3s;
            display: flex;
            align-items: center;
        }

        .dashboard-nav li:hover {
            background-color: #34495e;
        }

        .dashboard-nav a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
        }

        .dashboard-nav i {
            width: 20px;
            text-align: center;
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .dashboard-header {
            background-color: white;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .dashboard-header h1 {
            font-size: 24px;
            color: var(--dark);
        }

        /* Verify Product */
        .verify-product {
            flex: 1;
            padding: 20px;
        }

        .verify-methods {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .method {
            background-color: white;
            border-radius: 8px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }

        .method:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .method-icon {
            width: 70px;
            height: 70px;
            background-color: rgba(46, 204, 113, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
        }

        .method-icon i {
            font-size: 30px;
            color: var(--primary);
        }

        .method h3 {
            color: var(--dark);
            margin-bottom: 10px;
        }

        .method p {
            color: var(--gray);
            margin-bottom: 20px;
        }

        .method input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-bottom: 15px;
            font-size: 16px;
        }

        /* Buttons */
        .btn-scan, .btn-verify {
            padding: 12px 24px;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
            width: 100%;
        }

        .btn-scan:hover, .btn-verify:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        /* Verification Result */
        .verification-result {
            background-color: white;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .result-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .result-header h2 {
            color: var(--dark);
        }

        .result-status {
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 500;
        }

        .valid {
            background-color: #d4edda;
            color: #155724;
        }

        .invalid {
            background-color: #f8d7da;
            color: #721c24;
        }

        .product-details {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 30px;
            margin-bottom: 25px;
        }

        @media (max-width: 768px) {
            .product-details {
                grid-template-columns: 1fr;
            }
        }

        .product-image {
            border-radius: 8px;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: auto;
            object-fit: cover;
        }

        .product-info h3 {
            color: var(--dark);
            margin-bottom: 15px;
        }

        .info-item {
            display: flex;
            margin-bottom: 12px;
        }

        .label {
            width: 140px;
            font-weight: 500;
            color: var(--dark);
        }

        .value {
            flex: 1;
            color: var(--gray);
        }

        .value a {
            color: var(--secondary);
            text-decoration: none;
        }

        .value a:hover {
            text-decoration: underline;
        }

        .verification-actions {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            flex-wrap: wrap;
        }

        .btn-secondary, .btn-primary {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-secondary {
            background-color: #bdc3c7;
            color: var(--dark);
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-secondary:hover, .btn-primary:hover {
            opacity: 0.9;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background-color: white;
            border-radius: 8px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            overflow: hidden;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            border-bottom: 1px solid #eee;
        }

        .modal-header h3 {
            color: var(--dark);
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: var(--gray);
        }

        .modal-body {
            padding: 20px;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding: 20px;
            border-top: 1px solid #eee;
        }

        .scanner-container {
            position: relative;
            width: 100%;
            height: 300px;
            margin-bottom: 15px;
            border-radius: 8px;
            overflow: hidden;
            background-color: #000;
        }

        #qrVideo {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .scanner-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent 49%, rgba(46, 204, 113, 0.2) 50%, transparent 51%),
                        linear-gradient(transparent 49%, rgba(46, 204, 113, 0.2) 50%, transparent 51%);
            animation: scan 2s linear infinite;
        }

        @keyframes scan {
            0% { transform: translateY(-100%); }
            100% { transform: translateY(100%); }
        }

        .scan-instructions {
            text-align: center;
            color: var(--gray);
        }

        /* Responsive */
        @media (max-width: 992px) {
            .sidebar {
                width: 70px;
            }
            
            .profile h3, .profile p, .dashboard-nav span {
                display: none;
            }
            
            .dashboard-nav li {
                justify-content: center;
            }
            
            .verification-actions {
                justify-content: center;
            }
            
            .verification-actions button {
                flex: 1;
                min-width: 150px;
            }
        }

        @media (max-width: 576px) {
            .verify-methods {
                grid-template-columns: 1fr;
            }
            
            .result-header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
            
            .verification-actions {
                flex-direction: column;
            }
            
            .verification-actions button {
                width: 100%;
            }
            
            .modal-content {
                margin: 20px;
                width: calc(100% - 40px);
            }
            
            .modal-footer {
                flex-direction: column;
            }
            
            .modal-footer button {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <div class="profile">
                <img src="../assets/user-avatar.png" alt="User Avatar">
                <h3>Farmer Rahman</h3>
                <p>Member since: Jan 2024</p>
            </div>
            <nav class="dashboard-nav">
                <ul>
                    <li><a href="../index.php"><i class="fas fa-home"></i> <span>Home</span></a></li>  
                    <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a></li>
                    <li><a href="certification.php"><i class="fas fa-certificate"></i> <span>New Certification</span></a></li>
                    <li><a href="certification-history.php"><i class="fas fa-history"></i> <span>Certification History</span></a></li>
                    <li><a href="payments.php"><i class="fas fa-wallet"></i> <span>Payments</span></a></li>
                    <li><a href="settings.php"><i class="fas fa-cog"></i> <span>Settings</span></a></li>
                    <li><a href="../index.php" id="logout"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="dashboard-header">
                <h1>Verify Product Authenticity</h1>
            </header>

            <div class="verify-product">
                <div class="verify-methods">
                    <div class="method" id="scanMethod">
                        <div class="method-icon">
                            <i class="fas fa-qrcode"></i>
                        </div>
                        <h3>Scan QR Code</h3>
                        <p>Scan the QR code on the product packaging</p>
                        <button class="btn-scan" id="startScanner">Start Scanner</button>
                    </div>

                    <div class="method" id="manualMethod">
                        <div class="method-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h3>Enter Code Manually</h3>
                        <p>Type the certification ID from the label</p>
                        <input type="text" id="certificationId" placeholder="AGT-XXXX-XXXXX">
                        <button class="btn-verify" id="verifyManual">Verify</button>
                    </div>
                </div>

                <div class="verification-result" id="verificationResult" style="display: none;">
                    <div class="result-header">
                        <h2>Verification Result</h2>
                        <div class="result-status valid" id="resultStatus">Valid Certification</div>
                    </div>

                    <div class="product-details">
                        <div class="product-image">
                            <img src="https://via.placeholder.com/300x300/f8f9fa/cccccc?text=Organic+Mango" alt="Organic Mango" id="productImage">
                        </div>
                        <div class="product-info">
                            <h3 id="productName">Organic Mango</h3>
                            <div class="info-item">
                                <span class="label">Certification ID:</span>
                                <span class="value" id="certId">AGT-2025-78945</span>
                            </div>
                            <div class="info-item">
                                <span class="label">Farm:</span>
                                <span class="value" id="farmName">Green Valley Organic Farm</span>
                            </div>
                            <div class="info-item">
                                <span class="label">Location:</span>
                                <span class="value" id="farmLocation">Rajshahi, Bangladesh</span>
                            </div>
                            <div class="info-item">
                                <span class="label">Certified Since:</span>
                                <span class="value" id="certifiedDate">15 May 2025</span>
                            </div>
                            <div class="info-item">
                                <span class="label">Expires:</span>
                                <span class="value" id="expiryDate">14 May 2026</span>
                            </div>
                            <div class="info-item">
                                <span class="label">Blockchain TX:</span>
                                <span class="value">
                                    <a href="#" id="blockchainLink" target="_blank">0x123...abc</a>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="verification-actions">
                        <button class="btn-secondary" id="shareVerification">
                            <i class="fas fa-share-alt"></i> Share Verification
                        </button>
                        <button class="btn-primary" id="verifyAnother">
                            Verify Another Product
                        </button>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- QR Scanner Modal -->
    <div class="modal" id="qrScannerModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>QR Code Scanner</h3>
                <button class="modal-close">&times;</button>
            </div>
            <div class="modal-body">
                <div class="scanner-container">
                    <div class="scanner-overlay"></div>
                    <div id="scannerPlaceholder" style="color: white; display: flex; align-items: center; justify-content: center; height: 100%;">
                        <p>Camera feed would appear here</p>
                    </div>
                </div>
                <p class="scan-instructions">Point your camera at the QR code on the product packaging</p>
            </div>
            <div class="modal-footer">
                <button class="btn-secondary" id="cancelScanner">Cancel</button>
                <button class="btn-primary" id="flashToggle">
                    <i class="fas fa-lightbulb"></i> Toggle Flash
                </button>
            </div>
        </div>
    </div>

    <script>
        // Sample product data
        const productDatabase = {
            'AGT-2025-78945': {
                name: 'Organic Mango',
                farm: 'Green Valley Organic Farm',
                location: 'Rajshahi, Bangladesh',
                certifiedDate: '15 May 2025',
                expiryDate: '14 May 2026',
                blockchainTx: '0x1234567890abcdef',
                image: 'https://via.placeholder.com/300x300/f8f9fa/cccccc?text=Organic+Mango',
                status: 'valid'
            },
            'AGT-2025-78946': {
                name: 'Organic Rice',
                farm: 'Sunrise Agro Farm',
                location: 'Dinajpur, Bangladesh',
                certifiedDate: '28 May 2025',
                expiryDate: '27 May 2026',
                blockchainTx: '0xabcdef1234567890',
                image: 'https://via.placeholder.com/300x300/f8f9fa/cccccc?text=Organic+Rice',
                status: 'valid'
            },
            'AGT-2025-78947': {
                name: 'Organic Tea',
                farm: 'Natural Harvest Farm',
                location: 'Sylhet, Bangladesh',
                certifiedDate: '2 Jun 2025',
                expiryDate: '1 Jun 2026',
                blockchainTx: '0x0987654321abcdef',
                image: 'https://via.placeholder.com/300x300/f8f9fa/cccccc?text=Organic+Tea',
                status: 'expired'
            }
        };

        // DOM Elements
        const startScannerBtn = document.getElementById('startScanner');
        const verifyManualBtn = document.getElementById('verifyManual');
        const certificationIdInput = document.getElementById('certificationId');
        const verificationResult = document.getElementById('verificationResult');
        const resultStatus = document.getElementById('resultStatus');
        const qrScannerModal = document.getElementById('qrScannerModal');
        const modalClose = document.querySelector('.modal-close');
        const cancelScanner = document.getElementById('cancelScanner');
        const verifyAnotherBtn = document.getElementById('verifyAnother');
        const shareVerificationBtn = document.getElementById('shareVerification');

        // Open QR scanner modal
        startScannerBtn.addEventListener('click', function() {
            qrScannerModal.style.display = 'flex';
            
            // In a real application, this would initialize the camera
            // For this example, we'll simulate a QR scan after a delay
            setTimeout(simulateQrScan, 2000);
        });

        // Close modal
        modalClose.addEventListener('click', function() {
            qrScannerModal.style.display = 'none';
        });

        cancelScanner.addEventListener('click', function() {
            qrScannerModal.style.display = 'none';
        });

        // Close modal when clicking outside
        window.addEventListener('click', function(event) {
            if (event.target === qrScannerModal) {
                qrScannerModal.style.display = 'none';
            }
        });

        // Manual verification
        verifyManualBtn.addEventListener('click', function() {
            const certId = certificationIdInput.value.trim();
            
            if (!certId) {
                alert('Please enter a certification ID');
                return;
            }
            
            verifyProduct(certId);
        });

        // Allow Enter key to trigger verification
        certificationIdInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                verifyManualBtn.click();
            }
        });

        // Verify another product
        verifyAnotherBtn.addEventListener('click', function() {
            verificationResult.style.display = 'none';
            certificationIdInput.value = '';
        });

        // Share verification
        shareVerificationBtn.addEventListener('click', function() {
            alert('Verification sharing feature would be implemented here');
            // In a real application, this would share the verification result
        });

        // Toggle flash (simulated)
        document.getElementById('flashToggle').addEventListener('click', function() {
            alert('Flash would be toggled here');
        });

        // Simulate QR code scan
        function simulateQrScan() {
            // Close the scanner modal
            qrScannerModal.style.display = 'none';
            
            // Simulate scanning a specific product
            const simulatedCertId = 'AGT-2025-78945';
            certificationIdInput.value = simulatedCertId;
            
            // Verify the product
            verifyProduct(simulatedCertId);
        }

        // Verify product function
        function verifyProduct(certId) {
            const product = productDatabase[certId];
            
            if (product) {
                // Update UI with product data
                document.getElementById('productName').textContent = product.name;
                document.getElementById('certId').textContent = certId;
                document.getElementById('farmName').textContent = product.farm;
                document.getElementById('farmLocation').textContent = product.location;
                document.getElementById('certifiedDate').textContent = product.certifiedDate;
                document.getElementById('expiryDate').textContent = product.expiryDate;
                document.getElementById('blockchainLink').href = `https://etherscan.io/tx/${product.blockchainTx}`;
                document.getElementById('productImage').src = product.image;
                
                // Update status
                if (product.status === 'valid') {
                    resultStatus.textContent = 'Valid Certification';
                    resultStatus.className = 'result-status valid';
                } else {
                    resultStatus.textContent = 'Expired Certification';
                    resultStatus.className = 'result-status invalid';
                }
                
                // Show verification result
                verificationResult.style.display = 'block';
                
                // Scroll to result
                verificationResult.scrollIntoView({ behavior: 'smooth' });
            } else {
                alert('Product not found. Please check the certification ID and try again.');
            }
        }

        // Logout functionality
        document.getElementById('logout').addEventListener('click', function(e) {
            e.preventDefault();
            if(confirm('Are you sure you want to logout?')) {
                alert('Logging out...');
                // In a real implementation, you would clear session and redirect
                // window.location.href = 'login.html';
            }
        });

        // Initialize the page
        console.log('AgroTrust Product Verification Page initialized');
    </script>
</body>
</html>