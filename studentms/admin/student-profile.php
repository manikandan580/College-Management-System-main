<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if (strlen($_SESSION['sturecmsaid'])==0) {
    header('location:logout.php');
} else {
    // Handle delete request
    if(isset($_GET['delid']))
    {
        $id = $_GET['delid'];
        
        // First get the image name to delete the file
        $imgSql = "SELECT Image FROM tblstudent WHERE StudentId=:id";
        $imgQuery = $dbh->prepare($imgSql);
        $imgQuery->bindParam(':id',$id,PDO::PARAM_STR);
        $imgQuery->execute();
        $imgResult = $imgQuery->fetch(PDO::FETCH_OBJ);
        
        if($imgResult && !empty($imgResult->Image)) {
            $imagePath = "images/".$imgResult->Image;
            if(file_exists($imagePath)) {
                unlink($imagePath); // Delete image file
            }
        }
        
        $sql = "DELETE FROM tblstudent WHERE StudentId=:id";
        $query = $dbh->prepare($sql);
        $query->bindParam(':id',$id,PDO::PARAM_STR);
        $query->execute();
        
        echo "<script>alert('Student deleted successfully');</script>";
        echo "<script>window.location.href='manage-students.php';</script>";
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

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap5.min.css">

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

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
            margin-left: 260px;
            padding: 30px;
            min-height: 100vh;
            background: #f3f6f9;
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
        .btn-add {
            background: linear-gradient(135deg, #06d6a0, #1b9aaa);
            border: none;
            color: white;
            font-weight: 600;
            padding: 12px 25px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }
        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(6, 214, 160, 0.3);
            color: white;
        }

        /* Filter Section */
        .filter-section {
            background: white;
            border-radius: 24px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        }
        .filter-title {
            font-size: 18px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .filter-title i {
            color: #4361ee;
            font-size: 22px;
        }
        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        .filter-item label {
            font-weight: 600;
            color: #475569;
            margin-bottom: 8px;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .filter-item label i {
            color: #4361ee;
        }
        .filter-item .form-control,
        .filter-item .form-select {
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 14px;
        }
        .btn-filter {
            background: #4361ee;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            height: 42px;
            margin-top: 32px;
        }
        .btn-filter:hover {
            background: #3a0ca3;
            transform: translateY(-2px);
        }
        .btn-reset {
            background: #f1f5f9;
            color: #475569;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            height: 42px;
            margin-top: 32px;
        }
        .btn-reset:hover {
            background: #e2e8f0;
        }

        /* Search Box */
        .search-box {
            position: relative;
            margin-top: 20px;
        }
        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }
        .search-box input {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border: 1.5px solid #e2e8f0;
            border-radius: 50px;
            font-size: 15px;
            transition: all 0.3s;
        }
        .search-box input:focus {
            border-color: #4361ee;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
            outline: none;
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
            padding: 20px 25px;
            background: linear-gradient(135deg, #f8fafc, #f1f5f9);
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .table-header h5 {
            margin: 0;
            font-weight: 700;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .table-header h5 i {
            color: #4361ee;
        }
        .stats-badge {
            background: white;
            padding: 8px 15px;
            border-radius: 30px;
            font-weight: 600;
            color: #4361ee;
            border: 1px solid #e2e8f0;
        }

        /* Table Styles */
        .table-responsive {
            padding: 0 25px 25px 25px;
        }
        .table {
            margin-bottom: 0;
        }
        .table thead th {
            background: #f8fafc;
            color: #1e293b;
            font-weight: 600;
            font-size: 14px;
            padding: 15px;
            border-bottom: 2px solid #e2e8f0;
            white-space: nowrap;
        }
        .table tbody td {
            padding: 15px;
            vertical-align: middle;
            color: #475569;
            font-size: 14px;
            border-bottom: 1px solid #e2e8f0;
        }
        .student-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #e2e8f0;
        }
        .student-avatar-placeholder {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 16px;
        }
        .badge-status {
            padding: 6px 12px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 12px;
        }
        .badge-active {
            background: #d1fae5;
            color: #065f46;
        }
        .badge-inactive {
            background: #fee2e2;
            color: #991b1b;
        }
        .action-btns {
            display: flex;
            gap: 5px;
        }
        .btn-action {
            width: 35px;
            height: 35px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            transition: all 0.3s;
            border: none;
        }
        .btn-view {
            background: #4361ee;
        }
        .btn-edit {
            background: #f59e0b;
        }
        .btn-delete {
            background: #ef4444;
        }
        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(0,0,0,0.2);
        }

        /* Modal Styles */
        .modal-content {
            border-radius: 24px;
            border: none;
        }
        .modal-header {
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            color: white;
            border-radius: 24px 24px 0 0;
            padding: 20px 25px;
        }
        .modal-header .btn-close {
            filter: brightness(0) invert(1);
        }
        .modal-body {
            padding: 25px;
        }
        .student-detail-item {
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e2e8f0;
        }
        .student-detail-item:last-child {
            border-bottom: none;
        }
        .detail-label {
            font-weight: 600;
            color: #64748b;
            font-size: 13px;
            margin-bottom: 5px;
        }
        .detail-value {
            font-weight: 600;
            color: #1e293b;
            font-size: 16px;
        }
        .modal-footer {
            border-top: 1px solid #e2e8f0;
            padding: 20px 25px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-panel {
                margin-left: 0;
                padding: 15px;
            }
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            .filter-grid {
                grid-template-columns: 1fr;
            }
            .btn-filter, .btn-reset {
                margin-top: 0;
            }
        }

        /* DataTables Customization */
        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            border: 1.5px solid #e2e8f0 !important;
            border-radius: 10px !important;
            padding: 8px 12px !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: 8px !important;
            margin: 0 3px !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: linear-gradient(135deg, #4361ee, #3a0ca3) !important;
            color: white !important;
            border: none !important;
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
                        <i class="fas fa-users"></i>
                        Manage Students
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php"><i class="fas fa-home me-1"></i>Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Manage Students</li>
                        </ol>
                    </nav>
                    <a href="add-students.php" class="btn-add">
                        <i class="fas fa-plus-circle"></i>
                        Add New Student
                    </a>
                </div>

                <!-- Filter Section -->
                <div class="filter-section">
                    <div class="filter-title">
                        <i class="fas fa-filter"></i>
                        Filter Students
                    </div>
                    
                    <form method="get" id="filterForm">
                        <div class="filter-grid">
                            <div class="filter-item">
                                <label><i class="fas fa-building"></i> Department</label>
                                <select name="department" id="department" class="form-select">
                                    <option value="">All Departments</option>
                                    <?php
                                    $deptSql = "SELECT * FROM tbldepartments";
                                    $deptQuery = $dbh->prepare($deptSql);
                                    $deptQuery->execute();
                                    $deptResults = $deptQuery->fetchAll(PDO::FETCH_OBJ);
                                    foreach($deptResults as $dept) {
                                        $selected = (isset($_GET['department']) && $_GET['department'] == $dept->ID) ? 'selected' : '';
                                        echo "<option value='".$dept->ID."' $selected>".$dept->DepartmentName."</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="filter-item">
                                <label><i class="fas fa-book"></i> Course</label>
                                <select name="course" id="course" class="form-select">
                                    <option value="">All Courses</option>
                                    <?php
                                    $courseSql = "SELECT * FROM tblcourse";
                                    $courseQuery = $dbh->prepare($courseSql);
                                    $courseQuery->execute();
                                    $courseResults = $courseQuery->fetchAll(PDO::FETCH_OBJ);
                                    foreach($courseResults as $course) {
                                        $selected = (isset($_GET['course']) && $_GET['course'] == $course->ID) ? 'selected' : '';
                                        echo "<option value='".$course->ID."' $selected>".$course->CourseName."</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="filter-item">
                                <label><i class="fas fa-calendar"></i> Year</label>
                                <select name="year" id="year" class="form-select">
                                    <option value="">All Years</option>
                                    <?php for($i=1; $i<=4; $i++) { 
                                        $selected = (isset($_GET['year']) && $_GET['year'] == $i) ? 'selected' : '';
                                    ?>
                                    <option value="<?php echo $i; ?>" <?php echo $selected; ?>>
                                        <?php echo $i; ?><?php echo ($i==1)?'st':(($i==2)?'nd':(($i==3)?'rd':'th')); ?> Year
                                    </option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="filter-item">
                                <label><i class="fas fa-venus-mars"></i> Gender</label>
                                <select name="gender" id="gender" class="form-select">
                                    <option value="">All Genders</option>
                                    <option value="Male" <?php echo (isset($_GET['gender']) && $_GET['gender']=='Male') ? 'selected' : ''; ?>>Male</option>
                                    <option value="Female" <?php echo (isset($_GET['gender']) && $_GET['gender']=='Female') ? 'selected' : ''; ?>>Female</option>
                                </select>
                            </div>

                            <div class="filter-item">
                                <label><i class="fas fa-toggle-on"></i> Status</label>
                                <select name="status" id="status" class="form-select">
                                    <option value="">All Status</option>
                                    <option value="active" <?php echo (isset($_GET['status']) && $_GET['status']=='active') ? 'selected' : ''; ?>>Active</option>
                                    <option value="inactive" <?php echo (isset($_GET['status']) && $_GET['status']=='inactive') ? 'selected' : ''; ?>>Inactive</option>
                                </select>
                            </div>

                            <div class="filter-item">
                                <label><i class="fas fa-calendar-alt"></i> Date Range</label>
                                <div class="d-flex gap-2">
                                    <input type="date" name="from_date" class="form-control" value="<?php echo isset($_GET['from_date']) ? $_GET['from_date'] : ''; ?>" placeholder="From">
                                    <input type="date" name="to_date" class="form-control" value="<?php echo isset($_GET['to_date']) ? $_GET['to_date'] : ''; ?>" placeholder="To">
                                </div>
                            </div>

                            <div class="filter-item d-flex gap-2 align-items-end">
                                <button type="submit" class="btn-filter">
                                    <i class="fas fa-search"></i>
                                    Apply Filters
                                </button>
                                <a href="manage-students.php" class="btn-reset">
                                    <i class="fas fa-undo"></i>
                                    Reset
                                </a>
                            </div>
                        </div>
                    </form>

                    <!-- Search Box -->
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" id="searchInput" placeholder="Search by name, roll number, student ID, email, phone...">
                    </div>
                </div>

                <!-- Students Table Card -->
                <div class="table-card">
                    <div class="table-header">
                        <h5>
                            <i class="fas fa-list"></i>
                            Students List
                        </h5>
                        <span class="stats-badge" id="studentCount">
                            <i class="fas fa-users me-1"></i>
                            <?php
                            $countSql = "SELECT COUNT(*) as total FROM tblstudent";
                            $countQuery = $dbh->prepare($countSql);
                            $countQuery->execute();
                            $countResult = $countQuery->fetch(PDO::FETCH_OBJ);
                            echo $countResult->total . " Students";
                            ?>
                        </span>
                    </div>
                    <div class="table-responsive">
                        <table class="table" id="studentsTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Photo</th>
                                    <th>Student ID</th>
                                    <th>Roll No</th>
                                    <th>Student Name</th>
                                    <th>Email</th>
                                    <th>Department</th>
                                    <th>Course</th>
                                    <th>Year</th>
                                    <th>Gender</th>
                                    <th>Contact</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Build query with filters
                                $sql = "SELECT s.*, d.DepartmentName, c.CourseName 
                                        FROM tblstudent s
                                        JOIN tbldepartments d ON s.DepartmentId = d.ID
                                        JOIN tblcourse c ON s.CourseId = c.ID
                                        WHERE 1=1";
                                
                                $params = array();
                                
                                if(isset($_GET['department']) && !empty($_GET['department'])) {
                                    $sql .= " AND s.DepartmentId = :dept";
                                    $params[':dept'] = $_GET['department'];
                                }
                                
                                if(isset($_GET['course']) && !empty($_GET['course'])) {
                                    $sql .= " AND s.CourseId = :course";
                                    $params[':course'] = $_GET['course'];
                                }
                                
                                if(isset($_GET['year']) && !empty($_GET['year'])) {
                                    $sql .= " AND s.Year = :year";
                                    $params[':year'] = $_GET['year'];
                                }
                                
                                if(isset($_GET['gender']) && !empty($_GET['gender'])) {
                                    $sql .= " AND s.Gender = :gender";
                                    $params[':gender'] = $_GET['gender'];
                                }
                                
                                if(isset($_GET['from_date']) && !empty($_GET['from_date'])) {
                                    $sql .= " AND s.DOB >= :from_date";
                                    $params[':from_date'] = $_GET['from_date'];
                                }
                                
                                if(isset($_GET['to_date']) && !empty($_GET['to_date'])) {
                                    $sql .= " AND s.DOB <= :to_date";
                                    $params[':to_date'] = $_GET['to_date'];
                                }
                                
                                $sql .= " ORDER BY s.StudentId DESC";
                                
                                $query = $dbh->prepare($sql);
                                
                                foreach($params as $key => $value) {
                                    $query->bindValue($key, $value, PDO::PARAM_STR);
                                }
                                
                                $query->execute();
                                $results = $query->fetchAll(PDO::FETCH_OBJ);
                                
                                if($query->rowCount() > 0) {
                                    $cnt = 1;
                                    foreach($results as $row) {
                                ?>
                                <tr>
                                    <td><?php echo $cnt++; ?></td>
                                    <td>
                                        <?php if(!empty($row->Image) && file_exists("images/".$row->Image)) { ?>
                                            <img src="images/<?php echo $row->Image; ?>" class="student-avatar" alt="Student">
                                        <?php } else { ?>
                                            <div class="student-avatar-placeholder">
                                                <?php echo strtoupper(substr($row->StudentName, 0, 2)); ?>
                                            </div>
                                        <?php } ?>
                                    </td>
                                    <td><strong><?php echo $row->StudentId; ?></strong></td>
                                    <td><?php echo $row->RollId; ?></td>
                                    <td><?php echo $row->StudentName; ?></td>
                                    <td><?php echo $row->StudentEmail; ?></td>
                                    <td><?php echo $row->DepartmentName; ?></td>
                                    <td><?php echo $row->CourseName; ?></td>
                                    <td><?php echo $row->Year; ?><?php echo ($row->Year==1)?'st':(($row->Year==2)?'nd':(($row->Year==3)?'rd':'th')); ?></td>
                                    <td>
                                        <?php if($row->Gender == 'Male') { ?>
                                            <span class="badge bg-info">Male</span>
                                        <?php } else { ?>
                                            <span class="badge bg-warning">Female</span>
                                        <?php } ?>
                                    </td>
                                    <td><?php echo $row->ContactNumber; ?></td>
                                    <td>
                                        <div class="action-btns">
                                            <button class="btn-action btn-view" onclick="viewStudent('<?php echo $row->StudentId; ?>')" data-bs-toggle="modal" data-bs-target="#viewModal">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <a href="edit-student.php?stuid=<?php echo $row->StudentId; ?>" class="btn-action btn-edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="?delid=<?php echo $row->StudentId; ?>" class="btn-action btn-delete" onclick="return confirm('Are you sure you want to delete this student?');">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php 
                                    }
                                } else { 
                                ?>
                                <tr>
                                    <td colspan="12" class="text-center py-5">
                                        <i class="fas fa-users-slash fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">No students found</h5>
                                        <p class="text-muted">Try adjusting your filters or add a new student</p>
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

<!-- View Student Modal -->
<div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-user-graduate me-2"></i>
                    Student Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="studentDetails">
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <a href="#" id="editStudentBtn" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit Student
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.4.1/js/responsive.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        // Initialize Select2
        $('#department, #course, #year, #gender, #status').select2({
            width: '100%',
            theme: 'bootstrap-5'
        });

        // Initialize DataTable
        var table = $('#studentsTable').DataTable({
            responsive: true,
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'copy',
                    text: '<i class="fas fa-copy"></i> Copy',
                    className: 'btn btn-sm btn-outline-primary'
                },
                {
                    extend: 'csv',
                    text: '<i class="fas fa-file-csv"></i> CSV',
                    className: 'btn btn-sm btn-outline-success'
                },
                {
                    extend: 'excel',
                    text: '<i class="fas fa-file-excel"></i> Excel',
                    className: 'btn btn-sm btn-outline-success'
                },
                {
                    extend: 'pdf',
                    text: '<i class="fas fa-file-pdf"></i> PDF',
                    className: 'btn btn-sm btn-outline-danger'
                },
                {
                    extend: 'print',
                    text: '<i class="fas fa-print"></i> Print',
                    className: 'btn btn-sm btn-outline-info'
                }
            ],
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
            pageLength: 10,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search...",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ students",
                infoEmpty: "Showing 0 to 0 of 0 students",
                infoFiltered: "(filtered from _MAX_ total students)"
            }
        });

        // Custom search input
        $('#searchInput').on('keyup', function() {
            table.search(this.value).draw();
        });
    });

    // Function to view student details
    function viewStudent(studentId) {
        $.ajax({
            url: 'get-student-details.php',
            type: 'POST',
            data: { student_id: studentId },
            dataType: 'json',
            success: function(data) {
                if(data.success) {
                    var student = data.student;
                    var html = `
                        <div class="row">
                            <div class="col-md-4 text-center">
                                ${student.image ? 
                                    `<img src="images/${student.image}" class="img-fluid rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">` :
                                    `<div class="student-avatar-placeholder mx-auto mb-3" style="width: 150px; height: 150px; font-size: 48px;">${student.initials}</div>`
                                }
                                <h4>${student.StudentName}</h4>
                                <p class="text-muted">${student.RollId}</p>
                                <span class="badge bg-primary">${student.DepartmentName}</span>
                            </div>
                            <div class="col-md-8">
                                <div class="student-detail-item">
                                    <div class="detail-label">Student ID</div>
                                    <div class="detail-value">${student.StudentId}</div>
                                </div>
                                <div class="student-detail-item">
                                    <div class="detail-label">Email</div>
                                    <div class="detail-value">${student.StudentEmail}</div>
                                </div>
                                <div class="student-detail-item">
                                    <div class="detail-label">Course</div>
                                    <div class="detail-value">${student.CourseName}</div>
                                </div>
                                <div class="student-detail-item">
                                    <div class="detail-label">Year</div>
                                    <div class="detail-value">${student.Year}${student.Year == 1 ? 'st' : (student.Year == 2 ? 'nd' : (student.Year == 3 ? 'rd' : 'th'))} Year</div>
                                </div>
                                <div class="student-detail-item">
                                    <div class="detail-label">Date of Birth</div>
                                    <div class="detail-value">${student.DOB}</div>
                                </div>
                                <div class="student-detail-item">
                                    <div class="detail-label">Father's Name</div>
                                    <div class="detail-value">${student.FatherName}</div>
                                </div>
                                <div class="student-detail-item">
                                    <div class="detail-label">Mother's Name</div>
                                    <div class="detail-value">${student.MotherName}</div>
                                </div>
                                <div class="student-detail-item">
                                    <div class="detail-label">Contact Number</div>
                                    <div class="detail-value">${student.ContactNumber}</div>
                                </div>
                                <div class="student-detail-item">
                                    <div class="detail-label">Alternate Number</div>
                                    <div class="detail-value">${student.AltenateNumber}</div>
                                </div>
                                <div class="student-detail-item">
                                    <div class="detail-label">Address</div>
                                    <div class="detail-value">${student.Address}</div>
                                </div>
                                <div class="student-detail-item">
                                    <div class="detail-label">Username</div>
                                    <div class="detail-value">${student.UserName}</div>
                                </div>
                            </div>
                        </div>
                    `;
                    $('#studentDetails').html(html);
                    $('#editStudentBtn').attr('href', 'edit-student.php?stuid=' + student.StudentId);
                } else {
                    $('#studentDetails').html('<div class="alert alert-danger">Student not found!</div>');
                }
            },
            error: function() {
                $('#studentDetails').html('<div class="alert alert-danger">Error loading student details!</div>');
            }
        });
    }
</script>

<!-- Include get-student-details.php file -->
<?php
// Create this as a separate file: get-student-details.php
/*
<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(isset($_POST['student_id'])) {
    $studentId = $_POST['student_id'];
    
    $sql = "SELECT s.*, d.DepartmentName, c.CourseName 
            FROM tblstudent s
            JOIN tbldepartments d ON s.DepartmentId = d.ID
            JOIN tblcourse c ON s.CourseId = c.ID
            WHERE s.StudentId = :sid";
    
    $query = $dbh->prepare($sql);
    $query->bindParam(':sid', $studentId, PDO::PARAM_STR);
    $query->execute();
    $student = $query->fetch(PDO::FETCH_ASSOC);
    
    if($student) {
        $student['initials'] = strtoupper(substr($student['StudentName'], 0, 2));
        $student['success'] = true;
        echo json_encode($student);
    } else {
        echo json_encode(['success' => false]);
    }
}
?>
*/
?>

</body>
</html>
<?php } ?>