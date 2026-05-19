<?php
session_start();
include('includes/dbconnection.php');

if(strlen($_SESSION['sturecmsstuid'])==0){
    header('location:index.php');
    exit();
}

$msg = "";
$error = "";

/* ===== DELETE ===== */
if(isset($_GET['delid'])){
    $id = intval($_GET['delid']);

    // Check if combination exists before deleting
    $check = $dbh->prepare("SELECT id FROM tblsubjectcombination WHERE id=:id");
    $check->bindParam(':id', $id, PDO::PARAM_INT);
    $check->execute();

    if($check->rowCount() > 0) {
        $delete = $dbh->prepare("DELETE FROM tblsubjectcombination WHERE id=:id");
        $delete->bindParam(':id', $id, PDO::PARAM_INT);

        if($delete->execute()){
            $msg = "Record Deleted Successfully";
        } else {
            $error = "Something went wrong!";
        }
    } else {
        $error = "Record not found!";
    }
}

/* ===== FETCH DATA ===== */
$sql = "SELECT sc.id, d.DepartmentName, c.CourseName, s.SubjectName, sc.status
        FROM tblsubjectcombination sc
        LEFT JOIN tbldepartments d ON d.id = sc.DepartmentId
        LEFT JOIN tblcourse c ON c.id = sc.CourseId
        LEFT JOIN tblsubjects s ON s.id = sc.SubjectId
        ORDER BY sc.id DESC";

$data = $dbh->query($sql)->fetchAll(PDO::FETCH_ASSOC);

// Get statistics
$totalCombinations = count($data);
$activeCombinations = 0;
$inactiveCombinations = 0;
foreach($data as $row) {
    if(isset($row['status']) && $row['status'] == 1) {
        $activeCombinations++;
    } else {
        $inactiveCombinations++;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Management System | Manage Subject Combinations</title>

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

        /* Alert Messages */
        .alert-custom {
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            animation: slideIn 0.3s ease;
            border: none;
        }
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }
        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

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
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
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
        .add-btn {
            background: white;
            color: #4361ee;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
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
            color: #3a0ca3;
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
        .badge-subject {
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
        .btn-edit, .btn-delete {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }
        .btn-edit {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }
        .btn-delete {
            background: linear-gradient(135deg, #ef4444, #dc2626);
        }
        .btn-edit:hover, .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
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
            .table-header {
                flex-direction: column;
                align-items: flex-start;
            }
            .action-btns {
                flex-direction: column;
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

    <script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location = "manage-subjectcombination.php?delid=" + id;
            }
        });
    }
    </script>

    <!-- SweetAlert2 for better alerts -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
                        <i class="fas fa-link"></i>
                        Manage Subject Combinations
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Subject Combinations</li>
                        </ol>
                    </nav>
                </div>

                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Total Combinations</h4>
                            <h2><?php echo $totalCombinations; ?></h2>
                        </div>
                        <div class="stat-icon bg-1">
                            <i class="fas fa-link"></i>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Active</h4>
                            <h2><?php echo $activeCombinations; ?></h2>
                        </div>
                        <div class="stat-icon bg-2">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Inactive</h4>
                            <h2><?php echo $inactiveCombinations; ?></h2>
                        </div>
                        <div class="stat-icon bg-3">
                            <i class="fas fa-times-circle"></i>
                        </div>
                    </div>
                </div>

                <!-- Alert Messages -->
                <?php if($msg) { ?>
                    <div class="alert-custom alert-success">
                        <i class="fas fa-check-circle fa-lg"></i>
                        <span><?php echo $msg; ?></span>
                    </div>
                    <script>
                        setTimeout(function() {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: '<?php echo $msg; ?>',
                                timer: 3000,
                                showConfirmButton: false
                            });
                        }, 100);
                    </script>
                <?php } ?>

                <?php if($error) { ?>
                    <div class="alert-custom alert-danger">
                        <i class="fas fa-exclamation-circle fa-lg"></i>
                        <span><?php echo $error; ?></span>
                    </div>
                    <script>
                        setTimeout(function() {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: '<?php echo $error; ?>',
                                timer: 3000,
                                showConfirmButton: false
                            });
                        }, 100);
                    </script>
                <?php } ?>

                <!-- Table Card -->
                <div class="table-card">
                    <div class="table-header">
                        <h4>
                            <i class="fas fa-list"></i>
                            Subject Combinations List
                        </h4>
                        <a href="add-subjectcombination.php" class="add-btn">
                            <i class="fas fa-plus"></i>
                            Add New Combination
                        </a>
                    </div>
                    <div class="table-body">
                        <div class="table-responsive">
                            <table class="modern-table" id="combinationTable">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Department</th>
                                        <th>Course</th>
                                        <th>Subject</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(count($data) > 0) {
                                        $count = 1;
                                        foreach($data as $row) { 
                                            // Handle possible missing data
                                            $deptName = isset($row['DepartmentName']) ? $row['DepartmentName'] : 'N/A';
                                            $courseName = isset($row['CourseName']) ? $row['CourseName'] : 'N/A';
                                            $subjectName = isset($row['SubjectName']) ? $row['SubjectName'] : 'N/A';
                                            $status = isset($row['status']) ? $row['status'] : 0;
                                    ?>
                                    <tr>
                                        <td><strong>#<?php echo str_pad($count, 3, '0', STR_PAD_LEFT); ?></strong></td>
                                        <td>
                                            <span class="badge-dept">
                                                <i class="fas fa-building"></i>
                                                <?php echo htmlspecialchars($deptName); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge-course">
                                                <i class="fas fa-graduation-cap"></i>
                                                <?php echo htmlspecialchars($courseName); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge-subject">
                                                <i class="fas fa-book"></i>
                                                <?php echo htmlspecialchars($subjectName); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if($status == 1) { ?>
                                                <span class="status-badge status-active">
                                                    <i class="fas fa-check-circle"></i> Active
                                                </span>
                                            <?php } else { ?>
                                                <span class="status-badge status-inactive">
                                                    <i class="fas fa-times-circle"></i> Inactive
                                                </span>
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <div class="action-btns">
                                                <a href="edit-subjectcombination.php?id=<?php echo $row['id']; ?>" 
                                                   class="btn-edit" 
                                                   title="Edit Combination">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button onclick="confirmDelete(<?php echo $row['id']; ?>)" 
                                                        class="btn-delete" 
                                                        title="Delete Combination">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php $count++; } } else { ?>
                                    <tr>
                                        <td colspan="6">
                                            <div class="empty-state">
                                                <i class="fas fa-link"></i>
                                                <h5>No Subject Combinations Found</h5>
                                                <p>Add your first subject combination to get started.</p>
                                                <a href="add-subjectcombination.php" class="btn btn-primary">Add New Combination</a>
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
    $('#combinationTable').DataTable({
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
        language: {
            search: "<i class='fas fa-search'></i> Search:",
            searchPlaceholder: "Search combinations...",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ combinations",
            infoEmpty: "Showing 0 to 0 of 0 combinations",
            paginate: {
                first: '<i class="fas fa-angle-double-left"></i>',
                previous: '<i class="fas fa-angle-left"></i>',
                next: '<i class="fas fa-angle-right"></i>',
                last: '<i class="fas fa-angle-double-right"></i>'
            }
        },
        columnDefs: [
            { orderable: false, targets: [5] }
        ]
    });

    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        $('.alert-custom').fadeOut('slow');
    }, 5000);
});
</script>

</body>
</html>