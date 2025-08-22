<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Funds | AgroTrust</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #2e7d32;
            --primary-light: #4caf50;
            --primary-dark: #1b5e20;
            --secondary-color: #ff9800;
            --text-color: #333;
            --text-light: #666;
            --bg-light: #f5f5f5;
            --border-color: #ddd;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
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
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }
        /* Sidebar */
        .sidebar {
            width: 280px;
            background-color: #2c3e50;
            color: white;
            padding: 20px 0;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            position: fixed;
            height: 100%;
            z-index: 100;
        }
        .profile {
            text-align: center;
            padding: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .profile img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid white;
            margin-bottom: 15px;
        }
        .profile h3 {
            margin-bottom: 5px;
            font-weight: 600;
        }
        .profile p {
            font-size: 0.85rem;
            opacity: 0.8;
        }
        .dashboard-nav ul {
            list-style: none;
            padding: 20px 0;
        }
        .dashboard-nav li {
            margin-bottom: 5px;
        }
        .dashboard-nav a {
            display: flex;
            align-items: center;
            padding: 12px 25px;
            color: white;
            text-decoration: none;
            transition: var(--transition);
            font-weight: 500;
        }
        .dashboard-nav a i {
            margin-right: 12px;
            width: 20px;
            text-align: center;
        }
        .dashboard-nav a:hover, .dashboard-nav .active a {
            background: rgba(255, 255, 255, 0.1);
            border-left: 4px solid var(--secondary-color);
        }
        .icon-dashboard:before { content: "\f0e4"; font-family: 'Font Awesome 5 Free'; font-weight: 900; }
        .icon-certificate:before { content: "\f0a3"; font-family: 'Font Awesome 5 Free'; font-weight: 900; }
        .icon-history:before { content: "\f1da"; font-family: 'Font Awesome 5 Free'; font-weight: 900; }
        .icon-payment:before { content: "\f09d"; font-family: 'Font Awesome 5 Free'; font-weight: 900; }
        .icon-settings:before { content: "\f013"; font-family: 'Font Awesome 5 Free'; font-weight: 900; }
        .icon-logout:before { content: "\f2f5"; font-family: 'Font Awesome 5 Free'; font-weight: 900; }
        
        /* Main Content */
        .main-content {
            flex: 1;
            padding: 20px 30px;
            margin-left: 280px;
            overflow-y: auto;
        }
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border-color);
        }
        .dashboard-header h1 { color: var(--primary-dark); font-weight: 700; }
        .wallet-balance {
            background: white;
            padding: 12px 20px;
            border-radius: 8px;
            box-shadow: var(--shadow);
            font-size: 1rem;
        }
        .wallet-balance strong { color: var(--primary-color); font-size: 1.1rem; }
        
        /* Add Funds Container */
        .add-funds-container {
            background: white;
            border-radius: 12px;
            box-shadow: var(--shadow);
            padding: 30px;
            margin-bottom: 30px;
        }
        .funding-options { display: flex; gap: 20px; margin-bottom: 30px; }
        .option-card {
            flex: 1; border: 2px solid var(--border-color);
            border-radius: 10px; padding: 25px 20px;
            text-align: center; cursor: pointer; transition: var(--transition);
        }
        .option-card:hover { border-color: var(--primary-light); transform: translateY(-5px); }
        .option-card.active { border-color: var(--primary-color); background: rgba(46, 125, 50, 0.05); position: relative; }
        .option-card.active::after {
            content: ''; position: absolute; top: -2px; right: -2px;
            width: 0; height: 0; border-top: 20px solid var(--primary-color);
            border-left: 20px solid transparent;
        }
        .option-card.active::before {
            content: '\f00c'; font-family: 'Font Awesome 5 Free'; font-weight: 900;
            position: absolute; top: -15px; right: 0; color: white; z-index: 1; font-size: 10px;
        }
        .option-icon { font-size: 2.5rem; color: var(--primary-color); margin-bottom: 15px; }
        .option-card h3 { margin-bottom: 10px; color: var(--primary-dark); }
        .option-card p { color: var(--text-light); font-size: 0.9rem; }
        
        /* Form Styles */
        .funding-form { margin-bottom: 25px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-color); }
        .input-with-suffix {
            display: flex; align-items: center; border: 1px solid var(--border-color); border-radius: 6px; overflow: hidden;
        }
        .input-with-suffix input { flex: 1; padding: 12px 15px; border: none; outline: none; font-size: 1rem; }
        .input-with-suffix span { padding: 0 15px; background: var(--bg-light); font-weight: 600; color: var(--primary-color); }
        .conversion-display { padding: 12px 15px; background: var(--bg-light); border-radius: 6px; border: 1px solid var(--border-color); }
        .conversion-display span { font-size: 1.2rem; font-weight: 700; color: var(--primary-color); display: block; margin-bottom: 5px; }
        .conversion-display small { color: var(--text-light); }
        .payment-methods { display: flex; gap: 15px; }
        .payment-method {
            flex: 1; border: 2px solid var(--border-color); border-radius: 8px; padding: 15px;
            background: white; cursor: pointer; transition: var(--transition); text-align: center;
        }
        .payment-method:hover { border-color: var(--primary-light); }
        .payment-method.active { border-color: var(--primary-color); background: rgba(46, 125, 50, 0.05); }
        .payment-method img { max-height: 30px; max-width: 100%; }
        
        .form-actions {
            display: flex; justify-content: flex-end; gap: 15px;
            margin-top: 20px; padding-top: 20px; border-top: 1px solid var(--border-color);
        }
        button {
            padding: 12px 25px; border: none; border-radius: 6px; font-weight: 600;
            cursor: pointer; transition: var(--transition); display: flex; align-items: center; gap: 8px;
        }
        .btn-secondary { background: #f1f1f1; color: var(--text-light); }
        .btn-secondary:hover { background: #e5e5e5; }
        .btn-primary { background: var(--primary-color); color: white; }
        .btn-primary:hover { background: var(--primary-dark); }
        
        /* Modal */
        .modal {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.5); z-index: 1000; align-items: center; justify-content: center;
        }
        .modal-content {
            background: white; border-radius: 12px; width: 90%; max-width: 500px; overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }
        .modal-header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 20px 25px; background: var(--primary-color); color: white;
        }
        .modal-header h3 { font-weight: 600; }
        .modal-close { background: none; border: none; color: white; font-size: 1.5rem; cursor: pointer; }
        .modal-body { padding: 25px; }
        
        /* Responsive */
        @media (max-width: 992px) {
            .dashboard-container { flex-direction: column; }
            .sidebar { width: 100%; padding: 10px 0; position: relative; height: auto; }
            .main-content { margin-left: 0; }
            .dashboard-nav ul { display: flex; overflow-x: auto; padding: 10px 0; }
            .dashboard-nav a { padding: 10px 15px; white-space: nowrap; }
        }
        @media (max-width: 768px) {
            .funding-options { flex-direction: column; }
            .payment-methods { flex-direction: column; }
            .dashboard-header { flex-direction: column; align-items: flex-start; gap: 15px; }
            .form-actions { flex-direction: column; }
            button { width: 100%; justify-content: center; }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="profile">
                <img src="../assets/user-avatar.png" alt="User Avatar">
                <h3>Farmer Rahman</h3>
                <p>Member since: Jan 2024</p>
            </div>
            <nav class="dashboard-nav">
                <ul>
                    <li><a href="../index.php"><i class="fas fa-home"></i> Home</a></li>   
                    <li><a href="dashboard.php"><i class="icon-dashboard"></i> Dashboard</a></li>
                    <li><a href="certification.php"><i class="icon-certificate"></i> New Certification</a></li>
                    <li><a href="certification-history.php"><i class="icon-history"></i> Certification History</a></li>
                    <li><a href="payments.php"><i class="icon-payment"></i> Payments</a></li>
                    <li><a href="settings.php"><i class="icon-settings"></i> Settings</a></li>
                    <li><a href="../index.php" id="logout"><i class="icon-logout"></i> Logout</a></li>
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="dashboard-header">
                <h1>Add Funds to Wallet</h1>
                <div class="wallet-balance">
                    <span>Current Balance:</span>
                    <strong>1,250 AGT (≈ ৳18,750)</strong>
                </div>
            </header>

            <div class="add-funds-container">
                <div class="funding-options">
                    <div class="option-card active" data-option="token">
                        <div class="option-icon"><i class="fas fa-coins"></i></div>
                        <h3>Buy AGT Tokens</h3>
                        <p>Purchase AgroTrust tokens for certification payments</p>
                    </div>
                    <div class="option-card" data-option="bdt">
                        <div class="option-icon"><i class="fas fa-money-bill-wave"></i></div>
                        <h3>Add BDT Balance</h3>
                        <p>Deposit BDT to pay for certifications directly</p>
                    </div>
                </div>

                <div class="funding-form" id="tokenForm">
                    <div class="form-group">
                        <label>Amount in AGT</label>
                        <div class="input-with-suffix">
                            <input type="number" id="agtAmount" min="10" value="100">
                            <span>AGT</span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Equivalent in BDT</label>
                        <div class="conversion-display">
                            <span id="bdtEquivalent">৳15,000</span>
                            <small>(1 AGT = ৳150)</small>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Payment Method</label>
                        <div class="payment-methods">
                            <button class="payment-method active" data-method="bkash">
                                <img src="../assets/bkash-icon.png" alt="bKash">
                            </button>
                            <button class="payment-method" data-method="nagad">
                                <img src="../assets/nagad-icon.png" alt="Nagad">
                            </button>
                            <button class="payment-method" data-method="bank">
                                <img src="../assets/bank-transfer-icon.png" alt="Bank Transfer">
                            </button>
                        </div>
                    </div>
                </div>

                <div class="funding-form" id="bdtForm" style="display: none;">
                    <!-- BDT form -->
                </div>

                <div class="form-actions">
                    <button class="btn-secondary"><i class="fas fa-times"></i> Cancel</button>
                    <button class="btn-primary" id="proceedPayment"><i class="fas fa-arrow-right"></i> Proceed to Payment</button>
                </div>
            </div>
        </main>
    </div>

    <!-- Payment Modal -->
    <div class="modal" id="paymentModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Complete Your Payment</h3>
                <button class="modal-close">&times;</button>
            </div>
            <div class="modal-body" id="paymentContent"></div>
        </div>
    </div>

    <script src="js/auth.js"></script>
    <script src="js/add-funds.js"></script>
</body>
</html>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fundingOptions = document.querySelectorAll('.option-card');
        const tokenForm = document.getElementById('tokenForm');
        const bdtForm = document.getElementById('bdtForm');
        const proceedButton = document.getElementById('proceedPayment');
        const paymentModal = document.getElementById('paymentModal');
        const paymentContent = document.getElementById('paymentContent');

        fundingOptions.forEach(option => {
            option.addEventListener('click', function() {
                fundingOptions.forEach(opt => opt.classList.remove('active'));
                this.classList.add('active');

                if (this.dataset.option === 'token') {
                    tokenForm.style.display = 'block';
                    bdtForm.style.display = 'none';
                } else {
                    tokenForm.style.display = 'none';
                    bdtForm.style.display = 'block';
                }
            });
        });

        proceedButton.addEventListener('click', function() {
            paymentContent.innerHTML = '<p>Processing your payment...</p>';
            paymentModal.style.display = 'flex';

            // Simulate payment processing
            setTimeout(() => {
                paymentContent.innerHTML = '<p>Payment successful! Your funds have been added.</p>';
            }, 2000);
        });

        document.querySelector('.modal-close').addEventListener('click', function() {
            paymentModal.style.display = 'none';
        });
    });