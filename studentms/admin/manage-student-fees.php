<?php
session_start();
include('includes/dbconnection.php');

if(strlen($_SESSION['sturecmsaid'])==0){
    header('location:index.php');
    exit();
}

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Management System | Manage Student Fees</title>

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
            color: #2563eb;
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
            color: #2563eb;
            text-decoration: none;
            font-weight: 500;
        }
        .breadcrumb-item.active {
            color: #64748b;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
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
            box-shadow: 0 10px 30px rgba(37, 99, 235, 0.1);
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
        .bg-1 { background: linear-gradient(135deg, #2563eb, #1e40af); }
        .bg-2 { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .bg-3 { background: linear-gradient(135deg, #10b981, #059669); }
        .bg-4 { background: linear-gradient(135deg, #ef4444, #dc2626); }

        /* ===== SEARCH BAR - ENHANCED UI ===== */
        .search-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px -10px rgba(37, 99, 235, 0.2);
            border: 1px solid #3d86df;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .search-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #2563eb, #3b82f6, #60a5fa);
        }
        
        .search-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 30px -10px rgba(37, 99, 235, 0.3);
            border-color: #3b82f6;
        }
        
        .search-title {
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 15px;
            border-bottom: 2px solid #1869d4;
            position: relative;
        }
        
        .search-title i {
            color: #2563eb;
            font-size: 22px;
            background: #4b8de2;
            padding: 10px;
            border-radius: 12px;
        }
        
        .search-title .badge {
            background: linear-gradient(135deg, #2563eb, #1e40af);
            color: white;
            padding: 8px 16px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 500;
            margin-left: auto;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.3);
            border: 1px solid rgba(255,255,255,0.2);
        }
        
        .search-box {
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .search-input-wrapper {
            flex: 1;
            position: relative;
            min-width: 350px;
        }
        
        .search-input-wrapper i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #2563eb;
            font-size: 18px;
            z-index: 1;
        }
        
        .search-input {
            width: 100%;
            padding: 16px 20px 16px 50px;
            border: 2px solid #1c73e4;
            border-radius: 14px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #1d7bda;
        }
        
        .search-input:focus {
            border-color: #2563eb;
            outline: none;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.15);
            background: white;
        }
        
        .search-input::placeholder {
            color: #1163d4;
            font-weight: 400;
        }
        
        .search-btn {
            background: linear-gradient(135deg, #2563eb, #1e40af);
            color: white;
            border: none;
            padding: 16px 32px;
            border-radius: 14px;
            font-weight: 600;
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            cursor: pointer;
            box-shadow: 0 6px 14px rgba(37, 99, 235, 0.3);
            border: 1px solid rgba(255,255,255,0.2);
            letter-spacing: 0.3px;
        }
        
        .search-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 20px rgba(37, 99, 235, 0.4);
            background: linear-gradient(135deg, #1e40af, #1e3a8a);
        }
        
        .search-btn:active {
            transform: translateY(-1px);
            box-shadow: 0 8px 14px rgba(37, 99, 235, 0.4);
        }
        
        .search-btn i {
            font-size: 16px;
        }
        
        .reset-btn {
            background: white;
            color: #475569;
            border: 2px solid #2570d3;
            padding: 16px 28px;
            border-radius: 14px;
            font-weight: 600;
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .reset-btn:hover {
            background: #1869b9;
            color: #1e293b;
            border-color: #2563eb;
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.05);
        }
        
        .reset-btn i {
            color: #2563eb;
            font-size: 14px;
        }

        /* Page Size Selector */
        .page-size-selector {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
            padding: 15px;
            background: #f8fafc;
            border-radius: 12px;
            border: 1px solid #e9ecef;
        }
        .page-size-selector label {
            font-weight: 500;
            color: #475569;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .page-size-selector label i {
            color: #2563eb;
        }
        .page-size-selector select {
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 14px;
            color: #334155;
            cursor: pointer;
            background: white;
            min-width: 120px;
        }
        .page-size-selector select:focus {
            border-color: #2563eb;
            outline: none;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        /* Table Card */
        .table-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            overflow: hidden;
            border: 1px solid #e9ecef;
        }
        .table-header {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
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
            white-space: nowrap;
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

        /* Student Info */
        .student-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .student-avatar {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: linear-gradient(135deg, #2563eb, #1e40af);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
            font-weight: 600;
        }

        /* Badges */
        .roll-badge {
            background: #f1f5f9;
            color: #334155;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            display: inline-block;
        }
        .year-badge {
            background: #fef9c3;
            color: #854d0e;
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        /* Fees Amounts */
        .fees-amount {
            font-weight: 600;
        }
        .text-success { color: #059669 !important; }
        .text-danger { color: #dc2626 !important; }

        /* Action Buttons */
        .action-btns {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .btn-pay {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            min-width: 80px;
            justify-content: center;
        }
        .btn-pay:hover {
            background: linear-gradient(135deg, #059669, #047857);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(16, 185, 129, 0.3);
            color: white;
            text-decoration: none;
        }
        .btn-pay i {
            font-size: 12px;
        }
        
        .btn-history {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            min-width: 80px;
            justify-content: center;
        }
        .btn-history:hover {
            background: linear-gradient(135deg, #d97706, #b45309);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(245, 158, 11, 0.3);
            color: white;
            text-decoration: none;
        }
        .btn-history i {
            font-size: 12px;
        }

        /* Disabled button style */
        .btn-disabled {
            background: #e2e8f0;
            color: #94a3b8;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: not-allowed;
            min-width: 80px;
            justify-content: center;
            border: 1px solid #cbd5e1;
        }

        /* Pagination Container */
        .pagination-container {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            padding: 20px;
            background: #f8fafc;
            border-radius: 12px;
            border: 1px solid #e9ecef;
        }
        .pagination-info {
            color: #64748b;
            font-size: 14px;
        }
        .pagination-info strong {
            color: #2563eb;
        }
        .pagination {
            gap: 5px;
            margin: 0;
        }
        .page-link {
            border: none;
            padding: 10px 15px;
            border-radius: 8px !important;
            color: #2563eb;
            font-weight: 500;
            transition: all 0.3s;
            min-width: 40px;
            text-align: center;
        }
        .page-link:hover {
            background: #2563eb;
            color: white;
        }
        .page-item.active .page-link {
            background: linear-gradient(135deg, #2563eb, #1e40af);
            color: white;
        }
        .page-item.disabled .page-link {
            background: #e9ecef;
            color: #adb5bd;
            cursor: not-allowed;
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

        /* Responsive */
        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 768px) {
            .main-panel {
                margin-left: 0;
                padding: 20px;
            }
            .stats-grid {
                grid-template-columns: 1fr;
            }
            .search-box {
                flex-direction: column;
                align-items: stretch;
            }
            .search-input-wrapper {
                min-width: auto;
            }
            .action-btns {
                flex-direction: column;
            }
            .btn-pay, .btn-history, .btn-disabled {
                width: 100%;
            }
            .pagination-container {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        /* Alert styles */
        .alert-custom {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
        }

        /* Additional Blue Theme Elements */
        .badge.bg-primary {
            background: #2563eb !important;
        }
        
        .btn-primary {
            background: #2563eb;
            border-color: #2563eb;
        }
        
        .btn-primary:hover {
            background: #1e40af;
            border-color: #1e40af;
        }
    </style>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
                        Manage Student Fees
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Student Fees</li>
                        </ol>
                    </nav>
                </div>

                <?php
                // Get statistics
                $totalStudents = $dbh->query("SELECT COUNT(*) as count FROM tblstudent")->fetch(PDO::FETCH_OBJ);
                $totalFees = $dbh->query("SELECT SUM(TotalFees) as total FROM tblfeesstructure")->fetch(PDO::FETCH_OBJ);
                $totalPaid = $dbh->query("SELECT IFNULL(SUM(PaidAmount), 0) as total FROM tblfeespayments")->fetch(PDO::FETCH_OBJ);
                ?>

                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Total Students</h4>
                            <h2><?php echo $totalStudents->count; ?></h2>
                        </div>
                        <div class="stat-icon bg-1">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Total Fees</h4>
                            <h2>₹<?php echo number_format($totalFees->total ?? 0, 2); ?></h2>
                        </div>
                        <div class="stat-icon bg-2">
                            <i class="fas fa-file-invoice"></i>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Collected Fees</h4>
                            <h2>₹<?php echo number_format($totalPaid->total, 2); ?></h2>
                        </div>
                        <div class="stat-icon bg-3">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Pending Balance</h4>
                            <h2>₹<?php echo number_format(($totalFees->total ?? 0) - $totalPaid->total, 2); ?></h2>
                        </div>
                        <div class="stat-icon bg-4">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>

                <!-- Search Card - ENHANCED UI -->
                <div class="search-card">
                    <div class="search-title">
                        <i class="fas fa-search"></i>
                        <span>Search Students</span>
                        <?php if($search != ""){ ?>
                            <span class="badge">
                                <i class="fas fa-filter me-1"></i> "<?php echo htmlspecialchars($search); ?>"
                            </span>
                        <?php } ?>
                    </div>
                    <form method="get" class="search-box">
                        <div class="search-input-wrapper">
                            <i class="fas fa-user-graduate"></i>
                            <input type="text" 
                                   name="search" 
                                   class="search-input" 
                                   placeholder="Enter student name or roll number..."
                                   value="<?php echo htmlspecialchars($search); ?>"
                                   autocomplete="off">
                        </div>
                        <button type="submit" class="search-btn">
                            <i class="fas fa-search"></i>
                            Search Now
                        </button>
                        <?php if($search != ""){ ?>
                            <a href="manage-student-fees.php" class="reset-btn">
                                <i class="fas fa-times-circle"></i>
                                Clear
                            </a>
                        <?php } ?>
                    </form>
                    <div class="mt-2 text-muted small">
                        <i class="fas fa-info-circle me-1 text-primary"></i>
                        Search by student name or roll number (e.g., "Arun" or "CS001")
                    </div>
                </div>

                <?php
                // Pagination setup with page size option
                $pageno = isset($_GET['pageno']) ? intval($_GET['pageno']) : 1;
                $no_of_records_per_page = isset($_GET['per_page']) ? intval($_GET['per_page']) : 10;
                
                // Validate page size
                $valid_page_sizes = [5, 10, 25, 50, 100];
                if(!in_array($no_of_records_per_page, $valid_page_sizes)) {
                    $no_of_records_per_page = 10;
                }
                
                $offset = ($pageno - 1) * $no_of_records_per_page;

                // Get total rows with search filter
                $count_sql = "SELECT COUNT(DISTINCT s.StudentId) as total 
                              FROM tblstudent s
                              LEFT JOIN tblfeesstructure f 
                                  ON s.CourseId = f.CourseID 
                                  AND s.DepartmentId = f.DepartmentID 
                                  AND s.Year = f.Year
                              WHERE 1=1 ";

                if($search != ''){
                    $count_sql .= " AND (s.StudentName LIKE :search OR s.RollId LIKE :search) ";
                }

                $count_query = $dbh->prepare($count_sql);

                if($search != ''){
                    $searchParam = "%$search%";
                    $count_query->bindParam(':search', $searchParam, PDO::PARAM_STR);
                }

                $count_query->execute();
                $total_rows = $count_query->fetch(PDO::FETCH_OBJ)->total;
                $total_pages = ceil($total_rows / $no_of_records_per_page);
                
                // Ensure current page is valid
                if($pageno > $total_pages && $total_pages > 0) {
                    $pageno = $total_pages;
                    $offset = ($pageno - 1) * $no_of_records_per_page;
                }
                
                // Calculate showing range
                $start_record = $offset + 1;
                $end_record = min($offset + $no_of_records_per_page, $total_rows);
                ?>

                <!-- Table Card -->
                <div class="table-card">
                    <div class="table-header">
                        <h4>
                            <i class="fas fa-list"></i>
                            Student Fees List
                        </h4>
                    </div>
                    <div class="table-body">

                        <!-- Page Size Selector -->
                        <div class="page-size-selector">
                            <label>
                                <i class="fas fa-table"></i>
                                Show entries:
                            </label>
                            <select id="perPage" onchange="changePerPage(this.value)">
                                <option value="5" <?php echo $no_of_records_per_page == 5 ? 'selected' : ''; ?>>5 entries</option>
                                <option value="10" <?php echo $no_of_records_per_page == 10 ? 'selected' : ''; ?>>10 entries</option>
                                <option value="25" <?php echo $no_of_records_per_page == 25 ? 'selected' : ''; ?>>25 entries</option>
                                <option value="50" <?php echo $no_of_records_per_page == 50 ? 'selected' : ''; ?>>50 entries</option>
                                <option value="100" <?php echo $no_of_records_per_page == 100 ? 'selected' : ''; ?>>100 entries</option>
                            </select>
                        </div>

                        <?php
                        // Fetch data with pagination
                        $sql = "SELECT 
                                    s.StudentId,
                                    s.StudentName,
                                    s.RollId,
                                    s.Year,
                                    s.CourseId,
                                    s.DepartmentId,
                                    f.ID as FeesID,
                                    COALESCE(f.TotalFees, 0) AS TotalFees,
                                    COALESCE((SELECT SUM(PaidAmount) FROM tblfeespayments WHERE StudentID = s.StudentId), 0) AS TotalPaid,
                                    COALESCE(f.TotalFees, 0) - COALESCE((SELECT SUM(PaidAmount) FROM tblfeespayments WHERE StudentID = s.StudentId), 0) AS Balance,
                                    (SELECT COUNT(*) FROM tblfeespayments WHERE StudentID = s.StudentId) AS PaymentCount
                                FROM tblstudent s
                                LEFT JOIN tblfeesstructure f 
                                    ON s.CourseId = f.CourseID 
                                    AND s.DepartmentId = f.DepartmentID 
                                    AND s.Year = f.Year
                                WHERE 1=1 ";

                        if($search != ''){
                            $sql .= " AND (s.StudentName LIKE :search OR s.RollId LIKE :search) ";
                        }

                        $sql .= " GROUP BY s.StudentId 
                                  ORDER BY s.StudentId DESC 
                                  LIMIT :offset, :perpage";

                        $query = $dbh->prepare($sql);

                        if($search != ''){
                            $searchParam = "%$search%";
                            $query->bindParam(':search', $searchParam, PDO::PARAM_STR);
                        }
                        
                        $query->bindParam(':offset', $offset, PDO::PARAM_INT);
                        $query->bindParam(':perpage', $no_of_records_per_page, PDO::PARAM_INT);

                        $query->execute();
                        $results = $query->fetchAll(PDO::FETCH_OBJ);
                        $cnt = $offset + 1;
                        ?>

                        <div class="table-responsive">
                            <table class="modern-table">
                                <thead>
                                    <tr>
                                        <th>S.NO</th>
                                        <th>STUDENT</th>
                                        <th>ROLL NO</th>
                                        <th>YEAR</th>
                                        <th>TOTAL FEES</th>
                                        <th>PAID FEES</th>
                                        <th>BALANCE</th>
                                        <th>ACTIONS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(count($results) > 0){
                                        foreach($results as $row){
                                            
                                            // Determine if pay button should be enabled
                                            $hasFeeStructure = ($row->FeesID > 0);
                                            $hasBalance = ($row->Balance > 0);
                                            $canPay = $hasFeeStructure && $hasBalance;
                                            
                                            // Format year display
                                            $yearDisplay = $row->Year . " Year";
                                    ?>
                                    <tr>
                                        <td><strong>#<?php echo str_pad($cnt++, 3, '0', STR_PAD_LEFT); ?></strong></td>
                                        <td>
                                            <div class="student-info">
                                                <div class="student-avatar">
                                                    <?php echo strtoupper(substr($row->StudentName, 0, 1)); ?>
                                                </div>
                                                <span><?php echo htmlspecialchars($row->StudentName); ?></span>
                                            </div>
                                        </td>
                                        <td><span class="roll-badge"><?php echo htmlspecialchars($row->RollId); ?></span></td>
                                        <td><span class="year-badge"><i class="fas fa-calendar-alt"></i> <?php echo $yearDisplay; ?></span></td>
                                        <td class="fees-amount">₹<?php echo number_format($row->TotalFees, 2); ?></td>
                                        <td class="fees-amount text-success">₹<?php echo number_format($row->TotalPaid, 2); ?></td>
                                        <td class="fees-amount <?php echo ($row->Balance > 0) ? 'text-danger' : 'text-success'; ?>">
                                            ₹<?php echo number_format($row->Balance, 2); ?>
                                            <?php if($row->Balance == 0 && $row->TotalFees > 0) { ?>
                                                <i class="fas fa-check-circle text-success ms-1" title="Fully Paid"></i>
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <div class="action-btns">
                                                <!-- Pay Button with conditional logic -->
                                                <?php if($canPay) { ?>
                                                    <a href="pay-fees.php?studentid=<?php echo $row->StudentId; ?>&feesid=<?php echo $row->FeesID; ?>" 
                                                       class="btn-pay" 
                                                       onclick="return confirmPayment('<?php echo addslashes($row->StudentName); ?>')"
                                                       title="Pay Fees">
                                                        <i class="fas fa-credit-card"></i> Pay
                                                    </a>
                                                <?php } elseif(!$hasFeeStructure) { ?>
                                                    <span class="btn-disabled" title="No fee structure assigned for this student">
                                                        <i class="fas fa-times-circle"></i> No Fees
                                                    </span>
                                                <?php } elseif($row->Balance == 0 && $row->TotalFees > 0) { ?>
                                                    <span class="btn-disabled" title="Fully Paid - No dues remaining">
                                                        <i class="fas fa-check-circle"></i> Paid
                                                    </span>
                                                <?php } else { ?>
                                                    <span class="btn-disabled" title="Payment not available">
                                                        <i class="fas fa-ban"></i> Pay
                                                    </span>
                                                <?php } ?>
                                                
                                                <!-- History Button with payment count -->
                                                <a href="view-payment-history.php?studentid=<?php echo $row->StudentId; ?>" 
                                                   class="btn-history" 
                                                   title="<?php echo ($row->PaymentCount > 0) ? 'View ' . $row->PaymentCount . ' payment records' : 'No payment history available'; ?>">
                                                    <i class="fas fa-history"></i> History
                                                    <?php if($row->PaymentCount > 0) { ?>
                                                        <span class="badge bg-light text-dark ms-1"><?php echo $row->PaymentCount; ?></span>
                                                    <?php } ?>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php } } else { ?>
                                    <tr>
                                        <td colspan="8">
                                            <div class="empty-state">
                                                <i class="fas fa-file-invoice"></i>
                                                <h5>No Records Found</h5>
                                                <p>No student fee records match your search criteria.</p>
                                                <?php if($search != ""){ ?>
                                                    <a href="manage-student-fees.php" class="btn btn-primary">Clear Search</a>
                                                <?php } ?>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Enhanced Pagination -->
                        <?php if($total_pages > 1) { ?>
                        <div class="pagination-container">
                            <div class="pagination-info">
                                <i class="fas fa-info-circle me-1"></i>
                                Showing <strong><?php echo $start_record; ?></strong> to <strong><?php echo $end_record; ?></strong> 
                                of <strong><?php echo $total_rows; ?></strong> entries | 
                                Page <strong><?php echo $pageno; ?></strong> of <strong><?php echo $total_pages; ?></strong>
                            </div>
                            <nav>
                                <ul class="pagination">
                                    <!-- First Page -->
                                    <li class="page-item <?php if($pageno <= 1) echo 'disabled'; ?>">
                                        <a class="page-link" href="?pageno=1&per_page=<?php echo $no_of_records_per_page; ?>&search=<?php echo urlencode($search); ?>" title="First Page">
                                            <i class="fas fa-angle-double-left"></i>
                                        </a>
                                    </li>
                                    
                                    <!-- Previous Page -->
                                    <li class="page-item <?php if($pageno <= 1) echo 'disabled'; ?>">
                                        <a class="page-link" href="<?php if($pageno <= 1) echo '#'; else echo '?pageno='.($pageno-1).'&per_page='.$no_of_records_per_page.'&search='.urlencode($search); ?>" title="Previous Page">
                                            <i class="fas fa-angle-left"></i>
                                        </a>
                                    </li>
                                    
                                    <!-- Page Numbers -->
                                    <?php
                                    $start_page = max(1, $pageno - 2);
                                    $end_page = min($total_pages, $pageno + 2);
                                    
                                    if($start_page > 1) {
                                        echo '<li class="page-item"><a class="page-link" href="?pageno=1&per_page='.$no_of_records_per_page.'&search='.urlencode($search).'">1</a></li>';
                                        if($start_page > 2) {
                                            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                                        }
                                    }
                                    
                                    for($i = $start_page; $i <= $end_page; $i++) { ?>
                                    <li class="page-item <?php if($i == $pageno) echo 'active'; ?>">
                                        <a class="page-link" href="?pageno=<?php echo $i; ?>&per_page=<?php echo $no_of_records_per_page; ?>&search=<?php echo urlencode($search); ?>">
                                            <?php echo $i; ?>
                                        </a>
                                    </li>
                                    <?php }
                                    
                                    if($end_page < $total_pages) {
                                        if($end_page < $total_pages - 1) {
                                            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                                        }
                                        echo '<li class="page-item"><a class="page-link" href="?pageno='.$total_pages.'&per_page='.$no_of_records_per_page.'&search='.urlencode($search).'">'.$total_pages.'</a></li>';
                                    }
                                    ?>
                                    
                                    <!-- Next Page -->
                                    <li class="page-item <?php if($pageno >= $total_pages) echo 'disabled'; ?>">
                                        <a class="page-link" href="<?php if($pageno >= $total_pages) echo '#'; else echo '?pageno='.($pageno+1).'&per_page='.$no_of_records_per_page.'&search='.urlencode($search); ?>" title="Next Page">
                                            <i class="fas fa-angle-right"></i>
                                        </a>
                                    </li>
                                    
                                    <!-- Last Page -->
                                    <li class="page-item <?php if($pageno >= $total_pages) echo 'disabled'; ?>">
                                        <a class="page-link" href="?pageno=<?php echo $total_pages; ?>&per_page=<?php echo $no_of_records_per_page; ?>&search=<?php echo urlencode($search); ?>" title="Last Page">
                                            <i class="fas fa-angle-double-right"></i>
                                        </a>
                                    </li>
                                </ul>
                            </nav>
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
<script src="js/off-canvas.js"></script>
<script src="js/misc.js"></script>

<script>
$(document).ready(function() {
    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        $('.alert-custom').fadeOut('slow');
    }, 5000);
    
    // Initialize tooltips
    $('[title]').tooltip({placement: 'top', trigger: 'hover'});
    
    // Add floating label effect for search input
    $('.search-input').on('focus', function() {
        $(this).closest('.search-input-wrapper').find('i').css('color', '#2563eb');
    }).on('blur', function() {
        if($(this).val() == '') {
            $(this).closest('.search-input-wrapper').find('i').css('color', '#94a3b8');
        }
    });
});

// Function to change number of entries per page
function changePerPage(value) {
    window.location.href = '?pageno=1&per_page=' + value + '&search=<?php echo urlencode($search); ?>';
}

// Confirmation for payment
function confirmPayment(studentName) {
    return confirm('Are you sure you want to process payment for ' + studentName + '?');
}

// Add active class to current page in sidebar
$(document).ready(function() {
    $('.sidebar-menu li').removeClass('active');
    $('a[href="manage-student-fees.php"]').closest('li').addClass('active');
});
</script>

</body>
</html>