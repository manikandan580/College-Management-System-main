<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if (strlen($_SESSION['sturecmsaid'])==0) {
    header('location:logout.php');
} else {
    // Code for deletion
    if(isset($_GET['delid'])) {
        $rid = intval($_GET['delid']);
        $sql = "DELETE FROM tblpublicnotice WHERE id=:rid";
        $query = $dbh->prepare($sql);
        $query->bindParam(':rid', $rid, PDO::PARAM_INT);
        $query->execute();
        echo "<script>alert('Notice deleted successfully');</script>"; 
        echo "<script>window.location.href = 'manage-public-notice.php'</script>";
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Management System | Manage Public Notices</title>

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
            color: #f59e0b;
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
            box-shadow: 0 10px 30px rgba(245, 158, 11, 0.1);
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
        .bg-1 { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .bg-2 { background: linear-gradient(135deg, #10b981, #059669); }
        .bg-3 { background: linear-gradient(135deg, #ef4444, #dc2626); }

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
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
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
            color: #f59e0b;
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
            color: #d97706;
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

        /* Notice Title */
        .notice-title {
            font-weight: 600;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .notice-title i {
            color: #f59e0b;
            font-size: 16px;
        }

        /* Date Badge */
        .date-badge {
            background: #f1f5f9;
            color: #334155;
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .date-badge i {
            color: #f59e0b;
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

        /* Pagination */
        .pagination-container {
            margin-top: 25px;
            display: flex;
            justify-content: flex-end;
        }
        .pagination {
            gap: 5px;
        }
        .page-link {
            border: none;
            padding: 10px 15px;
            border-radius: 8px !important;
            color: #f59e0b;
            font-weight: 500;
            transition: all 0.3s;
        }
        .page-link:hover {
            background: #f59e0b;
            color: white;
        }
        .page-item.active .page-link {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
        }
        .page-item.disabled .page-link {
            background: #e9ecef;
            color: #adb5bd;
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
            background: linear-gradient(135deg, #f59e0b, #d97706) !important;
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
                        <i class="fas fa-globe"></i>
                        Manage Public Notices
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Public Notices</li>
                        </ol>
                    </nav>
                </div>

                <?php
                // Get statistics
                $totalNotices = $dbh->query("SELECT COUNT(*) as count FROM tblpublicnotice")->fetch(PDO::FETCH_OBJ);
                
                // Get current month notices
                $currentMonth = date('Y-m');
                $monthNotices = $dbh->prepare("SELECT COUNT(*) as count FROM tblpublicnotice WHERE DATE_FORMAT(CreationDate, '%Y-%m') = :month");
                $monthNotices->bindParam(':month', $currentMonth);
                $monthNotices->execute();
                $monthCount = $monthNotices->fetch(PDO::FETCH_OBJ);
                
                // Get latest notice date
                $latest = $dbh->query("SELECT CreationDate FROM tblpublicnotice ORDER BY id DESC LIMIT 1")->fetch(PDO::FETCH_OBJ);
                ?>

                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Total Notices</h4>
                            <h2><?php echo $totalNotices->count; ?></h2>
                        </div>
                        <div class="stat-icon bg-1">
                            <i class="fas fa-globe"></i>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>This Month</h4>
                            <h2><?php echo $monthCount->count; ?></h2>
                        </div>
                        <div class="stat-icon bg-2">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Latest Notice</h4>
                            <h2><?php echo $latest ? date('d M', strtotime($latest->CreationDate)) : 'N/A'; ?></h2>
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
                            Public Notices List
                        </h4>
                        <a href="add-public-notice.php" class="add-btn">
                            <i class="fas fa-plus"></i>
                            Add New Notice
                        </a>
                    </div>
                    <div class="table-body">
                        <div class="table-responsive">
                            <table class="modern-table" id="noticeTable">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Notice Title</th>
                                        <th>Posted Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Pagination setup
                                    if (isset($_GET['pageno'])) {
                                        $pageno = $_GET['pageno'];
                                    } else {
                                        $pageno = 1;
                                    }
                                    
                                    $no_of_records_per_page = 10;
                                    $offset = ($pageno-1) * $no_of_records_per_page;
                                    
                                    $ret = "SELECT id FROM tblpublicnotice";
                                    $query1 = $dbh->prepare($ret);
                                    $query1->execute();
                                    $total_rows = $query1->rowCount();
                                    $total_pages = ceil($total_rows / $no_of_records_per_page);
                                    
                                    $sql = "SELECT * FROM tblpublicnotice ORDER BY id DESC LIMIT $offset, $no_of_records_per_page";
                                    $query = $dbh->prepare($sql);
                                    $query->execute();
                                    $results = $query->fetchAll(PDO::FETCH_OBJ);
                                    
                                    $cnt = $offset + 1;
                                    
                                    if($query->rowCount() > 0) {
                                        foreach($results as $row) { ?>   
                                    <tr>
                                        <td><strong>#<?php echo str_pad($cnt, 3, '0', STR_PAD_LEFT); ?></strong></td>
                                        <td>
                                            <span class="notice-title">
                                                <i class="fas fa-bullhorn"></i>
                                                <?php echo htmlentities($row->NoticeTitle); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="date-badge">
                                                <i class="fas fa-calendar-alt"></i>
                                                <?php echo date('d M Y, h:i A', strtotime($row->CreationDate)); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-btns">
                                                <a href="edit-public-notice-detail.php?editid=<?php echo $row->id; ?>" 
                                                   class="btn-edit" 
                                                   title="Edit Notice">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="manage-public-notice.php?delid=<?php echo $row->id; ?>" 
                                                   class="btn-delete" 
                                                   title="Delete Notice"
                                                   onclick="return confirm('⚠️ Are you sure you want to delete this public notice?\n\nTitle: <?php echo addslashes($row->NoticeTitle); ?>\nDate: <?php echo date('d M Y', strtotime($row->CreationDate)); ?>\n\nThis action cannot be undone!');">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php $cnt++; } } else { ?>
                                    <tr>
                                        <td colspan="4">
                                            <div class="empty-state">
                                                <i class="fas fa-globe"></i>
                                                <h5>No Public Notices Found</h5>
                                                <p>Add your first public notice to get started.</p>
                                                <a href="add-public-notice.php" class="btn btn-primary">Add New Notice</a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <?php if($total_pages > 1) { ?>
                        <div class="pagination-container">
                            <nav>
                                <ul class="pagination">
                                    <li class="page-item <?php if($pageno <= 1) echo 'disabled'; ?>">
                                        <a class="page-link" href="?pageno=1">
                                            <i class="fas fa-angle-double-left"></i>
                                        </a>
                                    </li>
                                    <li class="page-item <?php if($pageno <= 1) echo 'disabled'; ?>">
                                        <a class="page-link" href="<?php if($pageno <= 1) echo '#'; else echo '?pageno='.($pageno-1); ?>">
                                            <i class="fas fa-angle-left"></i>
                                        </a>
                                    </li>
                                    
                                    <?php for($i = max(1, $pageno-2); $i <= min($pageno+2, $total_pages); $i++) { ?>
                                    <li class="page-item <?php if($i == $pageno) echo 'active'; ?>">
                                        <a class="page-link" href="?pageno=<?php echo $i; ?>">
                                            <?php echo $i; ?>
                                        </a>
                                    </li>
                                    <?php } ?>
                                    
                                    <li class="page-item <?php if($pageno >= $total_pages) echo 'disabled'; ?>">
                                        <a class="page-link" href="<?php if($pageno >= $total_pages) echo '#'; else echo '?pageno='.($pageno+1); ?>">
                                            <i class="fas fa-angle-right"></i>
                                        </a>
                                    </li>
                                    <li class="page-item <?php if($pageno >= $total_pages) echo 'disabled'; ?>">
                                        <a class="page-link" href="?pageno=<?php echo $total_pages; ?>">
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
    $('#noticeTable').DataTable({
        paging: false,
        searching: true,
        info: false,
        ordering: true,
        language: {
            search: "<i class='fas fa-search'></i> Search:",
            searchPlaceholder: "Search notices..."
        },
        columnDefs: [
            { orderable: false, targets: [3] }
        ]
    });
});
</script>

</body>
</html>
<?php } ?>