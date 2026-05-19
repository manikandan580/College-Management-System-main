<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(strlen($_SESSION['sturecmsaid'])==0){   
    header("Location: index.php"); 
    exit();
}

// Check if subject ID is provided
if(!isset($_GET['subjectid']) || empty($_GET['subjectid'])){
    echo "<script>alert('Invalid Subject ID');</script>";
    echo "<script>window.location.href='manage-subjects.php';</script>";
    exit();
}

$subjectid = $_GET['subjectid'];

// Fetch subject details
$sql = "SELECT s.*, 
               d.DepartmentName, 
               c.CourseName, 
               sem.SemesterName 
        FROM tblsubjects s
        LEFT JOIN tbldepartments d ON d.ID = s.DepartmentID
        LEFT JOIN tblcourse c ON c.ID = s.CourseID
        LEFT JOIN tblsemester sem ON sem.ID = s.SemesterID
        WHERE s.ID = :subjectid";

$query = $dbh->prepare($sql);
$query->bindParam(':subjectid', $subjectid, PDO::PARAM_INT);
$query->execute();
$subject = $query->fetch(PDO::FETCH_OBJ);

if(!$subject){
    echo "<script>alert('Subject not found!');</script>";
    echo "<script>window.location.href='manage-subjects.php';</script>";
    exit();
}

