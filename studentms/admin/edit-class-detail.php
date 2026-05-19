<?php
session_start();
include('includes/dbconnection.php');

if(strlen($_SESSION['sturecmsaid'])==0){
    header('location:index.php');
    exit();
}

// Check if ID is provided
if(!isset($_GET['id']) || empty($_GET['id'])){
    header('location:manage-course.php');
    exit();
}

$courseId = $_GET['id'];

// Fetch course details
$sql = "SELECT c.*, d.DepartmentName 
        FROM tblcourse c
        JOIN tbldepartments d ON c.DepartmentID = d.ID
        WHERE c.ID = :id";
$query = $dbh->prepare($sql);
$query->bindParam(':id', $courseId, PDO::PARAM_INT);
$query->execute();
$course = $query->fetch(PDO::FETCH_OBJ);

if(!$course){
    echo "<script>alert('Course not found!');</script>";
    echo "<script>window.location.href='manage-course.php';</script>";
    exit();
}

// Update Course
if(isset($_POST['submit'])){
    $coursename = $_POST['coursename'];
    $departmentid = $_POST['departmentid'];
    $year = $_POST['year'];
    $status = $_POST['status'];
    
    // Check if course already exists (excluding current)
    $checkSql = "SELECT ID FROM tblcourse WHERE CourseName=:coursename AND ID != :id";
    $checkQuery = $dbh->prepare($checkSql);
    $checkQuery->bindParam(':coursename', $coursename, PDO::PARAM_STR);
    $checkQuery->bindParam(':id', $courseId, PDO::PARAM_INT);
    $checkQuery->execute();
    
    if($checkQuery->rowCount() > 0){
        echo "<script>alert('Course name already exists!');</script>";
    } else {
        $sql = "UPDATE tblcourse 
                SET CourseName=:coursename, 
                    DepartmentID=:departmentid, 
                    Year=:year,
                    Status=:status 
                WHERE ID=:id";
        $query = $dbh->prepare($sql);
        $query->bindParam(':coursename', $coursename, PDO::PARAM_STR);
        $query->bindParam(':departmentid', $departmentid, PDO::PARAM_INT);
        $query->bindParam(':year', $year, PDO::PARAM_INT);
        $query->bindParam(':status', $status, PDO::PARAM_STR);
        $query->bindParam(':id', $courseId, PDO::PARAM_INT);
        $query->execute();
        
        echo "<script>alert('Course updated successfully');</script>";
        echo "<script>window.location.href='manage-course.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Management System | Edit Course</title>

    <!-- Google Fonts - Inter & Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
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

        /* Form Card */
        .form-card {
            background: white;
            border-radius: 30px;
            border: none;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
            overflow: hidden;
            animation: slideIn 0.5s ease;
        }
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            padding: 30px;
            position: relative;
            overflow: hidden;
        }
        .form-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .form-header-content {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 20px;
            color: white;
        }
        .form-header-icon {
            width: 70px;
            height: 70px;
            background: rgba(255,255,255,0.2);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.3);
        }
        .form-header-text h4 {
            font-size: 24px;
            font-weight: 700;
            margin: 0 0 5px 0;
        }
        .form-header-text p {
            margin: 0;
            opacity: 0.9;
            font-size: 14px;
        }

        .form-body {
            padding: 40px;
        }

        /* Form Grid */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }
        .form-group {
            margin-bottom: 0;
        }
        .form-group.full-width {
            grid-column: span 2;
        }
        .form-group label {
            font-weight: 600;
            color: #475569;
            margin-bottom: 8px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .form-group label i {
            color: #667eea;
            font-size: 16px;
        }
        .form-control, .form-select {
            border: 2px solid #e2e8f0;
            border-radius: 15px;
            padding: 12px 16px;
            font-size: 15px;
            transition: all 0.3s;
            background: white;
        }
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            outline: none;
        }
        .form-control:hover, .form-select:hover {
            border-color: #a0aec0;
        }

        /* Readonly field */
        .form-control[readonly] {
            background-color: #f8fafc;
            cursor: not-allowed;
        }

        /* Select2 Customization */
        .select2-container--bootstrap-5 .select2-selection {
            border: 2px solid #e2e8f0 !important;
            border-radius: 15px !important;
            min-height: 48px !important;
            padding: 5px 0;
        }
        .select2-container--bootstrap-5.select2-container--focus .select2-selection {
            border-color: #667eea !important;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1) !important;
        }

        /* Toggle Switch */
        .toggle-container {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-top: 10px;
        }
        .toggle-switch {
            position: relative;
            width: 60px;
            height: 30px;
            background: #e2e8f0;
            border-radius: 30px;
            transition: all 0.3s;
            cursor: pointer;
        }
        .toggle-switch.active {
            background: linear-gradient(135deg, #10b981, #059669);
        }
        .toggle-switch::after {
            content: '';
            position: absolute;
            top: 3px;
            left: 3px;
            width: 24px;
            height: 24px;
            background: white;
            border-radius: 50%;
            transition: all 0.3s;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        .toggle-switch.active::after {
            left: 33px;
        }
        .toggle-label {
            font-weight: 600;
            color: #1e293b;
        }
        .status-badge {
            padding: 5px 15px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
        }
        .status-badge.active {
            background: #d1fae5;
            color: #065f46;
        }
        .status-badge.inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        /* Button Group */
        .btn-group-custom {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            justify-content: flex-end;
        }
        .btn-submit {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            color: white;
            font-weight: 600;
            padding: 14px 35px;
            border-radius: 15px;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
            color: white;
        }
        .btn-cancel {
            background: white;
            border: 2px solid #e2e8f0;
            color: #64748b;
            font-weight: 600;
            padding: 14px 35px;
            border-radius: 15px;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
            text-decoration: none;
        }
        .btn-cancel:hover {
            background: #f8fafc;
            border-color: #94a3b8;
            color: #334155;
        }

        /* Info Card */
        .info-card {
            background: #f8fafc;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .info-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
        }
        .info-text h5 {
            margin: 0 0 5px 0;
            color: #1e293b;
            font-weight: 600;
        }
        .info-text p {
            margin: 0;
            color: #64748b;
            font-size: 13px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-panel {
                margin-left: 0;
                padding: 20px;
            }
            .form-grid {
                grid-template-columns: 1fr;
            }
            .form-group.full-width {
                grid-column: span 1;
            }
            .btn-group-custom {
                flex-direction: column;
            }
            .form-header-content {
                flex-direction: column;
                text-align: center;
            }
        }

        /* Loading Spinner */
        .spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Validation Styles */
        .is-invalid {
            border-color: #ef4444 !important;
        }
        .invalid-feedback {
            color: #ef4444;
            font-size: 12px;
            margin-top: 5px;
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
                        <i class="fas fa-edit"></i>
                        Edit Course
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php"><i class="fas fa-home me-1"></i>Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="manage-course.php">Manage Course</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Edit Course</li>
                        </ol>
                    </nav>
                </div>

                <!-- Form Card -->
                <div class="form-card">
                    <div class="form-header">
                        <div class="form-header-content">
                            <div class="form-header-icon">
                                <i class="fas fa-book-open"></i>
                            </div>
                            <div class="form-header-text">
                                <h4>Edit Course Information</h4>
                                <p><i class="fas fa-info-circle me-1"></i> Update the course details below</p>
                            </div>
                        </div>
                    </div>
                    <div class="form-body">

                        <!-- Current Course Info -->
                        <div class="info-card">
                            <div class="info-icon">
                                <i class="fas fa-info"></i>
                            </div>
                            <div class="info-text">
                                <h5>Currently Editing: <?php echo htmlentities($course->CourseName); ?></h5>
                                <p>
                                    <i class="fas fa-building me-1"></i> Department: <?php echo htmlentities($course->DepartmentName); ?> |
                                    <i class="fas fa-clock me-1 ms-2"></i> Duration: <?php echo $course->Year; ?> Year(s)
                                </p>
                            </div>
                        </div>

                        <form method="post" id="editCourseForm" onsubmit="return validateForm()">

                            <div class="form-grid">
                                <!-- Course Name -->
                                <div class="form-group">
                                    <label for="coursename">
                                        <i class="fas fa-graduation-cap"></i>
                                        Course Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="coursename" 
                                           name="coursename" 
                                           value="<?php echo htmlentities($course->CourseName); ?>" 
                                           placeholder="Enter course name (e.g., Bachelor of Computer Science)"
                                           maxlength="255"
                                           required>
                                    <div class="invalid-feedback" id="coursenameError"></div>
                                </div>

                                <!-- Department -->
                                <div class="form-group">
                                    <label for="departmentid">
                                        <i class="fas fa-building"></i>
                                        Department <span class="text-danger">*</span>
                                    </label>
                                    <select name="departmentid" id="departmentid" class="form-select" required>
                                        <option value="">Select Department</option>
                                        <?php
                                        $deptSql = "SELECT * FROM tbldepartments ORDER BY DepartmentName";
                                        $deptQuery = $dbh->prepare($deptSql);
                                        $deptQuery->execute();
                                        $deptResults = $deptQuery->fetchAll(PDO::FETCH_OBJ);
                                        foreach($deptResults as $dept){
                                            $selected = ($dept->ID == $course->DepartmentID) ? 'selected' : '';
                                            echo "<option value='".$dept->ID."' $selected>".htmlentities($dept->DepartmentName)."</option>";
                                        }
                                        ?>
                                    </select>
                                </div>

                                <!-- Duration (Years) -->
                                <div class="form-group">
                                    <label for="year">
                                        <i class="fas fa-clock"></i>
                                        Duration (Years) <span class="text-danger">*</span>
                                    </label>
                                    <select name="year" id="year" class="form-select" required>
                                        <option value="">Select Duration</option>
                                        <?php for($i=1; $i<=5; $i++){ 
                                            $selected = ($i == $course->Year) ? 'selected' : '';
                                        ?>
                                        <option value="<?php echo $i; ?>" <?php echo $selected; ?>>
                                            <?php echo $i; ?> Year<?php echo ($i>1) ? 's' : ''; ?>
                                        </option>
                                        <?php } ?>
                                    </select>
                                </div>

                                <!-- Status -->
                                <div class="form-group">
                                    <label for="status">
                                        <i class="fas fa-toggle-on"></i>
                                        Status <span class="text-danger">*</span>
                                    </label>
                                    <select name="status" id="status" class="form-select" required>
                                        <option value="active" <?php echo ($course->Status == 'active') ? 'selected' : ''; ?>>Active</option>
                                        <option value="inactive" <?php echo ($course->Status == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                                    </select>
                                </div>

                                <!-- Course Code (Readonly - if you have this field) -->
                                <?php if(isset($course->CourseCode) && !empty($course->CourseCode)): ?>
                                <div class="form-group">
                                    <label for="coursecode">
                                        <i class="fas fa-barcode"></i>
                                        Course Code
                                    </label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="coursecode" 
                                           value="<?php echo htmlentities($course->CourseCode); ?>" 
                                           readonly>
                                </div>
                                <?php endif; ?>
                            </div>

                            <!-- Additional Information -->
                            <div class="form-group full-width mt-4">
                                <label>
                                    <i class="fas fa-sticky-note"></i>
                                    Additional Notes
                                </label>
                                <textarea class="form-control" 
                                          rows="3" 
                                          placeholder="Any additional information about this course (optional)"><?php echo isset($course->Notes) ? htmlentities($course->Notes) : ''; ?></textarea>
                            </div>

                            <!-- Button Group -->
                            <div class="btn-group-custom">
                                <a href="manage-course.php" class="btn-cancel">
                                    <i class="fas fa-times"></i>
                                    Cancel
                                </a>
                                <button type="submit" name="submit" class="btn-submit" id="submitBtn">
                                    <i class="fas fa-save"></i>
                                    <span>Update Course</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Related Information -->
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="alert alert-info d-flex align-items-center">
                            <i class="fas fa-lightbulb fa-2x me-3"></i>
                            <div>
                                <strong>Quick Tips:</strong>
                                <ul class="mb-0 mt-1">
                                    <li>Course name should be unique and descriptive</li>
                                    <li>Select the appropriate department for the course</li>
                                    <li>Duration should match the actual course length</li>
                                    <li>Inactive courses won't appear in student registration</li>
                                </ul>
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="js/off-canvas.js"></script>
<script src="js/misc.js"></script>

<script>
$(document).ready(function() {
    // Initialize Select2
    $('#departmentid, #year, #status').select2({
        theme: 'bootstrap-5',
        width: '100%',
        placeholder: 'Select an option'
    });

    // Form validation
    window.validateForm = function() {
        let isValid = true;
        let coursename = $('#coursename').val().trim();
        
        // Reset errors
        $('.is-invalid').removeClass('is-invalid');
        $('#coursenameError').text('');

        // Validate course name
        if(coursename === '') {
            $('#coursename').addClass('is-invalid');
            $('#coursenameError').text('Course name is required');
            isValid = false;
        } else if(coursename.length < 3) {
            $('#coursename').addClass('is-invalid');
            $('#coursenameError').text('Course name must be at least 3 characters');
            isValid = false;
        }

        // Validate department
        if($('#departmentid').val() === '') {
            alert('Please select a department');
            isValid = false;
        }

        // Validate year
        if($('#year').val() === '') {
            alert('Please select duration');
            isValid = false;
        }

        // Show loading on submit button
        if(isValid) {
            $('#submitBtn').html('<span class="spinner"></span> Updating...');
            $('#submitBtn').prop('disabled', true);
        }

        return isValid;
    };

    // Real-time validation
    $('#coursename').on('input', function() {
        if($(this).val().trim() !== '') {
            $(this).removeClass('is-invalid');
            $('#coursenameError').text('');
        }
    });

    // Confirm before leaving
    window.addEventListener('beforeunload', function(e) {
        // Check if form is dirty
        var formChanged = false;
        var originalName = "<?php echo addslashes($course->CourseName); ?>";
        var originalDept = "<?php echo $course->DepartmentID; ?>";
        var originalYear = "<?php echo $course->Year; ?>";
        
        if($('#coursename').val() !== originalName ||
           $('#departmentid').val() != originalDept ||
           $('#year').val() != originalYear) {
            formChanged = true;
        }
        
        if(formChanged) {
            e.preventDefault();
            e.returnValue = 'You have unsaved changes. Are you sure you want to leave?';
        }
    });

    // Auto-generate course code if needed
    $('#coursename').on('blur', function() {
        // This can be used to auto-generate course code if you have that field
    });

    // Character counter for course name
    $('#coursename').on('input', function() {
        let length = $(this).val().length;
        if(length > 0) {
            // Add character counter if needed
        }
    });
});

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Ctrl + S to submit
    if(e.ctrlKey && e.key === 's') {
        e.preventDefault();
        document.getElementById('submitBtn').click();
    }
    
    // Esc to cancel
    if(e.key === 'Escape') {
        if(confirm('Are you sure you want to cancel editing?')) {
            window.location.href = 'manage-course.php';
        }
    }
});
</script>

</body>
</html>