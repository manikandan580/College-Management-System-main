<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(strlen($_SESSION['sturecmsstuid'])==0) {   
    header('location:index.php');
} else {

    // Inactivate employee
    if(isset($_GET['inid'])) {
        $id = $_GET['inid'];
        $status = 0;
        $sql = "UPDATE tblemployees SET Status=:status WHERE id=:id";
        $query = $dbh->prepare($sql);
        $query->bindParam(':id',$id, PDO::PARAM_STR);
        $query->bindParam(':status',$status, PDO::PARAM_STR);
        $query->execute();
        echo "<script>alert('Staff deactivated successfully');</script>";
        echo "<script>window.location.href='manageemployee.php';</script>";
    }

    // Activate employee
    if(isset($_GET['id'])) {
        $id = $_GET['id'];
        $status = 1;
        $sql = "UPDATE tblemployees SET Status=:status WHERE id=:id";
        $query = $dbh->prepare($sql);
        $query->bindParam(':id',$id, PDO::PARAM_STR);
        $query->bindParam(':status',$status, PDO::PARAM_STR);
        $query->execute();
        echo "<script>alert('Staff activated successfully');</script>";
        echo "<script>window.location.href='manageemployee.php';</script>";
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Management System | Manage Staff</title>

    <!-- Google Fonts - Inter & Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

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
            background: #f8fafc;
        }

        /* Main Panel */
        .main-panel {
            margin-left: 280px;
            margin-top: 70px;
            padding: 30px;
            min-height: calc(100vh - 70px);
            background: #f8fafc;
            transition: all 0.3s;
        }

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e9ecef;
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
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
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
            color: #667eea;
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
            margin-bottom: 25px;
        }
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.03);
            display: flex;
            align-items: center;
            justify-content: space-between;
            border: 1px solid rgba(0,0,0,0.03);
            transition: all 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.1);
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
        .bg-gradient-1 { background: linear-gradient(135deg, #667eea, #764ba2); }
        .bg-gradient-2 { background: linear-gradient(135deg, #f093fb, #f5576c); }
        .bg-gradient-3 { background: linear-gradient(135deg, #4facfe, #00f2fe); }

        /* Table Card */
        .table-card {
            background: white;
            border-radius: 24px;
            border: none;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        .table-header {
            padding: 25px 30px;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .table-header h4 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
            color: white;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .table-header h4 i {
            font-size: 24px;
        }
        .add-btn {
            background: white;
            color: #667eea;
            border: none;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: all 0.3s;
        }
        .add-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(255,255,255,0.2);
            color: #764ba2;
        }

        .table-body {
            padding: 30px;
        }

        /* Modern Table */
        .modern-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
        }
        .modern-table thead th {
            background: #f8fafc;
            color: #475569;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 15px 20px;
            border: none;
        }
        .modern-table tbody tr {
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
            border-radius: 16px;
            transition: all 0.2s;
        }
        .modern-table tbody tr:hover {
            background: #f8fafc;
            transform: scale(1.01);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.1);
        }
        .modern-table tbody td {
            padding: 18px 20px;
            border: none;
            font-size: 14px;
            color: #334155;
            vertical-align: middle;
        }
        .modern-table tbody td:first-child {
            border-radius: 16px 0 0 16px;
        }
        .modern-table tbody td:last-child {
            border-radius: 0 16px 16px 0;
        }

        /* Status Badges */
        .status-badge {
            padding: 6px 15px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        .status-active {
            background: #d1fae5;
            color: #065f46;
        }
        .status-inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        /* Action Buttons */
        .action-btns {
            display: flex;
            gap: 8px;
        }
        .btn-view, .btn-edit, .btn-delete, .btn-activate {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
        }
        .btn-view {
            background: linear-gradient(135deg, #667eea, #764ba2);
        }
        .btn-edit {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }
        .btn-delete {
            background: linear-gradient(135deg, #ef4444, #dc2626);
        }
        .btn-activate {
            background: linear-gradient(135deg, #10b981, #059669);
        }
        .btn-view:hover, .btn-edit:hover, .btn-delete:hover, .btn-activate:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            color: white;
        }

        /* DataTables Customization */
        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            padding: 8px 12px;
            font-size: 14px;
        }
        .dataTables_wrapper .dataTables_length select:focus,
        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: 8px !important;
            padding: 8px 12px !important;
            margin: 0 3px;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: linear-gradient(135deg, #667eea, #764ba2) !important;
            border: none !important;
            color: white !important;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-panel {
                margin-left: 0;
                padding: 20px;
            }
            .stats-grid {
                grid-template-columns: 1fr;
            }
            .table-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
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
                        <i class="fas fa-users-cog"></i>
                        Manage Staff
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php"><i class="fas fa-home me-1"></i>Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Manage Staff</li>
                        </ol>
                    </nav>
                </div>

                <?php
                // Get statistics
                $totalStaff = $dbh->query("SELECT COUNT(*) as count FROM tblemployees")->fetch(PDO::FETCH_OBJ);
                $activeStaff = $dbh->query("SELECT COUNT(*) as count FROM tblemployees WHERE Status=1")->fetch(PDO::FETCH_OBJ);
                $inactiveStaff = $dbh->query("SELECT COUNT(*) as count FROM tblemployees WHERE Status=0")->fetch(PDO::FETCH_OBJ);
                ?>

                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Total Staff</h4>
                            <h2><?php echo $totalStaff->count; ?></h2>
                        </div>
                        <div class="stat-icon bg-gradient-1">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Active Staff</h4>
                            <h2><?php echo $activeStaff->count; ?></h2>
                        </div>
                        <div class="stat-icon bg-gradient-2">
                            <i class="fas fa-user-check"></i>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Inactive Staff</h4>
                            <h2><?php echo $inactiveStaff->count; ?></h2>
                        </div>
                        <div class="stat-icon bg-gradient-3">
                            <i class="fas fa-user-slash"></i>
                        </div>
                    </div>
                </div>

                <!-- Table Card -->
                <div class="table-card">
                    <div class="table-header">
                        <h4>
                            <i class="fas fa-list"></i>
                            Staff List
                        </h4>
                        <a href="addemployee.php" class="add-btn">
                            <i class="fas fa-plus"></i>
                            Add New Staff
                        </a>
                    </div>
                    <div class="table-body">

                        <table class="modern-table" id="staffTable">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Staff ID</th>
                                    <th>Staff Name</th>
                                    <th>Subject</th>
                                    <th>Course</th>
                                    <th>Status</th>
                                    <th>Reg Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
<?php
$sql = "SELECT tblemployees.id, tblemployees.EmpId, tblemployees.FirstName, tblemployees.LastName, 
        tblemployees.Subjects, tblemployees.Status, tblemployees.RegDate,
        tblcourse.CourseName
        FROM tblemployees
        JOIN tblcourse ON tblcourse.id = tblemployees.CourseId
        ORDER BY tblemployees.id DESC";

$query = $dbh->prepare($sql);
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);
$cnt = 1;
if($query->rowCount() > 0) {
    foreach($results as $result) { ?>
        <tr>
            <td><strong>#<?php echo str_pad($cnt, 3, '0', STR_PAD_LEFT); ?></strong></td>
            <td><span class="badge bg-dark"><?php echo htmlentities($result->EmpId); ?></span></td>
            <td>
                <i class="fas fa-user-circle me-2 text-primary"></i>
                <?php echo htmlentities($result->FirstName) . ' ' . htmlentities($result->LastName); ?>
            </td>
            <td><?php echo htmlentities($result->Subjects ?: 'N/A'); ?></td>
            <td><span class="badge bg-info text-dark"><?php echo htmlentities($result->CourseName); ?></span></td>
            <td>
                <?php if($result->Status == 1) { ?>
                    <span class="status-badge status-active">
                        <i class="fas fa-circle me-1" style="font-size: 8px;"></i>
                        Active
                    </span>
                <?php } else { ?>
                    <span class="status-badge status-inactive">
                        <i class="fas fa-circle me-1" style="font-size: 8px;"></i>
                        Inactive
                    </span>
                <?php } ?>
            </td>
            <td>
                <i class="fas fa-calendar-alt me-1 text-muted"></i>
                <?php echo date('d M Y', strtotime($result->RegDate)); ?>
            </td>
            <td>
                <div class="action-btns">
                    <a href="editemployee.php?empid=<?php echo htmlentities($result->id); ?>" class="btn-edit" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    <?php if($result->Status == 1) { ?>
                        <a href="manageemployee.php?inid=<?php echo htmlentities($result->id); ?>" class="btn-delete" title="Deactivate" onclick="return confirm('Are you sure you want to deactivate this staff?');">
                            <i class="fas fa-ban"></i>
                        </a>
                    <?php } else { ?>
                        <a href="manageemployee.php?id=<?php echo htmlentities($result->id); ?>" class="btn-activate" title="Activate" onclick="return confirm('Are you sure you want to activate this staff?');">
                            <i class="fas fa-check"></i>
                        </a>
                    <?php } ?>
                </div>
            </td>
        </tr>
<?php $cnt++; } } else { ?>
        <tr>
            <td colspan="8" class="text-center py-5">
                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                <p class="text-muted">No staff found</p>
                <a href="addemployee.php" class="btn btn-primary">Add New Staff</a>
            </td>
        </tr>
<?php } ?>
                            </tbody>
                        </table>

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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="js/off-canvas.js"></script>
<script src="js/misc.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    $('#staffTable').DataTable({
        responsive: true,
        pageLength: 10,
        lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]],
        language: {
            search: "<i class='fas fa-search'></i> Search:",
            searchPlaceholder: "Search staff...",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            paginate: {
                first: '<i class="fas fa-angle-double-left"></i>',
                previous: '<i class="fas fa-angle-left"></i>',
                next: '<i class="fas fa-angle-right"></i>',
                last: '<i class="fas fa-angle-double-right"></i>'
            }
        }
    });
});
</script>

</body>
</html>

<?php } ?>