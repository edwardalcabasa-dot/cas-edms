<?php
require_once 'config.php';
require_once 'includes/auth_check.php';

// Check if user is dean or admin
if ($user_role !== 'dean' && $user_role !== 'admin') {
    header('Location: dashboard.php');
    exit();
}

// Get current academic year
$academic_year = isset($_GET['year']) ? $_GET['year'] : '2024-2025';

// Fetch existing deadlines
$deadlines = [];
$result = $conn->query("SELECT * FROM deadlines WHERE academic_year = '$academic_year' ORDER BY deadline_date ASC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $deadlines[] = $row;
    }
}

// Document type names
$doc_types = [
    'Annual' => [
        'saln' => 'SALN',
        'pds' => 'Personal Data Sheet',
        'cedula' => 'Cedula',
        'idp' => 'Individual Development Plan',
        'licenses' => 'Professional Licenses'
    ],
    'Semester' => [
        'tos-tqs' => 'TOS & TQs',
        'ipcr' => 'IPCR',
        'cos' => 'Certificate of Service',
        'performance-rating' => 'Performance Rating'
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Deadlines | EDMS</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/manage-deadlines.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar (same as approve-documents.php) -->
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
                            <li><a href="approve-documents.php"><i class="fas fa-check-circle"></i> Approve Documents</a></li>
                            <li class="active"><a href="manage-deadlines.php"><i class="fas fa-calendar-check"></i> Manage Deadlines</a></li>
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
                        <h1 class="page-title">Manage Deadlines</h1>
                        <p class="page-subtitle">Set and manage document submission deadlines for faculty</p>
                    </div>
                    <div class="header-actions">
                        <button class="btn-primary" onclick="showAddDeadlineModal()">
                            <i class="fas fa-plus"></i> Add Deadline
                        </button>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <div class="dashboard-content">
                <!-- Academic Year Filter -->
                <div class="year-filter-card glass">
                    <label><i class="fas fa-calendar"></i> Academic Year:</label>
                    <select class="year-select" onchange="window.location.href='manage-deadlines.php?year='+this.value">
                        <option value="2024-2025" <?php echo $academic_year === '2024-2025' ? 'selected' : ''; ?>>2024-2025</option>
                        <option value="2023-2024" <?php echo $academic_year === '2023-2024' ? 'selected' : ''; ?>>2023-2024</option>
                        <option value="2022-2023" <?php echo $academic_year === '2022-2023' ? 'selected' : ''; ?>>2022-2023</option>
                    </select>
                </div>

                <!-- Annual Documents Deadlines -->
                <div class="deadlines-section">
                    <div class="section-header">
                        <h2><i class="fas fa-calendar-alt"></i> Annual Documents</h2>
                    </div>

                    <div class="deadlines-grid">
                        <?php
                        foreach ($doc_types['Annual'] as $doc_key => $doc_name):
                            $deadline = null;
                            foreach ($deadlines as $d) {
                                if ($d['document_type'] === $doc_key && $d['category'] === 'Annual') {
                                    $deadline = $d;
                                    break;
                                }
                            }
                        ?>
                        <div class="deadline-card glass">
                            <div class="card-header">
                                <h3><?php echo $doc_name; ?></h3>
                                <?php if ($deadline): ?>
                                <span class="deadline-badge <?php echo strtotime($deadline['deadline_date']) < time() ? 'overdue' : 'active'; ?>">
                                    <?php echo strtotime($deadline['deadline_date']) < time() ? 'Overdue' : 'Active'; ?>
                                </span>
                                <?php else: ?>
                                <span class="deadline-badge not-set">Not Set</span>
                                <?php endif; ?>
                            </div>

                            <div class="card-body">
                                <?php if ($deadline): ?>
                                <div class="deadline-info">
                                    <i class="fas fa-calendar-day"></i>
                                    <div>
                                        <strong>Deadline:</strong>
                                        <p><?php echo date('F j, Y', strtotime($deadline['deadline_date'])); ?></p>
                                    </div>
                                </div>
                                <?php if ($deadline['description']): ?>
                                <div class="deadline-description">
                                    <i class="fas fa-info-circle"></i>
                                    <p><?php echo htmlspecialchars($deadline['description']); ?></p>
                                </div>
                                <?php endif; ?>
                                <?php else: ?>
                                <p class="no-deadline">No deadline set for this document type</p>
                                <?php endif; ?>
                            </div>

                            <div class="card-actions">
                                <?php if ($deadline): ?>
                                <button class="btn-edit" onclick="editDeadline(<?php echo $deadline['id']; ?>, '<?php echo $doc_name; ?>', '<?php echo $deadline['deadline_date']; ?>', '<?php echo htmlspecialchars($deadline['description'] ?? '', ENT_QUOTES); ?>')">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <button class="btn-delete" onclick="deleteDeadline(<?php echo $deadline['id']; ?>, '<?php echo $doc_name; ?>')">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                                <?php else: ?>
                                <button class="btn-add" onclick="addDeadline('<?php echo $doc_key; ?>', '<?php echo $doc_name; ?>', 'Annual')">
                                    <i class="fas fa-plus"></i> Set Deadline
                                </button>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Semester Documents Deadlines -->
                <div class="deadlines-section">
                    <div class="section-header">
                        <h2><i class="fas fa-calendar"></i> Semester Documents</h2>
                    </div>

                    <div class="deadlines-grid">
                        <?php
                        foreach ($doc_types['Semester'] as $doc_key => $doc_name):
                            $deadline = null;
                            foreach ($deadlines as $d) {
                                if ($d['document_type'] === $doc_key && $d['category'] === 'Semester') {
                                    $deadline = $d;
                                    break;
                                }
                            }
                        ?>
                        <div class="deadline-card glass">
                            <div class="card-header">
                                <h3><?php echo $doc_name; ?></h3>
                                <?php if ($deadline): ?>
                                <span class="deadline-badge <?php echo strtotime($deadline['deadline_date']) < time() ? 'overdue' : 'active'; ?>">
                                    <?php echo strtotime($deadline['deadline_date']) < time() ? 'Overdue' : 'Active'; ?>
                                </span>
                                <?php else: ?>
                                <span class="deadline-badge not-set">Not Set</span>
                                <?php endif; ?>
                            </div>

                            <div class="card-body">
                                <?php if ($deadline): ?>
                                <div class="deadline-info">
                                    <i class="fas fa-calendar-day"></i>
                                    <div>
                                        <strong>Deadline:</strong>
                                        <p><?php echo date('F j, Y', strtotime($deadline['deadline_date'])); ?></p>
                                    </div>
                                </div>
                                <?php if ($deadline['description']): ?>
                                <div class="deadline-description">
                                    <i class="fas fa-info-circle"></i>
                                    <p><?php echo htmlspecialchars($deadline['description']); ?></p>
                                </div>
                                <?php endif; ?>
                                <?php else: ?>
                                <p class="no-deadline">No deadline set for this document type</p>
                                <?php endif; ?>
                            </div>

                            <div class="card-actions">
                                <?php if ($deadline): ?>
                                <button class="btn-edit" onclick="editDeadline(<?php echo $deadline['id']; ?>, '<?php echo $doc_name; ?>', '<?php echo $deadline['deadline_date']; ?>', '<?php echo htmlspecialchars($deadline['description'] ?? '', ENT_QUOTES); ?>')">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <button class="btn-delete" onclick="deleteDeadline(<?php echo $deadline['id']; ?>, '<?php echo $doc_name; ?>')">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                                <?php else: ?>
                                <button class="btn-add" onclick="addDeadline('<?php echo $doc_key; ?>', '<?php echo $doc_name; ?>', 'Semester')">
                                    <i class="fas fa-plus"></i> Set Deadline
                                </button>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Add/Edit Deadline Modal -->
    <div id="deadlineModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <i class="fas fa-calendar-plus"></i>
                <h3 id="modalTitle">Set Deadline</h3>
                <span class="close" onclick="closeDeadlineModal()">&times;</span>
            </div>
            <div class="modal-body">
                <input type="hidden" id="deadline_id">
                <input type="hidden" id="doc_type">
                <input type="hidden" id="doc_category">

                <div class="form-group">
                    <label class="form-label">Document Type</label>
                    <input type="text" id="doc_name" class="form-input" readonly>
                </div>

                <div class="form-group">
                    <label class="form-label">Deadline Date *</label>
                    <input type="date" id="deadline_date" class="form-input" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Description (Optional)</label>
                    <textarea id="deadline_description" class="form-textarea" rows="3" placeholder="Add notes or reminders about this deadline..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button class="modal-btn modal-btn-cancel" onclick="closeDeadlineModal()">Cancel</button>
                <button class="modal-btn modal-btn-confirm" onclick="saveDeadline()">
                    <i class="fas fa-save"></i> Save Deadline
                </button>
            </div>
        </div>
    </div>

    <style>
        /* Modal Styles */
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
        }

        .modal-content {
            background: white;
            margin: 5% auto;
            padding: 0;
            border-radius: 20px;
            width: 90%;
            max-width: 600px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .modal-header {
            padding: 2rem;
            background: linear-gradient(135deg, #8b7355, #a08968);
            color: white;
            display: flex;
            align-items: center;
            gap: 1rem;
            border-radius: 20px 20px 0 0;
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
            border-radius: 0 0 20px 20px;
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

        .modal-btn-confirm {
            background: linear-gradient(135deg, #8b7355, #a08968);
            color: white;
        }

        .modal-btn-confirm:hover {
            background: linear-gradient(135deg, #a08968, #8b7355);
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

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .form-input, .form-textarea {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid rgba(139, 115, 85, 0.2);
            border-radius: 12px;
            font-size: 1rem;
            font-family: inherit;
            transition: all 0.3s ease;
        }

        .form-textarea {
            resize: vertical;
        }

        .form-input:focus, .form-textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(139, 115, 85, 0.1);
        }
    </style>

    <script src="assets/js/dashboard.js"></script>
    <script>
        const academicYear = '<?php echo $academic_year; ?>';

        function showAddDeadlineModal() {
            document.getElementById('modalTitle').textContent = 'Set Deadline';
            document.getElementById('deadline_id').value = '';
            document.getElementById('deadlineModal').style.display = 'block';
        }

        function addDeadline(docType, docName, category) {
            document.getElementById('modalTitle').textContent = `Set Deadline for ${docName}`;
            document.getElementById('deadline_id').value = '';
            document.getElementById('doc_type').value = docType;
            document.getElementById('doc_name').value = docName;
            document.getElementById('doc_category').value = category;
            document.getElementById('deadline_date').value = '';
            document.getElementById('deadline_description').value = '';
            document.getElementById('deadlineModal').style.display = 'block';
        }

        function editDeadline(id, docName, deadlineDate, description) {
            document.getElementById('modalTitle').textContent = `Edit Deadline for ${docName}`;
            document.getElementById('deadline_id').value = id;
            document.getElementById('doc_name').value = docName;
            document.getElementById('deadline_date').value = deadlineDate;
            document.getElementById('deadline_description').value = description;
            document.getElementById('deadlineModal').style.display = 'block';
        }

        function closeDeadlineModal() {
            document.getElementById('deadlineModal').style.display = 'none';
        }

        function saveDeadline() {
            const deadlineId = document.getElementById('deadline_id').value;
            const docType = document.getElementById('doc_type').value;
            const docCategory = document.getElementById('doc_category').value;
            const deadlineDate = document.getElementById('deadline_date').value;
            const description = document.getElementById('deadline_description').value;

            if (!deadlineDate) {
                alert('Please select a deadline date');
                return;
            }

            const data = {
                deadline_id: deadlineId,
                document_type: docType,
                category: docCategory,
                deadline_date: deadlineDate,
                description: description,
                academic_year: academicYear
            };

            fetch('api/save-deadline.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    closeDeadlineModal();
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while saving the deadline.');
            });
        }

        function deleteDeadline(id, docName) {
            if (confirm(`Delete deadline for ${docName}?`)) {
                fetch('api/delete-deadline.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ deadline_id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Deadline deleted successfully!');
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while deleting the deadline.');
                });
            }
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('deadlineModal');
            if (event.target === modal) {
                closeDeadlineModal();
            }
        }
    </script>
</body>
</html>
