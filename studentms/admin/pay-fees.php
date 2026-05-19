<?php
session_start();
include('includes/dbconnection.php');

if(strlen($_SESSION['sturecmsaid'])==0){
    header('location:index.php');
    exit();
}

$msg="";
$error="";

$studentid = isset($_GET['studentid']) ? intval($_GET['studentid']) : 0;
$feesid = isset($_GET['feesid']) ? intval($_GET['feesid']) : 0;

/* ===== FETCH STUDENT + FEES DETAILS ===== */
$studentData = null;
$balance = 0;

if($studentid && $feesid){

    $sql="SELECT 
            s.StudentName,
            s.RollId,
            f.TotalFees,
            IFNULL(SUM(p.PaidAmount),0) AS TotalPaid
          FROM tblstudent s
          JOIN tblfeesstructure f ON f.ID=:feesid
          LEFT JOIN tblfeespayments p ON p.StudentID=s.StudentId
          WHERE s.StudentId=:studentid
          GROUP BY s.StudentId";

    $query=$dbh->prepare($sql);
    $query->bindParam(':studentid',$studentid,PDO::PARAM_INT);
    $query->bindParam(':feesid',$feesid,PDO::PARAM_INT);
    $query->execute();
    $studentData = $query->fetch(PDO::FETCH_OBJ);

    if($studentData){
        $balance = $studentData->TotalFees - $studentData->TotalPaid;
    }
}

