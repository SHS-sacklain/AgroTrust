<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payments | AgroTrust</title>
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .dashboard-header h1 {
            font-size: 24px;
            color: var(--dark);
        }

        .dashboard-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        /* Buttons */
        .btn-primary {
            padding: 10px 20px;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        /* Wallet Summary */
        .wallet-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            padding: 20px;
        }

        .wallet-card {
            background-color: white;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            text-align: center;
        }

        .wallet-card h3 {
            color: var(--gray);
            font-size: 16px;
            margin-bottom: 15px;
        }

        .balance {
            display: flex;
            justify-content: center;
            align-items: baseline;
            gap: 5px;
            margin-bottom: 10px;
        }

        .amount {
            font-size: 32px;
            font-weight: bold;
            color: var(--dark);
        }

        .currency {
            font-size: 20px;
            color: var(--dark);
        }

        .equivalent {
            color: var(--gray);
            font-size: 14px;
        }

        /* Payment History */
        .payment-history {
            flex: 1;
            padding: 0 20px 20px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .section-header h2 {
            color: var(--dark);
            font-size: 20px;
        }

        .section-actions select {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: white;
        }

        /* Transactions Table */
        .transactions-table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }

        .transactions-table th {
            background-color: #f8f9fa;
            padding: 15px;
            text-align: left;
            font-weight: 500;
            color: var(--gray);
            border-bottom: 1px solid #eee;
        }

        .transactions-table td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        .transactions-table tr:last-child td {
            border-bottom: none;
        }

        .transactions-table tr:hover {
            background-color: #f8f9fa;
        }

        .debit {
            color: var(--danger);
            font-weight: 500;
        }

        .credit {
            color: var(--success);
            font-weight: 500;
        }

        .pending {
            color: var(--warning);
            font-weight: 500;
        }

        /* Status Badges */
        .status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .completed {
            background-color: #d4edda;
            color: #155724;
        }

        .pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .btn-receipt {
            color: var(--secondary);
            text-decoration: none;
            font-weight: 500;
            cursor: pointer;
        }

        .btn-receipt:hover {
            text-decoration: underline;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
        }

        .btn-prev, .btn-next {
            padding: 8px 16px;
            border: 1px solid #ddd;
            background-color: white;
            border-radius: 4px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-prev:disabled, .btn-next:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .btn-prev:hover:not(:disabled), .btn-next:hover:not(:disabled) {
            background-color: #f8f9fa;
        }

        .page-info {
            color: var(--gray);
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

        .btn-secondary {
            padding: 10px 20px;
            background-color: #bdc3c7;
            color: var(--dark);
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-secondary:hover {
            opacity: 0.9;
        }

        /* Funding Options */
        .funding-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
        }

        .funding-method {
            border: 2px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .funding-method.active {
            border-color: var(--primary);
            background-color: rgba(46, 204, 113, 0.1);
        }

        .funding-method i {
            font-size: 32px;
            color: var(--primary);
            margin-bottom: 10px;
        }

        .funding-method h4 {
            color: var(--dark);
            margin-bottom: 5px;
        }

        .funding-method p {
            color: var(--gray);
            font-size: 14px;
        }

        /* Funding Forms */
        .funding-form {
            display: none;
        }

        .funding-form.active {
            display: block;
            animation: fadeIn 0.5s;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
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

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }

        .form-group input[readonly] {
            background-color: #f8f9fa;
        }

        .payment-methods {
            display: flex;
            gap: 15px;
        }

        .payment-method {
            border: 2px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            flex: 1;
        }

        .payment-method input[type="radio"] {
            display: none;
        }

        .payment-method input[type="radio"]:checked + img {
            border-color: var(--primary);
        }

        .payment-method img {
            width: 60px;
            height: 40px;
            object-fit: contain;
            border: 2px solid transparent;
            border-radius: 4px;
            padding: 5px;
        }

        .payment-method input[type="radio"]:checked + img {
            border-color: var(--primary);
            background-color: rgba(46, 204, 113, 0.1);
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
            
            .funding-options {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .dashboard-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .section-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .transactions-table {
                display: block;
                overflow-x: auto;
            }
            
            .payment-methods {
                flex-direction: column;
            }
        }

        @media (max-width: 576px) {
            .wallet-summary {
                grid-template-columns: 1fr;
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
                <h1>Payment History</h1>
                <div class="dashboard-actions">
                    <button class="btn-primary" id="addFundsBtn">
                        <i class="fas fa-plus"></i> Add Funds
                    </button>
                </div>
            </header>

            <div class="wallet-summary">
                <div class="wallet-card">
                    <h3>AGT Token Balance</h3>
                    <div class="balance">
                        <span class="amount">1,250</span>
                        <span class="currency">AGT</span>
                    </div>
                    <div class="equivalent">
                        ≈ ৳18,750
                    </div>
                </div>
                <div class="wallet-card">
                    <h3>BDT Balance</h3>
                    <div class="balance">
                        <span class="amount">5,000</span>
                        <span class="currency">৳</span>
                    </div>
                    <div class="equivalent">
                        ≈ 333 AGT
                    </div>
                </div>
            </div>

            <div class="payment-history">
                <div class="section-header">
                    <h2>Recent Transactions</h2>
                    <div class="section-actions">
                        <select id="transactionFilter">
                            <option value="all">All Transactions</option>
                            <option value="certification">Certification Fees</option>
                            <option value="deposit">Deposits</option>
                            <option value="withdrawal">Withdrawals</option>
                        </select>
                    </div>
                </div>

                <table class="transactions-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Description</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr data-type="certification">
                            <td>15 May 2025</td>
                            <td>Organic Mango Certification</td>
                            <td class="debit">- ৳18,000</td>
                            <td><span class="status completed">Completed</span></td>
                            <td><a href="#" class="btn-receipt" data-id="txn-001">View Receipt</a></td>
                        </tr>
                        <tr data-type="deposit">
                            <td>10 May 2025</td>
                            <td>Wallet Top-up (bKash)</td>
                            <td class="credit">+ ৳20,000</td>
                            <td><span class="status completed">Completed</span></td>
                            <td><a href="#" class="btn-receipt" data-id="txn-002">View Receipt</a></td>
                        </tr>
                        <tr data-type="certification">
                            <td>28 Apr 2025</td>
                            <td>Organic Rice Certification</td>
                            <td class="pending">- ৳18,000</td>
                            <td><span class="status pending">Pending</span></td>
                            <td><a href="#" class="btn-receipt" data-id="txn-003">View Details</a></td>
                        </tr>
                        <tr data-type="deposit">
                            <td>15 Apr 2025</td>
                            <td>AGT Token Purchase</td>
                            <td class="debit">- ৳15,000</td>
                            <td><span class="status completed">Completed</span></td>
                            <td><a href="#" class="btn-receipt" data-id="txn-004">View Receipt</a></td>
                        </tr>
                    </tbody>
                </table>

                <div class="pagination">
                    <button class="btn-prev" id="prevPage" disabled>
                        <i class="fas fa-chevron-left"></i> Previous
                    </button>
                    <span class="page-info" id="pageInfo">Page 1 of 2</span>
                    <button class="btn-next" id="nextPage">
                        Next <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </main>
    </div>

    <!-- Add Funds Modal -->
    <div class="modal" id="addFundsModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Add Funds to Wallet</h3>
                <button class="modal-close">&times;</button>
            </div>
            <div class="modal-body">
                <div class="funding-options">
                    <div class="funding-method active" data-method="token">
                        <i class="fas fa-coins"></i>
                        <h4>Buy AGT Tokens</h4>
                        <p>Purchase AgroTrust tokens for certification payments</p>
                    </div>
                    <div class="funding-method" data-method="bdt">
                        <i class="fas fa-money-bill-wave"></i>
                        <h4>Add BDT Balance</h4>
                        <p>Deposit BDT to your wallet for payments</p>
                    </div>
                </div>

                <div class="funding-form active" id="tokenForm">
                    <div class="form-group">
                        <label>Amount in AGT</label>
                        <input type="number" id="agtAmount" placeholder="100" min="1" value="100">
                    </div>
                    <div class="form-group">
                        <label>Equivalent in BDT</label>
                        <input type="text" id="bdtEquivalent" placeholder="৳15,000" readonly>
                    </div>
                    <div class="form-group">
                        <label>Payment Method</label>
                        <div class="payment-methods">
                            <label class="payment-method">
                                <input type="radio" name="tokenPayment" value="bkash" checked>
                                <img src="https://via.placeholder.com/60x40/007bff/ffffff?text=bKash" alt="bKash">
                            </label>
                            <label class="payment-method">
                                <input type="radio" name="tokenPayment" value="nagad">
                                <img src="https://via.placeholder.com/60x40/28a745/ffffff?text=Nagad" alt="Nagad">
                            </label>
                            <label class="payment-method">
                                <input type="radio" name="tokenPayment" value="bank">
                                <img src="https://via.placeholder.com/60x40/6f42c1/ffffff?text=Bank" alt="Bank Transfer">
                            </label>
                        </div>
                    </div>
                </div>

                <div class="funding-form" id="bdtForm">
                    <div class="form-group">
                        <label>Amount in BDT</label>
                        <input type="number" id="bdtAmount" placeholder="1000" min="10" value="1000">
                    </div>
                    <div class="form-group">
                        <label>Payment Method</label>
                        <div class="payment-methods">
                            <label class="payment-method">
                                <input type="radio" name="bdtPayment" value="bkash" checked>
                                <img src="https://via.placeholder.com/60x40/007bff/ffffff?text=bKash" alt="bKash">
                            </label>
                            <label class="payment-method">
                                <input type="radio" name="bdtPayment" value="nagad">
                                <img src="https://via.placeholder.com/60x40/28a745/ffffff?text=Nagad" alt="Nagad">
                            </label>
                            <label class="payment-method">
                                <input type="radio" name="bdtPayment" value="rocket">
                                <img src="https://via.placeholder.com/60x40/fd7e14/ffffff?text=Rocket" alt="Rocket">
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-secondary" id="cancelFunding">Cancel</button>
                <button class="btn-primary" id="proceedPayment">Proceed to Payment</button>
            </div>
        </div>
    </div>

    <script>
        // AGT to BDT conversion rate (1 AGT = 15 BDT)
        const AGT_TO_BDT_RATE = 15;
        
        // Open add funds modal
        document.getElementById('addFundsBtn').addEventListener('click', function() {
            document.getElementById('addFundsModal').style.display = 'flex';
        });

        // Close modal
        document.querySelector('.modal-close').addEventListener('click', function() {
            document.getElementById('addFundsModal').style.display = 'none';
        });

        document.getElementById('cancelFunding').addEventListener('click', function() {
            document.getElementById('addFundsModal').style.display = 'none';
        });

        // Close modal when clicking outside
        window.addEventListener('click', function(event) {
            const modal = document.getElementById('addFundsModal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        });

        // Switch between funding methods
        document.querySelectorAll('.funding-method').forEach(method => {
            method.addEventListener('click', function() {
                // Remove active class from all methods
                document.querySelectorAll('.funding-method').forEach(m => {
                    m.classList.remove('active');
                });
                
                // Add active class to clicked method
                this.classList.add('active');
                
                // Show the corresponding form
                const methodType = this.getAttribute('data-method');
                document.querySelectorAll('.funding-form').forEach(form => {
                    form.classList.remove('active');
                });
                
                document.getElementById(methodType + 'Form').classList.add('active');
            });
        });

        // AGT to BDT conversion
        document.getElementById('agtAmount').addEventListener('input', function() {
            const agtAmount = parseFloat(this.value) || 0;
            const bdtEquivalent = agtAmount * AGT_TO_BDT_RATE;
            document.getElementById('bdtEquivalent').value = `৳${bdtEquivalent.toLocaleString()}`;
        });

        // Proceed to payment
        document.getElementById('proceedPayment').addEventListener('click', function() {
            const activeMethod = document.querySelector('.funding-method.active').getAttribute('data-method');
            
            if (activeMethod === 'token') {
                const agtAmount = document.getElementById('agtAmount').value;
                const paymentMethod = document.querySelector('input[name="tokenPayment"]:checked').value;
                
                if (!agtAmount || agtAmount < 1) {
                    alert('Please enter a valid AGT amount');
                    return;
                }
                
                alert(`Processing payment for ${agtAmount} AGT via ${paymentMethod.toUpperCase()}`);
                
            } else if (activeMethod === 'bdt') {
                const bdtAmount = document.getElementById('bdtAmount').value;
                const paymentMethod = document.querySelector('input[name="bdtPayment"]:checked').value;
                
                if (!bdtAmount || bdtAmount < 10) {
                    alert('Minimum deposit amount is ৳10');
                    return;
                }
                
                alert(`Processing payment for ৳${bdtAmount} via ${paymentMethod.toUpperCase()}`);
            }
            
            // Close modal after processing
            document.getElementById('addFundsModal').style.display = 'none';
        });

        // Transaction filtering
        document.getElementById('transactionFilter').addEventListener('change', function() {
            const filterValue = this.value;
            const transactions = document.querySelectorAll('.transactions-table tbody tr');
            
            transactions.forEach(transaction => {
                if (filterValue === 'all') {
                    transaction.style.display = 'table-row';
                } else {
                    const transactionType = transaction.getAttribute('data-type');
                    transaction.style.display = transactionType === filterValue ? 'table-row' : 'none';
                }
            });
        });

        // View receipt/details
        document.querySelectorAll('.btn-receipt').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const transactionId = this.getAttribute('data-id');
                alert(`Viewing details for transaction: ${transactionId}`);
                // In a real application, this would open a modal with transaction details
            });
        });

        // Pagination
        let currentPage = 1;
        const totalPages = 2;
        
        document.getElementById('nextPage').addEventListener('click', function() {
            if (currentPage < totalPages) {
                currentPage++;
                updatePagination();
            }
        });
        
        document.getElementById('prevPage').addEventListener('click', function() {
            if (currentPage > 1) {
                currentPage--;
                updatePagination();
            }
        });
        
        function updatePagination() {
            document.getElementById('pageInfo').textContent = `Page ${currentPage} of ${totalPages}`;
            document.getElementById('prevPage').disabled = currentPage === 1;
            document.getElementById('nextPage').disabled = currentPage === totalPages;
            
            // In a real application, this would load the appropriate page of transactions
            alert(`Loading page ${currentPage} of transactions...`);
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

        // Initialize AGT to BDT conversion
        document.getElementById('agtAmount').dispatchEvent(new Event('input'));

        // Initialize the page
        console.log('AgroTrust Payments Page initialized');
    </script>
</body>
</html>