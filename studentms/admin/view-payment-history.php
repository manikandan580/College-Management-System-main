<?php
session_start();
include('includes/dbconnection.php');

if(strlen($_SESSION['sturecmsaid'])==0){
    header('location:index.php');
    exit();
}

$studentid = isset($_GET['studentid']) ? intval($_GET['studentid']) : 0;

if($studentid==0){
    echo "Invalid Student!";
    exit();
}

/* ===== FETCH STUDENT DETAILS ===== */
$sql="SELECT s.StudentName, s.RollId, s.Year, s.CourseId, s.DepartmentId,
f.TotalFees, IFNULL(SUM(p.PaidAmount),0) AS TotalPaid
FROM tblstudent s
JOIN tblfeesstructure f 
ON s.CourseId = f.CourseID 
AND s.DepartmentId = f.DepartmentID 
AND s.Year = f.Year
LEFT JOIN tblfeespayments p 
ON s.StudentId = p.StudentID
WHERE s.StudentId=:studentid
GROUP BY s.StudentId";

$query=$dbh->prepare($sql);
$query->bindParam(':studentid',$studentid,PDO::PARAM_INT);
$query->execute();
$student=$query->fetch(PDO::FETCH_OBJ);

if(!$student){
    echo "Student not found!";
    exit();
}

$balance = $student->TotalFees - $student->TotalPaid;

/* ===== FETCH PAYMENT HISTORY ===== */
$sql="SELECT PaidAmount, PaymentDate, PaymentMode
FROM tblfeespayments
WHERE StudentID=:studentid
ORDER BY PaymentDate DESC";

$query=$dbh->prepare($sql);
$query->bindParam(':studentid',$studentid,PDO::PARAM_INT);
$query->execute();
$payments=$query->fetchAll(PDO::FETCH_OBJ);

