<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(strlen($_SESSION['sturecmsaid'])==0){
    header("Location: index.php"); 
    exit();
}

// DELETE SUBJECT
if(isset($_GET['id'])){
    $subid=$_GET['id'];
    $sql="DELETE FROM tblsubjects WHERE ID=:subid";
    $query=$dbh->prepare($sql);
    $query->bindParam(':subid',$subid,PDO::PARAM_INT);
    $query->execute();
    echo "<script>alert('Subject Deleted Successfully');</script>";
    echo "<script>window.location.href='manage-subjects.php'</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Management System | Manage Subjects</title>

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
            grid-template-columns: repeat(4, 1fr);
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
        .bg-gradient-4 { background: linear-gradient(135deg, #43e97b, #38f9d7); }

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

        /* Badges */
        .badge-department {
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
        .badge-semester {
            background: #f1f5f9;
            color: #334155;
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .subject-name {
            font-weight: 600;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Action Buttons */
        .action-btns {
            display: flex;
            gap: 8px;
            justify-content: center;
        }
        .btn-edit, .btn-delete {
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
        .btn-edit {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }
        .btn-delete {
            background: linear-gradient(135deg, #ef4444, #dc2626);
        }
        .btn-edit:hover, .btn-delete:hover {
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
                        <i class="fas fa-book-open"></i>
                        Manage Subjects
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php"><i class="fas fa-home me-1"></i>Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Manage Subjects</li>
                        </ol>
                    </nav>
                </div>

                <?php
                // Get statistics
                $totalSubjects = $dbh->query("SELECT COUNT(*) as count FROM tblsubjects")->fetch(PDO::FETCH_OBJ);
                $totalDepartments = $dbh->query("SELECT COUNT(DISTINCT DepartmentID) as count FROM tblsubjects")->fetch(PDO::FETCH_OBJ);
                $totalCourses = $dbh->query("SELECT COUNT(DISTINCT CourseID) as count FROM tblsubjects")->fetch(PDO::FETCH_OBJ);
                $totalSemesters = $dbh->query("SELECT COUNT(DISTINCT SemesterID) as count FROM tblsubjects")->fetch(PDO::FETCH_OBJ);
                ?>

                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Total Subjects</h4>
                            <h2><?php echo $totalSubjects->count; ?></h2>
                        </div>
                        <div class="stat-icon bg-gradient-1">
                            <i class="fas fa-book"></i>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Departments</h4>
                            <h2><?php echo $totalDepartments->count; ?></h2>
                        </div>
                        <div class="stat-icon bg-gradient-2">
                            <i class="fas fa-building"></i>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Courses</h4>
                            <h2><?php echo $totalCourses->count; ?></h2>
                        </div>
                        <div class="stat-icon bg-gradient-3">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Semesters</h4>
                            <h2><?php echo $totalSemesters->count; ?></h2>
                        </div>
                        <div class="stat-icon bg-gradient-4">
                            <i class="fas fa-layer-group"></i>
                        </div>
                    </div>
                </div>

                <!-- Table Card -->
                <div class="table-card">
                    <div class="table-header">
                        <h4>
                            <i class="fas fa-list"></i>
                            Subjects List
                        </h4>
                        <a href="add-subject.php" class="add-btn">
                            <i class="fas fa-plus"></i>
                            Add New Subject
                        </a>
                    </div>
                    <div class="table-body">

                        <table class="modern-table" id="subjectsTable">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Subject</th>
                                    <th>Department</th>
                                    <th>Course</th>
                                    <th>Year</th>
                                    <th>Semester</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql="SELECT 
                                tblsubjects.ID,
                                tblsubjects.SubjectName,
                                tblsubjects.Year,
                                tbldepartments.DepartmentName,
                                tblcourse.CourseName,
                                tblsemester.SemesterName
                                FROM tblsubjects
                                LEFT JOIN tbldepartments ON tbldepartments.ID = tblsubjects.DepartmentID
                                LEFT JOIN tblcourse ON tblcourse.ID = tblsubjects.CourseID
                                LEFT JOIN tblsemester ON tblsemester.ID = tblsubjects.SemesterID
                                ORDER BY tblsubjects.ID DESC";

                                $query=$dbh->prepare($sql);
                                $query->execute();
                                $results=$query->fetchAll(PDO::FETCH_OBJ);
                                $cnt=1;

                                if($query->rowCount()>0){
                                foreach($results as $row){
                                ?>

                                <tr>
                                    <td><strong>#<?php echo str_pad($cnt, 3, '0', STR_PAD_LEFT); ?></strong></td>
                                    <td>
                                        <span class="subject-name">
                                            <i class="fas fa-book-open text-primary"></i>
                                            <?php echo htmlentities($row->SubjectName); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge-department">
                                            <i class="fas fa-building"></i>
                                            <?php echo htmlentities($row->DepartmentName); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge-course">
                                            <i class="fas fa-graduation-cap"></i>
                                            <?php echo htmlentities($row->CourseName); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge-year">
                                            <i class="fas fa-calendar"></i>
                                            <?php 
                                            $year = $row->Year;
                                            if($year == '1') echo '1st Year';
                                            elseif($year == '2') echo '2nd Year';
                                            elseif($year == '3') echo '3rd Year';
                                            elseif($year == '4') echo '4th Year';
                                            else echo $year;
                                            ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge-semester">
                                            <i class="fas fa-layer-group"></i>
                                            <?php echo htmlentities($row->SemesterName); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-btns">
                                            <a href="edit-subject.php?subjectid=<?php echo $row->ID; ?>" 
                                               class="btn-edit" 
                                               title="Edit Subject">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="manage-subjects.php?id=<?php echo $row->ID; ?>" 
                                               class="btn-delete" 
                                               title="Delete Subject"
                                               onclick="return confirm('Are you sure you want to delete this subject? This action cannot be undone.');">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>

                                <?php $cnt++; }} ?>
                            </tbody>
                        </table>

                        <?php if($query->rowCount() == 0) { ?>
                            <div class="text-center py-5">
                                <i class="fas fa-book fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No subjects found</p>
                                <a href="add-subject.php" class="btn btn-primary">Add New Subject</a>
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
    $('#subjectsTable').DataTable({
        responsive: true,
        pageLength: 10,
        lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]],
        language: {
            search: "<i class='fas fa-search'></i> Search:",
            searchPlaceholder: "Search subjects...",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ subjects",
            infoEmpty: "Showing 0 to 0 of 0 subjects",
            infoFiltered: "(filtered from _MAX_ total subjects)",
            paginate: {
                first: '<i class="fas fa-angle-double-left"></i>',
                previous: '<i class="fas fa-angle-left"></i>',
                next: '<i class="fas fa-angle-right"></i>',
                last: '<i class="fas fa-angle-double-right"></i>'
            }
        },
        columnDefs: [
            { orderable: false, targets: [6] } // Disable sorting on Actions column
        ]
    });
});
</script>

</body>
</html>