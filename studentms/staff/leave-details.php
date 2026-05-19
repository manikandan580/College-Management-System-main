<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(strlen($_SESSION['emplogin'])==0) {   
    header('location:index.php');
} else {

    // code for update the read notification status
    $isread = 1;
    $did = intval($_GET['leaveid']);  
    date_default_timezone_set('Asia/Kolkata');
    $admremarkdate = date('Y-m-d G:i:s ', strtotime("now"));
    $sql = "UPDATE tblleavess SET IsRead=:isread WHERE id=:did";
    $query = $dbh->prepare($sql);
    $query->bindParam(':isread', $isread, PDO::PARAM_INT);
    $query->bindParam(':did', $did, PDO::PARAM_INT);
    $query->execute();

    // code for action taken on leave
    if(isset($_POST['update'])) { 
        $did = intval($_GET['leaveid']);
        $description = $_POST['description'];
        $status = $_POST['status'];   
        date_default_timezone_set('Asia/Kolkata');
        $admremarkdate = date('Y-m-d G:i:s ', strtotime("now"));
        $sql = "UPDATE tblleavess SET AdminRemark=:description, Status=:status, AdminRemarkDate=:admremarkdate WHERE id=:did";
        $query = $dbh->prepare($sql);
        $query->bindParam(':description', $description, PDO::PARAM_STR);
        $query->bindParam(':status', $status, PDO::PARAM_INT);
        $query->bindParam(':admremarkdate', $admremarkdate, PDO::PARAM_STR);
        $query->bindParam(':did', $did, PDO::PARAM_INT);
        $query->execute();
        $msg = "Leave updated Successfully";
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Management System | Student Leave Details</title>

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
            margin-left: 0px;
            margin-top: 70px;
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

        /* Details Card */
        .details-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            overflow: hidden;
            border: 1px solid #e9ecef;
        }
        .card-header-custom {
            background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            padding: 20px 30px;
        }
        .card-header-custom h4 {
            color: white;
            margin: 0;
            font-size: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .card-body-custom {
            padding: 30px;
        }

        /* Info Grid */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }
        .info-item {
            background: #f8fafc;
            border-radius: 16px;
            padding: 20px;
            border: 1px solid #e9ecef;
            transition: transform 0.3s;
        }
        .info-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.1);
        }
        .info-label {
            font-size: 12px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .info-label i {
            color: #4361ee;
        }
        .info-value {
            font-size: 16px;
            font-weight: 600;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Badges */
        .badge-custom {
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .badge-dept {
            background: #dbeafe;
            color: #1e40af;
        }
        .badge-course {
            background: #e0f2fe;
            color: #0369a1;
        }
        .badge-year {
            background: #fef9c3;
            color: #854d0e;
        }

        /* Status Badges */
        .status-badge {
            padding: 8px 20px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .status-approved {
            background: #d1fae5;
            color: #065f46;
        }
        .status-pending {
            background: #fed7aa;
            color: #92400e;
        }
        .status-rejected {
            background: #fee2e2;
            color: #991b1b;
        }

        /* Description Box */
        .description-box {
            background: #f8fafc;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 25px;
            border: 1px solid #e9ecef;
        }
        .description-box .label {
            font-size: 12px;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .description-box .text {
            font-size: 15px;
            color: #1e293b;
            line-height: 1.6;
        }

        /* Action Form */
        .action-form {
            background: #f8fafc;
            border-radius: 16px;
            padding: 25px;
            margin-top: 20px;
            border: 1px solid #e9ecef;
        }
        .form-title {
            font-size: 18px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .form-title i {
            color: #4361ee;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-label {
            font-weight: 600;
            color: #475569;
            margin-bottom: 8px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .form-label i {
            color: #4361ee;
        }
        .form-control, .form-select {
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 18px;
            font-size: 15px;
            width: 100%;
            transition: all 0.3s;
        }
        .form-control:focus, .form-select:focus {
            border-color: #4361ee;
            outline: none;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }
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
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(67, 97, 238, 0.3);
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
        @media (max-width: 1200px) {
            .info-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 768px) {
            .main-panel {
                margin-left: 0;
                padding: 20px;
            }
            .info-grid {
                grid-template-columns: 1fr;
            }
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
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
                <a href="student-leaves.php" class="back-btn">
                    <i class="fas fa-arrow-left"></i>
                    Back to Student Leaves
                </a>

                <!-- Page Header -->
                <div class="page-header">
                    <h3>
                        <i class="fas fa-calendar-alt"></i>
                        Student Leave Details
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="student-leaves.php">Student Leaves</a></li>
                            <li class="breadcrumb-item active">Leave Details</li>
                        </ol>
                    </nav>
                </div>

                <?php 
                $lid = intval($_GET['leaveid']);
                // Fetch department and course names
                $sql = "SELECT 
                            l.id as lid,
                            s.StudentName,
                            s.StudentEmail,
                            s.StuID,
                            s.StudentId,
                            s.Gender,
                            s.ContactNumber,
                            s.CourseId,
                            s.DepartmentId,
                            s.Year,
                            d.DepartmentName,
                            c.CourseName,
                            l.LeaveType,
                            l.ToDate,
                            l.FromDate,
                            l.Description,
                            l.PostingDate,
                            l.Status,
                            l.AdminRemark,
                            l.AdminRemarkDate 
                        FROM tblleavess l 
                        JOIN tblstudent s ON l.stuid = s.StudentId 
                        LEFT JOIN tbldepartments d ON d.id = s.DepartmentId
                        LEFT JOIN tblcourse c ON c.id = s.CourseId
                        WHERE l.id = :lid";

                $query = $dbh->prepare($sql);
                $query->bindParam(':lid', $lid, PDO::PARAM_INT);
                $query->execute();
                $results = $query->fetchAll(PDO::FETCH_OBJ);
                
                if($query->rowCount() > 0) {
                    foreach($results as $result) { 
                        $stats = $result->Status;
                ?>

                <!-- Details Card -->
                <div class="details-card">
                    <div class="card-header-custom">
                        <h4>
                            <i class="fas fa-info-circle"></i>
                            Leave Application Details
                        </h4>
                    </div>
                    <div class="card-body-custom">

                        <!-- Alert Messages -->
                        <?php if(isset($msg)){ ?>
                            <div class="alert-custom alert-success">
                                <i class="fas fa-check-circle fa-lg"></i>
                                <span><?php echo htmlentities($msg); ?></span>
                            </div>
                        <?php } ?>

                        <!-- Student Information Grid -->
                        <div class="info-grid">
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-user"></i> Student Name
                                </div>
                                <div class="info-value">
                                    <i class="fas fa-user-circle text-primary"></i>
                                    <?php echo htmlentities($result->StudentName); ?>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-id-card"></i> Student ID
                                </div>
                                <div class="info-value">
                                    <span class="badge bg-secondary"><?php echo htmlentities($result->StuID); ?></span>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-venus-mars"></i> Gender
                                </div>
                                <div class="info-value">
                                    <i class="fas fa-<?php echo strtolower($result->Gender) == 'male' ? 'mars' : 'venus'; ?>"></i>
                                    <?php echo htmlentities($result->Gender); ?>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-envelope"></i> Email
                                </div>
                                <div class="info-value">
                                    <i class="fas fa-envelope text-muted"></i>
                                    <?php echo htmlentities($result->StudentEmail); ?>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-phone"></i> Contact
                                </div>
                                <div class="info-value">
                                    <i class="fas fa-phone-alt text-success"></i>
                                    <?php echo htmlentities($result->ContactNumber); ?>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-building"></i> Department
                                </div>
                                <div class="info-value">
                                    <span class="badge-custom badge-dept">
                                        <i class="fas fa-building"></i>
                                        <?php echo htmlentities($result->DepartmentName ?? 'N/A'); ?>
                                    </span>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-graduation-cap"></i> Course
                                </div>
                                <div class="info-value">
                                    <span class="badge-custom badge-course">
                                        <i class="fas fa-graduation-cap"></i>
                                        <?php echo htmlentities($result->CourseName ?? 'N/A'); ?>
                                    </span>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-calendar"></i> Year
                                </div>
                                <div class="info-value">
                                    <span class="badge-custom badge-year">
                                        <i class="fas fa-calendar"></i>
                                        <?php echo htmlentities($result->Year ?? 'N/A'); ?> Year
                                    </span>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-clock"></i> Posting Date
                                </div>
                                <div class="info-value">
                                    <i class="fas fa-calendar-alt text-muted"></i>
                                    <?php echo date('d M Y, h:i A', strtotime($result->PostingDate)); ?>
                                </div>
                            </div>
                        </div>

                        <!-- Leave Information Grid -->
                        <div class="info-grid">
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-tag"></i> Leave Type
                                </div>
                                <div class="info-value">
                                    <span class="badge bg-info text-dark">
                                        <i class="fas fa-tag"></i>
                                        <?php echo htmlentities($result->LeaveType); ?>
                                    </span>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-calendar"></i> From Date
                                </div>
                                <div class="info-value">
                                    <i class="fas fa-calendar-day text-warning"></i>
                                    <?php echo date('d M Y', strtotime($result->FromDate)); ?>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-calendar"></i> To Date
                                </div>
                                <div class="info-value">
                                    <i class="fas fa-calendar-day text-warning"></i>
                                    <?php echo date('d M Y', strtotime($result->ToDate)); ?>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-hourglass-half"></i> Duration
                                </div>
                                <div class="info-value">
                                    <?php 
                                    $days = (strtotime($result->ToDate) - strtotime($result->FromDate)) / (60*60*24) + 1;
                                    ?>
                                    <span class="badge bg-secondary">
                                        <i class="fas fa-clock"></i> <?php echo $days; ?> days
                                    </span>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-info-circle"></i> Status
                                </div>
                                <div class="info-value">
                                    <?php if($stats == 1) { ?>
                                        <span class="status-badge status-approved">
                                            <i class="fas fa-check-circle"></i> Approved
                                        </span>
                                    <?php } elseif($stats == 2) { ?>
                                        <span class="status-badge status-rejected">
                                            <i class="fas fa-times-circle"></i> Rejected
                                        </span>
                                    <?php } else { ?>
                                        <span class="status-badge status-pending">
                                            <i class="fas fa-clock"></i> Pending
                                        </span>
                                    <?php } ?>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-clock"></i> Action Date
                                </div>
                                <div class="info-value">
                                    <?php if(empty($result->AdminRemarkDate)) { ?>
                                        <span class="text-muted">Not yet processed</span>
                                    <?php } else { ?>
                                        <i class="fas fa-calendar-check text-muted"></i>
                                        <?php echo date('d M Y, h:i A', strtotime($result->AdminRemarkDate)); ?>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>

                        <!-- Student Description -->
                        <div class="description-box">
                            <div class="label">
                                <i class="fas fa-file-alt"></i> Student Leave Description
                            </div>
                            <div class="text">
                                <?php echo nl2br(htmlentities($result->Description)); ?>
                            </div>
                        </div>

                        <!-- Staff Remark -->
                        <?php if(!empty($result->AdminRemark)) { ?>
                        <div class="description-box" style="border-left: 4px solid #4361ee;">
                            <div class="label">
                                <i class="fas fa-comment"></i> Staff Remark
                            </div>
                            <div class="text">
                                <?php echo nl2br(htmlentities($result->AdminRemark)); ?>
                            </div>
                        </div>
                        <?php } ?>

                        <!-- Action Form (Only for Pending Leaves) -->
                        <?php if($stats == 0) { ?>
                        <div class="action-form">
                            <div class="form-title">
                                <i class="fas fa-check-circle"></i>
                                Take Action on Leave Application
                            </div>
                            
                            <form name="adminaction" method="post">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-check"></i> Action Status
                                        </label>
                                        <select name="status" class="form-select" id="status" required>
                                            <option value="">Choose action...</option>
                                            <option value="1">Approved</option>
                                            <option value="2">Rejected</option>
                                        </select>
                                    </div>
                                    
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-comment"></i> Remarks
                                        </label>
                                        <textarea name="description" 
                                                  class="form-control" 
                                                  placeholder="Enter your remarks here..." 
                                                  maxlength="500" 
                                                  rows="4"
                                                  required></textarea>
                                        <small class="text-muted">Maximum 500 characters</small>
                                    </div>
                                    
                                    <div class="col-md-12">
                                        <button type="submit" name="update" class="btn-submit">
                                            <i class="fas fa-paper-plane"></i>
                                            Submit Action
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <?php } ?>

                    </div>
                </div>

                <?php } } else { ?>
                <div class="text-center py-5">
                    <i class="fas fa-calendar-alt fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Leave details not found</p>
                    <a href="student-leaves.php" class="btn btn-primary">Back to Student Leaves</a>
                </div>
                <?php } ?>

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
    // Initialize Select2 for status dropdown
    $('#status').select2({
        width: '100%',
        placeholder: 'Select action'
    });

    // Auto-hide alert after 5 seconds
    setTimeout(function() {
        $('.alert-custom').fadeOut('slow');
    }, 5000);
});
</script>

</body>
</html>
<?php } ?>