// Handle form submission
if(isset($_POST['submit'])){
    $departmentid = $_POST['departmentid'];
    $courseid = $_POST['courseid'];
    $year = $_POST['year'];
    $semesterid = $_POST['semesterid'];
    $subjectname = $_POST['subjectname'];

    // Check duplicate subject (excluding current)
    $check = "SELECT ID FROM tblsubjects 
              WHERE DepartmentID=:departmentid 
              AND CourseID=:courseid 
              AND Year=:year 
              AND SemesterID=:semesterid 
              AND SubjectName=:subjectname 
              AND ID != :subjectid";
    
    $checkQuery = $dbh->prepare($check);
    $checkQuery->bindParam(':departmentid', $departmentid, PDO::PARAM_INT);
    $checkQuery->bindParam(':courseid', $courseid, PDO::PARAM_INT);
    $checkQuery->bindParam(':year', $year, PDO::PARAM_STR);
    $checkQuery->bindParam(':semesterid', $semesterid, PDO::PARAM_INT);
    $checkQuery->bindParam(':subjectname', $subjectname, PDO::PARAM_STR);
    $checkQuery->bindParam(':subjectid', $subjectid, PDO::PARAM_INT);
    $checkQuery->execute();

    if($checkQuery->rowCount() > 0){
        $error = "Subject already exists for this combination!";
    } else {
        $sql = "UPDATE tblsubjects 
                SET DepartmentID = :departmentid,
                    CourseID = :courseid,
                    Year = :year,
                    SemesterID = :semesterid,
                    SubjectName = :subjectname
                WHERE ID = :subjectid";

        $query = $dbh->prepare($sql);
        $query->bindParam(':departmentid', $departmentid, PDO::PARAM_INT);
        $query->bindParam(':courseid', $courseid, PDO::PARAM_INT);
        $query->bindParam(':year', $year, PDO::PARAM_STR);
        $query->bindParam(':semesterid', $semesterid, PDO::PARAM_INT);
        $query->bindParam(':subjectname', $subjectname, PDO::PARAM_STR);
        $query->bindParam(':subjectid', $subjectid, PDO::PARAM_INT);

        if($query->execute()){
            $msg = "Subject Updated Successfully!";
            
            // Refresh subject data
            $refreshSql = "SELECT s.*, 
                                  d.DepartmentName, 
                                  c.CourseName, 
                                  sem.SemesterName 
                           FROM tblsubjects s
                           LEFT JOIN tbldepartments d ON d.ID = s.DepartmentID
                           LEFT JOIN tblcourse c ON c.ID = s.CourseID
                           LEFT JOIN tblsemester sem ON sem.ID = s.SemesterID
                           WHERE s.ID = :subjectid";
            
            $refreshQuery = $dbh->prepare($refreshSql);
            $refreshQuery->bindParam(':subjectid', $subjectid, PDO::PARAM_INT);
            $refreshQuery->execute();
            $subject = $refreshQuery->fetch(PDO::FETCH_OBJ);
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Management System | Edit Subject</title>

    <!-- Google Fonts - Inter & Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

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
            background: linear-gradient(135deg, #f59e0b, #d97706);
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
            border-radius: 24px;
            border: none;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            overflow: hidden;
            max-width: 900px;
            margin: 0 auto;
            transition: transform 0.3s;
        }
        .form-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 50px rgba(245, 158, 11, 0.15);
        }

        /* Card Header */
        .card-header-custom {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            padding: 25px 30px;
        }
        .card-header-custom h4 {
            color: white;
            margin: 0;
            font-weight: 600;
            font-size: 22px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .card-header-custom h4 i {
            font-size: 28px;
        }

        /* Card Body */
        .card-body-custom {
            padding: 30px;
        }

        /* Alert Messages */
        .alert {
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
        .alert i {
            font-size: 20px;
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

        /* Current Info Card */
        .current-info {
            background: #f8fafc;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 30px;
            border: 1px solid #e9ecef;
        }
        .current-info h5 {
            color: #1e293b;
            font-weight: 600;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 18px;
        }
        .current-info h5 i {
            color: #f59e0b;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        .info-item {
            background: white;
            padding: 15px;
            border-radius: 12px;
            border: 1px solid #e9ecef;
        }
        .info-item .label {
            font-size: 12px;
            color: #64748b;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .info-item .value {
            font-weight: 600;
            color: #1e293b;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .info-item .value i {
            color: #f59e0b;
            font-size: 14px;
        }

        /* Form Grid */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group.full-width {
            grid-column: span 2;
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
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
            outline: none;
        }
        .form-control::placeholder {
            color: #a0aec0;
            font-size: 14px;
        }

        /* Submit Button */
        .btn-submit {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 16px 30px;
            border-radius: 12px;
            font-size: 16px;
            letter-spacing: 0.5px;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            cursor: pointer;
            margin-top: 10px;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(245, 158, 11, 0.4);
            color: white;
        }
        .btn-submit i {
            font-size: 18px;
        }

        /* Cancel Button */
        .btn-cancel {
            background: white;
            border: 1.5px solid #e2e8f0;
            color: #64748b;
            font-weight: 600;
            padding: 14px 30px;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
            margin-left: 15px;
        }
        .btn-cancel:hover {
            background: #f8fafc;
            border-color: #94a3b8;
            color: #334155;
            transform: translateY(-2px);
        }

        /* Manage Button */
        .btn-manage {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            color: white;
            font-weight: 600;
            padding: 14px 30px;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
        }
        .btn-manage:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
            color: white;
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
        .select2-container--default.select2-container--focus .select2-selection--single {
            border-color: #f59e0b !important;
        }

        /* Info Box */
        .info-box {
            background: #f8fafc;
            border-radius: 12px;
            padding: 15px 20px;
            margin-top: 25px;
            border: 1px dashed #cbd5e1;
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
            line-height: 1.5;
        }

        /* Button Group */
        .button-group {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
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
            .form-grid {
                grid-template-columns: 1fr;
            }
            .form-group.full-width {
                grid-column: span 1;
            }
            .info-grid {
                grid-template-columns: 1fr;
            }
            .card-header-custom h4 {
                font-size: 18px;
            }
            .button-group {
                flex-direction: column;
                align-items: stretch;
            }
            .btn-cancel, .btn-manage {
                margin-left: 0;
            }
        }
    </style>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>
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
                        Edit Subject
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php"><i class="fas fa-home me-1"></i>Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="manage-subjects.php">Manage Subjects</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Edit Subject</li>
                        </ol>
                    </nav>
                </div>

                <!-- Form Card -->
                <div class="form-card">
                    <div class="card-header-custom">
                        <h4>
                            <i class="fas fa-pen-square"></i>
                            Edit Subject Information
                        </h4>
                    </div>
                    <div class="card-body-custom">

                        <!-- Current Subject Info -->
                        <div class="current-info">
                            <h5>
                                <i class="fas fa-info-circle"></i>
                                Current Subject Details
                            </h5>
                            <div class="info-grid">
                                <div class="info-item">
                                    <div class="label">Subject Name</div>
                                    <div class="value">
                                        <i class="fas fa-book-open"></i>
                                        <?php echo htmlentities($subject->SubjectName); ?>
                                    </div>
                                </div>
                                <div class="info-item">
                                    <div class="label">Department</div>
                                    <div class="value">
                                        <i class="fas fa-building"></i>
                                        <?php echo htmlentities($subject->DepartmentName); ?>
                                    </div>
                                </div>
                                <div class="info-item">
                                    <div class="label">Course</div>
                                    <div class="value">
                                        <i class="fas fa-graduation-cap"></i>
                                        <?php echo htmlentities($subject->CourseName); ?>
                                    </div>
                                </div>
                                <div class="info-item">
                                    <div class="label">Year</div>
                                    <div class="value">
                                        <i class="fas fa-calendar-alt"></i>
                                        <?php 
                                        if($subject->Year == '1') echo '1st Year';
                                        elseif($subject->Year == '2') echo '2nd Year';
                                        elseif($subject->Year == '3') echo '3rd Year';
                                        elseif($subject->Year == '4') echo '4th Year';
                                        else echo $subject->Year;
                                        ?>
                                    </div>
                                </div>
                                <div class="info-item">
                                    <div class="label">Semester</div>
                                    <div class="value">
                                        <i class="fas fa-layer-group"></i>
                                        <?php echo htmlentities($subject->SemesterName); ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Success Message -->
                        <?php if($msg){ ?>
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle"></i>
                                <span><?php echo $msg; ?></span>
                                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                            </div>
                        <?php } ?>

                        <!-- Error Message -->
                        <?php if($error){ ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-circle"></i>
                                <span><?php echo $error; ?></span>
                                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                            </div>
                        <?php } ?>

                        <form method="post" id="subjectForm">

                            <div class="form-grid">
                                <!-- Department -->
                                <div class="form-group">
                                    <label>
                                        <i class="fas fa-building"></i>
                                        Department
                                    </label>
                                    <select name="departmentid" class="form-select" id="department" required>
                                        <option value="">Select Department</option>
                                        <?php
                                        $sql = "SELECT * FROM tbldepartments ORDER BY DepartmentName";
                                        $query = $dbh->prepare($sql);
                                        $query->execute();
                                        $results=$query->fetchAll(PDO::FETCH_OBJ);
                                        foreach($results as $row){ 
                                            $selected = ($row->ID == $subject->DepartmentID) ? 'selected' : '';
                                        ?>
                                            <option value="<?php echo $row->ID;?>" <?php echo $selected; ?>>
                                                <?php echo $row->DepartmentName;?>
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
                                        <?php
                                        $sql = "SELECT * FROM tblcourse ORDER BY CourseName";
                                        $query = $dbh->prepare($sql);
                                        $query->execute();
                                        $results=$query->fetchAll(PDO::FETCH_OBJ);
                                        foreach($results as $row){
                                            $selected = ($row->ID == $subject->CourseID) ? 'selected' : '';
                                        ?>
                                            <option value="<?php echo $row->ID;?>" <?php echo $selected; ?>>
                                                <?php echo $row->CourseName;?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>

                                <!-- Year -->
                                <div class="form-group">
                                    <label>
                                        <i class="fas fa-calendar-alt"></i>
                                        Year
                                    </label>
                                    <select name="year" class="form-select" required>
                                        <option value="">Select Year</option>
                                        <?php for($i=1; $i<=4; $i++){ 
                                            $selected = ($i == $subject->Year) ? 'selected' : '';
                                        ?>
                                            <option value="<?php echo $i; ?>" <?php echo $selected; ?>>
                                                <?php echo $i; ?><?php echo ($i==1)?'st':(($i==2)?'nd':(($i==3)?'rd':'th')); ?> Year
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>

                                <!-- Semester -->
                                <div class="form-group">
                                    <label>
                                        <i class="fas fa-layer-group"></i>
                                        Semester
                                    </label>
                                    <select name="semesterid" class="form-select" required>
                                        <option value="">Select Semester</option>
                                        <?php
                                        $sql = "SELECT * FROM tblsemester ORDER BY ID";
                                        $query = $dbh->prepare($sql);
                                        $query->execute();
                                        $results=$query->fetchAll(PDO::FETCH_OBJ);
                                        foreach($results as $row){
                                            $selected = ($row->ID == $subject->SemesterID) ? 'selected' : '';
                                        ?>
                                            <option value="<?php echo $row->ID;?>" <?php echo $selected; ?>>
                                                <?php echo $row->SemesterName;?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>

                                <!-- Subject Name (Full Width) -->
                                <div class="form-group full-width">
                                    <label>
                                        <i class="fas fa-book-open"></i>
                                        Subject Name
                                    </label>
                                    <input type="text" 
                                           name="subjectname" 
                                           class="form-control" 
                                           value="<?php echo htmlentities($subject->SubjectName); ?>"
                                           placeholder="e.g., Mathematics, Physics, Computer Science"
                                           required>
                                    <small class="text-muted mt-2 d-block">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Enter the full subject name
                                    </small>
                                </div>
                            </div>

                            <!-- Button Group -->
                            <div class="button-group">
                                <a href="manage-subjects.php" class="btn-manage">
                                    <i class="fas fa-list"></i>
                                    Manage Subjects
                                </a>
                                <a href="manage-subjects.php" class="btn-cancel">
                                    <i class="fas fa-times"></i>
                                    Cancel
                                </a>
                                <button type="submit" name="submit" class="btn-submit">
                                    <i class="fas fa-save"></i>
                                    Update Subject
                                </button>
                            </div>

                        </form>

                        <!-- Info Box -->
                        <div class="info-box">
                            <i class="fas fa-lightbulb"></i>
                            <p>
                                <strong>Tip:</strong> Make sure the combination of Department, Course, Year, Semester and Subject Name is unique. 
                                Changes will affect all related records.
                            </p>
                        </div>

                    </div>
                </div>

            </div>

            <!-- Footer -->
            <?php include_once('includes/footer.php'); ?>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Initialize Select2 for better dropdowns
    $('#department, #course').select2({
        width: '100%',
        placeholder: 'Select an option',
        theme: 'classic'
    });

    // Form validation
    $('#subjectForm').on('submit', function(e) {
        let subjectName = $('input[name="subjectname"]').val().trim();
        
        if(subjectName === '') {
            e.preventDefault();
            alert('Please enter subject name');
            return false;
        }
        
        if(subjectName.length < 3) {
            e.preventDefault();
            alert('Subject name must be at least 3 characters long');
            return false;
        }
        
        // Capitalize first letter of each word
        let formatted = subjectName.toLowerCase().replace(/\b\w/g, function(l) {
            return l.toUpperCase();
        });
        $('input[name="subjectname"]').val(formatted);
    });

    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 5000);

    // Warn before leaving if form is dirty
    let formChanged = false;
    
    $('#subjectForm input, #subjectForm select').on('change', function() {
        formChanged = true;
    });

    $(window).on('beforeunload', function(e) {
        if(formChanged) {
            e.preventDefault();
            e.returnValue = 'You have unsaved changes. Are you sure you want to leave?';
        }
    });

    $('#subjectForm').on('submit', function() {
        formChanged = false;
    });
});
</script>

</body>
</html>