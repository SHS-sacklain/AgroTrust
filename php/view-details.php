<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certification Details | AgroTrust</title>
    <style>
        /* Global Styles */
        :root {
            --primary-color: #2ecc71;
            --secondary-color: #3498db;
            --dark-color: #2c3e50;
            --light-color: #ecf0f1;
            --danger-color: #e74c3c;
            --warning-color: #f39c12;
            --success-color: #27ae60;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }
        
        a {
            text-decoration: none;
            color: var(--secondary-color);
        }
        
        /* Dashboard Layout */
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background-color: var(--dark-color);
            color: white;
            padding: 20px 0;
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
            margin-bottom: 10px;
            border: 3px solid var(--secondary-color);
        }
        
        .profile h3 {
            margin: 5px 0;
            font-size: 18px;
        }
        
        .profile p {
            margin: 0;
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
        }
        
        .dashboard-nav li:hover {
            background-color: #34495e;
        }
        
        .dashboard-nav a {
            color: white;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .dashboard-nav i {
            width: 20px;
            text-align: center;
        }
        
        /* Main Content Styles */
        .main-content {
            flex: 1;
            padding: 20px;
        }
        
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .dashboard-header h1 {
            font-size: 24px;
            color: var(--dark-color);
        }
        
        .certificate-actions {
            display: flex;
            gap: 10px;
        }
        
        .btn-print, .btn-download {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-print {
            background-color: var(--dark-color);
            color: white;
        }
        
        .btn-download {
            background-color: var(--primary-color);
            color: white;
        }
        
        .btn-print:hover {
            background-color: #1a252f;
        }
        
        .btn-download:hover {
            background-color: #27ae60;
        }
        
        /* Certificate Details Styles */
        .certificate-details-container {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-bottom: 30px;
        }
        
        .certificate-header {
            text-align: center;
            margin-bottom: 30px;
            position: relative;
        }
        
        .cert-logo {
            height: 60px;
            margin-bottom: 15px;
        }
        
        .certificate-header h2 {
            color: var(--dark-color);
            margin-bottom: 10px;
        }
        
        .cert-status {
            position: absolute;
            top: 0;
            right: 0;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 14px;
        }
        
        .cert-status.approved {
            background-color: #d4edda;
            color: #155724;
        }
        
        .certificate-body {
            display: flex;
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .certificate-qr {
            flex: 0 0 200px;
            text-align: center;
        }
        
        .certificate-qr img {
            width: 150px;
            height: 150px;
            margin-bottom: 10px;
            border: 1px solid #eee;
            padding: 10px;
        }
        
        .certificate-qr p {
            font-size: 14px;
            color: #7f8c8d;
        }
        
        .certificate-info {
            flex: 1;
        }
        
        .info-row {
            display: flex;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px dashed #eee;
        }
        
        .info-row.full-width {
            flex-direction: column;
        }
        
        .info-label {
            font-weight: bold;
            width: 200px;
            color: #7f8c8d;
        }
        
        .info-value {
            flex: 1;
        }
        
        .product-image {
            flex: 0 0 250px;
        }
        
        .product-image img {
            width: 100%;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .certificate-footer {
            border-top: 2px solid #eee;
            padding-top: 20px;
        }
        
        .certificate-footer p {
            margin-bottom: 20px;
            color: #7f8c8d;
        }
        
        .signatures {
            display: flex;
            justify-content: flex-end;
        }
        
        .signature {
            text-align: center;
        }
        
        .signature img {
            height: 50px;
            margin-bottom: 5px;
        }
        
        .signature p {
            color: var(--dark-color);
            font-weight: bold;
        }
        
        /* Responsive Styles */
        @media (max-width: 992px) {
            .certificate-body {
                flex-direction: column;
            }
            
            .certificate-qr {
                margin: 0 auto;
            }
            
            .product-image {
                margin: 20px auto 0;
                max-width: 250px;
            }
        }
        
        @media (max-width: 768px) {
            .dashboard-container {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
            }
            
            .info-row {
                flex-direction: column;
            }
            
            .info-label {
                width: 100%;
                margin-bottom: 5px;
            }
        }
        
        @media (max-width: 576px) {
            .dashboard-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .certificate-actions {
                width: 100%;
                flex-direction: column;
            }
            
            .btn-print, .btn-download {
                justify-content: center;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <div class="profile">
                <img src="assets/user-avatar.png" alt="User Avatar">
                <h3>Farmer Rahman</h3>
                <p>Member since: Jan 2024</p>
            </div>
            <nav class="dashboard-nav">
                <ul>
                    <li><a href="index.php"><i class="icon-index"></i> Home </a></li>
                    <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="certification-history.php"><i class="fas fa-certificate"></i> My Certifications</a></li>
                    <li><a href="payments.php"><i class="fas fa-wallet"></i> Payments</a></li>
                    <li><a href="support.php"><i class="fas fa-headset"></i> Support</a></li>
                    <li><a href="../index.php" id="logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="dashboard-header">
                <h1>Certification Details</h1>
                <div class="certificate-actions">
                    <button class="btn-print" id="printBtn">
                        <i class="fas fa-print"></i> Print
                    </button>
                    <button class="btn-download" id="downloadBtn">
                        <i class="fas fa-download"></i> Download PDF
                    </button>
                </div>
            </header>

            <div class="certificate-details-container" id="certificateContainer">
                <div class="certificate-header">
                    <img src="assets/logob.png" alt="AgroTrust Logo" class="cert-logo">
                    <h2>Organic Product Certification</h2>
                    <div class="cert-status approved">Approved</div>
                </div>

                <div class="certificate-body">
                    <div class="certificate-qr">
                        <img src="assets/qr-icon.png" alt="QR Code">
                        <p>Scan to verify authenticity</p>
                    </div>

                    <div class="certificate-info">
                        <div class="info-row">
                            <span class="info-label">Certification ID:</span>
                            <span class="info-value">AGT-2025-78945</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Product Name:</span>
                            <span class="info-value">Organic Mango</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Farm Name:</span>
                            <span class="info-value">Green Valley Organic Farm</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Issued Date:</span>
                            <span class="info-value">15 May 2025</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Expiry Date:</span>
                            <span class="info-value">14 May 2026</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Blockchain Transaction:</span>
                            <span class="info-value">
                                <a href="#" target="_blank">0x123...abc (View on Explorer)</a>
                            </span>
                        </div>
                        <div class="info-row full-width">
                            <span class="info-label">Verification URL:</span>
                            <span class="info-value">https://agrotrust-bd.netlify.app/verify/AGT-2025-78945</span>
                        </div>
                    </div>

                    <div class="product-image">
                        <img src="assets/organic-mango.jpg" alt="Organic Mango">
                    </div>
                </div>

                <div class="certificate-footer">
                    <p>This certificate verifies that the above product meets AgroTrust's organic certification standards.</p>
                    <div class="signatures">
                        <div class="signature">
                            <img src="assets/logob.png" alt="Signature">
                            <p>AgroTrust Certification Team</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Print Certificate Functionality
        document.getElementById('printBtn').addEventListener('click', function() {
            const printContent = document.getElementById('certificateContainer').innerHTML;
            const originalContent = document.body.innerHTML;
            
            document.body.innerHTML = printContent;
            window.print();
            document.body.innerHTML = originalContent;
            window.location.reload();
        });

        // Download as PDF Functionality
        document.getElementById('downloadBtn').addEventListener('click', function() {
            alert('PDF download functionality would be implemented here with a library like jsPDF or browser print to PDF');
            // In a real implementation, you would use a library like jsPDF or html2pdf
            // This is just a placeholder for the functionality
        });

        // Logout Functionality
        document.getElementById('logout').addEventListener('click', function(e) {
            e.preventDefault();
            if(confirm('Are you sure you want to logout?')) {
                alert('Logging out...');
                // In a real implementation, you would clear session and redirect
                // window.location.href = 'login.html';
            }
        });
    </script>
</body>
</html>