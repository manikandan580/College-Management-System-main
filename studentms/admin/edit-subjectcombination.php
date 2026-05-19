<?php
session_start();
include('includes/dbconnection.php');

if(strlen($_SESSION['sturecmsaid'])==0){
    header('location:index.php');
    exit();
}

$id = intval($_GET['id']);

$msg = "";
$error = "";

/* ===== FETCH EXISTING DATA ===== */
$stmt = $dbh->prepare("SELECT * FROM tblsubjectcombination WHERE id=:id");
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$data){
    echo "<script>alert('Invalid ID'); window.location='manage-subjectcombination.php';</script>";
    exit();
}

/* ===== UPDATE ===== */
if(isset($_POST['submit'])){

    $courseid = intval($_POST['courseid']);
    $departmentid = intval($_POST['departmentid']);
    $subjectid = intval($_POST['subjectid']);
    $status = intval($_POST['status']);

    if($courseid <= 0 || $departmentid <= 0 || $subjectid <= 0){
        $error = "All fields required!";
    } else {

        // Check for duplicate combination (excluding current record)
        $check = $dbh->prepare("SELECT id FROM tblsubjectcombination 
                                WHERE CourseId=:courseid 
                                AND DepartmentId=:departmentid 
                                AND SubjectId=:subjectid 
                                AND id != :id");
        $check->bindParam(':courseid', $courseid, PDO::PARAM_INT);
        $check->bindParam(':departmentid', $departmentid, PDO::PARAM_INT);
        $check->bindParam(':subjectid', $subjectid, PDO::PARAM_INT);
        $check->bindParam(':id', $id, PDO::PARAM_INT);
        $check->execute();

        if($check->rowCount() > 0){
            $error = "This combination already exists!";
        } else {
            $update = $dbh->prepare("UPDATE tblsubjectcombination
                                    SET CourseId=:courseid,
                                    DepartmentId=:departmentid,
                                    SubjectId=:subjectid,
                                    status=:status
                                    WHERE id=:id");

            $update->bindParam(':courseid', $courseid, PDO::PARAM_INT);
            $update->bindParam(':departmentid', $departmentid, PDO::PARAM_INT);
            $update->bindParam(':subjectid', $subjectid, PDO::PARAM_INT);
            $update->bindParam(':status', $status, PDO::PARAM_INT);
            $update->bindParam(':id', $id, PDO::PARAM_INT);

            if($update->execute()){
                $msg = "Updated Successfully";
                // Refresh data
                $stmt->execute();
                $data = $stmt->fetch(PDO::FETCH_ASSOC);
            } else {
                $error = "Update failed!";
            }
        }
    }
}

/* ===== DROPDOWN DATA ===== */
$departments = $dbh->query("SELECT id, DepartmentName FROM tbldepartments ORDER BY DepartmentName")->fetchAll(PDO::FETCH_ASSOC);
$courses = $dbh->query("SELECT id, CourseName FROM tblcourse ORDER BY CourseName")->fetchAll(PDO::FETCH_ASSOC);
$subjects = $dbh->query("SELECT id, SubjectName FROM tblsubjects ORDER BY SubjectName")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Management System | Edit Subject Combination</title>

    <!-- Google Fonts - Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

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

        /* Back Button */
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: white;
            color: #4361ee;
            border: 1.5px solid #4361ee;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s;
            margin-bottom: 20px;
        }
        .back-btn:hover {
            background: #4361ee;
            color: white;
            transform: translateX(-3px);
        }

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

        /* Form Card */
        .form-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            overflow: hidden;
            border: 1px solid #e9ecef;
            max-width: 800px;
            margin: 0 auto;
        }

        .card-header-custom {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            padding: 25px 30px;
        }
        .card-header-custom h4 {
            color: white;
            margin: 0;
            font-size: 24px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .card-header-custom h4 i {
            font-size: 28px;
        }

        .card-body-custom {
            padding: 30px;
        }

        /* Form Groups */
        .form-group {
            margin-bottom: 25px;
        }
        .form-group label {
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
        .form-group label i {
            color: #f59e0b;
            font-size: 16px;
        }

        /* Form Controls */
        .form-control, .form-select {
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 18px;
            font-size: 15px;
            transition: all 0.3s;
            width: 100%;
        }
        .form-control:focus, .form-select:focus {
            border-color: #f59e0b;
            outline: none;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
        }

        /* Submit Button */
        .btn-update {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            border: none;
            padding: 16px 30px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s;
            width: 100%;
            cursor: pointer;
            margin-top: 10px;
        }
        .btn-update:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(245, 158, 11, 0.4);
        }
        .btn-update i {
            font-size: 18px;
        }

        /* Manage Button */
        .btn-manage {
            background: white;
            color: #4361ee;
            border: 1.5px solid #4361ee;
            padding: 14px 25px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s;
            text-decoration: none;
            margin-top: 15px;
        }
        .btn-manage:hover {
            background: #4361ee;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(67, 97, 238, 0.3);
        }

        /* Info Box */
        .info-box {
            background: #f8fafc;
            border-radius: 12px;
            padding: 20px;
            margin-top: 25px;
            border: 1px dashed #f59e0b;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .info-box i {
            font-size: 24px;
            color: #f59e0b;
        }
        .info-box p {
            margin: 0;
            color: #475569;
            font-size: 14px;
            line-height: 1.6;
        }
        .info-box p strong {
            color: #f59e0b;
        }

        /* Select2 Customization */
        .select2-container--default .select2-selection--single {
            height: 52px !important;
            border: 1.5px solid #e2e8f0 !important;
            border-radius: 12px !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 52px !important;
            font-size: 15px;
            padding-left: 18px;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 52px !important;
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
            .card-header-custom h4 {
                font-size: 20px;
            }
            .info-box {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap 5 JS -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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

                <!-- Back Button -->
                <a href="manage-subjectcombination.php" class="back-btn">
                    <i class="fas fa-arrow-left"></i>
                    Back to Combinations
                </a>

                <!-- Page Header -->
                <div class="page-header">
                    <h3>
                        <i class="fas fa-edit"></i>
                        Edit Subject Combination
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="manage-subjectcombination.php">Combinations</a></li>
                            <li class="breadcrumb-item active">Edit Combination</li>
                        </ol>
                    </nav>
                </div>

                <!-- Form Card -->
                <div class="form-card">
                    <div class="card-header-custom">
                        <h4>
                            <i class="fas fa-edit"></i>
                            Edit Combination #<?php echo str_pad($id, 3, '0', STR_PAD_LEFT); ?>
                        </h4>
                    </div>
                    <div class="card-body-custom">

                        <!-- Alert Messages -->
                        <?php if($msg){ ?>
                            <div class="alert-custom alert-success">
                                <i class="fas fa-check-circle fa-lg"></i>
                                <span><?php echo $msg; ?></span>
                            </div>
                        <?php } ?>

                        <?php if($error){ ?>
                            <div class="alert-custom alert-danger">
                                <i class="fas fa-exclamation-circle fa-lg"></i>
                                <span><?php echo $error; ?></span>
                            </div>
                        <?php } ?>

                        <?php if(!empty($departments) && !empty($courses) && !empty($subjects)) { ?>

                        <form method="post" id="editForm">

                            <!-- Department -->
                            <div class="form-group">
                                <label>
                                    <i class="fas fa-building"></i>
                                    Department
                                </label>
                                <select name="departmentid" class="form-select" id="department" required>
                                    <option value="">Select Department</option>
                                    <?php foreach($departments as $d){ ?>
                                    <option value="<?php echo $d['id'];?>" 
                                        <?php if($d['id'] == $data['DepartmentId']) echo "selected"; ?>>
                                        <?php echo htmlspecialchars($d['DepartmentName']); ?>
                                    </option>
                                    <?php } ?>
                                </select>
                            </div>

                            <!-- Course -->
                            <div class="form-group">
                                <label>
                                    <i class="fas fa-graduation-cap"></i>
                                    Course
                                </label>
                                <select name="courseid" class="form-select" id="course" required>
                                    <option value="">Select Course</option>
                                    <?php foreach($courses as $c){ ?>
                                    <option value="<?php echo $c['id'];?>"
                                        <?php if($c['id'] == $data['CourseId']) echo "selected"; ?>>
                                        <?php echo htmlspecialchars($c['CourseName']); ?>
                                    </option>
                                    <?php } ?>
                                </select>
                            </div>

                            <!-- Subject -->
                            <div class="form-group">
                                <label>
                                    <i class="fas fa-book"></i>
                                    Subject
                                </label>
                                <select name="subjectid" class="form-select" id="subject" required>
                                    <option value="">Select Subject</option>
                                    <?php foreach($subjects as $s){ ?>
                                    <option value="<?php echo $s['id'];?>"
                                        <?php if($s['id'] == $data['SubjectId']) echo "selected"; ?>>
                                        <?php echo htmlspecialchars($s['SubjectName']); ?>
                                    </option>
                                    <?php } ?>
                                </select>
                            </div>

                            <!-- Status -->
                            <div class="form-group">
                                <label>
                                    <i class="fas fa-toggle-on"></i>
                                    Status
                                </label>
                                <select name="status" class="form-select" id="status" required>
                                    <option value="">Select Status</option>
                                    <option value="1" <?php if($data['status']==1) echo "selected"; ?>>Active</option>
                                    <option value="0" <?php if($data['status']==0) echo "selected"; ?>>Inactive</option>
                                </select>
                                <small class="text-muted mt-2 d-block">
                                    <i class="fas fa-info-circle"></i>
                                    Active combinations appear in subject lists
                                </small>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" name="submit" class="btn-update">
                                <i class="fas fa-save"></i>
                                Update Combination
                            </button>

                        </form>

                        <?php } else { ?>
                            <div class="alert-custom alert-danger">
                                <i class="fas fa-exclamation-circle fa-lg"></i>
                                <span>Error loading dropdown data. Please check database.</span>
                            </div>
                        <?php } ?>

                        <!-- Manage Button -->
                        <a href="manage-subjectcombination.php" class="btn-manage">
                            <i class="fas fa-list"></i>
                            Back to List
                        </a>

                        <!-- Info Box -->
                        <div class="info-box">
                            <i class="fas fa-lightbulb"></i>
                            <div>
                                <p><strong>Edit Guidelines:</strong></p>
                                <p class="mb-0">✓ Each combination of Department, Course, and Subject must be unique</p>
                                <p class="mb-0">✓ Changes will affect result management immediately</p>
                                <p class="mb-0">✓ You can deactivate instead of deleting</p>
                            </div>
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
    // Initialize Select2 for all dropdowns
    $('#department, #course, #subject, #status').select2({
        placeholder: 'Select an option',
        allowClear: true,
        width: '100%'
    });

    // Form validation
    $('#editForm').on('submit', function(e) {
        let department = $('#department').val();
        let course = $('#course').val();
        let subject = $('#subject').val();
        let status = $('#status').val();
        
        if(!department) {
            e.preventDefault();
            alert('Please select a department');
            return false;
        }
        
        if(!course) {
            e.preventDefault();
            alert('Please select a course');
            return false;
        }
        
        if(!subject) {
            e.preventDefault();
            alert('Please select a subject');
            return false;
        }
        
        if(!status) {
            e.preventDefault();
            alert('Please select status');
            return false;
        }
        
        // Confirm update
        if(!confirm('Are you sure you want to update this combination?')) {
            e.preventDefault();
            return false;
        }
    });

    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        $('.alert-custom').fadeOut('slow');
    }, 5000);
});
</script>

</body>
</html>