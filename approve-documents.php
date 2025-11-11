<?php
require_once 'config.php';
require_once 'includes/auth_check.php';

// Check if user is dean or admin
if ($user_role !== 'dean' && $user_role !== 'admin') {
    header('Location: dashboard.php');
    exit();
}

// Get current semester
$current_semester = "2nd Semester 2024-2025";

// Get filter parameters
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'Pending';
$doc_type_filter = isset($_GET['doc_type']) ? $_GET['doc_type'] : 'all';
$academic_year = isset($_GET['year']) ? $_GET['year'] : '2024-2025';

// Build query
$query = "SELECT d.*, u.full_name, u.email, u.department
          FROM documents d
          JOIN users u ON d.faculty_id = u.id
          WHERE 1=1";

if ($status_filter !== 'all') {
    $query .= " AND d.status = '" . $conn->real_escape_string($status_filter) . "'";
}

if ($doc_type_filter !== 'all') {
    $query .= " AND d.document_type = '" . $conn->real_escape_string($doc_type_filter) . "'";
}

$query .= " AND d.academic_year = '" . $conn->real_escape_string($academic_year) . "'";
$query .= " ORDER BY d.upload_date DESC";

$documents = [];
$result = $conn->query($query);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $documents[] = $row;
    }
}

// Get status counts
$pending_count = 0;
$approved_count = 0;
$rejected_count = 0;

$count_result = $conn->query("SELECT status, COUNT(*) as count FROM documents WHERE academic_year = '$academic_year' GROUP BY status");
if ($count_result) {
    while ($row = $count_result->fetch_assoc()) {
        if ($row['status'] === 'Pending') $pending_count = $row['count'];
        if ($row['status'] === 'Approved') $approved_count = $row['count'];
        if ($row['status'] === 'Rejected') $rejected_count = $row['count'];
    }
}