/* ===== PAYMENT INSERT ===== */
if(isset($_POST['pay'])){

    $studentid = $_POST['studentid'];
    $feesid = $_POST['feesid'];
    $amount = $_POST['amount'];
    $mode = $_POST['mode'];

    /* Recalculate Balance */
    $sql="SELECT 
            f.TotalFees,
            IFNULL(SUM(p.PaidAmount),0) AS TotalPaid
          FROM tblfeesstructure f
          LEFT JOIN tblfeespayments p ON p.FeesStructureID=f.ID AND p.StudentID=:studentid
          WHERE f.ID=:feesid";

    $query=$dbh->prepare($sql);
    $query->bindParam(':studentid',$studentid,PDO::PARAM_INT);
    $query->bindParam(':feesid',$feesid,PDO::PARAM_INT);
    $query->execute();
    $row = $query->fetch(PDO::FETCH_OBJ);

    $balance = $row->TotalFees - $row->TotalPaid;

    if($amount > $balance){
        $error = "Amount exceeds remaining balance!";
    } elseif($amount <= 0) {
        $error = "Please enter a valid amount!";
    } else {
        // CORRECTED: Using exact column names from your table
        $sql = "INSERT INTO tblfeespayments
                (StudentID, FeesStructureID, PaidAmount, PaymentDate, PaymentMode)
                VALUES(:studentid, :feesid, :amount, CURDATE(), :mode)";

        $query = $dbh->prepare($sql);
        $query->bindParam(':studentid', $studentid, PDO::PARAM_INT);
        $query->bindParam(':feesid', $feesid, PDO::PARAM_INT);
        $query->bindParam(':amount', $amount);
        $query->bindParam(':mode', $mode);

        if($query->execute()){
            $msg = "Payment Successful!";
            header("refresh:2;url=manage-student-fees.php");
        } else {
            $error = "Something went wrong!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Management System | Pay Fees</title>

    <!-- Google Fonts - Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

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
        .alert-warning {
            background: #fef3c7;
            color: #92400e;
            border-left: 4px solid #f59e0b;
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

        /* Payment Card */
        .payment-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            overflow: hidden;
            border: 1px solid #e9ecef;
            max-width: 800px;
            margin: 0 auto;
        }
        .payment-header {
            background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            padding: 25px 30px;
        }
        .payment-header h4 {
            color: white;
            margin: 0;
            font-size: 24px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .payment-body {
            padding: 30px;
        }

        /* Student Info Card */
        .student-info-card {
            background: #f8fafc;
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 25px;
            border: 1px solid #e9ecef;
        }
        .student-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .student-avatar {
            width: 80px;
            height: 80px;
            border-radius: 20px;
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 36px;
            font-weight: 700;
        }
        .student-details h4 {
            font-size: 24px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 5px;
        }
        .student-details p {
            color: #64748b;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Fees Summary */
        .fees-summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }
        .fees-card {
            background: #f8fafc;
            border-radius: 16px;
            padding: 20px;
            text-align: center;
            border: 1px solid #e9ecef;
        }
        .fees-label {
            font-size: 12px;
            color: #64748b;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .fees-amount {
            font-size: 24px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
        }
        .fees-total { color: #1e293b; }
        .fees-paid { color: #059669; }
        .fees-balance { color: #dc2626; }

        /* Payment Form */
        .payment-form {
            background: #f8fafc;
            border-radius: 16px;
            padding: 25px;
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
            gap: 6px;
        }
        .form-label i {
            color: #4361ee;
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
            border-color: #4361ee;
            outline: none;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }
        .amount-input-wrapper {
            position: relative;
        }
        .amount-input-wrapper::before {
            content: '₹';
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
            font-weight: 600;
            color: #4361ee;
            z-index: 1;
        }
        .amount-input {
            padding-left: 45px !important;
        }

        /* Button Group */
        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 25px;
        }
        .btn-pay {
            background: linear-gradient(135deg, #10b981, #059669);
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
            flex: 1;
            cursor: pointer;
        }
        .btn-pay:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);
        }
        .btn-cancel {
            background: white;
            color: #64748b;
            border: 1.5px solid #e2e8f0;
            padding: 16px 30px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s;
            text-decoration: none;
        }
        .btn-cancel:hover {
            background: #f8fafc;
            color: #1e293b;
        }

        /* Fully Paid State */
        .paid-state {
            text-align: center;
            padding: 40px 20px;
        }
        .paid-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: #10b981;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            animation: scaleIn 0.5s ease;
        }
        .paid-icon i {
            color: white;
            font-size: 40px;
        }
        @keyframes scaleIn {
            from { transform: scale(0); }
            to { transform: scale(1); }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-panel {
                margin-left: 0;
                padding: 20px;
            }
            .student-info {
                flex-direction: column;
                text-align: center;
            }
            .fees-summary {
                grid-template-columns: 1fr;
            }
            .button-group {
                flex-direction: column;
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

                <!-- Back Button -->
                <a href="manage-student-fees.php" class="back-btn">
                    <i class="fas fa-arrow-left"></i>
                    Back to Fees Management
                </a>

                <!-- Page Header -->
                <div class="page-header">
                    <h3>
                        <i class="fas fa-credit-card"></i>
                        Pay Fees
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="manage-student-fees.php">Student Fees</a></li>
                            <li class="breadcrumb-item active">Pay Fees</li>
                        </ol>
                    </nav>
                </div>

                <!-- Payment Card -->
                <div class="payment-card">
                    <div class="payment-header">
                        <h4>
                            <i class="fas fa-money-bill-wave"></i>
                            Make Payment
                        </h4>
                    </div>
                    <div class="payment-body">

                        <!-- Alert Messages -->
                        <?php if($msg != ""){ ?>
                            <div class="alert-custom alert-success">
                                <i class="fas fa-check-circle fa-lg"></i>
                                <span><?php echo $msg; ?></span>
                            </div>
                        <?php } ?>

                        <?php if($error != ""){ ?>
                            <div class="alert-custom alert-danger">
                                <i class="fas fa-exclamation-circle fa-lg"></i>
                                <span><?php echo $error; ?></span>
                            </div>
                        <?php } ?>

                        <?php if($studentData) { ?>

                        <!-- Student Info -->
                        <div class="student-info-card">
                            <div class="student-info">
                                <div class="student-avatar">
                                    <?php echo strtoupper(substr($studentData->StudentName, 0, 1)); ?>
                                </div>
                                <div class="student-details">
                                    <h4><?php echo htmlspecialchars($studentData->StudentName); ?></h4>
                                    <p><i class="fas fa-id-card text-primary"></i> Roll No: <?php echo htmlspecialchars($studentData->RollId); ?></p>
                                </div>
                            </div>
                        </div>

                        <!-- Fees Summary -->
                        <div class="fees-summary">
                            <div class="fees-card">
                                <div class="fees-label">Total Fees</div>
                                <div class="fees-amount fees-total">
                                    <i class="fas fa-rupee-sign"></i>
                                    <?php echo number_format($studentData->TotalFees, 2); ?>
                                </div>
                            </div>
                            <div class="fees-card">
                                <div class="fees-label">Paid Fees</div>
                                <div class="fees-amount fees-paid">
                                    <i class="fas fa-rupee-sign"></i>
                                    <?php echo number_format($studentData->TotalPaid, 2); ?>
                                </div>
                            </div>
                            <div class="fees-card">
                                <div class="fees-label">Balance</div>
                                <div class="fees-amount fees-balance">
                                    <i class="fas fa-rupee-sign"></i>
                                    <?php echo number_format($balance, 2); ?>
                                </div>
                            </div>
                        </div>

                        <?php if($balance > 0) { ?>

                        <!-- Payment Form -->
                        <div class="payment-form">
                            <div class="form-title">
                                <i class="fas fa-credit-card"></i>
                                Enter Payment Details
                            </div>

                            <form method="post" id="paymentForm">

                                <input type="hidden" name="studentid" value="<?php echo $studentid; ?>">
                                <input type="hidden" name="feesid" value="<?php echo $feesid; ?>">

                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-rupee-sign"></i>
                                            Payment Amount
                                        </label>
                                        <div class="amount-input-wrapper">
                                            <input type="number" 
                                                   name="amount" 
                                                   class="form-control amount-input" 
                                                   min="1" 
                                                   max="<?php echo $balance; ?>" 
                                                   step="0.01"
                                                   placeholder="Enter amount"
                                                   required
                                                   id="amount">
                                        </div>
                                        <small class="text-muted mt-2 d-block">
                                            <i class="fas fa-info-circle"></i>
                                            Maximum payable: ₹<?php echo number_format($balance, 2); ?>
                                        </small>
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-credit-card"></i>
                                            Payment Mode
                                        </label>
                                        <select name="mode" class="form-select" required>
                                            <option value="">Select Payment Mode</option>
                                            <option value="Cash">Cash</option>
                                            <option value="UPI">UPI</option>
                                            <option value="Card">Card</option>
                                            <option value="Net Banking">Net Banking</option>
                                            <option value="Cheque">Cheque</option>
                                            <option value="Online">Online Transfer</option>
                                        </select>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="button-group">
                                            <button type="submit" name="pay" class="btn-pay" id="payBtn">
                                                <i class="fas fa-check-circle"></i>
                                                Pay Now
                                            </button>
                                            <a href="manage-student-fees.php" class="btn-cancel">
                                                <i class="fas fa-times"></i>
                                                Cancel
                                            </a>
                                        </div>
                                    </div>
                                </div>

                            </form>
                        </div>

                        <?php } else { ?>

                        <!-- Fully Paid State -->
                        <div class="paid-state">
                            <div class="paid-icon">
                                <i class="fas fa-check"></i>
                            </div>
                            <h4 style="color: #1e293b; margin-bottom: 10px;">Fully Paid ✅</h4>
                            <p style="color: #64748b; margin-bottom: 20px;">This student has cleared all fees.</p>
                            <a href="manage-student-fees.php" class="btn btn-primary">
                                <i class="fas fa-arrow-left"></i>
                                Back to Fees List
                            </a>
                        </div>

                        <?php } ?>

                        <?php } else { ?>

                        <!-- Invalid Access -->
                        <div class="alert-custom alert-warning">
                            <i class="fas fa-exclamation-triangle fa-lg"></i>
                            <span>Invalid Access! Please select a valid student and fees structure.</span>
                        </div>

                        <?php } ?>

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
    $('#paymentForm').on('submit', function(e) {
        let amount = parseFloat($('#amount').val());
        let maxAmount = parseFloat('<?php echo $balance; ?>');
        let mode = $('select[name="mode"]').val();
        
        if(isNaN(amount) || amount <= 0) {
            e.preventDefault();
            alert('Please enter a valid amount greater than 0');
            return false;
        }
        
        if(amount > maxAmount) {
            e.preventDefault();
            alert('Amount cannot exceed balance due: ₹' + maxAmount.toFixed(2));
            return false;
        }
        
        if(!mode) {
            e.preventDefault();
            alert('Please select payment mode');
            return false;
        }
        
        // Confirm payment
        if(!confirm('Are you sure you want to pay ₹' + amount.toFixed(2) + '?')) {
            e.preventDefault();
            return false;
        }
    });

    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        $('.alert-custom').fadeOut('slow');
    }, 5000);

    // Format amount on input
    $('#amount').on('input', function() {
        let val = parseFloat($(this).val());
        if(val < 0) $(this).val(0);
    });
});
</script>

</body>
</html>