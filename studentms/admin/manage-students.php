<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['sturecmsaid']==0)) {
  header('location:logout.php');
  } else {
    // Delete student
    if(isset($_GET['delid']))
    {
        $rid=intval($_GET['delid']);
        $sql="DELETE FROM tblstudent WHERE StudentId=:rid";
        $query=$dbh->prepare($sql);
        $query->bindParam(':rid',$rid,PDO::PARAM_STR);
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
    <title>College Management System | Manage Students</title>

    <!-- Google Fonts - Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- DataTables CSS for advanced table features -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: #f3f6f9;
        }

        /* Main Panel */
        .main-panel {
            margin-left: 230px;
            padding: 0px;
            min-height: 100vh;
            background: #f9fbfc;
            transition: all 0.3s;
        }

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #5ba6f1;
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
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 32px;
        }
        .breadcrumb {
            margin: 0;
            background: transparent;
            padding: 8px 15px;
            border-radius: 30px;
            background: white;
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
            margin-bottom: 25px;
        }
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .stat-info h4 {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 5px;
            font-weight: 500;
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
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .stat-icon i {
            font-size: 24px;
            color: white;
        }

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
            border-bottom: 1px solid #3090f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        .table-header h4 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .table-header h4 i {
            color: #4361ee;
            font-size: 24px;
        }
        .add-btn {
            background: linear-gradient(135deg, #06d6a0, #1b9aaa);
            color: white;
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
            box-shadow: 0 10px 20px rgba(6, 214, 160, 0.3);
            color: white;
        }

        /* Table Body */
        .table-body {
            padding: 0 30px 30px 30px;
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
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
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

        /* Badges */
        .badge-course {
            background: #dbeafe;
            color: #1e40af;
            padding: 5px 12px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-dept {
            background: #e0f2fe;
            color: #0369a1;
            padding: 5px 12px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
        }

        /* Action Buttons */
        .action-btns {
            display: flex;
            gap: 8px;
            justify-content: center;
        }
        .btn-view, .btn-edit, .btn-delete {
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
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
        }
        .btn-edit {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }
        .btn-delete {
            background: linear-gradient(135deg, #ef4444, #dc2626);
        }
        .btn-view:hover, .btn-edit:hover, .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            color: white;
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
            border-radius: 10px !important;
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

        /* Responsive */
        @media (max-width: 768px) {
            .main-panel {
                margin-left: 0;
                padding: 15px;
            }
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .table-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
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
                        Manage Students
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php"><i class="fas fa-home me-1"></i>Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Manage Students</li>
                        </ol>
                    </nav>
                </div>

                <?php
                // Get total counts for stats
                $totalStudents = $dbh->query("SELECT COUNT(*) as count FROM tblstudent")->fetch(PDO::FETCH_OBJ);
                $totalCourses = $dbh->query("SELECT COUNT(*) as count FROM tblcourse")->fetch(PDO::FETCH_OBJ);
                $totalDepts = $dbh->query("SELECT COUNT(*) as count FROM tbldepartments")->fetch(PDO::FETCH_OBJ);
                
                // Get active students (Status = 1)
                $activeStudents = $dbh->query("SELECT COUNT(*) as count FROM tblstudent WHERE Status = 1")->fetch(PDO::FETCH_OBJ);
                ?>

                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Total Students</h4>
                            <h2><?php echo $totalStudents->count; ?></h2>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Active Students</h4>
                            <h2><?php echo $activeStudents->count; ?></h2>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-user-check"></i>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Total Courses</h4>
                            <h2><?php echo $totalCourses->count; ?></h2>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-book"></i>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Departments</h4>
                            <h2><?php echo $totalDepts->count; ?></h2>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-building"></i>
                        </div>
                    </div>
                </div>

                <!-- Table Card -->
                <div class="table-card">
                    <div class="table-header">
                        <h4>
                            <i class="fas fa-list"></i>
                            Students List
                        </h4>
                        <a href="add-students.php" class="add-btn">
                            <i class="fas fa-plus"></i>
                            Add New Student
                        </a>
                    </div>
                    <div class="table-body">

                        <?php
                        // Pagination setup
                        $pageno = isset($_GET['pageno']) ? $_GET['pageno'] : 1;
                        $no_of_records_per_page = 10;
                        $offset = ($pageno-1) * $no_of_records_per_page;

                        // Get total rows
                        $ret = "SELECT StudentId FROM tblstudent";
                        $query1 = $dbh->prepare($ret);
                        $query1->execute();
                        $total_rows = $query1->rowCount();
                        $total_pages = ceil($total_rows / $no_of_records_per_page);

                        // Fetch students with course name
                        $sql = "SELECT s.*, c.CourseName, d.DepartmentName 
                                FROM tblstudent s 
                                LEFT JOIN tblcourse c ON c.ID = s.CourseId 
                                LEFT JOIN tbldepartments d ON d.ID = s.DepartmentId 
                                ORDER BY s.StudentId DESC 
                                LIMIT $offset, $no_of_records_per_page";
                        $query = $dbh->prepare($sql);
                        $query->execute();
                        $results = $query->fetchAll(PDO::FETCH_OBJ);

                        $cnt = $offset + 1;
                        ?>

                        <!-- Data Table -->
                        <table class="modern-table" id="studentsTable">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Student ID</th>
                                    <th>Name</th>
                                    <th>Course</th>
                                    <th>Department</th>
                                    <th>Email</th>
                                    <th>Admission Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($query->rowCount() > 0) {
                                    foreach($results as $row) { ?>
                                    <tr>
                                        <td><strong>#<?php echo $cnt; ?></strong></td>
                                        <td><span class="badge bg-dark"><?php echo htmlentities($row->StuID); ?></span></td>
                                        <td><i class="fas fa-user me-1 text-primary"></i><?php echo htmlentities($row->StudentName); ?></td>
                                        <td><span class="badge-course"><?php echo htmlentities($row->CourseName); ?></span></td>
                                        <td><span class="badge-dept"><?php echo htmlentities($row->DepartmentName); ?></span></td>
                                        <td><i class="fas fa-envelope me-1 text-secondary"></i><?php echo htmlentities($row->StudentEmail); ?></td>
                                        <td><i class="fas fa-calendar me-1 text-success"></i><?php echo date('d M Y', strtotime($row->DateofAdmission)); ?></td>
                                        <td>
                                            <div class="action-btns">
                                                <a href="student-profile.php?viewid=<?php echo $row->StudentId; ?>" class="btn-view" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="edit-student-detail.php?editid=<?php echo $row->StudentId; ?>" class="btn-edit" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="?delid=<?php echo $row->StudentId; ?>" class="btn-delete" title="Delete" 
                                                   onclick="return confirm('Are you sure you want to delete this student?');">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php $cnt++; } } else { ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">No students found</p>
                                            <a href="add-students.php" class="btn btn-primary">Add New Student</a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>

                        <!-- Pagination -->
                        <?php if($total_pages > 1) { ?>
                        <div class="pagination-container">
                            <nav>
                                <ul class="pagination">
                                    <li class="page-item <?php if($pageno <= 1) echo 'disabled'; ?>">
                                        <a class="page-link" href="?pageno=1"><i class="fas fa-angle-double-left"></i></a>
                                    </li>
                                    <li class="page-item <?php if($pageno <= 1) echo 'disabled'; ?>">
                                        <a class="page-link" href="<?php if($pageno <= 1) echo '#'; else echo '?pageno='.($pageno-1); ?>">
                                            <i class="fas fa-angle-left"></i>
                                        </a>
                                    </li>
                                    
                                    <?php for($i = max(1, $pageno-2); $i <= min($pageno+2, $total_pages); $i++) { ?>
                                    <li class="page-item <?php if($i == $pageno) echo 'active'; ?>">
                                        <a class="page-link" href="?pageno=<?php echo $i; ?>"><?php echo $i; ?></a>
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
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        // Initialize DataTable for better table experience
        $('#studentsTable').DataTable({
            paging: false, // We already have custom pagination
            searching: true,
            info: false,
            ordering: true,
            responsive: true,
            language: {
                search: "<i class='fas fa-search'></i> Search:",
                searchPlaceholder: "Search students..."
            }
        });
    });
</script>

</body>
</html>
<?php } ?>