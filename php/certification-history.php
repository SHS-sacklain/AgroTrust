<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certification History | AgroTrust</title>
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

        .search-box {
            position: relative;
            display: flex;
            align-items: center;
        }

        .search-box i {
            position: absolute;
            left: 12px;
            color: var(--gray);
        }

        .search-box input {
            padding: 10px 10px 10px 35px;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: 250px;
        }

        .btn-filter {
            padding: 10px 15px;
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 4px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .btn-filter:hover {
            background-color: #f8f9fa;
        }

        /* Certification History */
        .certification-history {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
        }

        .history-filters {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            align-items: end;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .filter-group label {
            font-weight: 500;
            color: var(--dark);
            font-size: 14px;
        }

        .filter-group select, .filter-group input {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .filter-group span {
            text-align: center;
            color: var(--gray);
        }

        .date-range {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-apply {
            padding: 8px 16px;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            height: fit-content;
        }

        /* Certification List */
        .certification-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 20px;
        }

        .certification-item {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .cert-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .cert-header h3 {
            color: var(--dark);
            font-size: 18px;
        }

        /* Status Badges */
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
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

        .cert-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }

        .detail {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .label {
            font-size: 12px;
            color: var(--gray);
        }

        .value {
            font-weight: 500;
            color: var(--dark);
        }

        .value a {
            color: var(--secondary);
            text-decoration: none;
        }

        .value a:hover {
            text-decoration: underline;
        }

        .cert-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        /* Buttons */
        .btn-view, .btn-download, .btn-share, .btn-cancel, .btn-reapply {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .btn-view {
            background-color: var(--secondary);
            color: white;
            border-color: var(--secondary);
        }

        .btn-download {
            background-color: var(--success);
            color: white;
            border-color: var(--success);
        }

        .btn-share {
            background-color: #6c757d;
            color: white;
            border-color: #6c757d;
        }

        .btn-cancel {
            background-color: var(--danger);
            color: white;
            border-color: var(--danger);
        }

        .btn-reapply {
            background-color: var(--warning);
            color: white;
            border-color: var(--warning);
        }

        .btn-view:hover, .btn-download:hover, .btn-share:hover, .btn-cancel:hover, .btn-reapply:hover {
            opacity: 0.9;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            margin-top: 30px;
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
            max-width: 700px;
            max-height: 80vh;
            overflow-y: auto;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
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

        /* Certificate Details */
        .certificate-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .certificate-info {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .info-label {
            font-size: 12px;
            color: var(--gray);
        }

        .info-value {
            font-weight: 500;
            color: var(--dark);
        }

        .certificate-preview {
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            background-color: #f8f9fa;
        }

        .certificate-preview img {
            max-width: 100%;
            height: auto;
            border-radius: 4px;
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
            
            .certificate-details {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .dashboard-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .dashboard-actions {
                width: 100%;
                justify-content: space-between;
            }
            
            .search-box input {
                width: 100%;
            }
            
            .history-filters {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .date-range {
                flex-direction: column;
                align-items: flex-start;
                gap: 5px;
            }
            
            .cert-details {
                grid-template-columns: 1fr;
            }
            
            .cert-actions {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .cert-actions button {
                width: 100%;
            }
        }

        @media (max-width: 576px) {
            .dashboard-actions {
                flex-direction: column;
                gap: 10px;
            }
            
            .search-box, .btn-filter {
                width: 100%;
            }
            
            .search-box input {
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
                <h1>Certification History</h1>
                <div class="dashboard-actions">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Search certifications..." id="searchInput">
                    </div>
                    <button class="btn-filter" id="filterToggle">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                </div>
            </header>

            <div class="certification-history">
                <div class="history-filters" id="historyFilters">
                    <div class="filter-group">
                        <label>Status:</label>
                        <select id="statusFilter">
                            <option value="all">All Status</option>
                            <option value="approved">Approved</option>
                            <option value="pending">Pending</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Date Range:</label>
                        <div class="date-range">
                            <input type="date" id="startDate">
                            <span>to</span>
                            <input type="date" id="endDate">
                        </div>
                    </div>
                    <button class="btn-apply" id="applyFilters">Apply Filters</button>
                </div>

                <div class="certification-list" id="certificationList">
                    <div class="certification-item" data-status="approved" data-date="2025-05-15">
                        <div class="cert-header">
                            <h3>Organic Mango Certification</h3>
                            <span class="status-badge approved">Approved</span>
                        </div>
                        <div class="cert-details">
                            <div class="detail">
                                <span class="label">Certification ID:</span>
                                <span class="value">AGT-2025-78945</span>
                            </div>
                            <div class="detail">
                                <span class="label">Issued Date:</span>
                                <span class="value">15 May 2025</span>
                            </div>
                            <div class="detail">
                                <span class="label">Expiry Date:</span>
                                <span class="value">14 May 2026</span>
                            </div>
                            <div class="detail">
                                <span class="label">Blockchain TX:</span>
                                <span class="value">
                                    <a href="#" target="_blank">0x123...abc</a>
                                </span>
                            </div>
                        </div>
                        <div class="cert-actions">
                            <button class="btn-view" data-cert-id="AGT-2025-78945">
                                <i class="fas fa-eye"></i> View Details
                            </button>
                            <button class="btn-download">
                                <i class="fas fa-download"></i> Download
                            </button>
                            <button class="btn-share">
                                <i class="fas fa-share-alt"></i> Share
                            </button>
                        </div>
                    </div>

                    <div class="certification-item" data-status="pending" data-date="2025-05-28">
                        <div class="cert-header">
                            <h3>Organic Rice Certification</h3>
                            <span class="status-badge pending">Pending Review</span>
                        </div>
                        <div class="cert-details">
                            <div class="detail">
                                <span class="label">Application ID:</span>
                                <span class="value">AGT-2025-78946</span>
                            </div>
                            <div class="detail">
                                <span class="label">Submitted:</span>
                                <span class="value">28 May 2025</span>
                            </div>
                            <div class="detail">
                                <span class="label">Status:</span>
                                <span class="value">Awaiting inspection</span>
                            </div>
                        </div>
                        <div class="cert-actions">
                            <button class="btn-view" data-cert-id="AGT-2025-78946">
                                <i class="fas fa-eye"></i> View Application
                            </button>
                            <button class="btn-cancel">
                                <i class="fas fa-times"></i> Cancel
                            </button>
                        </div>
                    </div>

                    <div class="certification-item" data-status="rejected" data-date="2025-06-02">
                        <div class="cert-header">
                            <h3>Organic Tea Certification</h3>
                            <span class="status-badge rejected">Rejected</span>
                        </div>
                        <div class="cert-details">
                            <div class="detail">
                                <span class="label">Application ID:</span>
                                <span class="value">AGT-2025-78947</span>
                            </div>
                            <div class="detail">
                                <span class="label">Submitted:</span>
                                <span class="value">2 Jun 2025</span>
                            </div>
                            <div class="detail">
                                <span class="label">Reason:</span>
                                <span class="value">Insufficient documentation</span>
                            </div>
                        </div>
                        <div class="cert-actions">
                            <button class="btn-view" data-cert-id="AGT-2025-78947">
                                <i class="fas fa-eye"></i> View Details
                            </button>
                            <button class="btn-reapply">
                                <i class="fas fa-redo"></i> Reapply
                            </button>
                        </div>
                    </div>
                </div>

                <div class="pagination">
                    <button class="btn-prev" id="prevPage" disabled>
                        <i class="fas fa-chevron-left"></i> Previous
                    </button>
                    <span class="page-info" id="pageInfo">Page 1 of 3</span>
                    <button class="btn-next" id="nextPage">
                        Next <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </main>
    </div>

    <!-- View Details Modal -->
    <div class="modal" id="viewCertModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Certification Details</h3>
                <button class="modal-close">&times;</button>
            </div>
            <div class="modal-body" id="modalBody">
                <div class="certificate-details">
                    <div class="certificate-info">
                        <div class="info-item">
                            <span class="info-label">Certification ID</span>
                            <span class="info-value" id="modalCertId">-</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Product Name</span>
                            <span class="info-value" id="modalProduct">-</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Certification Standard</span>
                            <span class="info-value" id="modalStandard">-</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Issue Date</span>
                            <span class="info-value" id="modalIssueDate">-</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Expiry Date</span>
                            <span class="info-value" id="modalExpiryDate">-</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Status</span>
                            <span class="info-value" id="modalStatus">-</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Blockchain Transaction</span>
                            <span class="info-value">
                                <a href="#" id="modalTxLink" target="_blank">View on Blockchain</a>
                            </span>
                        </div>
                    </div>
                    <div class="certificate-preview">
                        <h4>Certificate Preview</h4>
                        <img src="https://via.placeholder.com/250x150?text=Certificate+Preview" alt="Certificate Preview">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-secondary" id="printCertificate">
                    <i class="fas fa-print"></i> Print Certificate
                </button>
                <button class="btn-primary" id="downloadPDF">
                    <i class="fas fa-download"></i> Download PDF
                </button>
            </div>
        </div>
    </div>

    <script>
        // Toggle filter visibility
        document.getElementById('filterToggle').addEventListener('click', function() {
            const filters = document.getElementById('historyFilters');
            filters.style.display = filters.style.display === 'none' ? 'flex' : 'none';
        });

        // Apply filters
        document.getElementById('applyFilters').addEventListener('click', function() {
            const statusFilter = document.getElementById('statusFilter').value;
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            
            const certifications = document.querySelectorAll('.certification-item');
            
            certifications.forEach(cert => {
                let show = true;
                const certStatus = cert.getAttribute('data-status');
                const certDate = cert.getAttribute('data-date');
                
                // Status filter
                if (statusFilter !== 'all' && certStatus !== statusFilter) {
                    show = false;
                }
                
                // Date range filter
                if (startDate && certDate < startDate) {
                    show = false;
                }
                
                if (endDate && certDate > endDate) {
                    show = false;
                }
                
                // Show or hide based on filters
                cert.style.display = show ? 'block' : 'none';
            });
        });

        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const certifications = document.querySelectorAll('.certification-item');
            
            certifications.forEach(cert => {
                const certText = cert.textContent.toLowerCase();
                cert.style.display = certText.includes(searchTerm) ? 'block' : 'none';
            });
        });

        // View certification details
        document.querySelectorAll('.btn-view').forEach(button => {
            button.addEventListener('click', function() {
                const certId = this.getAttribute('data-cert-id');
                const certItem = this.closest('.certification-item');
                const productName = certItem.querySelector('h3').textContent;
                const status = certItem.querySelector('.status-badge').textContent;
                
                // Set modal content
                document.getElementById('modalCertId').textContent = certId;
                document.getElementById('modalProduct').textContent = productName;
                document.getElementById('modalStandard').textContent = 'USDA Organic';
                document.getElementById('modalIssueDate').textContent = '15 May 2025';
                document.getElementById('modalExpiryDate').textContent = '14 May 2026';
                document.getElementById('modalStatus').textContent = status;
                
                // Show modal
                document.getElementById('viewCertModal').style.display = 'flex';
            });
        });

        // Close modal
        document.querySelector('.modal-close').addEventListener('click', function() {
            document.getElementById('viewCertModal').style.display = 'none';
        });

        // Close modal when clicking outside
        window.addEventListener('click', function(event) {
            const modal = document.getElementById('viewCertModal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        });

        // Print certificate
        document.getElementById('printCertificate').addEventListener('click', function() {
            alert('Printing certificate...');
            // In a real application, this would open the print dialog
        });

        // Download PDF
        document.getElementById('downloadPDF').addEventListener('click', function() {
            alert('Downloading PDF certificate...');
            // In a real application, this would download the PDF
        });

        // Pagination
        let currentPage = 1;
        const totalPages = 3;
        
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
            
            // In a real application, this would load the appropriate page of results
            alert(`Loading page ${currentPage}...`);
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
        console.log('AgroTrust Certification History Page initialized');
    </script>
</body>
</html>