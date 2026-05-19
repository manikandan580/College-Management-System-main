<?php
session_start();
include('includes/dbconnection.php');

if(strlen($_SESSION['sturecmsstuid'])==0){
    header('location:index.php');
    exit();
}

$msg="";
$error="";

// Delete Fees
if(isset($_GET['delid'])){
    $id=intval($_GET['delid']);
    $sql="DELETE FROM tblfeesstructure WHERE ID=:id";
    $query=$dbh->prepare($sql);
    $query->bindParam(':id',$id,PDO::PARAM_INT);
    if($query->execute()){
        $msg="Fees Structure Deleted Successfully!";
    } else {
        $error="Something went wrong!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Management System | Manage Fees</title>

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
        .bg-1 { background: linear-gradient(135deg, #4361ee, #3a0ca3); }
        .bg-2 { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .bg-3 { background: linear-gradient(135deg, #10b981, #059669); }
        .bg-4 { background: linear-gradient(135deg, #ef4444, #dc2626); }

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
        .badge-course {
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
        .badge-dept {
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

        /* Fees Amount */
        .fees-amount {
            font-weight: 700;
            color: #059669;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 4px;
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

        /* Page Size Selector */
        .page-size-selector {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }
        .page-size-selector label {
            font-weight: 500;
            color: #475569;
            font-size: 14px;
        }
        .page-size-selector select {
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 14px;
            color: #334155;
            cursor: pointer;
            background: white;
        }
        .page-size-selector select:focus {
            border-color: #4361ee;
            outline: none;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }

        /* Pagination Container */
        .pagination-container {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        .pagination-info {
            color: #64748b;
            font-size: 14px;
        }
        .pagination-info strong {
            color: #4361ee;
        }
        .pagination {
            gap: 5px;
            margin: 0;
        }
        .page-link {
            border: none;
            padding: 10px 15px;
            border-radius: 8px !important;
            color: #4361ee;
            font-weight: 500;
            transition: all 0.3s;
            min-width: 40px;
            text-align: center;
        }
        .page-link:hover {
            background: #4361ee;
            color: white;
        }
        .page-item.active .page-link {
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            color: white;
        }
        .page-item.disabled .page-link {
            background: #e9ecef;
            color: #adb5bd;
            cursor: not-allowed;
        }
        .page-item .page-link i {
            font-size: 12px;
        }

        /* DataTables Customization */
        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 14px;
        }
        .dataTables_wrapper .dataTables_filter input:focus,
        .dataTables_wrapper .dataTables_length select:focus {
            border-color: #4361ee;
            outline: none;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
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
            .pagination-container {
                flex-direction: column;
                align-items: flex-start;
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
                        <i class="fas fa-file-invoice"></i>
                        Manage Fees Structure
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Manage Fees</li>
                        </ol>
                    </nav>
                </div>

                <?php
                // Get statistics
                $totalFees = $dbh->query("SELECT COUNT(*) as count FROM tblfeesstructure")->fetch(PDO::FETCH_OBJ);
                $totalCourses = $dbh->query("SELECT COUNT(DISTINCT CourseID) as count FROM tblfeesstructure")->fetch(PDO::FETCH_OBJ);
                $totalDepts = $dbh->query("SELECT COUNT(DISTINCT DepartmentID) as count FROM tblfeesstructure")->fetch(PDO::FETCH_OBJ);
                $totalAmount = $dbh->query("SELECT SUM(TotalFees) as total FROM tblfeesstructure")->fetch(PDO::FETCH_OBJ);
                ?>

                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Total Records</h4>
                            <h2><?php echo $totalFees->count; ?></h2>
                        </div>
                        <div class="stat-icon bg-1">
                            <i class="fas fa-file-invoice"></i>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Courses</h4>
                            <h2><?php echo $totalCourses->count; ?></h2>
                        </div>
                        <div class="stat-icon bg-2">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Departments</h4>
                            <h2><?php echo $totalDepts->count; ?></h2>
                        </div>
                        <div class="stat-icon bg-3">
                            <i class="fas fa-building"></i>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Total Amount</h4>
                            <h2>₹<?php echo number_format($totalAmount->total ?? 0, 2); ?></h2>
                        </div>
                        <div class="stat-icon bg-4">
                            <i class="fas fa-rupee-sign"></i>
                        </div>
                    </div>
                </div>

                <!-- Alert Messages -->
                <?php if($msg != ""){ ?>
                    <div class="alert-custom alert-success">
                        <i class="fas fa-check-circle fa-lg"></i>
                        <span><?php echo $msg; ?></span>
                    </div>
                <?php } ?>

                <?php if($error != ""){ ?>
                    <div class="alert-custom alert-danger">
                        <i class="fas fa-exclamation-circle fa-lg"></i>
                        <span><?php echo $error; ?></span>
                    </div>
                <?php } ?>

                <!-- Table Card -->
                <div class="table-card">
                    <div class="table-header">
                        <h4>
                            <i class="fas fa-list"></i>
                            Fees Structure List
                        </h4>
                        <a href="add-fees.php" class="add-btn">
                            <i class="fas fa-plus"></i>
                            Add New Fees
                        </a>
                    </div>
                    <div class="table-body">

                        <?php
                        // Pagination setup with page size option
                        $pageno = isset($_GET['pageno']) ? intval($_GET['pageno']) : 1;
                        $no_of_records_per_page = isset($_GET['per_page']) ? intval($_GET['per_page']) : 10;
                        
                        // Validate page size
                        $valid_page_sizes = [5, 10, 25, 50, 100];
                        if(!in_array($no_of_records_per_page, $valid_page_sizes)) {
                            $no_of_records_per_page = 10;
                        }
                        
                        $offset = ($pageno - 1) * $no_of_records_per_page;

                        // Get total rows
                        $ret = "SELECT ID FROM tblfeesstructure";
                        $query1 = $dbh->prepare($ret);
                        $query1->execute();
                        $total_rows = $query1->rowCount();
                        $total_pages = ceil($total_rows / $no_of_records_per_page);
                        
                        // Ensure current page is valid
                        if($pageno > $total_pages && $total_pages > 0) {
                            $pageno = $total_pages;
                            $offset = ($pageno - 1) * $no_of_records_per_page;
                        }
                        
                        // Calculate showing range
                        $start_record = $offset + 1;
                        $end_record = min($offset + $no_of_records_per_page, $total_rows);
                        ?>

                        <!-- Page Size Selector -->
                        <div class="page-size-selector">
                            <label for="perPage">Show entries:</label>
                            <select id="perPage" onchange="changePerPage(this.value)">
                                <option value="5" <?php echo $no_of_records_per_page == 5 ? 'selected' : ''; ?>>5 entries</option>
                                <option value="10" <?php echo $no_of_records_per_page == 10 ? 'selected' : ''; ?>>10 entries</option>
                                <option value="25" <?php echo $no_of_records_per_page == 25 ? 'selected' : ''; ?>>25 entries</option>
                                <option value="50" <?php echo $no_of_records_per_page == 50 ? 'selected' : ''; ?>>50 entries</option>
                                <option value="100" <?php echo $no_of_records_per_page == 100 ? 'selected' : ''; ?>>100 entries</option>
                            </select>
                        </div>

                        <?php
                        // Fetch fees structure with pagination
                        $sql="SELECT f.ID, c.CourseName, d.DepartmentName, f.Year, f.TotalFees
                              FROM tblfeesstructure f
                              JOIN tblcourse c ON c.ID = f.CourseID
                              JOIN tbldepartments d ON d.ID = f.DepartmentID
                              ORDER BY f.ID DESC
                              LIMIT :offset, :perpage";

                        $query=$dbh->prepare($sql);
                        $query->bindParam(':offset', $offset, PDO::PARAM_INT);
                        $query->bindParam(':perpage', $no_of_records_per_page, PDO::PARAM_INT);
                        $query->execute();
                        $results=$query->fetchAll(PDO::FETCH_OBJ);
                        $cnt = $offset + 1;
                        ?>

                        <div class="table-responsive">
                            <table class="modern-table" id="feesTable">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Course</th>
                                        <th>Department</th>
                                        <th>Year</th>
                                        <th>Total Fees</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if($query->rowCount() > 0){
                                        foreach($results as $row){
                                    ?>
                                    <tr>
                                        <td><strong>#<?php echo str_pad($cnt, 3, '0', STR_PAD_LEFT); ?></strong></td>
                                        <td>
                                            <span class="badge-course">
                                                <i class="fas fa-graduation-cap"></i>
                                                <?php echo htmlspecialchars($row->CourseName); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge-dept">
                                                <i class="fas fa-building"></i>
                                                <?php echo htmlspecialchars($row->DepartmentName); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge-year">
                                                <i class="fas fa-calendar"></i>
                                                <?php echo htmlspecialchars($row->Year); ?> Year
                                            </span>
                                        </td>
                                        <td>
                                            <span class="fees-amount">
                                                <i class="fas fa-rupee-sign"></i>
                                                <?php echo number_format($row->TotalFees, 2); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-btns">
                                                <a href="edit-fees.php?id=<?php echo $row->ID; ?>" 
                                                   class="btn-edit" 
                                                   title="Edit Fees">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="manage-fees.php?delid=<?php echo $row->ID; ?>" 
                                                   class="btn-delete" 
                                                   title="Delete Fees"
                                                   onclick="return confirm('⚠️ Are you sure you want to delete this fees structure?\n\nCourse: <?php echo addslashes($row->CourseName); ?>\nDepartment: <?php echo addslashes($row->DepartmentName); ?>\nYear: <?php echo $row->Year; ?>\nAmount: ₹<?php echo number_format($row->TotalFees, 2); ?>\n\nThis action cannot be undone!');">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php $cnt++; } } else { ?>
                                    <tr>
                                        <td colspan="6">
                                            <div class="empty-state">
                                                <i class="fas fa-file-invoice"></i>
                                                <h5>No Fees Structure Found</h5>
                                                <p>Add your first fees structure to get started.</p>
                                                <a href="add-fees.php" class="btn btn-primary">Add New Fees</a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Enhanced Pagination -->
                        <?php if($total_pages > 1) { ?>
                        <div class="pagination-container">
                            <div class="pagination-info">
                                Showing <strong><?php echo $start_record; ?></strong> to <strong><?php echo $end_record; ?></strong> 
                                of <strong><?php echo $total_rows; ?></strong> entries | 
                                Page <strong><?php echo $pageno; ?></strong> of <strong><?php echo $total_pages; ?></strong>
                            </div>
                            <nav>
                                <ul class="pagination">
                                    <!-- First Page -->
                                    <li class="page-item <?php if($pageno <= 1) echo 'disabled'; ?>">
                                        <a class="page-link" href="?pageno=1&per_page=<?php echo $no_of_records_per_page; ?>" title="First Page">
                                            <i class="fas fa-angle-double-left"></i>
                                        </a>
                                    </li>
                                    
                                    <!-- Previous Page -->
                                    <li class="page-item <?php if($pageno <= 1) echo 'disabled'; ?>">
                                        <a class="page-link" href="<?php if($pageno <= 1) echo '#'; else echo '?pageno='.($pageno-1).'&per_page='.$no_of_records_per_page; ?>" title="Previous Page">
                                            <i class="fas fa-angle-left"></i>
                                        </a>
                                    </li>
                                    
                                    <!-- Page Numbers -->
                                    <?php
                                    $start_page = max(1, $pageno - 2);
                                    $end_page = min($total_pages, $pageno + 2);
                                    
                                    if($start_page > 1) {
                                        echo '<li class="page-item"><a class="page-link" href="?pageno=1&per_page='.$no_of_records_per_page.'">1</a></li>';
                                        if($start_page > 2) {
                                            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                                        }
                                    }
                                    
                                    for($i = $start_page; $i <= $end_page; $i++) { ?>
                                    <li class="page-item <?php if($i == $pageno) echo 'active'; ?>">
                                        <a class="page-link" href="?pageno=<?php echo $i; ?>&per_page=<?php echo $no_of_records_per_page; ?>">
                                            <?php echo $i; ?>
                                        </a>
                                    </li>
                                    <?php }
                                    
                                    if($end_page < $total_pages) {
                                        if($end_page < $total_pages - 1) {
                                            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                                        }
                                        echo '<li class="page-item"><a class="page-link" href="?pageno='.$total_pages.'&per_page='.$no_of_records_per_page.'">'.$total_pages.'</a></li>';
                                    }
                                    ?>
                                    
                                    <!-- Next Page -->
                                    <li class="page-item <?php if($pageno >= $total_pages) echo 'disabled'; ?>">
                                        <a class="page-link" href="<?php if($pageno >= $total_pages) echo '#'; else echo '?pageno='.($pageno+1).'&per_page='.$no_of_records_per_page; ?>" title="Next Page">
                                            <i class="fas fa-angle-right"></i>
                                        </a>
                                    </li>
                                    
                                    <!-- Last Page -->
                                    <li class="page-item <?php if($pageno >= $total_pages) echo 'disabled'; ?>">
                                        <a class="page-link" href="?pageno=<?php echo $total_pages; ?>&per_page=<?php echo $no_of_records_per_page; ?>" title="Last Page">
                                            <i class="fas fa-angle-double-right"></i>
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                        <?php } ?>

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
    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        $('.alert-custom').fadeOut('slow');
    }, 5000);
});

// Function to change number of entries per page
function changePerPage(value) {
    window.location.href = '?pageno=1&per_page=' + value;
}
</script>

</body>
</html>