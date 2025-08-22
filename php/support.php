<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Support Center | AgroTrust</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    /* === Dashboard Layout === */
    body {
      margin: 0;
      font-family: "Segoe UI", Arial, sans-serif;
      background: #f9fafb;
      color: #333;
    }

    .dashboard-container {
      display: flex;
      min-height: 100vh;
    }

    /* === Sidebar === */
    .sidebar {
      width: 260px;
      background: #1e293b;
      color: #fff;
      padding: 20px;
      display: flex;
      flex-direction: column;
    }

    .sidebar .profile {
      text-align: center;
      margin-bottom: 30px;
    }

    .sidebar .profile img {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      margin-bottom: 10px;
    }

    .sidebar h3 {
      margin: 5px 0;
    }

    .sidebar p {
      font-size: 0.9rem;
      color: #cbd5e1;
    }

    .dashboard-nav ul {
      list-style: none;
      padding: 0;
    }

    .dashboard-nav li {
      margin: 12px 0;
    }

    .dashboard-nav a {
      text-decoration: none;
      color: #cbd5e1;
      padding: 10px;
      display: block;
      border-radius: 6px;
      transition: background 0.3s;
    }

    .dashboard-nav a:hover,
    .dashboard-nav li.active a {
      background: #334155;
      color: #fff;
    }

    /* === Main Content === */
    .main-content {
      flex: 1;
      padding: 30px;
    }

    .dashboard-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .dashboard-header h1 {
      margin: 0;
      font-size: 1.8rem;
    }

    .btn-primary {
      background: #16a34a;
      border: none;
      color: #fff;
      padding: 10px 18px;
      border-radius: 6px;
      cursor: pointer;
      font-size: 0.95rem;
    }

    .btn-primary:hover {
      background: #15803d;
    }

    .btn-secondary {
      background: #e5e7eb;
      border: none;
      padding: 10px 18px;
      border-radius: 6px;
      cursor: pointer;
    }

    .btn-secondary:hover {
      background: #d1d5db;
    }

    .btn-link {
      color: #16a34a;
      text-decoration: none;
      font-weight: 600;
    }

    .btn-link:hover {
      text-decoration: underline;
    }

    /* === Support Options === */
    .support-options {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 20px;
      margin: 30px 0;
    }

    .option-card {
      background: #fff;
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      padding: 20px;
      text-align: center;
      transition: transform 0.3s;
    }

    .option-card:hover {
      transform: translateY(-5px);
    }

    .option-icon {
      font-size: 2rem;
      color: #16a34a;
      margin-bottom: 10px;
    }

    /* === Tickets === */
    .support-tickets {
      margin-top: 40px;
    }

    .ticket-list {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    .ticket-item {
      background: #fff;
      border: 1px solid #e5e7eb;
      border-radius: 10px;
      padding: 15px;
    }

    .ticket-header {
      display: flex;
      justify-content: space-between;
      margin-bottom: 8px;
    }

    .ticket-id {
      font-weight: bold;
      color: #475569;
    }

    .ticket-status {
      padding: 2px 8px;
      border-radius: 6px;
      font-size: 0.85rem;
    }

    .ticket-status.resolved {
      background: #dcfce7;
      color: #166534;
    }

    .ticket-status.open {
      background: #fef9c3;
      color: #854d0e;
    }

    .ticket-actions {
      margin-top: 10px;
    }

    .btn-view {
      background: #16a34a;
      color: #fff;
      border: none;
      padding: 6px 14px;
      border-radius: 6px;
      cursor: pointer;
      font-size: 0.9rem;
    }

    .btn-view:hover {
      background: #15803d;
    }

    /* === Modal === */
    .modal {
      display: none; /* hidden by default */
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.6);
      justify-content: center;
      align-items: center;
    }

    .modal-content {
      background: #fff;
      width: 500px;
      max-width: 90%;
      border-radius: 12px;
      overflow: hidden;
    }

    .modal-header,
    .modal-footer {
      padding: 15px;
      background: #f1f5f9;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .modal-header h3 {
      margin: 0;
    }

    .modal-body {
      padding: 20px;
    }

    .modal-close {
      background: none;
      border: none;
      font-size: 1.5rem;
      cursor: pointer;
    }

    /* === Forms === */
    .form-group {
      margin-bottom: 15px;
    }

    .form-group label {
      display: block;
      margin-bottom: 6px;
      font-weight: 600;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
      width: 100%;
      padding: 10px;
      border: 1px solid #d1d5db;
      border-radius: 6px;
      font-size: 0.95rem;
    }

    .file-upload {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .file-upload input[type="file"] {
      display: none;
    }

    .file-upload label {
      background: #e5e7eb;
      padding: 8px 12px;
      border-radius: 6px;
      cursor: pointer;
    }

    .file-upload label:hover {
      background: #d1d5db;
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
        <h1>Support Center</h1>
        <button class="btn-primary" id="newTicketBtn">
          <i class="fas fa-plus"></i> New Support Ticket
        </button>
      </header>

      <div class="support-container">
        <div class="support-options">
          <div class="option-card">
            <div class="option-icon">
              <i class="fas fa-question-circle"></i>
            </div>
            <h3>FAQs</h3>
            <p>Find answers to common questions</p>
            <a href="faq.html" class="btn-link">View FAQs</a>
          </div>
          <div class="option-card">
            <div class="option-icon">
              <i class="fas fa-book"></i>
            </div>
            <h3>Documentation</h3>
            <p>Guides and tutorials</p>
            <a href="#" class="btn-link">View Docs</a>
          </div>
          <div class="option-card">
            <div class="option-icon">
              <i class="fas fa-phone-alt"></i>
            </div>
            <h3>Contact Us</h3>
            <p>Direct support channels</p>
            <a href="#" class="btn-link">Contact Options</a>
          </div>
        </div>

        <div class="support-tickets">
          <h2>Your Recent Tickets</h2>
          <div class="ticket-list">
            <div class="ticket-item">
              <div class="ticket-header">
                <span class="ticket-id">#AGT-78945</span>
                <span class="ticket-status resolved">Resolved</span>
              </div>
              <h3>Certification Approval Delay</h3>
              <p class="ticket-desc">Submitted: 15 May 2025</p>
              <div class="ticket-actions">
                <button class="btn-view">View Details</button>
              </div>
            </div>
            <!-- More tickets would appear here -->
          </div>
        </div>
      </div>
    </main>
  </div>

  <!-- New Ticket Modal -->
  <div class="modal" id="ticketModal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Create New Support Ticket</h3>
        <button class="modal-close">&times;</button>
      </div>
      <div class="modal-body">
        <form id="ticketForm">
          <div class="form-group">
            <label>Subject</label>
            <input type="text" placeholder="Briefly describe your issue">
          </div>
          <div class="form-group">
            <label>Category</label>
            <select>
              <option>Certification</option>
              <option>Payments</option>
              <option>Technical Issues</option>
              <option>Account</option>
              <option>Other</option>
            </select>
          </div>
          <div class="form-group">
            <label>Description</label>
            <textarea rows="5" placeholder="Describe your issue in detail..."></textarea>
          </div>
          <div class="form-group">
            <label>Attachments (Optional)</label>
            <div class="file-upload">
              <input type="file" id="ticketFiles">
              <label for="ticketFiles">
                <i class="fas fa-paperclip"></i> Add Files
              </label>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button class="btn-secondary">Cancel</button>
        <button class="btn-primary">Submit Ticket</button>
      </div>
    </div>
  </div>

  <script src="js/auth.js"></script>
  <script src="js/support.js"></script>
</body>
</html>
