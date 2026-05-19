<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(strlen($_SESSION['sturecmsaid'])==0) {   
    header('location:index.php');
} else {

// code for update the read notification status
$isread=1;
$did=intval($_GET['leaveid']);  
date_default_timezone_set('Asia/Kolkata');
$admremarkdate=date('Y-m-d G:i:s ', strtotime("now"));
$sql="update tblleaves set IsRead=:isread where id=:did";
$query = $dbh->prepare($sql);
$query->bindParam(':isread',$isread,PDO::PARAM_STR);
$query->bindParam(':did',$did,PDO::PARAM_STR);
$query->execute();

// code for action taken on leave
if(isset($_POST['update']))
{ 
    $did=intval($_GET['leaveid']);
    $description=$_POST['description'];
    $status=$_POST['status'];   
    date_default_timezone_set('Asia/Kolkata');
    $admremarkdate=date('Y-m-d G:i:s ', strtotime("now"));
    $sql="update tblleaves set AdminRemark=:description,Status=:status,AdminRemarkDate=:admremarkdate where id=:did";
    $query = $dbh->prepare($sql);
    $query->bindParam(':description',$description,PDO::PARAM_STR);
    $query->bindParam(':status',$status,PDO::PARAM_STR);
    $query->bindParam(':admremarkdate',$admremarkdate,PDO::PARAM_STR);
    $query->bindParam(':did',$did,PDO::PARAM_STR);
    $query->execute();
    $msg="Leave updated Successfully";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Management System | Leave Details</title>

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

        /* Leave Details Card */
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
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .info-item {
            background: #f8fafc;
            border-radius: 12px;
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
            font-size: 18px;
            font-weight: 600;
            color: #1e293b;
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
            border-radius: 12px;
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
            font-size: 16px;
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
            font-weight: 500;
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
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 14px;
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
            padding: 14px 30px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s;
            width: 100%;
            cursor: pointer;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(67, 97, 238, 0.3);
        }

        /* Back Button */
        .back-btn {
            background: white;
            color: #64748b;
            border: 1.5px solid #e2e8f0;
            padding: 12px 25px;
            border-radius: 10px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: all 0.3s;
            margin-bottom: 20px;
        }
        .back-btn:hover {
            background: #f8fafc;
            color: #1e293b;
        }

        /* Responsive */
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
                        <i class="fas fa-calendar-alt"></i>
                        Leave Details
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="leaves.php">All Leaves</a></li>
                            <li class="breadcrumb-item active">Leave Details</li>
                        </ol>
                    </nav>
                </div>

                <!-- Back Button -->
                <a href="leaves.php" class="back-btn">
                    <i class="fas fa-arrow-left"></i>
                    Back to Leaves List
                </a>

                <?php 
                $lid=intval($_GET['leaveid']);
                $sql = "SELECT 
                            tblleaves.id as lid,
                            tblemployees.FirstName,
                            tblemployees.LastName,
                            tblemployees.EmpId,
                            tblemployees.id,
                            tblemployees.Gender,
                            tblemployees.Phonenumber,
                            tblemployees.EmailId,
                            tblleaves.LeaveType,
                            tblleaves.ToDate,
                            tblleaves.FromDate,
                            tblleaves.Description,
                            tblleaves.PostingDate,
                            tblleaves.Status,
                            tblleaves.AdminRemark,
                            tblleaves.AdminRemarkDate 
                        FROM tblleaves 
                        JOIN tblemployees ON tblleaves.empid = tblemployees.id 
                        WHERE tblleaves.id = :lid";
                $query = $dbh->prepare($sql);
                $query->bindParam(':lid',$lid,PDO::PARAM_STR);
                $query->execute();
                $results=$query->fetchAll(PDO::FETCH_OBJ);
                
                if($query->rowCount() > 0) {
                    foreach($results as $result) { 
                ?>

                <!-- Leave Details Card -->
                <div class="details-card">
                    <div class="card-header-custom">
                        <h4>
                            <i class="fas fa-info-circle"></i>
                            Leave Application Details
                        </h4>
                    </div>
                    <div class="card-body-custom">

                        <?php if($msg){ ?>
                            <div class="alert-custom alert-success">
                                <i class="fas fa-check-circle fa-lg"></i>
                                <span><?php echo htmlentities($msg); ?></span>
                            </div>
                        <?php } ?>

                        <!-- Employee Information Grid -->
                        <div class="info-grid">
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-user"></i> Employee Name
                                </div>
                                <div class="info-value">
                                    <a href="editemployee.php?empid=<?php echo $result->id; ?>" class="text-decoration-none">
                                        <?php echo htmlentities($result->FirstName." ".$result->LastName); ?>
                                    </a>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-id-card"></i> Employee ID
                                </div>
                                <div class="info-value">
                                    <?php echo htmlentities($result->EmpId); ?>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-venus-mars"></i> Gender
                                </div>
                                <div class="info-value">
                                    <?php echo htmlentities($result->Gender); ?>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-envelope"></i> Email
                                </div>
                                <div class="info-value">
                                    <?php echo htmlentities($result->EmailId); ?>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-phone"></i> Contact
                                </div>
                                <div class="info-value">
                                    <?php echo htmlentities($result->Phonenumber); ?>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-calendar-alt"></i> Posting Date
                                </div>
                                <div class="info-value">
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
                                    <?php echo htmlentities($result->LeaveType); ?>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-calendar"></i> Leave Duration
                                </div>
                                <div class="info-value">
                                    <?php echo date('d M Y', strtotime($result->FromDate)); ?> - 
                                    <?php echo date('d M Y', strtotime($result->ToDate)); ?>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-info-circle"></i> Status
                                </div>
                                <div class="info-value">
                                    <?php 
                                    $stats = $result->Status;
                                    if($stats == 1){
                                    ?>
                                        <span class="status-badge status-approved">
                                            <i class="fas fa-check-circle"></i> Approved
                                        </span>
                                    <?php } else if($stats == 2) { ?>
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
                                    <?php 
                                    if($result->AdminRemarkDate == ""){
                                        echo "Not yet processed";
                                    } else {
                                        echo date('d M Y, h:i A', strtotime($result->AdminRemarkDate));
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>

                        <!-- Employee Description -->
                        <div class="description-box">
                            <div class="label">
                                <i class="fas fa-file-alt"></i> Employee Leave Description
                            </div>
                            <div class="text">
                                <?php echo htmlentities($result->Description); ?>
                            </div>
                        </div>

                        <!-- Admin Remark -->
                        <?php if($result->AdminRemark != "") { ?>
                        <div class="description-box" style="border-left: 4px solid #4361ee;">
                            <div class="label">
                                <i class="fas fa-comment"></i> Admin Remark
                            </div>
                            <div class="text">
                                <?php echo htmlentities($result->AdminRemark); ?>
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
                                        <select name="status" class="form-select" required>
                                            <option value="">Choose action...</option>
                                            <option value="1">Approved</option>
                                            <option value="2">Not Approved</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-comment"></i> Remarks
                                        </label>
                                        <textarea name="description" class="form-control" 
                                                  placeholder="Enter your remarks here..." 
                                                  maxlength="500" required></textarea>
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

                <?php $cnt++; } } else { ?>
                <div class="text-center py-5">
                    <i class="fas fa-calendar-alt fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Leave details not found</p>
                    <a href="leaves.php" class="btn btn-primary">Back to Leaves</a>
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="js/off-canvas.js"></script>
<script src="js/misc.js"></script>

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    // Initialize Select2 for status dropdown
    $('.form-select').select2({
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