
<?php
require_once 'includes/config.php';
require_once 'includes/auth_functions.php';

// Verify admin authentication
$auth = requireAdminAuth();
$admin = $auth->getCurrentAdmin();

// Log page view
$auth->logAction($admin['id'], 'view_page', 'admin_dashboard', null, null, 'Dashboard');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgroTrust Admin Dashboard</title>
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

        .sidebar-header {
            text-align: center;
            padding: 20px;
            border-bottom: 1px solid #34495e;
        }

        .sidebar-header h2 {
            color: white;
            font-size: 22px;
        }

        .admin-nav ul {
            list-style: none;
            padding: 0;
            margin: 20px 0;
        }

        .admin-nav li {
            padding: 12px 20px;
            cursor: pointer;
            transition: background-color 0.3s;
            display: flex;
            align-items: center;
        }

        .admin-nav li.active {
            background-color: #34495e;
            border-left: 4px solid var(--primary);
        }

        .admin-nav li:hover {
            background-color: #34495e;
        }

        .admin-nav a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
        }

        .admin-nav i {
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

        .header-left h1 {
            font-size: 24px;
            color: var(--dark);
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .notification-bell {
            position: relative;
            cursor: pointer;
            font-size: 20px;
        }

        .notification-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: var(--danger);
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--secondary);
        }

        /* Content Area */
        .content-area {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
        }

        .page {
            display: none;
        }

        .page.active {
            display: block;
        }

        /* Stats Cards */
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .stat-card h3 {
            margin-top: 0;
            color: var(--gray);
            font-size: 14px;
        }

        .stat-value {
            font-size: 28px;
            font-weight: bold;
            margin: 10px 0;
        }

        .stat-change {
            color: var(--success);
            font-size: 12px;
            margin: 0;
        }

        /* Tables */
        .data-table {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 30px;
            overflow-x: auto;
        }

        .data-table h2 {
            margin-top: 0;
            margin-bottom: 20px;
            color: var(--dark);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 12px;
            background-color: #f8f9fa;
            color: var(--gray);
            font-weight: normal;
            border-bottom: 1px solid #eee;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background-color: #f8f9fa;
        }

        /* Status Badges */
        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }

        .approved {
            background-color: #d4edda;
            color: #155724;
        }

        .pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .rejected {
            background-color: #f8d7da;
            color: #721c24;
        }

        /* Buttons */
        .btn {
            padding: 8px 16px;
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
            background-color: var(--secondary);
            color: white;
        }

        .btn-danger {
            background-color: var(--danger);
            color: white;
        }

        .btn:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        /* Forms */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }

        /* Cards */
        .card {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .card-title {
            font-size: 18px;
            color: var(--dark);
        }

        /* Responsive */
        @media (max-width: 992px) {
            .sidebar {
                width: 70px;
            }
            
            .sidebar-header h2, .admin-nav span {
                display: none;
            }
            
            .admin-nav li {
                justify-content: center;
            }
            
            .stats-cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 576px) {
            .stats-cards {
                grid-template-columns: 1fr;
            }
            
            .header-right .user-name {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>AgroTrust Admin</h2>
            </div>
            <nav class="admin-nav">
                <ul>
                    <li><a href="../index.php"><i class="fas fa-home"></i> <span>Home</span></a></li> 
                    <li class="active" data-page="dashboard"><a href="deshboard.php"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a></li>
                    <li data-page="certifications"><a href="certification.php"><i class="fas fa-certificate"></i> <span>Certifications</span></a></li>
                    <li data-page="farmers"><a href="#"><i class="fas fa-user-tie"></i> <span>Farmers</span></a></li>
                    <li data-page="inspections"><a href="#"><i class="fas fa-search"></i> <span>Inspections</span></a></li>
                    <li data-page="payments"><a href="#"><i class="fas fa-wallet"></i> <span>Payments</span></a></li>
                    <li data-page="disputes"><a href="#"><i class="fas fa-exclamation-triangle"></i> <span>Disputes</span></a></li>
                    <li data-page="reports"><a href="#"><i class="fas fa-chart-bar"></i> <span>Reports</span></a></li>
                    <li data-page="settings"><a href="#"><i class="fas fa-cog"></i> <span>System Settings</span></a></li>
                    <li><a href="#" id="logout"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="dashboard-header">
                <div class="header-left">
                    <h1>Admin Dashboard</h1>
                </div>
                <div class="header-right">
                    <div class="notification-bell">
                        <i class="fas fa-bell"></i>
                        <span class="notification-count">3</span>
                    </div>
                    <div class="user-profile">
                        <img src="https://ui-avatars.com/api/?name=Admin+User&background=3498db&color=fff" alt="Admin Avatar" class="user-avatar">
                        <span class="user-name">Admin User</span>
                    </div>
                </div>
            </header>

            <div class="content-area">
                <!-- Dashboard Page -->
                <div class="page active" id="dashboard">
                    <div class="stats-cards">
                        <div class="stat-card">
                            <h3>Total Certifications</h3>
                            <p class="stat-value">1,245</p>
                            <p class="stat-change">+15% from last month</p>
                        </div>
                        <div class="stat-card">
                            <h3>Registered Farmers</h3>
                            <p class="stat-value">856</p>
                            <p class="stat-change">+8% from last month</p>
                        </div>
                        <div class="stat-card">
                            <h3>Pending Inspections</h3>
                            <p class="stat-value">42</p>
                            <p class="stat-change">-5% from last month</p>
                        </div>
                        <div class="stat-card">
                            <h3>Revenue</h3>
                            <p class="stat-value">৳245,800</p>
                            <p class="stat-change">+12% from last month</p>
                        </div>
                    </div>

                    <div class="data-table">
                        <h2>Recent Activities</h2>
                        <table>
                            <thead>
                                <tr>
                                    <th>Activity</th>
                                    <th>User</th>
                                    <th>Time</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>New certification application</td>
                                    <td>Farmer Rahman</td>
                                    <td>10 minutes ago</td>
                                    <td><span class="status-badge pending">Pending</span></td>
                                </tr>
                                <tr>
                                    <td>Payment received</td>
                                    <td>Farmer Akhtar</td>
                                    <td>2 hours ago</td>
                                    <td><span class="status-badge approved">Completed</span></td>
                                </tr>
                                <tr>
                                    <td>Inspection scheduled</td>
                                    <td>Inspector Hasan</td>
                                    <td>5 hours ago</td>
                                    <td><span class="status-badge approved">Scheduled</span></td>
                                </tr>
                                <tr>
                                    <td>Dispute reported</td>
                                    <td>Farmer Jabbar</td>
                                    <td>1 day ago</td>
                                    <td><span class="status-badge pending">Under Review</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Certifications Page -->
                <div class="page" id="certifications">
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Certification Management</h2>
                            <button class="btn btn-primary">Add New Certification</button>
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control" placeholder="Search certifications...">
                        </div>
                    </div>

                    <div class="data-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Product</th>
                                    <th>Farmer</th>
                                    <th>Status</th>
                                    <th>Issue Date</th>
                                    <th>Expiry Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>AGT-2025-78945</td>
                                    <td>Organic Mango</td>
                                    <td>Farmer Rahman</td>
                                    <td><span class="status-badge approved">Approved</span></td>
                                    <td>15 May 2025</td>
                                    <td>14 May 2026</td>
                                    <td>
                                        <button class="btn btn-secondary">View</button>
                                        <button class="btn btn-primary">Edit</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>AGT-2025-78946</td>
                                    <td>Organic Rice</td>
                                    <td>Farmer Akhtar</td>
                                    <td><span class="status-badge pending">Pending</span></td>
                                    <td>28 May 2025</td>
                                    <td>27 May 2026</td>
                                    <td>
                                        <button class="btn btn-secondary">View</button>
                                        <button class="btn btn-primary">Edit</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>AGT-2025-78947</td>
                                    <td>Organic Tea</td>
                                    <td>Farmer Jabbar</td>
                                    <td><span class="status-badge rejected">Rejected</span></td>
                                    <td>2 Jun 2025</td>
                                    <td>1 Jun 2026</td>
                                    <td>
                                        <button class="btn btn-secondary">View</button>
                                        <button class="btn btn-primary">Edit</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Farmers Page -->
                <div class="page" id="farmers">
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Farmer Management</h2>
                            <button class="btn btn-primary">Add New Farmer</button>
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control" placeholder="Search farmers...">
                        </div>
                    </div>

                    <div class="data-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Location</th>
                                    <th>Products</th>
                                    <th>Status</th>
                                    <th>Join Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>F1001</td>
                                    <td>Farmer Rahman</td>
                                    <td>Rajshahi</td>
                                    <td>Mango, Rice</td>
                                    <td><span class="status-badge approved">Active</span></td>
                                    <td>15 Jan 2024</td>
                                    <td>
                                        <button class="btn btn-secondary">View</button>
                                        <button class="btn btn-primary">Edit</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>F1002</td>
                                    <td>Farmer Akhtar</td>
                                    <td>Dinajpur</td>
                                    <td>Rice, Wheat</td>
                                    <td><span class="status-badge approved">Active</span></td>
                                    <td>20 Feb 2024</td>
                                    <td>
                                        <button class="btn btn-secondary">View</button>
                                        <button class="btn btn-primary">Edit</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>F1003</td>
                                    <td>Farmer Jabbar</td>
                                    <td>Sylhet</td>
                                    <td>Tea, Ginger</td>
                                    <td><span class="status-badge pending">Pending</span></td>
                                    <td>5 Mar 2024</td>
                                    <td>
                                        <button class="btn btn-secondary">View</button>
                                        <button class="btn btn-primary">Edit</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Inspections Page -->
                <div class="page" id="inspections">
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Inspection Management</h2>
                            <button class="btn btn-primary">Schedule Inspection</button>
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control" placeholder="Search inspections...">
                        </div>
                    </div>

                    <div class="data-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Farm</th>
                                    <th>Inspector</th>
                                    <th>Scheduled Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>INS-0525</td>
                                    <td>Green Valley Organic Farm</td>
                                    <td>Inspector Hasan</td>
                                    <td>15 Jun 2025</td>
                                    <td><span class="status-badge pending">Scheduled</span></td>
                                    <td>
                                        <button class="btn btn-secondary">View</button>
                                        <button class="btn btn-primary">Reschedule</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>INS-0526</td>
                                    <td>Sunrise Agro Farm</td>
                                    <td>Inspector Rahman</td>
                                    <td>18 Jun 2025</td>
                                    <td><span class="status-badge pending">Scheduled</span></td>
                                    <td>
                                        <button class="btn btn-secondary">View</button>
                                        <button class="btn btn-primary">Reschedule</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>INS-0524</td>
                                    <td>Natural Harvest Farm</td>
                                    <td>Inspector Akhtar</td>
                                    <td>10 Jun 2025</td>
                                    <td><span class="status-badge approved">Completed</span></td>
                                    <td>
                                        <button class="btn btn-secondary">View Report</button>
                                        <button class="btn btn-primary">Edit</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Payments Page -->
                <div class="page" id="payments">
                    <div class="stats-cards">
                        <div class="stat-card">
                            <h3>Total Revenue</h3>
                            <p class="stat-value">৳1,245,800</p>
                            <p class="stat-change">+12% from last month</p>
                        </div>
                        <div class="stat-card">
                            <h3>Pending Payments</h3>
                            <p class="stat-value">৳42,500</p>
                            <p class="stat-change">-5% from last month</p>
                        </div>
                        <div class="stat-card">
                            <h3>Average Transaction</h3>
                            <p class="stat-value">৳2,450</p>
                            <p class="stat-change">+3% from last month</p>
                        </div>
                    </div>

                    <div class="data-table">
                        <h2>Payment History</h2>
                        <table>
                            <thead>
                                <tr>
                                    <th>Transaction ID</th>
                                    <th>Farmer</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                    <th>Payment Method</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>TXN-789451</td>
                                    <td>Farmer Rahman</td>
                                    <td>৳5,000</td>
                                    <td>15 May 2025</td>
                                    <td>bKash</td>
                                    <td><span class="status-badge approved">Completed</span></td>
                                </tr>
                                <tr>
                                    <td>TXN-789452</td>
                                    <td>Farmer Akhtar</td>
                                    <td>৳3,500</td>
                                    <td>16 May 2025</td>
                                    <td>Bank Transfer</td>
                                    <td><span class="status-badge approved">Completed</span></td>
                                </tr>
                                <tr>
                                    <td>TXN-789453</td>
                                    <td>Farmer Jabbar</td>
                                    <td>৳4,200</td>
                                    <td>17 May 2025</td>
                                    <td>Nagad</td>
                                    <td><span class="status-badge pending">Processing</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Disputes Page -->
                <div class="page" id="disputes">
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Dispute Management</h2>
                            <button class="btn btn-primary">Add New Dispute</button>
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control" placeholder="Search disputes...">
                        </div>
                    </div>

                    <div class="data-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Subject</th>
                                    <th>Submitted By</th>
                                    <th>Date</th>
                                    <th>Priority</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>DISP-0525</td>
                                    <td>Certification Delay</td>
                                    <td>Farmer Rahman</td>
                                    <td>15 Jun 2025</td>
                                    <td>High</td>
                                    <td><span class="status-badge pending">Under Review</span></td>
                                    <td>
                                        <button class="btn btn-secondary">View</button>
                                        <button class="btn btn-primary">Assign</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>DISP-0526</td>
                                    <td>Inspection Report Issue</td>
                                    <td>Farmer Akhtar</td>
                                    <td>18 Jun 2025</td>
                                    <td>Medium</td>
                                    <td><span class="status-badge pending">Investigation</span></td>
                                    <td>
                                        <button class="btn btn-secondary">View</button>
                                        <button class="btn btn-primary">Assign</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>DISP-0524</td>
                                    <td>Payment Discrepancy</td>
                                    <td>Farmer Jabbar</td>
                                    <td>10 Jun 2025</td>
                                    <td>High</td>
                                    <td><span class="status-badge approved">Resolved</span></td>
                                    <td>
                                        <button class="btn btn-secondary">View</button>
                                        <button class="btn btn-primary">Reopen</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Reports Page -->
                <div class="page" id="reports">
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Generate Reports</h2>
                            <button class="btn btn-primary">Generate Report</button>
                        </div>
                        
                        <div class="form-group">
                            <label>Report Type</label>
                            <select class="form-control">
                                <option>Certification Report</option>
                                <option>Financial Report</option>
                                <option>Inspection Report</option>
                                <option>Farmer Growth Report</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Date Range</label>
                            <div style="display: flex; gap: 10px;">
                                <input type="date" class="form-control" placeholder="Start Date">
                                <input type="date" class="form-control" placeholder="End Date">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Format</label>
                            <select class="form-control">
                                <option>PDF</option>
                                <option>Excel</option>
                                <option>CSV</option>
                            </select>
                        </div>
                    </div>

                    <div class="data-table">
                        <h2>Recent Reports</h2>
                        <table>
                            <thead>
                                <tr>
                                    <th>Report Name</th>
                                    <th>Generated On</th>
                                    <th>Type</th>
                                    <th>Period</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Monthly Certification Report</td>
                                    <td>1 Jun 2025</td>
                                    <td>Certification</td>
                                    <td>May 2025</td>
                                    <td>
                                        <button class="btn btn-secondary">View</button>
                                        <button class="btn btn-primary">Download</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Q1 Financial Summary</td>
                                    <td>1 Apr 2025</td>
                                    <td>Financial</td>
                                    <td>Jan-Mar 2025</td>
                                    <td>
                                        <button class="btn btn-secondary">View</button>
                                        <button class="btn btn-primary">Download</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Annual Inspection Report</td>
                                    <td>1 Jan 2025</td>
                                    <td>Inspection</td>
                                    <td>2024</td>
                                    <td>
                                        <button class="btn btn-secondary">View</button>
                                        <button class="btn btn-primary">Download</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- System Settings Page -->
                <div class="page" id="settings">
                    <div class="card">
                        <h2 class="card-title">System Settings</h2>
                        
                        <div class="form-group">
                            <label>System Name</label>
                            <input type="text" class="form-control" value="AgroTrust Certification System">
                        </div>
                        
                        <div class="form-group">
                            <label>Admin Email</label>
                            <input type="email" class="form-control" value="admin@agrotrust.com">
                        </div>
                        
                        <div class="form-group">
                            <label>System Currency</label>
                            <select class="form-control">
                                <option>BDT (৳)</option>
                                <option>USD ($)</option>
                                <option>EUR (€)</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Date Format</label>
                            <select class="form-control">
                                <option>DD/MM/YYYY</option>
                                <option>MM/DD/YYYY</option>
                                <option>YYYY-MM-DD</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Certification Validity Period (Months)</label>
                            <input type="number" class="form-control" value="12">
                        </div>
                        
                        <div class="form-group">
                            <button class="btn btn-primary">Save Settings</button>
                            <button class="btn btn-secondary">Reset to Default</button>
                        </div>
                    </div>

                    <div class="card">
                        <h2 class="card-title">User Management</h2>
                        
                        <div class="data-table">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Username</th>
                                        <th>Role</th>
                                        <th>Last Login</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>admin</td>
                                        <td>Administrator</td>
                                        <td>Today, 10:30 AM</td>
                                        <td><span class="status-badge approved">Active</span></td>
                                        <td>
                                            <button class="btn btn-secondary">Edit</button>
                                            <button class="btn btn-danger">Disable</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>inspector1</td>
                                        <td>Inspector</td>
                                        <td>Yesterday, 3:45 PM</td>
                                        <td><span class="status-badge approved">Active</span></td>
                                        <td>
                                            <button class="btn btn-secondary">Edit</button>
                                            <button class="btn btn-danger">Disable</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>support1</td>
                                        <td>Support Staff</td>
                                        <td>2 days ago</td>
                                        <td><span class="status-badge pending">Inactive</span></td>
                                        <td>
                                            <button class="btn btn-secondary">Edit</button>
                                            <button class="btn btn-primary">Enable</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Navigation functionality
        document.querySelectorAll('.admin-nav li').forEach(item => {
            if (item.id !== 'logout') {
                item.addEventListener('click', function() {
                    // Remove active class from all items
                    document.querySelectorAll('.admin-nav li').forEach(li => {
                        li.classList.remove('active');
                    });
                    
                    // Add active class to clicked item
                    this.classList.add('active');
                    
                    // Hide all pages
                    document.querySelectorAll('.page').forEach(page => {
                        page.classList.remove('active');
                    });
                    
                    // Show the selected page
                    const pageId = this.getAttribute('data-page');
                    document.getElementById(pageId).classList.add('active');
                    
                    // Update page title
                    document.querySelector('.header-left h1').textContent = 
                        this.querySelector('span').textContent;
                });
            }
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

        // Notification bell functionality
        document.querySelector('.notification-bell').addEventListener('click', function() {
            alert('You have 3 unread notifications');
        });

        // Sample data initialization
        console.log('AgroTrust Admin Dashboard initialized');
    </script>
</body>
</html>