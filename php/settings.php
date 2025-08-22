<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings | AgroTrust</title>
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
            height: var(--header-height);
            background-color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .dashboard-header h1 {
            font-size: 24px;
            color: var(--dark);
        }

        /* Settings Tabs */
        .settings-tabs {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
        }

        .tab-header {
            display: flex;
            border-bottom: 1px solid #ddd;
            margin-bottom: 20px;
        }

        .tab-btn {
            padding: 12px 20px;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 16px;
            color: var(--gray);
            position: relative;
            transition: all 0.3s;
        }

        .tab-btn.active {
            color: var(--primary);
            font-weight: 500;
        }

        .tab-btn.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            height: 3px;
            background-color: var(--primary);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
            animation: fadeIn 0.5s;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* Forms */
        .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            flex: 1;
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
            justify-content: flex-end;
            gap: 10px;
            margin-top: 30px;
        }

        /* Buttons */
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-secondary {
            background-color: #bdc3c7;
            color: var(--dark);
        }

        .btn:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        /* Security, Notification, and Wallet Items */
        .security-item, .notification-item, .wallet-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            background-color: white;
            border-radius: 8px;
            margin-bottom: 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .security-info, .notification-info, .wallet-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .security-info i, .wallet-info i {
            font-size: 20px;
            color: var(--primary);
            width: 30px;
            text-align: center;
        }

        .security-info h3, .notification-info h3, .wallet-info h3 {
            font-size: 16px;
            margin-bottom: 5px;
            color: var(--dark);
        }

        .security-info p, .notification-info p, .wallet-info p {
            font-size: 14px;
            color: var(--gray);
        }

        .btn-change, .btn-view, .btn-manage, .btn-download, .btn-copy {
            padding: 8px 15px;
            background-color: var(--secondary);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
        }

        .btn-change:hover, .btn-view:hover, .btn-manage:hover, .btn-download:hover, .btn-copy:hover {
            opacity: 0.9;
        }

        /* Switch Toggle */
        .switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 24px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 24px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 16px;
            width: 16px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked + .slider {
            background-color: var(--primary);
        }

        input:checked + .slider:before {
            transform: translateX(26px);
        }

        /* Notification Settings */
        .notification-settings, .notification-methods {
            margin-bottom: 30px;
        }

        .notification-methods {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .method-item {
            display: flex;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .method-item:last-child {
            border-bottom: none;
        }

        .method-item i {
            width: 30px;
            color: var(--primary);
        }

        .method-item span {
            flex: 1;
        }

        /* Wallet Settings */
        .wallet-address {
            font-family: monospace;
            background-color: #f8f9fa;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 14px;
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

        .password-strength {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-top: 5px;
        }

        .strength-bar {
            height: 5px;
            flex: 1;
            background-color: #ddd;
            border-radius: 3px;
        }

        .strength-text {
            font-size: 12px;
            color: var(--gray);
            margin-left: 10px;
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
            
            .form-row {
                flex-direction: column;
                gap: 0;
            }
        }

        @media (max-width: 576px) {
            .tab-header {
                flex-wrap: wrap;
            }
            
            .tab-btn {
                flex: 1;
                min-width: 50%;
                text-align: center;
            }
            
            .security-item, .notification-item, .wallet-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .security-item > button, .security-item > label, 
            .notification-item > label, .wallet-item > button, 
            .wallet-item > label {
                align-self: flex-end;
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
                <h1>Account Settings</h1>
            </header>

            <div class="settings-tabs">
                <div class="tab-header">
                    <button class="tab-btn active" data-tab="profile">Profile</button>
                    <button class="tab-btn" data-tab="security">Security</button>
                    <button class="tab-btn" data-tab="notifications">Notifications</button>
                    <button class="tab-btn" data-tab="wallet">Wallet</button>
                </div>

                <div class="tab-content active" id="profileTab">
                    <form id="profileForm">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="firstName">First Name</label>
                                <input type="text" id="firstName" class="form-control" value="Rahman">
                            </div>
                            <div class="form-group">
                                <label for="lastName">Last Name</label>
                                <input type="text" id="lastName" class="form-control" value="Md.">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" class="form-control" value="farmer@example.com">
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" class="form-control" value="+880 1712 345678">
                        </div>

                        <div class="form-group">
                            <label for="address">Farm Address</label>
                            <textarea id="address" class="form-control" rows="3">123 Organic Farm Road, Rajshahi, Bangladesh</textarea>
                        </div>

                        <div class="form-group">
                            <label for="nid">NID Number</label>
                            <input type="text" id="nid" class="form-control" value="1234567890" readonly>
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn btn-secondary">Cancel</button>
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>

                <div class="tab-content" id="securityTab">
                    <div class="security-item">
                        <div class="security-info">
                            <i class="fas fa-lock"></i>
                            <div>
                                <h3>Password</h3>
                                <p>Last changed 3 months ago</p>
                            </div>
                        </div>
                        <button class="btn-change" id="changePasswordBtn">Change Password</button>
                    </div>

                    <div class="security-item">
                        <div class="security-info">
                            <i class="fas fa-mobile-alt"></i>
                            <div>
                                <h3>Two-Factor Authentication</h3>
                                <p>Add an extra layer of security</p>
                            </div>
                        </div>
                        <label class="switch">
                            <input type="checkbox">
                            <span class="slider"></span>
                        </label>
                    </div>

                    <div class="security-item">
                        <div class="security-info">
                            <i class="fas fa-shield-alt"></i>
                            <div>
                                <h3>Login Activity</h3>
                                <p>View recent account activity</p>
                            </div>
                        </div>
                        <button class="btn-view">View</button>
                    </div>

                    <div class="security-item">
                        <div class="security-info">
                            <i class="fas fa-user-lock"></i>
                            <div>
                                <h3>Connected Devices</h3>
                                <p>2 devices currently active</p>
                            </div>
                        </div>
                        <button class="btn-manage">Manage</button>
                    </div>
                </div>

                <div class="tab-content" id="notificationsTab">
                    <h2>Notification Preferences</h2>
                    <div class="notification-settings">
                        <div class="notification-item">
                            <div class="notification-info">
                                <h3>Certification Updates</h3>
                                <p>Get notified about your certification status</p>
                            </div>
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span class="slider"></span>
                            </label>
                        </div>

                        <div class="notification-item">
                            <div class="notification-info">
                                <h3>Payment Receipts</h3>
                                <p>Receive payment confirmations</p>
                            </div>
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span class="slider"></span>
                            </label>
                        </div>

                        <div class="notification-item">
                            <div class="notification-info">
                                <h3>Marketplace Updates</h3>
                                <p>News about organic product markets</p>
                            </div>
                            <label class="switch">
                                <input type="checkbox">
                                <span class="slider"></span>
                            </label>
                        </div>

                        <div class="notification-item">
                            <div class="notification-info">
                                <h3>System Announcements</h3>
                                <p>Important platform updates</p>
                            </div>
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span class="slider"></span>
                            </label>
                        </div>
                    </div>

                    <h2>Notification Methods</h2>
                    <div class="notification-methods">
                        <div class="method-item">
                            <i class="fas fa-envelope"></i>
                            <span>Email</span>
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span class="slider"></span>
                            </label>
                        </div>
                        <div class="method-item">
                            <i class="fas fa-sms"></i>
                            <span>SMS</span>
                            <label class="switch">
                                <input type="checkbox">
                                <span class="slider"></span>
                            </label>
                        </div>
                        <div class="method-item">
                            <i class="fas fa-bell"></i>
                            <span>Push Notifications</span>
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span class="slider"></span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="tab-content" id="walletTab">
                    <div class="wallet-settings">
                        <div class="wallet-item">
                            <div class="wallet-info">
                                <i class="fas fa-wallet"></i>
                                <div>
                                    <h3>Default Payment Method</h3>
                                    <p>AGT Tokens</p>
                                </div>
                            </div>
                            <button class="btn-change">Change</button>
                        </div>

                        <div class="wallet-item">
                            <div class="wallet-info">
                                <i class="fas fa-exchange-alt"></i>
                                <div>
                                    <h3>Auto-Convert Payments</h3>
                                    <p>Automatically convert BDT to AGT</p>
                                </div>
                            </div>
                            <label class="switch">
                                <input type="checkbox">
                                <span class="slider"></span>
                            </label>
                        </div>

                        <div class="wallet-item">
                            <div class="wallet-info">
                                <i class="fas fa-history"></i>
                                <div>
                                    <h3>Transaction History</h3>
                                    <p>Download your payment records</p>
                                </div>
                            </div>
                            <button class="btn-download">Download</button>
                        </div>

                        <div class="wallet-item">
                            <div class="wallet-info">
                                <i class="fas fa-coins"></i>
                                <div>
                                    <h3>Token Address</h3>
                                    <p class="wallet-address">0x123...abc</p>
                                </div>
                            </div>
                            <button class="btn-copy">Copy</button>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Change Password Modal -->
    <div class="modal" id="changePasswordModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Change Password</h3>
                <button class="modal-close">&times;</button>
            </div>
            <div class="modal-body">
                <form id="passwordForm">
                    <div class="form-group">
                        <label for="currentPassword">Current Password</label>
                        <input type="password" id="currentPassword" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="newPassword">New Password</label>
                        <input type="password" id="newPassword" class="form-control" required>
                        <div class="password-strength">
                            <span class="strength-bar"></span>
                            <span class="strength-bar"></span>
                            <span class="strength-bar"></span>
                            <span class="strength-text">Password strength</span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="confirmPassword">Confirm New Password</label>
                        <input type="password" id="confirmPassword" class="form-control" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" id="cancelPasswordChange">Cancel</button>
                <button class="btn btn-primary" id="updatePassword">Update Password</button>
            </div>
        </div>
    </div>

    <script>
        // Tab functionality
        document.querySelectorAll('.tab-btn').forEach(button => {
            button.addEventListener('click', () => {
                // Remove active class from all buttons
                document.querySelectorAll('.tab-btn').forEach(btn => {
                    btn.classList.remove('active');
                });
                
                // Add active class to clicked button
                button.classList.add('active');
                
                // Hide all tab contents
                document.querySelectorAll('.tab-content').forEach(content => {
                    content.classList.remove('active');
                });
                
                // Show the selected tab content
                const tabId = button.getAttribute('data-tab') + 'Tab';
                document.getElementById(tabId).classList.add('active');
            });
        });

        // Profile form submission
        document.getElementById('profileForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Profile updated successfully!');
        });

        // Cancel button in profile form
        document.querySelector('.btn-secondary').addEventListener('click', function() {
            if(confirm('Discard all changes?')) {
                document.getElementById('profileForm').reset();
            }
        });

        // Password modal functionality
        const changePasswordBtn = document.getElementById('changePasswordBtn');
        const changePasswordModal = document.getElementById('changePasswordModal');
        const modalClose = document.querySelector('.modal-close');
        const cancelPasswordChange = document.getElementById('cancelPasswordChange');

        changePasswordBtn.addEventListener('click', () => {
            changePasswordModal.style.display = 'flex';
        });

        modalClose.addEventListener('click', () => {
            changePasswordModal.style.display = 'none';
        });

        cancelPasswordChange.addEventListener('click', () => {
            changePasswordModal.style.display = 'none';
        });

        // Close modal when clicking outside
        window.addEventListener('click', (e) => {
            if (e.target === changePasswordModal) {
                changePasswordModal.style.display = 'none';
            }
        });

        // Password form submission
        document.getElementById('updatePassword').addEventListener('click', () => {
            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            
            if (newPassword !== confirmPassword) {
                alert('Passwords do not match!');
                return;
            }
            
            if (newPassword.length < 8) {
                alert('Password must be at least 8 characters long!');
                return;
            }
            
            alert('Password updated successfully!');
            changePasswordModal.style.display = 'none';
            document.getElementById('passwordForm').reset();
        });

        // Password strength indicator
        document.getElementById('newPassword').addEventListener('input', function() {
            const password = this.value;
            const strengthBars = document.querySelectorAll('.strength-bar');
            const strengthText = document.querySelector('.strength-text');
            
            // Reset bars
            strengthBars.forEach(bar => {
                bar.style.backgroundColor = '#ddd';
            });
            
            if (password.length === 0) {
                strengthText.textContent = 'Password strength';
                return;
            }
            
            // Very simple strength check
            let strength = 0;
            
            if (password.length >= 8) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^A-Za-z0-9]/.test(password)) strength++;
            
            // Update bars
            for (let i = 0; i < strength; i++) {
                if (i === 0) strengthBars[i].style.backgroundColor = '#e74c3c';
                if (i === 1) strengthBars[i].style.backgroundColor = '#f39c12';
                if (i === 2) strengthBars[i].style.backgroundColor = '#2ecc71';
                if (i === 3) strengthBars[i].style.backgroundColor = '#27ae60';
            }
            
            // Update text
            if (strength <= 1) strengthText.textContent = 'Weak';
            else if (strength <= 2) strengthText.textContent = 'Medium';
            else if (strength <= 3) strengthText.textContent = 'Strong';
            else strengthText.textContent = 'Very Strong';
        });

        // Copy wallet address
        document.querySelector('.btn-copy').addEventListener('click', function() {
            const address = document.querySelector('.wallet-address').textContent;
            navigator.clipboard.writeText(address).then(() => {
                const originalText = this.textContent;
                this.textContent = 'Copied!';
                setTimeout(() => {
                    this.textContent = originalText;
                }, 2000);
            });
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
        console.log('AgroTrust Settings Page initialized');
    </script>
</body>
</html>