<?php
session_start();
include('includes/dbconnection.php');

if(strlen($_SESSION['sturecmsaid'])==0){
    header('location:index.php');
    exit();
}

// Check if ID is provided
if(!isset($_GET['id']) || empty($_GET['id'])){
    echo "<script>alert('Invalid Department ID');</script>";
    echo "<script>window.location.href='manage-department.php';</script>";
    exit();
}

$deptId = $_GET['id'];

// Fetch department details
$sql = "SELECT * FROM tbldepartments WHERE ID = :id";
$query = $dbh->prepare($sql);
$query->bindParam(':id', $deptId, PDO::PARAM_INT);
$query->execute();
$department = $query->fetch(PDO::FETCH_OBJ);

if(!$department){
    echo "<script>alert('Department not found!');</script>";
    echo "<script>window.location.href='manage-department.php';</script>";
    exit();
}

$msg = "";
$error = "";

if(isset($_POST['submit']))
{
    $deptname = trim($_POST['departmentname']);

    // Duplicate Check (excluding current)
    $check = "SELECT ID FROM tbldepartments WHERE DepartmentName=:deptname AND ID != :id";
    $query = $dbh->prepare($check);
    $query->bindParam(':deptname', $deptname, PDO::PARAM_STR);
    $query->bindParam(':id', $deptId, PDO::PARAM_INT);
    $query->execute();

    if($query->rowCount() > 0){
        $error = "Department Already Exists!";
    } else {
        $sql = "UPDATE tbldepartments SET DepartmentName = :deptname WHERE ID = :id";
        $query = $dbh->prepare($sql);
        $query->bindParam(':deptname', $deptname, PDO::PARAM_STR);
        $query->bindParam(':id', $deptId, PDO::PARAM_INT);

        if($query->execute()){
            $msg = "Department Updated Successfully!";
            
            // Refresh department data
            $refreshSql = "SELECT * FROM tbldepartments WHERE ID = :id";
            $refreshQuery = $dbh->prepare($refreshSql);
            $refreshQuery->bindParam(':id', $deptId, PDO::PARAM_INT);
            $refreshQuery->execute();
            $department = $refreshQuery->fetch(PDO::FETCH_OBJ);
        } else {
            $error = "Something Went Wrong!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Management System | Edit Department</title>

    <!-- Google Fonts - Inter & Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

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
            grid-template-columns: repeat(2, 1fr);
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
        .form-control {
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 18px;
            font-size: 15px;
            transition: all 0.3s;
            width: 100%;
        }
        .form-control:focus {
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
            outline: none;
        }
        .form-control::placeholder {
            color: #a0aec0;
            font-size: 14px;
        }

        /* Button Group */
        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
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
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            cursor: pointer;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(245, 158, 11, 0.4);
            color: white;
        }
        .btn-submit i {
            font-size: 18px;
        }

        .btn-cancel {
            background: white;
            border: 1.5px solid #e2e8f0;
            color: #64748b;
            font-weight: 600;
            padding: 16px 30px;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            text-decoration: none;
        }
        .btn-cancel:hover {
            background: #f8fafc;
            border-color: #94a3b8;
            color: #334155;
            transform: translateY(-2px);
        }
        .btn-cancel i {
            font-size: 16px;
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
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
            margin-top: 20px;
        }
        .btn-manage:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
            color: white;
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
                        Edit Department
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php"><i class="fas fa-home me-1"></i>Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="manage-department.php">Manage Departments</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Edit Department</li>
                        </ol>
                    </nav>
                </div>

                <!-- Form Card -->
                <div class="form-card">
                    <div class="card-header-custom">
                        <h4>
                            <i class="fas fa-pen-square"></i>
                            Edit Department Information
                        </h4>
                    </div>
                    <div class="card-body-custom">

                        <!-- Current Department Info -->
                        <div class="current-info">
                            <h5>
                                <i class="fas fa-info-circle"></i>
                                Current Department Details
                            </h5>
                            <div class="info-grid">
                                <div class="info-item">
                                    <div class="label">Department ID</div>
                                    <div class="value">
                                        <i class="fas fa-hashtag"></i>
                                        #<?php echo str_pad($department->ID, 3, '0', STR_PAD_LEFT); ?>
                                    </div>
                                </div>
                                <div class="info-item">
                                    <div class="label">Department Name</div>
                                    <div class="value">
                                        <i class="fas fa-building"></i>
                                        <?php echo htmlentities($department->DepartmentName); ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Success Message -->
                        <?php if($msg != ""){ ?>
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle"></i>
                                <span><?php echo $msg; ?></span>
                                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php } ?>

                        <!-- Error Message -->
                        <?php if($error != ""){ ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-circle"></i>
                                <span><?php echo $error; ?></span>
                                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php } ?>

                        <form method="post" id="deptForm">

                            <!-- Department Name -->
                            <div class="form-group">
                                <label>
                                    <i class="fas fa-tag"></i>
                                    Department Name
                                </label>
                                <input type="text" 
                                       name="departmentname" 
                                       class="form-control" 
                                       value="<?php echo htmlentities($department->DepartmentName); ?>"
                                       placeholder="e.g., Computer Science, Electronics, Mechanical"
                                       required
                                       autocomplete="off">
                                <small class="text-muted mt-2 d-block">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Enter a unique department name. Changes will affect all related courses and subjects.
                                </small>
                            </div>

                            <!-- Button Group -->
                            <div class="button-group">
                                <a href="manage-department.php" class="btn-cancel">
                                    <i class="fas fa-times"></i>
                                    Cancel
                                </a>
                                <button type="submit" name="submit" class="btn-submit">
                                    <i class="fas fa-save"></i>
                                    Update Department
                                </button>
                            </div>

                        </form>

                        <!-- Manage Departments Link -->
                        <a href="manage-department.php" class="btn-manage">
                            <i class="fas fa-list"></i>
                            View All Departments
                        </a>

                        <!-- Info Box -->
                        <div class="info-box">
                            <i class="fas fa-lightbulb"></i>
                            <p>
                                <strong>Important Note:</strong> Updating department name will affect all courses, subjects, 
                                and student records associated with this department. Please ensure the new name is accurate.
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

<!-- Scripts -->
<script src="vendors/js/vendor.bundle.base.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="js/off-canvas.js"></script>
<script src="js/misc.js"></script>

<script>
$(document).ready(function() {
    // Form validation
    $('#deptForm').on('submit', function(e) {
        let deptName = $('input[name="departmentname"]').val().trim();
        
        if(deptName === '') {
            e.preventDefault();
            alert('Please enter department name');
            return false;
        }
        
        if(deptName.length < 3) {
            e.preventDefault();
            alert('Department name must be at least 3 characters long');
            return false;
        }
        
        // Capitalize first letter of each word
        let formatted = deptName.toLowerCase().replace(/\b\w/g, function(l) {
            return l.toUpperCase();
        });
        $('input[name="departmentname"]').val(formatted);
    });

    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 5000);

    // Warn before leaving if form is dirty
    let formChanged = false;
    let originalValue = "<?php echo addslashes($department->DepartmentName); ?>";
    
    $('input[name="departmentname"]').on('input', function() {
        if($(this).val().trim() !== originalValue) {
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

    $('#deptForm').on('submit', function() {
        formChanged = false;
        $(window).off('beforeunload');
    });

    // Character counter
    const maxLength = 100;
    const counter = $('<small class="text-muted float-end">0/' + maxLength + '</small>');
    $('.form-group').append(counter);
    
    $('input[name="departmentname"]').on('input', function() {
        let length = $(this).val().length;
        counter.text(length + '/' + maxLength);
        
        if(length > maxLength) {
            counter.css('color', '#ef4444');
        } else {
            counter.css('color', '#64748b');
        }
    }).trigger('input');
});
</script>

</body>
</html>