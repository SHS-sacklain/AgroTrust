<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Certification | AgroTrust</title>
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

        .dashboard-nav li.active {
            background-color: #34495e;
            border-left: 4px solid var(--primary);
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
            margin-bottom: 20px;
        }

        /* Progress Steps */
        .cert-progress {
            display: flex;
            justify-content: space-between;
            position: relative;
            margin-bottom: 30px;
        }

        .cert-progress::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 0;
            right: 0;
            height: 3px;
            background-color: #ddd;
            z-index: 1;
        }

        .progress-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 2;
        }

        .progress-step span {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
            font-weight: bold;
            color: white;
            transition: all 0.3s;
        }

        .progress-step.active span {
            background-color: var(--primary);
        }

        .progress-step p {
            font-size: 14px;
            color: var(--gray);
        }

        .progress-step.active p {
            color: var(--dark);
            font-weight: 500;
        }

        /* Form Styles */
        .certification-form {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
        }

        .form-step {
            display: none;
            max-width: 800px;
            margin: 0 auto;
        }

        .form-step.active {
            display: block;
            animation: fadeIn 0.5s;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .form-step h2 {
            margin-bottom: 20px;
            color: var(--dark);
            font-size: 22px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 16px;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }

        .form-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }

        /* Buttons */
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-secondary {
            background-color: #bdc3c7;
            color: var(--dark);
        }

        .btn-next, .btn-submit {
            background-color: var(--primary);
            color: white;
        }

        .btn-prev {
            background-color: #bdc3c7;
            color: var(--dark);
        }

        .btn:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        /* Map Container */
        .map-container {
            border: 2px dashed #ddd;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            background-color: #f8f9fa;
            margin-bottom: 10px;
        }

        .btn-map {
            padding: 10px 20px;
            background-color: var(--secondary);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        /* Document Requirements */
        .document-requirements {
            margin-bottom: 30px;
        }

        .requirement {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .requirement i {
            color: var(--success);
        }

        /* Upload Sections */
        .upload-section {
            margin-bottom: 25px;
        }

        .upload-section label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
        }

        .upload-box {
            border: 2px dashed #ddd;
            border-radius: 8px;
            padding: 30px;
            text-align: center;
            background-color: #f8f9fa;
            position: relative;
            cursor: pointer;
            transition: all 0.3s;
        }

        .upload-box:hover {
            border-color: var(--primary);
        }

        .upload-box i {
            font-size: 40px;
            color: var(--gray);
            margin-bottom: 10px;
        }

        .upload-box input[type="file"] {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .upload-preview {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
        }

        .preview-item {
            width: 100px;
            height: 100px;
            border-radius: 4px;
            overflow: hidden;
            position: relative;
        }

        .preview-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .preview-item .remove-btn {
            position: absolute;
            top: 5px;
            right: 5px;
            background-color: var(--danger);
            color: white;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 12px;
        }

        /* Payment Summary */
        .payment-summary {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .payment-summary h3 {
            margin-bottom: 15px;
            color: var(--dark);
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .summary-item.total {
            font-weight: bold;
            font-size: 18px;
            border-bottom: none;
            color: var(--primary);
        }

        /* Payment Methods */
        .payment-methods {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .payment-methods h3 {
            margin-bottom: 15px;
            color: var(--dark);
        }

        .method-options {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .method-option {
            display: flex;
            align-items: center;
        }

        .method-option input[type="radio"] {
            margin-right: 10px;
        }

        .method-option label {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            flex: 1;
            cursor: pointer;
            transition: all 0.3s;
        }

        .method-option input[type="radio"]:checked + label {
            border-color: var(--primary);
            background-color: rgba(46, 204, 113, 0.1);
        }

        .method-option img {
            width: 30px;
            height: 30px;
            object-fit: contain;
        }

        .method-option small {
            margin-left: auto;
            color: var(--gray);
        }

        /* Terms Agreement */
        .terms-agreement {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 30px;
        }

        .terms-agreement input[type="checkbox"] {
            margin-top: 3px;
        }

        .terms-agreement a {
            color: var(--primary);
            text-decoration: none;
        }

        .terms-agreement a:hover {
            text-decoration: underline;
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
            max-width: 400px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            overflow: hidden;
        }

        .modal-body {
            padding: 40px 20px;
            text-align: center;
        }

        .payment-loader i {
            font-size: 40px;
            color: var(--primary);
            margin-bottom: 20px;
        }

        .payment-loader h3 {
            margin-bottom: 10px;
            color: var(--dark);
        }

        .payment-loader p {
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
            
            .cert-progress {
                flex-wrap: wrap;
                gap: 15px;
            }
            
            .cert-progress::before {
                display: none;
            }
        }

        @media (max-width: 576px) {
            .form-actions {
                flex-direction: column;
                gap: 10px;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
            
            .progress-step p {
                font-size: 12px;
                text-align: center;
            }
            
            .method-option label {
                flex-direction: column;
                text-align: center;
                gap: 5px;
            }
            
            .method-option small {
                margin-left: 0;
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
                <h1>New Organic Certification</h1>
                <div class="cert-progress">
                    <div class="progress-step active" data-step="1">
                        <span>1</span>
                        <p>Basic Info</p>
                    </div>
                    <div class="progress-step" data-step="2">
                        <span>2</span>
                        <p>Farm Details</p>
                    </div>
                    <div class="progress-step" data-step="3">
                        <span>3</span>
                        <p>Product Info</p>
                    </div>
                    <div class="progress-step" data-step="4">
                        <span>4</span>
                        <p>Documents</p>
                    </div>
                    <div class="progress-step" data-step="5">
                        <span>5</span>
                        <p>Payment</p>
                    </div>
                </div>
            </header>

            <form id="certificationForm" class="certification-form">
                <!-- Step 1: Basic Information -->
                <div class="form-step active" data-step="1">
                    <h2>Basic Information</h2>
                    <div class="form-group">
                        <label for="certificationType">Certification Type</label>
                        <select id="certificationType" class="form-control" required>
                            <option value="">Select Type</option>
                            <option value="crop">Crop Certification</option>
                            <option value="livestock">Livestock Certification</option>
                            <option value="processed">Processed Product</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="certificationStandard">Certification Standard</label>
                        <select id="certificationStandard" class="form-control" required>
                            <option value="">Select Standard</option>
                            <option value="usda">USDA Organic</option>
                            <option value="eu">EU Organic</option>
                            <option value="local">Bangladesh Organic</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="certificationDuration">Duration</label>
                        <select id="certificationDuration" class="form-control" required>
                            <option value="1">1 Year (৳18,000)</option>
                            <option value="2">2 Years (৳32,400)</option>
                            <option value="3">3 Years (৳45,000)</option>
                        </select>
                    </div>
                    <div class="form-actions">
                        <button type="button" class="btn btn-next" data-next="2">Next <i class="fas fa-arrow-right"></i></button>
                    </div>
                </div>

                <!-- Step 2: Farm Details -->
                <div class="form-step" data-step="2">
                    <h2>Farm Details</h2>
                    <div class="form-group">
                        <label for="farmName">Farm Name</label>
                        <input type="text" id="farmName" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="farmLocation">Farm Location</label>
                        <div class="map-container" id="farmMap">
                            <button type="button" id="selectLocation" class="btn-map">
                                <i class="fas fa-map-marker-alt"></i> Select on Map
                            </button>
                            <input type="hidden" id="latitude" name="latitude">
                            <input type="hidden" id="longitude" name="longitude">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="farmSize">Farm Size (acres)</label>
                        <input type="number" id="farmSize" class="form-control" min="0.1" step="0.1" required>
                    </div>
                    <div class="form-group">
                        <label for="farmingMethod">Primary Farming Method</label>
                        <select id="farmingMethod" class="form-control" required>
                            <option value="">Select Method</option>
                            <option value="organic">Organic</option>
                            <option value="permaculture">Permaculture</option>
                            <option value="biodynamic">Biodynamic</option>
                        </select>
                    </div>
                    <div class="form-actions">
                        <button type="button" class="btn btn-prev" data-prev="1"><i class="fas fa-arrow-left"></i> Previous</button>
                        <button type="button" class="btn btn-next" data-next="3">Next <i class="fas fa-arrow-right"></i></button>
                    </div>
                </div>

                <!-- Step 3: Product Information -->
                <div class="form-step" data-step="3">
                    <h2>Product Information</h2>
                    <div class="form-group">
                        <label for="productName">Product Name</label>
                        <input type="text" id="productName" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="productType">Product Type</label>
                        <select id="productType" class="form-control" required>
                            <option value="">Select Type</option>
                            <option value="vegetable">Vegetable</option>
                            <option value="fruit">Fruit</option>
                            <option value="grain">Grain</option>
                            <option value="spice">Spice</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="harvestDate">Expected Harvest Date</label>
                        <input type="date" id="harvestDate" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="expectedYield">Expected Yield (kg)</label>
                        <input type="number" id="expectedYield" class="form-control" min="1" required>
                    </div>
                    <div class="form-group">
                        <label for="organicPractices">Describe Your Organic Practices</label>
                        <textarea id="organicPractices" class="form-control" rows="5" required></textarea>
                    </div>
                    <div class="form-actions">
                        <button type="button" class="btn btn-prev" data-prev="2"><i class="fas fa-arrow-left"></i> Previous</button>
                        <button type="button" class="btn btn-next" data-next="4">Next <i class="fas fa-arrow-right"></i></button>
                    </div>
                </div>

                <!-- Step 4: Documents -->
                <div class="form-step" data-step="4">
                    <h2>Required Documents</h2>
                    <div class="document-requirements">
                        <div class="requirement">
                            <i class="fas fa-check-circle"></i>
                            <p>Farm photos (minimum 5 showing entire farm)</p>
                        </div>
                        <div class="requirement">
                            <i class="fas fa-check-circle"></i>
                            <p>Product photos (minimum 3 from different angles)</p>
                        </div>
                        <div class="requirement">
                            <i class="fas fa-check-circle"></i>
                            <p>Soil test report (PDF, max 5MB)</p>
                        </div>
                        <div class="requirement">
                            <i class="fas fa-check-circle"></i>
                            <p>Water test report (PDF, max 5MB)</p>
                        </div>
                    </div>

                    <div class="document-upload">
                        <div class="upload-section">
                            <label>Farm Photos</label>
                            <div class="upload-box" id="farmPhotosUpload">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <p>Drag & drop files or click to browse</p>
                                <input type="file" id="farmPhotos" multiple accept="image/*">
                            </div>
                            <div class="upload-preview" id="farmPhotosPreview"></div>
                        </div>

                        <div class="upload-section">
                            <label>Product Photos</label>
                            <div class="upload-box" id="productPhotosUpload">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <p>Drag & drop files or click to browse</p>
                                <input type="file" id="productPhotos" multiple accept="image/*">
                            </div>
                            <div class="upload-preview" id="productPhotosPreview"></div>
                        </div>

                        <div class="upload-section">
                            <label>Soil Test Report</label>
                            <div class="upload-box" id="soilReportUpload">
                                <i class="fas fa-file-pdf"></i>
                                <p>Upload PDF document</p>
                                <input type="file" id="soilReport" accept=".pdf">
                            </div>
                        </div>

                        <div class="upload-section">
                            <label>Water Test Report</label>
                            <div class="upload-box" id="waterReportUpload">
                                <i class="fas fa-file-pdf"></i>
                                <p>Upload PDF document</p>
                                <input type="file" id="waterReport" accept=".pdf">
                            </div>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="button" class="btn btn-prev" data-prev="3"><i class="fas fa-arrow-left"></i> Previous</button>
                        <button type="button" class="btn btn-next" data-next="5">Next <i class="fas fa-arrow-right"></i></button>
                    </div>
                </div>

                <!-- Step 5: Payment -->
                <div class="form-step" data-step="5">
                    <h2>Payment</h2>
                    <div class="payment-summary">
                        <h3>Certification Summary</h3>
                        <div class="summary-item">
                            <span>Certification Type:</span>
                            <span id="summaryType">-</span>
                        </div>
                        <div class="summary-item">
                            <span>Standard:</span>
                            <span id="summaryStandard">-</span>
                        </div>
                        <div class="summary-item">
                            <span>Duration:</span>
                            <span id="summaryDuration">-</span>
                        </div>
                        <div class="summary-item">
                            <span>Farm Size:</span>
                            <span id="summarySize">-</span>
                        </div>
                        <div class="summary-item total">
                            <span>Total Fee:</span>
                            <span id="summaryFee">৳0</span>
                        </div>
                    </div>

                    <div class="payment-methods">
                        <h3>Select Payment Method</h3>
                        <div class="method-options">
                            <div class="method-option">
                                <input type="radio" id="methodWallet" name="paymentMethod" value="wallet" checked>
                                <label for="methodWallet">
                                    <i class="fas fa-wallet"></i>
                                    <span>AgroTrust Wallet</span>
                                    <small>Balance: 1,250 AGT (৳18,750)</small>
                                </label>
                            </div>
                            <div class="method-option">
                                <input type="radio" id="methodBkash" name="paymentMethod" value="bkash">
                                <label for="methodBkash">
                                    <i class="fas fa-mobile-alt"></i>
                                    <span>bKash</span>
                                </label>
                            </div>
                            <div class="method-option">
                                <input type="radio" id="methodNagad" name="paymentMethod" value="nagad">
                                <label for="methodNagad">
                                    <i class="fas fa-mobile-alt"></i>
                                    <span>Nagad</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="terms-agreement">
                        <input type="checkbox" id="agreeTerms" required>
                        <label for="agreeTerms">
                            I certify that all information provided is accurate and agree to the 
                            <a href="#">Certification Terms</a> and <a href="#">Privacy Policy</a>
                        </label>
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn btn-prev" data-prev="4"><i class="fas fa-arrow-left"></i> Previous</button>
                        <button type="submit" class="btn btn-submit">
                            <i class="fas fa-lock"></i> Submit Application
                        </button>
                    </div>
                </div>
            </form>
        </main>
    </div>

    <!-- Payment Processing Modal -->
    <div class="modal" id="paymentProcessingModal">
        <div class="modal-content">
            <div class="modal-body">
                <div class="payment-loader">
                    <i class="fas fa-spinner fa-spin"></i>
                    <h3>Processing Payment</h3>
                    <p>Please wait while we secure your certification</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Form navigation functionality
        document.querySelectorAll('.btn-next').forEach(button => {
            button.addEventListener('click', () => {
                const currentStep = button.closest('.form-step');
                const nextStepNum = button.getAttribute('data-next');
                
                // Validate current step before proceeding
                if (validateStep(currentStep)) {
                    // Update progress steps
                    updateProgressSteps(nextStepNum);
                    
                    // Hide current step
                    currentStep.classList.remove('active');
                    
                    // Show next step
                    document.querySelector(`.form-step[data-step="${nextStepNum}"]`).classList.add('active');
                    
                    // Update summary if we're on the last step
                    if (nextStepNum === '5') {
                        updateSummary();
                    }
                }
            });
        });

        document.querySelectorAll('.btn-prev').forEach(button => {
            button.addEventListener('click', () => {
                const currentStep = button.closest('.form-step');
                const prevStepNum = button.getAttribute('data-prev');
                
                // Update progress steps
                updateProgressSteps(prevStepNum);
                
                // Hide current step
                currentStep.classList.remove('active');
                
                // Show previous step
                document.querySelector(`.form-step[data-step="${prevStepNum}"]`).classList.add('active');
            });
        });

        function updateProgressSteps(stepNum) {
            // Remove active class from all steps
            document.querySelectorAll('.progress-step').forEach(step => {
                step.classList.remove('active');
            });
            
            // Add active class to current and previous steps
            for (let i = 1; i <= stepNum; i++) {
                document.querySelector(`.progress-step[data-step="${i}"]`).classList.add('active');
            }
        }

        function validateStep(step) {
            const inputs = step.querySelectorAll('input[required], select[required], textarea[required]');
            let isValid = true;
            
            inputs.forEach(input => {
                if (!input.value) {
                    input.style.borderColor = 'var(--danger)';
                    isValid = false;
                    
                    // Reset border color when user starts typing
                    input.addEventListener('input', () => {
                        input.style.borderColor = '';
                    });
                }
            });
            
            return isValid;
        }

        function updateSummary() {
            // Update summary with form values
            document.getElementById('summaryType').textContent = 
                document.getElementById('certificationType').options[document.getElementById('certificationType').selectedIndex].text;
            
            document.getElementById('summaryStandard').textContent = 
                document.getElementById('certificationStandard').options[document.getElementById('certificationStandard').selectedIndex].text;
            
            document.getElementById('summaryDuration').textContent = 
                document.getElementById('certificationDuration').options[document.getElementById('certificationDuration').selectedIndex].text;
            
            document.getElementById('summarySize').textContent = 
                document.getElementById('farmSize').value ? document.getElementById('farmSize').value + ' acres' : '-';
            
            // Calculate fee based on duration
            const duration = document.getElementById('certificationDuration').value;
            let fee = 0;
            
            if (duration === '1') fee = 18000;
            else if (duration === '2') fee = 32400;
            else if (duration === '3') fee = 45000;
            
            document.getElementById('summaryFee').textContent = `৳${fee.toLocaleString()}`;
        }

        // File upload functionality
        document.querySelectorAll('.upload-box input[type="file"]').forEach(input => {
            input.addEventListener('change', function() {
                const previewId = this.id + 'Preview';
                const previewContainer = document.getElementById(previewId);
                
                if (previewContainer) {
                    previewContainer.innerHTML = '';
                    
                    if (this.files) {
                        Array.from(this.files).forEach(file => {
                            if (file.type.startsWith('image/')) {
                                const reader = new FileReader();
                                reader.onload = function(e) {
                                    const previewItem = document.createElement('div');
                                    previewItem.className = 'preview-item';
                                    previewItem.innerHTML = `
                                        <img src="${e.target.result}" alt="${file.name}">
                                        <div class="remove-btn">&times;</div>
                                    `;
                                    previewContainer.appendChild(previewItem);
                                    
                                    // Add remove functionality
                                    previewItem.querySelector('.remove-btn').addEventListener('click', function() {
                                        previewItem.remove();
                                    });
                                };
                                reader.readAsDataURL(file);
                            }
                        });
                    }
                }
                
                // For PDF files, just show the file name
                if (this.files && this.files[0] && this.files[0].type === 'application/pdf') {
                    const fileName = document.createElement('p');
                    fileName.textContent = this.files[0].name;
                    fileName.style.marginTop = '10px';
                    this.parentNode.appendChild(fileName);
                }
            });
        });

        // Map location selection (simulated)
        document.getElementById('selectLocation').addEventListener('click', function() {
            alert('Map location selection would open here. In a real application, this would integrate with a maps API.');
            document.getElementById('latitude').value = '23.8103';
            document.getElementById('longitude').value = '90.4125';
            this.innerHTML = '<i class="fas fa-check-circle"></i> Location Selected';
            this.style.backgroundColor = 'var(--success)';
        });

        // Form submission
        document.getElementById('certificationForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Show processing modal
            document.getElementById('paymentProcessingModal').style.display = 'flex';
            
            // Simulate payment processing
            setTimeout(() => {
                document.getElementById('paymentProcessingModal').style.display = 'none';
                alert('Certification application submitted successfully! Your application is now under review.');
                // In a real application, this would redirect to a confirmation page
            }, 3000);
        });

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
        console.log('AgroTrust Certification Page initialized');
    </script>
</body>
</html>