$paymentCount = count($payments);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Management System | Payment History</title>

    <!-- Google Fonts - Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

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

        /* Student Info Card */
        .student-info-card {
            background: white;
            border-radius: 24px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            border: 1px solid #e9ecef;
        }
        .student-info {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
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
            background: white;
            border-radius: 16px;
            padding: 20px;
            text-align: center;
            border: 1px solid #e9ecef;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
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

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            border: 1px solid #e9ecef;
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(67, 97, 238, 0.1);
        }
        .stat-info h4 {
            font-size: 14px;
            color: #64748b;
            font-weight: 500;
            margin-bottom: 5px;
        }
        .stat-info h2 {
            font-size: 28px;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
        }
        .bg-1 { background: linear-gradient(135deg, #4361ee, #3a0ca3); }
        .bg-2 { background: linear-gradient(135deg, #10b981, #059669); }
        .bg-3 { background: linear-gradient(135deg, #f59e0b, #d97706); }

        /* Table Card */
        .table-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            overflow: hidden;
            border: 1px solid #e9ecef;
        }
        .table-header {
            background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            padding: 20px 30px;
        }
        .table-header h4 {
            color: white;
            margin: 0;
            font-size: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .table-body {
            padding: 30px;
        }

        /* Modern Table */
        .modern-table {
            width: 100%;
            border-collapse: collapse;
        }
        .modern-table thead th {
            background: #f8fafc;
            color: #475569;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 15px 20px;
            border-bottom: 2px solid #e2e8f0;
        }
        .modern-table tbody td {
            padding: 15px 20px;
            border-bottom: 1px solid #e9ecef;
            color: #334155;
            vertical-align: middle;
        }
        .modern-table tbody tr:hover {
            background: #f8fafc;
        }

        /* Amount Badge */
        .amount-badge {
            font-weight: 700;
            color: #059669;
            font-size: 16px;
        }

        /* Date Badge */
        .date-badge {
            background: #f1f5f9;
            color: #334155;
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .date-badge i {
            color: #4361ee;
        }

        /* Payment Mode Badge */
        .mode-badge {
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .mode-cash {
            background: #d1fae5;
            color: #065f46;
        }
        .mode-card {
            background: #dbeafe;
            color: #1e40af;
        }
        .mode-online {
            background: #fee2e2;
            color: #991b1b;
        }
        .mode-cheque {
            background: #fef9c3;
            color: #854d0e;
        }
        .mode-default {
            background: #f1f5f9;
            color: #475569;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }
        .empty-state i {
            font-size: 64px;
            color: #e2e8f0;
            margin-bottom: 20px;
        }
        .empty-state h5 {
            color: #1e293b;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .empty-state p {
            color: #64748b;
            margin-bottom: 20px;
        }

        /* DataTables Customization */
        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 14px;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: 6px !important;
            padding: 6px 12px !important;
            margin: 0 3px;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: linear-gradient(135deg, #4361ee, #3a0ca3) !important;
            border: none !important;
            color: white !important;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .stats-grid, .fees-summary {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 768px) {
            .main-panel {
                margin-left: 0;
                padding: 20px;
            }
            .stats-grid, .fees-summary {
                grid-template-columns: 1fr;
            }
            .student-info {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap 5 JS -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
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
                        <i class="fas fa-history"></i>
                        Payment History
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="manage-student-fees.php">Student Fees</a></li>
                            <li class="breadcrumb-item active">Payment History</li>
                        </ol>
                    </nav>
                </div>

                <!-- Student Info Card -->
                <div class="student-info-card">
                    <div class="student-info">
                        <div class="student-avatar">
                            <?php echo strtoupper(substr($student->StudentName, 0, 1)); ?>
                        </div>
                        <div class="student-details">
                            <h4><?php echo htmlspecialchars($student->StudentName); ?></h4>
                            <p><i class="fas fa-id-card text-primary"></i> Roll No: <?php echo htmlspecialchars($student->RollId); ?></p>
                            <p><i class="fas fa-calendar text-primary"></i> Year: <?php echo htmlspecialchars($student->Year); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Fees Summary -->
                <div class="fees-summary">
                    <div class="fees-card">
                        <div class="fees-label">Total Fees</div>
                        <div class="fees-amount fees-total">
                            <i class="fas fa-rupee-sign"></i>
                            <?php echo number_format($student->TotalFees, 2); ?>
                        </div>
                    </div>
                    <div class="fees-card">
                        <div class="fees-label">Paid Fees</div>
                        <div class="fees-amount fees-paid">
                            <i class="fas fa-rupee-sign"></i>
                            <?php echo number_format($student->TotalPaid, 2); ?>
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

                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Total Payments</h4>
                            <h2><?php echo $paymentCount; ?></h2>
                        </div>
                        <div class="stat-icon bg-1">
                            <i class="fas fa-credit-card"></i>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Total Amount</h4>
                            <h2>₹<?php echo number_format($student->TotalPaid, 2); ?></h2>
                        </div>
                        <div class="stat-icon bg-2">
                            <i class="fas fa-rupee-sign"></i>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Average Payment</h4>
                            <h2>₹<?php echo $paymentCount > 0 ? number_format(($student->TotalPaid / $paymentCount), 2) : '0.00'; ?></h2>
                        </div>
                        <div class="stat-icon bg-3">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>
                </div>

                <!-- Table Card -->
                <div class="table-card">
                    <div class="table-header">
                        <h4>
                            <i class="fas fa-list"></i>
                            Payment History List
                        </h4>
                    </div>
                    <div class="table-body">
                        <div class="table-responsive">
                            <table class="modern-table" id="paymentTable">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Amount</th>
                                        <th>Date</th>
                                        <th>Payment Mode</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    if($paymentCount > 0){
                                        $cnt=1;
                                        foreach($payments as $pay){ 
                                            $modeClass = 'mode-default';
                                            $modeIcon = 'wallet';
                                            
                                            if($pay->PaymentMode == 'Cash') {
                                                $modeClass = 'mode-cash';
                                                $modeIcon = 'money-bill-wave';
                                            } else if($pay->PaymentMode == 'Card') {
                                                $modeClass = 'mode-card';
                                                $modeIcon = 'credit-card';
                                            } else if($pay->PaymentMode == 'Online' || $pay->PaymentMode == 'UPI' || $pay->PaymentMode == 'Net Banking') {
                                                $modeClass = 'mode-online';
                                                $modeIcon = 'mobile-alt';
                                            } else if($pay->PaymentMode == 'Cheque') {
                                                $modeClass = 'mode-cheque';
                                                $modeIcon = 'money-check';
                                            }
                                    ?>
                                    <tr>
                                        <td><strong>#<?php echo str_pad($cnt, 3, '0', STR_PAD_LEFT); ?></strong></td>
                                        <td class="amount-badge">₹<?php echo number_format($pay->PaidAmount, 2); ?></td>
                                        <td>
                                            <span class="date-badge">
                                                <i class="fas fa-calendar-alt"></i>
                                                <?php echo date('d M Y', strtotime($pay->PaymentDate)); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="mode-badge <?php echo $modeClass; ?>">
                                                <i class="fas fa-<?php echo $modeIcon; ?>"></i>
                                                <?php echo $pay->PaymentMode; ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php $cnt++; } } else { ?>
                                    <tr>
                                        <td colspan="4">
                                            <div class="empty-state">
                                                <i class="fas fa-history"></i>
                                                <h5>No Payment History</h5>
                                                <p>This student hasn't made any payments yet.</p>
                                                <a href="manage-student-fees.php" class="btn btn-primary">Back to Fees List</a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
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

<script>
$(document).ready(function() {
    $('#paymentTable').DataTable({
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
        language: {
            search: "<i class='fas fa-search'></i> Search:",
            searchPlaceholder: "Search payments...",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ payments",
            infoEmpty: "Showing 0 to 0 of 0 payments",
            paginate: {
                first: '<i class="fas fa-angle-double-left"></i>',
                previous: '<i class="fas fa-angle-left"></i>',
                next: '<i class="fas fa-angle-right"></i>',
                last: '<i class="fas fa-angle-double-right"></i>'
            }
        },
        order: [[2, 'desc']] // Sort by date descending
    });
});
</script>

</body>
</html>