// Document type mapping
$doc_type_names = [
    'saln' => 'SALN',
    'pds' => 'Personal Data Sheet',
    'cedula' => 'Cedula',
    'idp' => 'Individual Development Plan',
    'licenses' => 'Professional Licenses',
    'tos-tqs' => 'TOS & TQs',
    'ipcr' => 'IPCR',
    'cos' => 'Certificate of Service',
    'performance-rating' => 'Performance Rating'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approve Documents | EDMS</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/approve-documents.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <i class="fas fa-folder-open"></i>
                    <span>EDMS</span>
                </div>
            </div>

            <nav class="sidebar-nav">
                <ul class="nav-list">
                    <li class="nav-item">
                        <a href="dashboard.php" class="nav-link">
                            <i class="fas fa-home"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="faculty-profile.php" class="nav-link">
                            <i class="fas fa-user"></i>
                            <span>Profile</span>
                        </a>
                    </li>

                    <li class="nav-item has-dropdown">
                        <a href="#" class="nav-link dropdown-toggle">
                            <i class="fas fa-folder"></i>
                            <span>Document Management</span>
                            <i class="fas fa-chevron-down dropdown-icon"></i>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="upload-documents.php"><i class="fas fa-upload"></i> Upload Documents</a></li>
                            <li><a href="document-repository.php"><i class="fas fa-archive"></i> Document Repository</a></li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a href="reports.php" class="nav-link">
                            <i class="fas fa-chart-bar"></i>
                            <span>Reports</span>
                        </a>
                    </li>

                    <!-- ADMIN FEATURES FOR DEAN -->
                    <li class="nav-item has-dropdown active">
                        <a href="#" class="nav-link dropdown-toggle">
                            <i class="fas fa-user-shield"></i>
                            <span>Admin Panel</span>
                            <i class="fas fa-chevron-down dropdown-icon"></i>
                        </a>
                        <ul class="dropdown-menu" style="display: block;">
                            <li class="active"><a href="approve-documents.php"><i class="fas fa-check-circle"></i> Approve Documents</a></li>
                            <li><a href="manage-deadlines.php"><i class="fas fa-calendar-check"></i> Manage Deadlines</a></li>
                            <li><a href="system-settings.php"><i class="fas fa-cogs"></i> System Settings</a></li>
                            <li><a href="activity-logs.php"><i class="fas fa-clipboard-list"></i> Activity Logs</a></li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a href="settings.php" class="nav-link">
                            <i class="fas fa-user-cog"></i>
                            <span>Account Settings</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="sidebar-footer">
                <div class="user-profile">
                    <div class="user-avatar">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <div class="user-info">
                        <h4><?php echo htmlspecialchars($first_name); ?></h4>
                        <p><?php echo ucfirst($user_role); ?></p>
                    </div>
                </div>
                <a href="logout.php" class="logout-btn" title="Logout">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Header -->
            <header class="top-header">
                <div class="header-content">
                    <div class="greeting-section">
                        <h1 class="page-title">Approve Documents</h1>
                        <p class="page-subtitle">Review and approve or reject faculty document submissions</p>
                    </div>
                    <div class="header-actions">
                        <button class="btn-refresh" onclick="location.reload()">
                            <i class="fas fa-sync-alt"></i> Refresh
                        </button>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <div class="dashboard-content">
                <!-- Status Summary Cards -->
                <div class="status-summary">
                    <div class="summary-card pending" onclick="filterByStatus('Pending')">
                        <div class="card-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="card-details">
                            <h3><?php echo $pending_count; ?></h3>
                            <p>Pending Review</p>
                        </div>
                    </div>

                    <div class="summary-card approved" onclick="filterByStatus('Approved')">
                        <div class="card-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="card-details">
                            <h3><?php echo $approved_count; ?></h3>
                            <p>Approved</p>
                        </div>
                    </div>

                    <div class="summary-card rejected" onclick="filterByStatus('Rejected')">
                        <div class="card-icon">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div class="card-details">
                            <h3><?php echo $rejected_count; ?></h3>
                            <p>Rejected</p>
                        </div>
                    </div>
                </div>

                <!-- Filters -->
                <div class="filters-card glass">
                    <div class="filter-row">
                        <div class="filter-item">
                            <label>Status</label>
                            <select class="filter-select" id="statusFilter" onchange="applyFilters()">
                                <option value="Pending" <?php echo $status_filter === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="Approved" <?php echo $status_filter === 'Approved' ? 'selected' : ''; ?>>Approved</option>
                                <option value="Rejected" <?php echo $status_filter === 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
                                <option value="all" <?php echo $status_filter === 'all' ? 'selected' : ''; ?>>All</option>
                            </select>
                        </div>

                        <div class="filter-item">
                            <label>Document Type</label>
                            <select class="filter-select" id="docTypeFilter" onchange="applyFilters()">
                                <option value="all" <?php echo $doc_type_filter === 'all' ? 'selected' : ''; ?>>All Types</option>
                                <option value="saln" <?php echo $doc_type_filter === 'saln' ? 'selected' : ''; ?>>SALN</option>
                                <option value="pds" <?php echo $doc_type_filter === 'pds' ? 'selected' : ''; ?>>PDS</option>
                                <option value="cedula" <?php echo $doc_type_filter === 'cedula' ? 'selected' : ''; ?>>Cedula</option>
                                <option value="idp" <?php echo $doc_type_filter === 'idp' ? 'selected' : ''; ?>>IDP</option>
                                <option value="licenses" <?php echo $doc_type_filter === 'licenses' ? 'selected' : ''; ?>>Licenses</option>
                                <option value="tos-tqs" <?php echo $doc_type_filter === 'tos-tqs' ? 'selected' : ''; ?>>TOS & TQs</option>
                                <option value="ipcr" <?php echo $doc_type_filter === 'ipcr' ? 'selected' : ''; ?>>IPCR</option>
                                <option value="cos" <?php echo $doc_type_filter === 'cos' ? 'selected' : ''; ?>>Certificate of Service</option>
                                <option value="performance-rating" <?php echo $doc_type_filter === 'performance-rating' ? 'selected' : ''; ?>>Performance Rating</option>
                            </select>
                        </div>

                        <div class="filter-item">
                            <label>Academic Year</label>
                            <select class="filter-select" id="yearFilter" onchange="applyFilters()">
                                <option value="2024-2025" <?php echo $academic_year === '2024-2025' ? 'selected' : ''; ?>>2024-2025</option>
                                <option value="2023-2024" <?php echo $academic_year === '2023-2024' ? 'selected' : ''; ?>>2023-2024</option>
                                <option value="2022-2023" <?php echo $academic_year === '2022-2023' ? 'selected' : ''; ?>>2022-2023</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Documents Table -->
                <div class="documents-table-card glass">
                    <div class="table-header">
                        <h3><i class="fas fa-file-alt"></i> Documents for Review</h3>
                        <span class="record-count"><?php echo count($documents); ?> records</span>
                    </div>

                    <div class="table-wrapper">
                        <table class="documents-table">
                            <thead>
                                <tr>
                                    <th>Faculty</th>
                                    <th>Document Type</th>
                                    <th>File Name</th>
                                    <th>Upload Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($documents)): ?>
                                <tr>
                                    <td colspan="6" class="no-data">
                                        <i class="fas fa-inbox"></i>
                                        <p>No documents found matching your filters</p>
                                    </td>
                                </tr>
                                <?php else: ?>
                                <?php foreach ($documents as $doc): ?>
                                <tr>
                                    <td>
                                        <div class="faculty-info">
                                            <div class="faculty-avatar">
                                                <i class="fas fa-user"></i>
                                            </div>
                                            <div class="faculty-details">
                                                <strong><?php echo htmlspecialchars($doc['full_name']); ?></strong>
                                                <span><?php echo htmlspecialchars($doc['department']); ?></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="doc-type-badge">
                                            <?php echo htmlspecialchars($doc_type_names[$doc['document_type']] ?? $doc['document_type']); ?>
                                        </span>
                                    </td>
                                    <td class="file-name">
                                        <i class="fas fa-file-pdf"></i>
                                        <?php echo htmlspecialchars($doc['file_name']); ?>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($doc['upload_date'])); ?></td>
                                    <td>
                                        <span class="status-badge <?php echo strtolower($doc['status']); ?>">
                                            <?php if ($doc['status'] === 'Pending'): ?>
                                                <i class="fas fa-clock"></i>
                                            <?php elseif ($doc['status'] === 'Approved'): ?>
                                                <i class="fas fa-check-circle"></i>
                                            <?php else: ?>
                                                <i class="fas fa-times-circle"></i>
                                            <?php endif; ?>
                                            <?php echo htmlspecialchars($doc['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn-view" onclick="viewDocument(<?php echo $doc['id']; ?>)" title="View Document">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <?php if ($doc['status'] === 'Pending'): ?>
                                            <button class="btn-approve" onclick="approveDocument(<?php echo $doc['id']; ?>, '<?php echo htmlspecialchars($doc['full_name']); ?>')" title="Approve">
                                                <i class="fas fa-check"></i>
                                            </button>
                                            <button class="btn-reject" onclick="rejectDocument(<?php echo $doc['id']; ?>, '<?php echo htmlspecialchars($doc['full_name']); ?>')" title="Reject">
                                                <i class="fas fa-times"></i>
                                            </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Rejection Reason Modal -->
    <div id="rejectModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <i class="fas fa-times-circle"></i>
                <h3>Reject Document</h3>
                <span class="close" onclick="closeRejectModal()">&times;</span>
            </div>
            <div class="modal-body">
                <p style="margin-bottom: 1rem;">Please provide a reason for rejecting this document:</p>
                <input type="hidden" id="rejectDocId">
                <textarea id="rejectReason" class="form-textarea" rows="4" placeholder="Enter rejection reason..."></textarea>
            </div>
            <div class="modal-footer">
                <button class="modal-btn modal-btn-cancel" onclick="closeRejectModal()">Cancel</button>
                <button class="modal-btn modal-btn-danger" onclick="confirmReject()">
                    <i class="fas fa-times-circle"></i> Reject Document
                </button>
            </div>
        </div>
    </div>

    <style>
        .modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
            animation: fadeIn 0.3s ease;
        }

        .modal-content {
            background: white;
            margin: 10% auto;
            padding: 0;
            border-radius: 20px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: slideDown 0.3s ease;
            overflow: hidden;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideDown {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .modal-header {
            padding: 2rem;
            background: linear-gradient(135deg, #dc3545, #c82333);
            color: white;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .modal-header i {
            font-size: 2rem;
        }

        .modal-header h3 {
            margin: 0;
            font-size: 1.5rem;
            flex: 1;
        }

        .modal-body {
            padding: 2rem;
        }

        .modal-footer {
            padding: 1.5rem 2rem;
            background: rgba(0, 0, 0, 0.02);
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
        }

        .modal-btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .modal-btn-cancel {
            background: rgba(108, 117, 125, 0.15);
            color: #6c757d;
        }

        .modal-btn-cancel:hover {
            background: #6c757d;
            color: white;
        }

        .modal-btn-danger {
            background: #dc3545;
            color: white;
        }

        .modal-btn-danger:hover {
            background: #c82333;
        }

        .close {
            font-size: 2rem;
            color: white;
            cursor: pointer;
            line-height: 1;
        }

        .close:hover {
            opacity: 0.7;
        }

        .form-textarea {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid rgba(139, 115, 85, 0.2);
            border-radius: 12px;
            font-size: 1rem;
            font-family: inherit;
            resize: vertical;
            transition: all 0.3s ease;
        }

        .form-textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(139, 115, 85, 0.1);
        }
    </style>

    <script src="assets/js/dashboard.js"></script>
    <script>
        function applyFilters() {
            const status = document.getElementById('statusFilter').value;
            const docType = document.getElementById('docTypeFilter').value;
            const year = document.getElementById('yearFilter').value;

            window.location.href = `approve-documents.php?status=${status}&doc_type=${docType}&year=${year}`;
        }

        function filterByStatus(status) {
            document.getElementById('statusFilter').value = status;
            applyFilters();
        }

        function viewDocument(docId) {
            window.open(`view-document.php?id=${docId}`, '_blank');
        }

        function approveDocument(docId, facultyName) {
            if (confirm(`Approve document submitted by ${facultyName}?`)) {
                fetch('api/update-document-status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        document_id: docId,
                        status: 'Approved',
                        reason: ''
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Document approved successfully!');
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while approving the document.');
                });
            }
        }

        let rejectDocId = null;

        function rejectDocument(docId, facultyName) {
            rejectDocId = docId;
            document.getElementById('rejectDocId').value = docId;
            document.getElementById('rejectModal').style.display = 'block';
        }

        function closeRejectModal() {
            document.getElementById('rejectModal').style.display = 'none';
            document.getElementById('rejectReason').value = '';
            rejectDocId = null;
        }

        function confirmReject() {
            const reason = document.getElementById('rejectReason').value.trim();

            if (!reason) {
                alert('Please provide a reason for rejection.');
                return;
            }

            fetch('api/update-document-status.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    document_id: rejectDocId,
                    status: 'Rejected',
                    reason: reason
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Document rejected successfully!');
                    closeRejectModal();
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while rejecting the document.');
            });
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('rejectModal');
            if (event.target === modal) {
                closeRejectModal();
            }
        }
    </script>
</body>
</html>
