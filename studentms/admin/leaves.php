<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(strlen($_SESSION['sturecmsaid'])==0) {   
    header('location:index.php');
} else {

// Get statistics
$totalLeaves = $dbh->query("SELECT COUNT(*) as count FROM tblleaves")->fetch(PDO::FETCH_OBJ);
$approvedLeaves = $dbh->query("SELECT COUNT(*) as count FROM tblleaves WHERE Status=1")->fetch(PDO::FETCH_OBJ);
$pendingLeaves = $dbh->query("SELECT COUNT(*) as count FROM tblleaves WHERE Status=0")->fetch(PDO::FETCH_OBJ);
$rejectedLeaves = $dbh->query("SELECT COUNT(*) as count FROM tblleaves WHERE Status=2")->fetch(PDO::FETCH_OBJ);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Management System | All Leaves</title>

    <!-- Google Fonts - Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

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
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f4f7fc;
        }

        /* Main Panel */
        .main-panel {
            margin-left: 280px;
            margin-top: 70px;
            padding: 30px;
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
            grid-template-columns: repeat(4, 1fr);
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
        .bg-total { background: linear-gradient(135deg, #4361ee, #3a0ca3); }
        .bg-approved { background: linear-gradient(135deg, #10b981, #059669); }
        .bg-pending { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .bg-rejected { background: linear-gradient(135deg, #ef4444, #dc2626); }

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

        /* Employee Info */
        .employee-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .employee-avatar {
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
        .employee-details {
            line-height: 1.4;
        }
        .employee-name {
            font-weight: 600;
            color: #1e293b;
        }
        .employee-id {
            font-size: 12px;
            color: #64748b;
        }

        /* Leave Type Badge */
        .leave-badge {
            background: #dbeafe;
            color: #1e40af;
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        /* Date Badge */
        .date-badge {
            background: #f1f5f9;
            color: #334155;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .date-badge i {
            color: #4361ee;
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
        .status-pending {
            background: #fed7aa;
            color: #92400e;
        }
        .status-rejected {
            background: #fee2e2;
            color: #991b1b;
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
                        All Leaves
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">All Leaves</li>
                        </ol>
                    </nav>
                </div>

                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Total Leaves</h4>
                            <h2><?php echo $totalLeaves->count; ?></h2>
                        </div>
                        <div class="stat-icon bg-total">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Approved</h4>
                            <h2><?php echo $approvedLeaves->count; ?></h2>
                        </div>
                        <div class="stat-icon bg-approved">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Pending</h4>
                            <h2><?php echo $pendingLeaves->count; ?></h2>
                        </div>
                        <div class="stat-icon bg-pending">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Rejected</h4>
                            <h2><?php echo $rejectedLeaves->count; ?></h2>
                        </div>
                        <div class="stat-icon bg-rejected">
                            <i class="fas fa-times-circle"></i>
                        </div>
                    </div>
                </div>

                <!-- Table Card -->
                <div class="table-card">
                    <div class="table-header">
                        <h4>
                            <i class="fas fa-list"></i>
                            Leave Applications List
                        </h4>
                    </div>
                    <div class="table-body">
                        <div class="table-responsive">
                            <table class="modern-table" id="leavesTable">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Employee</th>
                                        <th>Leave Type</th>
                                        <th>Posting Date</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $sql = "SELECT 
                                                tblleaves.id as lid,
                                                tblemployees.FirstName,
                                                tblemployees.LastName,
                                                tblemployees.EmpId,
                                                tblemployees.id,
                                                tblleaves.LeaveType,
                                                tblleaves.PostingDate,
                                                tblleaves.Status 
                                            FROM tblleaves 
                                            JOIN tblemployees ON tblleaves.empid = tblemployees.id 
                                            ORDER BY lid DESC";

                                    $query = $dbh->prepare($sql);
                                    $query->execute();
                                    $results=$query->fetchAll(PDO::FETCH_OBJ);
                                    $cnt=1;

                                    if($query->rowCount() > 0) {
                                        foreach($results as $result) {         
                                    ?>  
                                    <tr>
                                        <td><strong>#<?php echo str_pad($cnt, 3, '0', STR_PAD_LEFT); ?></strong></td>
                                        <td>
                                            <a href="editemployee.php?empid=<?php echo $result->id; ?>" class="text-decoration-none" target="_blank">
                                                <div class="employee-info">
                                                    <div class="employee-avatar">
                                                        <?php echo strtoupper(substr($result->FirstName, 0, 1)); ?>
                                                    </div>
                                                    <div class="employee-details">
                                                        <div class="employee-name">
                                                            <?php echo htmlentities($result->FirstName." ".$result->LastName); ?>
                                                        </div>
                                                        <div class="employee-id">
                                                            <?php echo htmlentities($result->EmpId); ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </td>
                                        <td>
                                            <span class="leave-badge">
                                                <i class="fas fa-tag"></i>
                                                <?php echo htmlentities($result->LeaveType); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="date-badge">
                                                <i class="fas fa-calendar-alt"></i>
                                                <?php echo date('d M Y', strtotime($result->PostingDate)); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php 
                                            if($result->Status == 1){
                                            ?>
                                                <span class="status-badge status-approved">
                                                    <i class="fas fa-check-circle"></i>
                                                    Approved
                                                </span>
                                            <?php } else if($result->Status == 2) { ?>
                                                <span class="status-badge status-rejected">
                                                    <i class="fas fa-times-circle"></i>
                                                    Rejected
                                                </span>
                                            <?php } else { ?>
                                                <span class="status-badge status-pending">
                                                    <i class="fas fa-clock"></i>
                                                    Pending
                                                </span>
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <a href="leave-details.php?leaveid=<?php echo $result->lid; ?>" class="view-btn">
                                                <i class="fas fa-eye"></i>
                                                View Details
                                            </a>
                                        </td>
                                    </tr>
                                    <?php $cnt++; } } else { ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <i class="fas fa-calendar-alt fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">No leave applications found</p>
                                            <a href="apply-leave.php" class="btn btn-primary">Apply for Leave</a>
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
            info: "Showing _START_ to _END_ of _TOTAL_ leaves",
            infoEmpty: "Showing 0 to 0 of 0 leaves",
            paginate: {
                first: '<i class="fas fa-angle-double-left"></i>',
                previous: '<i class="fas fa-angle-left"></i>',
                next: '<i class="fas fa-angle-right"></i>',
                last: '<i class="fas fa-angle-double-right"></i>'
            }
        },
        columnDefs: [
            { orderable: false, targets: [5] } // Disable sorting on Actions column
        ],
        order: [[3, 'desc']] // Sort by Posting Date descending
    });
});
</script>

</body>
</html>
<?php } ?>