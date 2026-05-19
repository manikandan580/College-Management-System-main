<?php
session_start();
include('includes/dbconnection.php');

if(strlen($_SESSION['sturecmsaid'])==0){
    header('location:index.php');
    exit();
}

$msg="";
$error="";

if(isset($_POST['submit']))
{
    $courseid = $_POST['courseid'];
    $departmentid = $_POST['departmentid'];
    $year = $_POST['year'];
    $fees = $_POST['fees'];

    // Duplicate Check
    $check="SELECT ID FROM tblfeesstructure 
            WHERE CourseID=:courseid 
            AND DepartmentID=:departmentid 
            AND Year=:year";

    $query=$dbh->prepare($check);
    $query->bindParam(':courseid',$courseid,PDO::PARAM_INT);
    $query->bindParam(':departmentid',$departmentid,PDO::PARAM_INT);
    $query->bindParam(':year',$year,PDO::PARAM_STR);
    $query->execute();

    if($query->rowCount()>0){
        $error="Fees Already Declared!";
    } else {
        $sql="INSERT INTO tblfeesstructure
        (CourseID,DepartmentID,Year,TotalFees)
        VALUES(:courseid,:departmentid,:year,:fees)";

        $query=$dbh->prepare($sql);
        $query->bindParam(':courseid',$courseid,PDO::PARAM_INT);
        $query->bindParam(':departmentid',$departmentid,PDO::PARAM_INT);
        $query->bindParam(':year',$year,PDO::PARAM_STR);
        $query->bindParam(':fees',$fees,PDO::PARAM_STR);

        if($query->execute()){
            $msg="Fees Declared Successfully!";
        } else {
            $error="Something Went Wrong!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Management System | Add Fees</title>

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
            box-shadow: 0 15px 50px rgba(102, 126, 234, 0.15);
        }

        /* Card Header */
        .card-header-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            color: #667eea;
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
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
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
            color: #667eea;
        }
        .fees-input-wrapper input {
            padding-left: 40px !important;
        }

        /* Submit Button */
        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 16px 30px;
            border-radius: 12px;
            font-size: 16px;
            letter-spacing: 0.5px;
            transition: all 0.3s;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            cursor: pointer;
            margin-top: 10px;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
            color: white;
        }
        .btn-submit i {
            font-size: 18px;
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
            color: #667eea;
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
                        <i class="fas fa-rupee-sign"></i>
                        Add Fees
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php"><i class="fas fa-home me-1"></i>Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Add Fees</li>
                        </ol>
                    </nav>
                </div>

                <!-- Form Card -->
                <div class="form-card">
                    <div class="card-header-custom">
                        <h4>
                            <i class="fas fa-plus-circle"></i>
                            Fees Declaration Form
                        </h4>
                    </div>
                    <div class="card-body-custom">

                        <!-- Success Message -->
                        <?php if($msg != ""){ ?>
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle"></i>
                                <span><?php echo $msg; ?></span>
                                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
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
                                    foreach($results as $row){
                                        echo "<option value='".$row->ID."'>".$row->CourseName."</option>";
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
                                    foreach($results as $row){
                                        echo "<option value='".$row->ID."'>".$row->DepartmentName."</option>";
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
                                    <option value="1">1st Year</option>
                                    <option value="2">2nd Year</option>
                                    <option value="3">3rd Year</option>
                                    <option value="4">4th Year</option>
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
                                           placeholder="Enter Total Fees" 
                                           min="0"
                                           step="0.01"
                                           required>
                                </div>
                                <small class="text-muted mt-2 d-block">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Enter the total fees in Indian Rupees (₹)
                                </small>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" name="submit" class="btn-submit">
                                <i class="fas fa-save"></i>
                                Declare Fees
                            </button>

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
                                <strong>Note:</strong> Each combination of Course, Department, and Year can have only one fees structure. 
                                If fees already exists, you cannot add duplicate entry.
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
    });

    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 5000);
});
</script>

</body>
</html>