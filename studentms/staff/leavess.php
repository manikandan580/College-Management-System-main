<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(strlen($_SESSION['emplogin'])==0) {   
    header('location:index.php');
} else {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Management System | Student Leaves</title>

    <!-- Google Fonts - Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f4f7fc;
        }

        /* Main Panel */
        .main-panel {
            margin-left: 0;
            margin-top: 20px;
            padding: 0px;
            min-height: calc(100vh - 70px);
            background: #f4f7fc;
            transition: all 0.3s;
        }

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e0e7ff;
        }
        .page-header h3 {
            font-size: 28px;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .page-header h3 i {
            color: #4361ee;
            font-size: 32px;
        }
        .breadcrumb {
            margin: 0;
            background: white;
            padding: 10px 20px;
            border-radius: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .breadcrumb-item a {
            color: #4361ee;
            text-decoration: none;
            font-weight: 500;
        }
        .breadcrumb-item.active {
            color: #64748b;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            border: 1px solid #e9ecef;
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(67, 97, 238, 0.1);
        }
        .stat-info h4 {
            font-size: 14px;
            color: #64748b;
            font-weight: 500;
            margin-bottom: 5px;
        }
        .stat-info h2 {
            font-size: 28px;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
        }
        .bg-1 { background: linear-gradient(135deg, #4361ee, #3a0ca3); }
        .bg-2 { background: linear-gradient(135deg, #10b981, #059669); }
        .bg-3 { background: linear-gradient(135deg, #f59e0b, #d97706); }

        /* Table Card */
        .table-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            overflow: hidden;
            border: 1px solid #e9ecef;
        }
        .table-header {
            background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            padding: 20px 30px;
        }
        .table-header h4 {
            color: white;
            margin: 0;
            font-size: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .table-body {
            padding: 30px;
        }

        /* Modern Table */
        .modern-table {
            width: 100%;
            border-collapse: collapse;
        }
        .modern-table thead th {
            background: #f8fafc;
            color: #475569;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 15px 20px;
            border-bottom: 2px solid #e2e8f0;
        }
        .modern-table tbody td {
            padding: 15px 20px;
            border-bottom: 1px solid #e9ecef;
            color: #334155;
            vertical-align: middle;
        }
        .modern-table tbody tr:hover {
            background: #f8fafc;
        }

        /* Badges */
        .badge-dept {
            background: #dbeafe;
            color: #1e40af;
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .badge-course {
            background: #e0f2fe;
            color: #0369a1;
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .badge-year {
            background: #fef9c3;
            color: #854d0e;
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        /* Status Badges */
        .status-badge {
            padding: 6px 15px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .status-approved {
            background: #d1fae5;
            color: #065f46;
        }
        .status-rejected {
            background: #fee2e2;
            color: #991b1b;
        }
        .status-pending {
            background: #fed7aa;
            color: #92400e;
        }

        /* Action Button */
        .view-btn {
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            color: white;
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s;
        }
        .view-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
            color: white;
        }

        /* Student Info */
        .student-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .student-avatar {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
            font-weight: 600;
        }

        /* DataTables Customization */
        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 14px;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: 6px !important;
            padding: 6px 12px !important;
            margin: 0 3px;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: linear-gradient(135deg, #4361ee, #3a0ca3) !important;
            border: none !important;
            color: white !important;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }
        .empty-state i {
            font-size: 64px;
            color: #e2e8f0;
            margin-bottom: 20px;
        }
        .empty-state h5 {
            color: #1e293b;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .empty-state p {
            color: #64748b;
            margin-bottom: 20px;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 768px) {
            .main-panel {
                margin-left: 0;
                padding: 20px;
            }
            .stats-grid {
                grid-template-columns: 1fr;
            }
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
        }
    </style>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap 5 JS -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
</head>
<body>

<div class="container-scroller">
    
    <!-- Header -->
    <?php include_once('includes/header.php'); ?>
    
    <div class="container-fluid page-body-wrapper">
        
        <!-- Sidebar -->
        <?php include_once('includes/sidebar.php'); ?>
        
        <!-- Main Panel -->
        <div class="main-panel">
            <div class="content-wrapper">

                <!-- Page Header -->
                <div class="page-header">
                    <h3>
                        <i class="fas fa-calendar-alt"></i>
                        Student Leave Applications
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Student Leaves</li>
                        </ol>
                    </nav>
                </div>

                <?php
                // Get statistics
                $totalLeaves = $dbh->query("SELECT COUNT(*) as count FROM tblleavess")->fetch(PDO::FETCH_OBJ);
                $approvedLeaves = $dbh->query("SELECT COUNT(*) as count FROM tblleavess WHERE Status=1")->fetch(PDO::FETCH_OBJ);
                $pendingLeaves = $dbh->query("SELECT COUNT(*) as count FROM tblleavess WHERE Status=0")->fetch(PDO::FETCH_OBJ);
                $rejectedLeaves = $dbh->query("SELECT COUNT(*) as count FROM tblleavess WHERE Status=2")->fetch(PDO::FETCH_OBJ);
                ?>

                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Total Applications</h4>
                            <h2><?php echo $totalLeaves->count; ?></h2>
                        </div>
                        <div class="stat-icon bg-1">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Approved</h4>
                            <h2><?php echo $approvedLeaves->count; ?></h2>
                        </div>
                        <div class="stat-icon bg-2">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Pending</h4>
                            <h2><?php echo $pendingLeaves->count; ?></h2>
                        </div>
                        <div class="stat-icon bg-3">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>

                <!-- Table Card -->
                <div class="table-card">
                    <div class="table-header">
                        <h4>
                            <i class="fas fa-list"></i>
                            Student Leave Applications List
                        </h4>
                    </div>
                    <div class="table-body">
                        <div class="table-responsive">
                            <table class="modern-table" id="leavesTable">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Student</th>
                                        <th>Department</th>
                                        <th>Course</th>
                                        <th>Year</th>
                                        <th>Leave Type</th>
                                        <th>Posting Date</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    // Fixed SQL query with proper joins
                                    $sql = "SELECT 
                                                l.id as lid,
                                                s.StudentName,
                                                s.StudentEmail,
                                                s.StuID,
                                                s.StudentId,
                                                s.DepartmentId,
                                                s.CourseId,
                                                s.Year,
                                                d.DepartmentName,
                                                c.CourseName,
                                                l.LeaveType,
                                                l.PostingDate,
                                                l.Status
                                            FROM tblleavess l
                                            JOIN tblstudent s ON l.stuid = s.StudentId
                                            LEFT JOIN tbldepartments d ON d.id = s.DepartmentId
                                            LEFT JOIN tblcourse c ON c.id = s.CourseId
                                            ORDER BY l.id DESC";

                                    $query = $dbh->prepare($sql);
                                    $query->execute();
                                    $results = $query->fetchAll(PDO::FETCH_OBJ);
                                    $cnt = 1;

                                    if($query->rowCount() > 0) {
                                        foreach($results as $result) {         
                                    ?>  
                                    <tr>
                                        <td><strong>#<?php echo str_pad($cnt, 3, '0', STR_PAD_LEFT); ?></strong></td>
                                        <td>
                                            <div class="student-info">
                                                <div class="student-avatar">
                                                    <?php echo strtoupper(substr($result->StudentName, 0, 1)); ?>
                                                </div>
                                                <div>
                                                    <div><?php echo htmlentities($result->StudentName); ?></div>
                                                    <small class="text-muted"><?php echo htmlentities($result->StudentEmail); ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge-dept">
                                                <i class="fas fa-building"></i>
                                                <?php echo htmlentities($result->DepartmentName ?? 'N/A'); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge-course">
                                                <i class="fas fa-graduation-cap"></i>
                                                <?php echo htmlentities($result->CourseName ?? 'N/A'); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge-year">
                                                <i class="fas fa-calendar"></i>
                                                <?php echo htmlentities($result->Year ?? 'N/A'); ?> Year
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-info text-dark">
                                                <i class="fas fa-tag"></i>
                                                <?php echo htmlentities($result->LeaveType); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <i class="fas fa-calendar-alt me-1 text-muted"></i>
                                            <?php echo date('d M Y', strtotime($result->PostingDate)); ?>
                                        </td>
                                        <td>
                                            <?php 
                                            if($result->Status == 1) { ?>
                                                <span class="status-badge status-approved">
                                                    <i class="fas fa-check-circle"></i> Approved
                                                </span>
                                            <?php } elseif($result->Status == 2) { ?>
                                                <span class="status-badge status-rejected">
                                                    <i class="fas fa-times-circle"></i> Rejected
                                                </span>
                                            <?php } else { ?>
                                                <span class="status-badge status-pending">
                                                    <i class="fas fa-clock"></i> Pending
                                                </span>
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <a href="leave-details.php?leaveid=<?php echo $result->lid; ?>" class="view-btn">
                                                <i class="fas fa-eye"></i>
                                                View
                                            </a>
                                        </td>
                                    </tr>
                                    <?php $cnt++; } } else { ?>
                                    <tr>
                                        <td colspan="9" class="text-center py-5">
                                            <div class="empty-state">
                                                <i class="fas fa-calendar-alt"></i>
                                                <h5>No Leave Applications Found</h5>
                                                <p>There are no student leave applications yet.</p>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Footer -->
            <?php include_once('includes/footer.php'); ?>
        </div>

    </div>
</div>

<!-- Scripts -->
<script src="vendors/js/vendor.bundle.base.js"></script>
<script src="js/off-canvas.js"></script>
<script src="js/misc.js"></script>

<script>
$(document).ready(function() {
    $('#leavesTable').DataTable({
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
        language: {
            search: "<i class='fas fa-search'></i> Search:",
            searchPlaceholder: "Search leaves...",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ applications",
            infoEmpty: "Showing 0 to 0 of 0 applications",
            paginate: {
                first: '<i class="fas fa-angle-double-left"></i>',
                previous: '<i class="fas fa-angle-left"></i>',
                next: '<i class="fas fa-angle-right"></i>',
                last: '<i class="fas fa-angle-double-right"></i>'
            }
        },
        order: [[6, 'desc']] // Sort by posting date descending
    });
});
</script>

</body>
</html>
<?php } ?>