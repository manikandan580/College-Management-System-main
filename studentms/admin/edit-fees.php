<?php
session_start();
include('includes/dbconnection.php');

if(strlen($_SESSION['sturecmsaid'])==0){
    header('location:index.php');
    exit();
}

// Check if ID is provided
if(!isset($_GET['id']) || empty($_GET['id'])){
    echo "<script>alert('Invalid Fees ID');</script>";
    echo "<script>window.location.href='manage-fees.php';</script>";
    exit();
}

$id = $_GET['id'];

$msg = "";
$error = "";

if(isset($_POST['update'])){
    $courseid = $_POST['courseid'];
    $departmentid = $_POST['departmentid'];
    $year = $_POST['year'];
    $fees = $_POST['fees'];

    // Validate fees amount
    if($fees <= 0){
        $error = "Fees amount must be greater than zero!";
    } else {
        // Check for duplicate (excluding current)
        $check = "SELECT ID FROM tblfeesstructure 
                  WHERE CourseID=:courseid 
                  AND DepartmentID=:departmentid 
                  AND Year=:year 
                  AND ID != :id";
        $checkQuery = $dbh->prepare($check);
        $checkQuery->bindParam(':courseid', $courseid, PDO::PARAM_INT);
        $checkQuery->bindParam(':departmentid', $departmentid, PDO::PARAM_INT);
        $checkQuery->bindParam(':year', $year, PDO::PARAM_STR);
        $checkQuery->bindParam(':id', $id, PDO::PARAM_INT);
        $checkQuery->execute();

        if($checkQuery->rowCount() > 0){
            $error = "Fees structure already exists for this combination!";
        } else {
            $sql = "UPDATE tblfeesstructure 
                    SET CourseID=:courseid,
                        DepartmentID=:departmentid,
                        Year=:year,
                        TotalFees=:fees
                    WHERE ID=:id";

            $query = $dbh->prepare($sql);
            $query->bindParam(':courseid', $courseid, PDO::PARAM_INT);
            $query->bindParam(':departmentid', $departmentid, PDO::PARAM_INT);
            $query->bindParam(':year', $year, PDO::PARAM_STR);
            $query->bindParam(':fees', $fees, PDO::PARAM_STR);
            $query->bindParam(':id', $id, PDO::PARAM_INT);
            
            if($query->execute()){
                $msg = "Fees Updated Successfully!";
                // Refresh the data
                $refreshSql = "SELECT f.*, 
                                      c.CourseName, 
                                      d.DepartmentName 
                               FROM tblfeesstructure f
                               LEFT JOIN tblcourse c ON c.ID = f.CourseID
                               LEFT JOIN tbldepartments d ON d.ID = f.DepartmentID
                               WHERE f.ID = :id";
                $refreshQuery = $dbh->prepare($refreshSql);
                $refreshQuery->bindParam(':id', $id, PDO::PARAM_INT);
                $refreshQuery->execute();
                $row = $refreshQuery->fetch(PDO::FETCH_OBJ);
            } else {
                $error = "Something went wrong. Please try again!";
            }
        }
    }
}

/* Fetch Data */
$sql = "SELECT f.*, 
               c.CourseName, 
               d.DepartmentName 
        FROM tblfeesstructure f
        LEFT JOIN tblcourse c ON c.ID = f.CourseID
        LEFT JOIN tbldepartments d ON d.ID = f.DepartmentID
        WHERE f.ID = :id";
$query = $dbh->prepare($sql);
$query->bindParam(':id', $id, PDO::PARAM_INT);
$query->execute();
$row = $query->fetch(PDO::FETCH_OBJ);

