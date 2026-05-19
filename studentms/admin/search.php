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
        $sql = "DELETE FROM tblstudent WHERE StudentId=:rid";
        $query = $dbh->prepare($sql);
        $query->bindParam(':rid', $rid, PDO::PARAM_INT);
        $query->execute();
        echo "<script>alert('Data deleted');</script>"; 
        echo "<script>window.location.href = 'manage-students.php'</script>";
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Management System | Search Students</title>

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

        /* Search Card */
        .search-card {
            background: white;
            border-radius: 24px;
            padding: 30px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            border: 1px solid #e9ecef;
        }
        .search-card .form-group {
            margin-bottom: 20px;
        }
        .search-card label {
            font-weight: 600;
            color: #475569;
            margin-bottom: 8px;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .search-card label i {
            color: #4361ee;
        }
        .search-card .form-control {
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 18px;
            font-size: 15px;
            transition: all 0.3s;
        }
        .search-card .form-control:focus {
            border-color: #4361ee;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
            outline: none;
        }
        .search-btn {
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            color: white;
            border: none;
            padding: 14px 30px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s;
            width: 100%;
        }
        .search-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(67, 97, 238, 0.3);
        }

        /* Result Header */
        .result-header {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 12px;
            margin: 20px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .result-header i {
            font-size: 24px;
        }
        .result-header h4 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
        }
        .result-header .badge {
            background: white;
            color: #f59e0b;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 14px;
            margin-left: 10px;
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
        .student-id-badge {
            background: #dbeafe;
            color: #1e40af;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        .course-badge {
            background: #e0f2fe;
            color: #0369a1;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        .dept-badge {
            background: #fef9c3;
            color: #854d0e;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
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

        /* Action Buttons */
        .action-btns {
            display: flex;
            gap: 8px;
        }
        .btn-view, .btn-delete {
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
        .btn-view {
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
        }
        .btn-delete {
            background: linear-gradient(135deg, #ef4444, #dc2626);
        }
        .btn-view:hover, .btn-delete:hover {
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
            color: #4361ee;
            font-weight: 500;
            transition: all 0.3s;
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
        @media (max-width: 768px) {
            .main-panel {
                margin-left: 0;
                padding: 20px;
            }
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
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
                        <i class="fas fa-search"></i>
                        Search Students
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Search Students</li>
                        </ol>
                    </nav>
                </div>

                <!-- Search Card -->
                <div class="search-card">
                    <form method="post">
                        <div class="form-group">
                            <label>
                                <i class="fas fa-id-card"></i>
                                Search by Student ID
                            </label>
                            <input type="text" 
                                   name="searchdata" 
                                   id="searchdata" 
                                   class="form-control" 
                                   placeholder="Enter Student ID (e.g., STU001)" 
                                   required="true"
                                   value="<?php echo isset($_POST['searchdata']) ? htmlspecialchars($_POST['searchdata']) : ''; ?>">
                        </div>
                        <button type="submit" name="search" class="search-btn">
                            <i class="fas fa-search"></i>
                            Search Students
                        </button>
                    </form>
                </div>

                <?php if(isset($_POST['search'])) { 
                    $sdata = $_POST['searchdata'];
                ?>

                <!-- Result Header -->
                <div class="result-header">
                    <i class="fas fa-search"></i>
                    <h4>
                        Search Results for: "<?php echo htmlspecialchars($sdata); ?>"
                        <span class="badge">
                            <?php 
                            $countSql = "SELECT COUNT(*) as total FROM tblstudent WHERE StuID LIKE '$sdata%'";
                            $countQuery = $dbh->prepare($countSql);
                            $countQuery->execute();
                            $countResult = $countQuery->fetch(PDO::FETCH_OBJ);
                            echo $countResult->total . ' records found';
                            ?>
                        </span>
                    </h4>
                </div>

                <!-- Table Card -->
                <div class="table-card">
                    <div class="table-header">
                        <h4>
                            <i class="fas fa-list"></i>
                            Student List
                        </h4>
                    </div>
                    <div class="table-body">
                        <div class="table-responsive">
                            <table class="modern-table" id="studentTable">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Student ID</th>
                                        <th>Course</th>
                                        <th>Department</th>
                                        <th>Student Name</th>
                                        <th>Email</th>
                                        <th>Admission Date</th>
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
                                    
                                    $no_of_records_per_page = 5;
                                    $offset = ($pageno-1) * $no_of_records_per_page;
                                    
                                    $ret = "SELECT StudentId FROM tblstudent";
                                    $query1 = $dbh->prepare($ret);
                                    $query1->execute();
                                    $total_rows = $query1->rowCount();
                                    $total_pages = ceil($total_rows / $no_of_records_per_page);
                                    
                                    // Fixed SQL query
                                    $sql = "SELECT s.StuID, s.StudentId as sid, s.StudentName, s.StudentEmail, s.DateofAdmission, 
                                            c.CourseName, d.DepartmentName 
                                            FROM tblstudent s 
                                            LEFT JOIN tblcourse c ON c.ID = s.CourseId 
                                            LEFT JOIN tbldepartments d ON d.ID = s.DepartmentId 
                                            WHERE s.StuID LIKE '$sdata%' 
                                            LIMIT $offset, $no_of_records_per_page";
                                    
                                    $query = $dbh->prepare($sql);
                                    $query->execute();
                                    $results = $query->fetchAll(PDO::FETCH_OBJ);
                                    
                                    $cnt = $offset + 1;
                                    
                                    if($query->rowCount() > 0) {
                                        foreach($results as $row) { ?>   
                                    <tr>
                                        <td><strong>#<?php echo str_pad($cnt, 3, '0', STR_PAD_LEFT); ?></strong></td>
                                        <td>
                                            <span class="student-id-badge">
                                                <i class="fas fa-id-card"></i>
                                                <?php echo htmlentities($row->StuID); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="course-badge">
                                                <i class="fas fa-graduation-cap"></i>
                                                <?php echo htmlentities($row->CourseName ?? 'N/A'); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="dept-badge">
                                                <i class="fas fa-building"></i>
                                                <?php echo htmlentities($row->DepartmentName ?? 'N/A'); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <i class="fas fa-user-circle text-primary me-2"></i>
                                            <?php echo htmlentities($row->StudentName); ?>
                                        </td>
                                        <td>
                                            <i class="fas fa-envelope text-secondary me-2"></i>
                                            <?php echo htmlentities($row->StudentEmail); ?>
                                        </td>
                                        <td>
                                            <span class="date-badge">
                                                <i class="fas fa-calendar-alt"></i>
                                                <?php echo date('d M Y', strtotime($row->DateofAdmission)); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-btns">
                                                <a href="edit-student-detail.php?editid=<?php echo $row->sid; ?>" 
                                                   class="btn-view" 
                                                   title="View/Edit Student">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="manage-students.php?delid=<?php echo $row->sid; ?>" 
                                                   class="btn-delete" 
                                                   title="Delete Student"
                                                   onclick="return confirm('⚠️ Are you sure you want to delete this student?\n\nStudent: <?php echo addslashes($row->StudentName); ?>\nID: <?php echo $row->StuID; ?>\n\nThis action cannot be undone!');">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php $cnt++; } } else { ?>
                                    <tr>
                                        <td colspan="8">
                                            <div class="empty-state">
                                                <i class="fas fa-user-graduate"></i>
                                                <h5>No Students Found</h5>
                                                <p>No records found matching your search criteria.</p>
                                                <a href="add-students.php" class="btn btn-primary">Add New Student</a>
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
                                        <a class="page-link" href="?pageno=1&searchdata=<?php echo urlencode($sdata); ?>">
                                            <i class="fas fa-angle-double-left"></i>
                                        </a>
                                    </li>
                                    <li class="page-item <?php if($pageno <= 1) echo 'disabled'; ?>">
                                        <a class="page-link" href="<?php if($pageno <= 1) echo '#'; else echo '?pageno='.($pageno-1).'&searchdata='.urlencode($sdata); ?>">
                                            <i class="fas fa-angle-left"></i>
                                        </a>
                                    </li>
                                    
                                    <?php for($i = max(1, $pageno-2); $i <= min($pageno+2, $total_pages); $i++) { ?>
                                    <li class="page-item <?php if($i == $pageno) echo 'active'; ?>">
                                        <a class="page-link" href="?pageno=<?php echo $i; ?>&searchdata=<?php echo urlencode($sdata); ?>">
                                            <?php echo $i; ?>
                                        </a>
                                    </li>
                                    <?php } ?>
                                    
                                    <li class="page-item <?php if($pageno >= $total_pages) echo 'disabled'; ?>">
                                        <a class="page-link" href="<?php if($pageno >= $total_pages) echo '#'; else echo '?pageno='.($pageno+1).'&searchdata='.urlencode($sdata); ?>">
                                            <i class="fas fa-angle-right"></i>
                                        </a>
                                    </li>
                                    <li class="page-item <?php if($pageno >= $total_pages) echo 'disabled'; ?>">
                                        <a class="page-link" href="?pageno=<?php echo $total_pages; ?>&searchdata=<?php echo urlencode($sdata); ?>">
                                            <i class="fas fa-angle-double-right"></i>
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                        <?php } ?>

                    </div>
                </div>

                <?php } else { ?>
                <!-- Initial State - No Search Yet -->
                <div class="table-card">
                    <div class="table-header">
                        <h4>
                            <i class="fas fa-search"></i>
                            Search Instructions
                        </h4>
                    </div>
                    <div class="table-body">
                        <div class="empty-state">
                            <i class="fas fa-arrow-up"></i>
                            <h5>Enter a Student ID to Search</h5>
                            <p class="text-muted">Enter a Student ID in the search box above to find student records.</p>
                            <p class="text-muted">Example: STU001, STU002, etc.</p>
                        </div>
                    </div>
                </div>
                <?php } ?>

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
    // Auto-focus search input
    $('#searchdata').focus();
});
</script>

</body>
</html>
<?php } ?>