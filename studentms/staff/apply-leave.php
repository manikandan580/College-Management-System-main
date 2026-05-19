<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(strlen($_SESSION['emplogin'])==0) {   
    header('location:index.php');
} else {
    if(isset($_POST['apply'])) {
        $empid = $_SESSION['emplogin'];
        $leavetype = $_POST['leavetype'];
        $fromdate = $_POST['fromdate'];  
        $todate = $_POST['todate'];
        $description = $_POST['description'];  
        $status = 0;
        $isread = 0;
        
        if($fromdate > $todate) {
            $error = "To Date should be greater than From Date";
        } else {
            $sql = "INSERT INTO tblleaves(LeaveType, ToDate, FromDate, Description, Status, IsRead, empid) 
                    VALUES(:leavetype, :todate, :fromdate, :description, :status, :isread, :empid)";
            $query = $dbh->prepare($sql);
            $query->bindParam(':leavetype', $leavetype, PDO::PARAM_STR);
            $query->bindParam(':fromdate', $fromdate, PDO::PARAM_STR);
            $query->bindParam(':todate', $todate, PDO::PARAM_STR);
            $query->bindParam(':description', $description, PDO::PARAM_STR);
            $query->bindParam(':status', $status, PDO::PARAM_INT);
            $query->bindParam(':isread', $isread, PDO::PARAM_INT);
            $query->bindParam(':empid', $empid, PDO::PARAM_INT);
            $query->execute();
            $lastInsertId = $dbh->lastInsertId();
            
            if($lastInsertId) {
                $msg = "Leave applied successfully";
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
    <title>College Management System | Apply Leave</title>

    <!-- Google Fonts - Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Datepicker CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-datepicker@1.9.0/dist/css/bootstrap-datepicker.min.css">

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
            margin-left: 0px;
            margin-top: 20px;
            padding: 0px;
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
            background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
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
            color: #4361ee;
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
            border-color: #4361ee;
            outline: none;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }

        /* Textarea */
        textarea.form-control {
            min-height: 150px;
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
            margin-top: 20px;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(67, 97, 238, 0.4);
        }
        .btn-submit i {
            font-size: 18px;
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

        /* Datepicker Customization */
        .datepicker {
            border-radius: 12px !important;
            border: 1.5px solid #e2e8f0 !important;
        }
        .datepicker table tr td.active.active {
            background: #4361ee !important;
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

    <!-- Datepicker JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-datepicker@1.9.0/dist/js/bootstrap-datepicker.min.js"></script>

    <script>
    $(document).ready(function() {
        // Initialize Select2 for leave type dropdown
        $('#leavetype').select2({
            placeholder: 'Select leave type',
            allowClear: true,
            width: '100%'
        });

        // Initialize Datepicker
        $('.datepicker').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true,
            startDate: new Date()
        });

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
        $('#leaveForm').on('submit', function(e) {
            let leaveType = $('#leavetype').val();
            let fromDate = $('#fromdate').val();
            let toDate = $('#todate').val();
            let description = $('#description').val().trim();
            
            if(!leaveType) {
                e.preventDefault();
                alert('Please select leave type');
                return false;
            }
            
            if(!fromDate) {
                e.preventDefault();
                alert('Please select from date');
                return false;
            }
            
            if(!toDate) {
                e.preventDefault();
                alert('Please select to date');
                return false;
            }
            
            if(fromDate > toDate) {
                e.preventDefault();
                alert('To Date must be greater than or equal to From Date');
                return false;
            }
            
            if(description === '') {
                e.preventDefault();
                alert('Please enter description');
                return false;
            }
            
            // Confirm submission
            if(!confirm('Are you sure you want to apply for leave?')) {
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
                        <i class="fas fa-umbrella-beach"></i>
                        Apply Leave
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Apply Leave</li>
                        </ol>
                    </nav>
                </div>

                <!-- Form Card -->
                <div class="form-card">
                    <div class="card-header-custom">
                        <h4>
                            <i class="fas fa-plus-circle"></i>
                            Leave Application Form
                        </h4>
                    </div>
                    <div class="card-body-custom">

                        <!-- Alert Messages -->
                        <?php if(isset($error)){ ?>
                            <div class="alert-custom alert-danger">
                                <i class="fas fa-exclamation-circle fa-lg"></i>
                                <span><?php echo htmlentities($error); ?></span>
                            </div>
                        <?php } ?>

                        <?php if(isset($msg)){ ?>
                            <div class="alert-custom alert-success">
                                <i class="fas fa-check-circle fa-lg"></i>
                                <span><?php echo htmlentities($msg); ?></span>
                            </div>
                        <?php } ?>

                        <form method="post" id="leaveForm">

                            <!-- Leave Type -->
                            <div class="form-group">
                                <label>
                                    <i class="fas fa-tag"></i>
                                    Leave Type
                                </label>
                                <select name="leavetype" id="leavetype" class="form-select" required>
                                    <option value="">Select leave type...</option>
                                    <?php 
                                    $sql = "SELECT LeaveType FROM tblleavetype ORDER BY LeaveType";
                                    $query = $dbh->prepare($sql);
                                    $query->execute();
                                    $results = $query->fetchAll(PDO::FETCH_OBJ);
                                    if($query->rowCount() > 0) {
                                        foreach($results as $result) { ?>                                            
                                            <option value="<?php echo htmlentities($result->LeaveType); ?>">
                                                <?php echo htmlentities($result->LeaveType); ?>
                                            </option>
                                        <?php }
                                    } ?>
                                </select>
                            </div>

                            <!-- From Date -->
                            <div class="form-group">
                                <label>
                                    <i class="fas fa-calendar-alt"></i>
                                    From Date
                                </label>
                                <input type="text" 
                                       name="fromdate" 
                                       id="fromdate" 
                                       class="form-control datepicker" 
                                       placeholder="Select from date"
                                       autocomplete="off"
                                       required>
                            </div>

                            <!-- To Date -->
                            <div class="form-group">
                                <label>
                                    <i class="fas fa-calendar-alt"></i>
                                    To Date
                                </label>
                                <input type="text" 
                                       name="todate" 
                                       id="todate" 
                                       class="form-control datepicker" 
                                       placeholder="Select to date"
                                       autocomplete="off"
                                       required>
                            </div>

                            <!-- Description -->
                            <div class="form-group">
                                <label>
                                    <i class="fas fa-file-alt"></i>
                                    Description
                                </label>
                                <textarea name="description" 
                                          id="description" 
                                          class="form-control" 
                                          placeholder="Provide detailed reason for leave..."
                                          maxlength="500"
                                          required></textarea>
                                <small class="char-counter" id="charCount">
                                    <i class="fas fa-info-circle"></i>
                                    <span id="remainingChars">500</span> characters remaining
                                </small>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" name="apply" class="btn-submit">
                                <i class="fas fa-paper-plane"></i>
                                Apply for Leave
                            </button>

                        </form>

                        <!-- Info Box -->
                        <div class="info-box">
                            <i class="fas fa-lightbulb"></i>
                            <div>
                                <p><strong>Leave Guidelines:</strong></p>
                                <p class="mb-0">✓ Submit leave application at least 2 days in advance</p>
                                <p class="mb-0">✓ Provide clear reason for leave</p>
                                <p class="mb-0">✓ Maximum 500 characters in description</p>
                                <p class="mb-0">✓ Leave status will be updated by admin</p>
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

</body>
</html>
<?php } ?>