if(!$row){
    echo "<script>alert('Fees record not found!');</script>";
    echo "<script>window.location.href='manage-fees.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Management System | Edit Fees</title>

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
            max-width: 700px;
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

        /* Current Info Card */
        .current-info {
            background: #fef3c7;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 30px;
            border: 1px solid #fbbf24;
        }
        .current-info h5 {
            color: #92400e;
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
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        .info-item {
            background: white;
            padding: 15px;
            border-radius: 12px;
            border: 1px solid #fbbf24;
        }
        .info-item .label {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .info-item .value {
            font-weight: 700;
            color: #1f2937;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .info-item .value i {
            color: #f59e0b;
        }
        .fees-amount {
            color: #059669;
            font-size: 20px;
            font-weight: 800;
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

        /* Fees Input Styling */
        .fees-input-wrapper {
            position: relative;
        }
        .fees-input-wrapper::before {
            content: '₹';
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
            font-weight: 600;
            color: #f59e0b;
            z-index: 1;
        }
        .fees-input-wrapper input {
            padding-left: 40px !important;
        }

        /* Button Group */
        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        .btn-update, .btn-cancel {
            flex: 1;
            padding: 16px 30px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            transition: all 0.3s;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-update {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            border: none;
            color: white;
        }
        .btn-update:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(245, 158, 11, 0.4);
            color: white;
        }
        .btn-cancel {
            background: white;
            border: 1.5px solid #e2e8f0;
            color: #64748b;
        }
        .btn-cancel:hover {
            background: #f8fafc;
            border-color: #94a3b8;
            color: #334155;
            transform: translateY(-2px);
        }
        .btn-update i, .btn-cancel i {
            font-size: 16px;
        }

        /* Manage Button */
        .btn-manage {
            background: white;
            border: 1.5px solid #667eea;
            color: #667eea;
            font-weight: 600;
            padding: 14px 30px;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
            margin-top: 15px;
        }
        .btn-manage:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
            border-color: transparent;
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
            .info-grid {
                grid-template-columns: 1fr;
            }
            .button-group {
                flex-direction: column;
            }
            .card-header-custom h4 {
                font-size: 18px;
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
                        Edit Fees
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php"><i class="fas fa-home me-1"></i>Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="manage-fees.php">Manage Fees</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Edit Fees</li>
                        </ol>
                    </nav>
                </div>

                <!-- Form Card -->
                <div class="form-card">
                    <div class="card-header-custom">
                        <h4>
                            <i class="fas fa-pen-square"></i>
                            Edit Fees Structure
                        </h4>
                    </div>
                    <div class="card-body-custom">

                        <!-- Current Fees Info -->
                        <div class="current-info">
                            <h5>
                                <i class="fas fa-info-circle"></i>
                                Current Fees Structure
                            </h5>
                            <div class="info-grid">
                                <div class="info-item">
                                    <div class="label">Course</div>
                                    <div class="value">
                                        <i class="fas fa-graduation-cap"></i>
                                        <?php echo isset($row->CourseName) && !empty($row->CourseName) ? htmlentities($row->CourseName) : 'Not Available'; ?>
                                    </div>
                                </div>
                                <div class="info-item">
                                    <div class="label">Department</div>
                                    <div class="value">
                                        <i class="fas fa-building"></i>
                                        <?php echo isset($row->DepartmentName) && !empty($row->DepartmentName) ? htmlentities($row->DepartmentName) : 'Not Available'; ?>
                                    </div>
                                </div>
                                <div class="info-item">
                                    <div class="label">Year</div>
                                    <div class="value">
                                        <i class="fas fa-calendar-alt"></i>
                                        <?php 
                                        if(isset($row->Year)){
                                            if($row->Year == '1') echo '1st Year';
                                            elseif($row->Year == '2') echo '2nd Year';
                                            elseif($row->Year == '3') echo '3rd Year';
                                            elseif($row->Year == '4') echo '4th Year';
                                            else echo $row->Year . ' Year';
                                        } else {
                                            echo 'Not Available';
                                        }
                                        ?>
                                    </div>
                                </div>
                                <div class="info-item">
                                    <div class="label">Current Fees</div>
                                    <div class="value fees-amount">
                                        <i class="fas fa-rupee-sign"></i>
                                        <?php echo isset($row->TotalFees) ? number_format($row->TotalFees, 2) : '0.00'; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Success Message -->
                        <?php if($msg != ""){ ?>
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle"></i>
                                <span><?php echo $msg; ?></span>
                                <small class="ms-auto">Redirecting to manage page...</small>
                            </div>
                        <?php } ?>

                        <!-- Error Message -->
                        <?php if($error != ""){ ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-circle"></i>
                                <span><?php echo $error; ?></span>
                                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                            </div>
                        <?php } ?>

                        <form method="post" id="feesForm">

                            <!-- Course -->
                            <div class="form-group">
                                <label>
                                    <i class="fas fa-graduation-cap"></i>
                                    Course
                                </label>
                                <select name="courseid" class="form-select" id="course" required>
                                    <option value="">Select Course</option>
                                    <?php
                                    $sql="SELECT ID, CourseName FROM tblcourse ORDER BY CourseName";
                                    $query=$dbh->prepare($sql);
                                    $query->execute();
                                    $results=$query->fetchAll(PDO::FETCH_OBJ);
                                    foreach($results as $c){
                                        $selected = (isset($row->CourseID) && $c->ID == $row->CourseID) ? "selected" : "";
                                        echo "<option value='".$c->ID."' $selected>".$c->CourseName."</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- Department -->
                            <div class="form-group">
                                <label>
                                    <i class="fas fa-building"></i>
                                    Department
                                </label>
                                <select name="departmentid" class="form-select" id="department" required>
                                    <option value="">Select Department</option>
                                    <?php
                                    $sql="SELECT ID, DepartmentName FROM tbldepartments ORDER BY DepartmentName";
                                    $query=$dbh->prepare($sql);
                                    $query->execute();
                                    $results=$query->fetchAll(PDO::FETCH_OBJ);
                                    foreach($results as $d){
                                        $selected = (isset($row->DepartmentID) && $d->ID == $row->DepartmentID) ? "selected" : "";
                                        echo "<option value='".$d->ID."' $selected>".$d->DepartmentName."</option>";
                                    }
                                    ?>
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
                                        $selected = (isset($row->Year) && $i == $row->Year) ? "selected" : "";
                                    ?>
                                    <option value="<?php echo $i; ?>" <?php echo $selected; ?>>
                                        <?php echo $i; ?><?php echo ($i==1)?'st':(($i==2)?'nd':(($i==3)?'rd':'th')); ?> Year
                                    </option>
                                    <?php } ?>
                                </select>
                            </div>

                            <!-- Total Fees -->
                            <div class="form-group">
                                <label>
                                    <i class="fas fa-rupee-sign"></i>
                                    Total Fees
                                </label>
                                <div class="fees-input-wrapper">
                                    <input type="number" 
                                           name="fees" 
                                           class="form-control" 
                                           value="<?php echo isset($row->TotalFees) ? $row->TotalFees : '';?>"
                                           min="0.01"
                                           step="0.01"
                                           required>
                                </div>
                                <small class="text-muted mt-2 d-block">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Enter the total fees in Indian Rupees (₹)
                                </small>
                            </div>

                            <!-- Button Group -->
                            <div class="button-group">
                                <a href="manage-fees.php" class="btn-cancel">
                                    <i class="fas fa-times"></i>
                                    Cancel
                                </a>
                                <button type="submit" name="update" class="btn-update">
                                    <i class="fas fa-save"></i>
                                    Update Fees
                                </button>
                            </div>

                        </form>

                        <!-- Manage Fees Button -->
                        <a href="manage-fees.php" class="btn-manage">
                            <i class="fas fa-list"></i>
                            View All Fees Structure
                        </a>

                        <!-- Info Box -->
                        <div class="info-box">
                            <i class="fas fa-lightbulb"></i>
                            <p>
                                <strong>Note:</strong> Each combination of Course, Department, and Year must have a unique fees structure. 
                                Updating fees will affect all student records with this combination.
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
    $('#course, #department').select2({
        width: '100%',
        placeholder: 'Select an option'
    });

    // Form validation
    $('#feesForm').on('submit', function(e) {
        let fees = $('input[name="fees"]').val().trim();
        
        if(fees === '') {
            e.preventDefault();
            alert('Please enter fees amount');
            return false;
        }
        
        if(parseFloat(fees) <= 0) {
            e.preventDefault();
            alert('Fees amount must be greater than 0');
            return false;
        }
        
        // Confirm update
        if(!confirm('Are you sure you want to update this fees structure?')) {
            e.preventDefault();
            return false;
        }
    });

    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 5000);

    // Warn before leaving if form is dirty
    let formChanged = false;
    let originalValues = {
        course: "<?php echo isset($row->CourseID) ? $row->CourseID : ''; ?>",
        dept: "<?php echo isset($row->DepartmentID) ? $row->DepartmentID : ''; ?>",
        year: "<?php echo isset($row->Year) ? $row->Year : ''; ?>",
        fees: "<?php echo isset($row->TotalFees) ? $row->TotalFees : ''; ?>"
    };
    
    $('select[name="courseid"], select[name="departmentid"], select[name="year"], input[name="fees"]').on('change input', function() {
        let currentCourse = $('select[name="courseid"]').val();
        let currentDept = $('select[name="departmentid"]').val();
        let currentYear = $('select[name="year"]').val();
        let currentFees = $('input[name="fees"]').val();
        
        if(currentCourse != originalValues.course || 
           currentDept != originalValues.dept || 
           currentYear != originalValues.year || 
           currentFees != originalValues.fees) {
            formChanged = true;
        } else {
            formChanged = false;
        }
    });

    $(window).on('beforeunload', function(e) {
        if(formChanged) {
            e.preventDefault();
            e.returnValue = 'You have unsaved changes. Are you sure you want to leave?';
            return 'You have unsaved changes. Are you sure you want to leave?';
        }
    });

    $('#feesForm').on('submit', function() {
        formChanged = false;
        $(window).off('beforeunload');
    });
});
</script>

</body>
</html>