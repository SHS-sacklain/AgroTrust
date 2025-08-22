


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard | AgroTrust</title>
    <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="profile">
                <img src="../assets/user-avatar.png" alt="User Avatar">
                <h3>Farmer Rahman</h3>
                <p>Member since: Jan 2024</p>
            </div>
            <nav class="dashboard-nav">
                <ul>
                    <li><a href="../index.php"><i class="icon-index"></i> Home </a></li>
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
                <h1>Dashboard</h1>
                <div class="notification-bell">
                    <i class="icon-bell"></i>
                    <span class="notification-count">3</span>
                </div>
            </header>

            <div class="stats-cards">
                <div class="stat-card">
                    <h3>Active Certifications</h3>
                    <p class="stat-value">5</p>
                    <p class="stat-change">+2 from last month</p>
                </div>
                <div class="stat-card">
                    <h3>Pending Applications</h3>
                    <p class="stat-value">2</p>
                    <a href="#" class="stat-link">View Details</a>
                </div>
                <div class="stat-card">
                    <h3>Wallet Balance</h3>
                    <p class="stat-value">1,250 <span class="token-symbol">AGT</span></p>
                    <p class="stat-conversion">≈ ৳18,750</p>
                </div>
            </div>

            <section class="recent-certifications">
                <h2>Recent Certifications</h2>
                <div class="certification-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Certification ID</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Organic Mango</td>
                                <td>AGT-2025-78945</td>
                                <td><span class="status-badge approved">Approved</span></td>
                                <td>15 May 2025</td>
                                <td><button class="btn-view">View</button></td>
                            </tr>
                            <tr>
                                <td>Organic Rice</td>
                                <td>AGT-2025-78946</td>
                                <td><span class="status-badge pending">Pending</span></td>
                                <td>28 May 2025</td>
                                <td><button class="btn-view">View</button></td>
                            </tr>
                            <tr>
                                <td>Organic Tea</td>
                                <td>AGT-2025-78947</td>
                                <td><span class="status-badge inspection">Inspection Scheduled</span></td>
                                <td>2 Jun 2025</td>
                                <td><button class="btn-view">View</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="quick-actions">
                <h2>Quick Actions</h2>
                <div class="action-buttons">
                    <a href="certification.php" class="action-btn">
                        <i class="icon-add-cert"></i>
                        <span>New Certification</span>
                    </a>
                    <a href="verify-product.php" class="action-btn">
                        <i class="icon-qr"></i>
                        <span>Verify Product</span>
                    </a>
                    <a href="add-funds.php" class="action-btn">
                        <i class="icon-wallet"></i>
                        <span>Add Funds</span>
                    </a>
                    <a href="support.php" class="action-btn">
                        <i class="icon-support"></i>
                        <span>Support</span>
                    </a>
                </div>
            </section>
        </main>
    </div>


    <script src="js/dashboard.js"></script>
</body>
</html>