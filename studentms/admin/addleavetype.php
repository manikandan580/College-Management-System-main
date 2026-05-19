<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(strlen($_SESSION['sturecmsaid'])==0){   
    header('location:index.php');
} else {

if(isset($_POST['add'])){
    $leavetype = trim($_POST['leavetype']);
    $description = trim($_POST['description']);

    // Check for duplicate
    $check = "SELECT id FROM tblleavetype WHERE LeaveType = :leavetype";
    $checkQuery = $dbh->prepare($check);
    $checkQuery->bindParam(':leavetype', $leavetype, PDO::PARAM_STR);
    $checkQuery->execute();

    if($checkQuery->rowCount() > 0){
        $error = "Leave Type already exists!";
    } else {
        $sql = "INSERT INTO tblleavetype(LeaveType, Description) VALUES(:leavetype, :description)";
        $query = $dbh->prepare($sql);
        $query->bindParam(':leavetype', $leavetype, PDO::PARAM_STR);
        $query->bindParam(':description', $description, PDO::PARAM_STR);
        $query->execute();
        $lastInsertId = $dbh->lastInsertId();
        if($lastInsertId){
            $msg = "Leave type added successfully";
        } else {
            $error = "Something went wrong. Please try again";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Management System | Add Leave Type</title>

    <!-- Google Fonts - Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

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
            font-family: 'Poppins', sans-serif;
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

        /* Form Card */
        .form-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            overflow: hidden;
            border: 1px solid #e9ecef;
            max-width: 700px;
            margin: 0 auto;
        }

        .card-header-custom {
            background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            padding: 25px 30px;
            text-align: center;
        }
        .card-header-custom h4 {
            color: white;
            margin: 0;
            font-size: 24px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .card-header-custom h4 i {
            font-size: 28px;
        }

        .card-body-custom {
            padding: 30px;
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
            color: #4361ee;
            font-size: 16px;
        }

        /* Form Controls */
        .form-control {
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 18px;
            font-size: 15px;
            transition: all 0.3s;
            width: 100%;
        }
        .form-control:focus {
            border-color: #4361ee;
            outline: none;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }

        /* Textarea */
        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        /* Submit Button */
        .btn-submit {
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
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
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(67, 97, 238, 0.4);
        }
        .btn-submit i {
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
            border: 1px dashed #4361ee;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .info-box i {
            font-size: 24px;
            color: #4361ee;
        }
        .info-box p {
            margin: 0;
            color: #475569;
            font-size: 14px;
            line-height: 1.6;
        }
        .info-box p strong {
            color: #4361ee;
        }

        /* Character Counter */
        .char-counter {
            font-size: 12px;
            color: #64748b;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .char-counter i {
            color: #4361ee;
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
                        <i class="fas fa-plus-circle"></i>
                        Add Leave Type
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="manageleavetype.php">Leave Types</a></li>
                            <li class="breadcrumb-item active">Add Leave Type</li>
                        </ol>
                    </nav>
                </div>

                <!-- Form Card -->
                <div class="form-card">
                    <div class="card-header-custom">
                        <h4>
                            <i class="fas fa-tag"></i>
                            Leave Type Registration
                        </h4>
                    </div>
                    <div class="card-body-custom">

                        <!-- Alert Messages -->
                        <?php if($error){ ?>
                            <div class="alert-custom alert-danger">
                                <i class="fas fa-exclamation-circle fa-lg"></i>
                                <span><?php echo htmlentities($error); ?></span>
                            </div>
                        <?php } ?>

                        <?php if($msg){ ?>
                            <div class="alert-custom alert-success">
                                <i class="fas fa-check-circle fa-lg"></i>
                                <span><?php echo htmlentities($msg); ?></span>
                            </div>
                        <?php } ?>

                        <form method="post" id="leaveTypeForm">

                            <!-- Leave Type -->
                            <div class="form-group">
                                <label>
                                    <i class="fas fa-tag"></i>
                                    Leave Type
                                </label>
                                <input type="text" 
                                       name="leavetype" 
                                       class="form-control" 
                                       placeholder="e.g., Casual Leave, Sick Leave, Earned Leave"
                                       maxlength="100"
                                       required>
                                <small class="char-counter">
                                    <i class="fas fa-info-circle"></i>
                                    Maximum 100 characters
                                </small>
                            </div>

                            <!-- Description -->
                            <div class="form-group">
                                <label>
                                    <i class="fas fa-file-alt"></i>
                                    Description
                                </label>
                                <textarea name="description" 
                                          class="form-control" 
                                          placeholder="Enter detailed description of this leave type..."
                                          maxlength="500"
                                          rows="4"
                                          id="description"></textarea>
                                <small class="char-counter" id="charCount">
                                    <i class="fas fa-info-circle"></i>
                                    <span id="remainingChars">500</span> characters remaining
                                </small>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" name="add" class="btn-submit" id="submitBtn">
                                <i class="fas fa-save"></i>
                                Add Leave Type
                            </button>

                        </form>

                        <!-- Manage Button -->
                        <a href="manageleavetype.php" class="btn-manage">
                            <i class="fas fa-list"></i>
                            Manage Leave Types
                        </a>

                        <!-- Info Box -->
                        <div class="info-box">
                            <i class="fas fa-lightbulb"></i>
                            <div>
                                <p><strong>Leave Type Guidelines:</strong></p>
                                <p class="mb-0">✓ Leave types are used when employees apply for leave</p>
                                <p class="mb-0">✓ Common types: Casual Leave, Sick Leave, Earned Leave</p>
                                <p class="mb-0">✓ Duplicate leave types are not allowed</p>
                                <p class="mb-0">✓ Description helps employees understand leave policies</p>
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

<!-- Additional Scripts -->
<script src="vendors/js/vendor.bundle.base.js"></script>
<script src="js/off-canvas.js"></script>
<script src="js/misc.js"></script>

<script>
$(document).ready(function() {
    // Character counter for description
    $('#description').on('input', function() {
        let maxLength = 500;
        let currentLength = $(this).val().length;
        let remaining = maxLength - currentLength;
        
        $('#remainingChars').text(remaining);
        
        if(remaining <= 50) {
            $('#charCount').css('color', '#dc2626');
        } else {
            $('#charCount').css('color', '#64748b');
        }
    });

    // Form validation
    $('#leaveTypeForm').on('submit', function(e) {
        let leaveType = $('input[name="leavetype"]').val().trim();
        
        if(leaveType === '') {
            e.preventDefault();
            alert('Please enter leave type');
            return false;
        }
        
        // Capitalize first letter of each word
        let formatted = leaveType.toLowerCase().replace(/\b\w/g, function(l) {
            return l.toUpperCase();
        });
        $('input[name="leavetype"]').val(formatted);
        
        // Confirm submission
        if(!confirm('Are you sure you want to add this leave type?')) {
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
<?php } ?>