<?php
session_start();
include('includes/dbconnection.php');

if(strlen($_SESSION['sturecmsstuid'])==0){
    header('location:index.php');
    exit();
}

// Fetch students and semesters
$students = $dbh->query("SELECT StudentId, RollId, StudentName FROM tblstudent ORDER BY RollId")->fetchAll(PDO::FETCH_ASSOC);
$semesters = $dbh->query("SELECT ID, SemesterName FROM tblsemester ORDER BY ID")->fetchAll(PDO::FETCH_ASSOC);

$resultsTable = ''; // variable to store HTML table

if(isset($_POST['studentID']) && isset($_POST['semesterID'])){
    $studentID = $_POST['studentID'];
    $semesterID = $_POST['semesterID'];

    // Fetch student info
    $stu = $dbh->prepare("SELECT s.*, d.DepartmentName, c.CourseName 
        FROM tblstudent s
        LEFT JOIN tbldepartments d ON s.DepartmentId=d.ID
        LEFT JOIN tblcourse c ON s.CourseId=c.ID
        WHERE s.StudentId=?");
    $stu->execute([$studentID]);
    $student = $stu->fetch(PDO::FETCH_ASSOC);

    // Get semester name
    $semName = '';
    foreach($semesters as $sem){
        if($sem['ID'] == $semesterID){
            $semName = $sem['SemesterName'];
            break;
        }
    }

    // Fetch subjects for student + semester
    $stmt = $dbh->prepare("SELECT sub.SubjectName, r.Marks, r.Grade 
        FROM tblsubjects sub
        LEFT JOIN tblresult r ON r.SubjectID=sub.ID AND r.StudentID=?
        WHERE sub.DepartmentID=? AND sub.CourseID=? AND sub.Year=? AND sub.SemesterID=?");
    $stmt->execute([$studentID, $student['DepartmentId'], $student['CourseId'], $student['Year'], $semesterID]);
    $subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if($subjects){
        $total = 0;
        $count = 0;
        
        // Student Info Card
        $resultsTable .= '<div class="results-card mt-4">';
        $resultsTable .= '<div class="results-header">';
        $resultsTable .= '<i class="fas fa-clipboard-list me-2"></i> Student Result Details';
        $resultsTable .= '</div>';
        $resultsTable .= '<div class="results-body">';

        // Student Info Grid
        $resultsTable .= '<div class="info-grid">';
        $resultsTable .= '<div class="info-item">';
        $resultsTable .= '<span class="info-label">STUDENT NAME</span>';
        $resultsTable .= '<span class="info-value"><i class="fas fa-user"></i> ' . htmlspecialchars($student['StudentName']) . '</span>';
        $resultsTable .= '</div>';
        
        $resultsTable .= '<div class="info-item">';
        $resultsTable .= '<span class="info-label">ROLL NUMBER</span>';
        $resultsTable .= '<span class="info-value"><i class="fas fa-id-card"></i> ' . htmlspecialchars($student['RollId']) . '</span>';
        $resultsTable .= '</div>';
        
        $resultsTable .= '<div class="info-item">';
        $resultsTable .= '<span class="info-label">DEPARTMENT</span>';
        $resultsTable .= '<span class="info-value"><i class="fas fa-building"></i> ' . htmlspecialchars($student['DepartmentName'] ?? 'N/A') . '</span>';
        $resultsTable .= '</div>';
        
        $resultsTable .= '<div class="info-item">';
        $resultsTable .= '<span class="info-label">COURSE</span>';
        $resultsTable .= '<span class="info-value"><i class="fas fa-graduation-cap"></i> ' . htmlspecialchars($student['CourseName'] ?? 'N/A') . '</span>';
        $resultsTable .= '</div>';
        
        $resultsTable .= '<div class="info-item">';
        $resultsTable .= '<span class="info-label">YEAR</span>';
        $resultsTable .= '<span class="info-value"><i class="fas fa-calendar"></i> ' . htmlspecialchars($student['Year']) . '</span>';
        $resultsTable .= '</div>';
        
        $resultsTable .= '<div class="info-item">';
        $resultsTable .= '<span class="info-label">SEMESTER</span>';
        $resultsTable .= '<span class="info-value"><i class="fas fa-book"></i> ' . htmlspecialchars($semName) . '</span>';
        $resultsTable .= '</div>';
        $resultsTable .= '</div>';

        // Subjects Table
        $resultsTable .= '<table class="modern-table">';
        $resultsTable .= '<thead><tr><th>Subject</th><th>Marks</th><th>Grade</th></tr></thead><tbody>';
        
        foreach($subjects as $sub){
            $marks = $sub['Marks'] ? $sub['Marks'] : '-';
            $grade = $sub['Grade'] ? $sub['Grade'] : '-';
            
            $gradeClass = '';
            if($grade == 'A' || $grade == 'A+') $gradeClass = 'grade-A';
            else if($grade == 'B' || $grade == 'B+') $gradeClass = 'grade-B';
            else if($grade == 'C' || $grade == 'C+') $gradeClass = 'grade-C';
            else if($grade == 'D') $gradeClass = 'grade-D';
            else if($grade == 'F') $gradeClass = 'grade-F';
            
            if(is_numeric($marks)){
                $total += $marks;
                $count++;
            }
            
            $resultsTable .= '<tr>';
            $resultsTable .= '<td>' . htmlspecialchars($sub['SubjectName']) . '</td>';
            $resultsTable .= '<td><strong>' . $marks . '</strong></td>';
            $resultsTable .= '<td><span class="grade-badge ' . $gradeClass . '">' . $grade . '</span></td>';
            $resultsTable .= '</tr>';
        }
        
        $average = $count ? round($total/$count, 2) : 0;
        
        $resultsTable .= '</tbody></table>';
        
        // Stats Cards
        $resultsTable .= '<div class="stats-row">';
        $resultsTable .= '<div class="stat-card">';
        $resultsTable .= '<div class="stat-info">';
        $resultsTable .= '<h4>TOTAL MARKS</h4>';
        $resultsTable .= '<h2>' . $total . '</h2>';
        $resultsTable .= '</div>';
        $resultsTable .= '<div class="stat-icon"><i class="fas fa-star"></i></div>';
        $resultsTable .= '</div>';
        
        $resultsTable .= '<div class="stat-card">';
        $resultsTable .= '<div class="stat-info">';
        $resultsTable .= '<h4>AVERAGE</h4>';
        $resultsTable .= '<h2>' . $average . '</h2>';
        $resultsTable .= '</div>';
        $resultsTable .= '<div class="stat-icon"><i class="fas fa-chart-line"></i></div>';
        $resultsTable .= '</div>';
        $resultsTable .= '</div>';
        
        $resultsTable .= '</div></div>';
        
    } else {
        $resultsTable = '<div class="modern-alert mt-4">';
        $resultsTable .= '<i class="fas fa-exclamation-circle"></i>';
        $resultsTable .= '<p>No results found for this student & semester.</p>';
        $resultsTable .= '</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Management System | Manage Student Results</title>

    <!-- Google Fonts - Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap 5 JS -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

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

        /* Selection Card */
        .selection-card {
            background: white;
            border-radius: 24px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            border: 1px solid #e9ecef;
        }
        .selection-card label {
            font-weight: 600;
            color: #475569;
            margin-bottom: 8px;
            font-size: 13px;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .selection-card label i {
            color: #4361ee;
        }
        .search-btn {
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            width: 100%;
        }
        .search-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(67, 97, 238, 0.3);
        }

        /* Results Card */
        .results-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            overflow: hidden;
            border: 1px solid #e9ecef;
        }
        .results-header {
            background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            padding: 20px 30px;
            color: white;
            font-size: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
        }
        .results-body {
            padding: 30px;
        }

        /* Info Grid */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            background: #f8fafc;
            padding: 20px;
            border-radius: 16px;
            margin-bottom: 25px;
        }
        .info-item {
            display: flex;
            flex-direction: column;
        }
        .info-label {
            font-size: 12px;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .info-value {
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .info-value i {
            color: #4361ee;
            width: 20px;
        }

        /* Modern Table */
        .modern-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        .modern-table thead th {
            background: #f8fafc;
            color: #475569;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            padding: 15px 20px;
            border-bottom: 2px solid #e2e8f0;
        }
        .modern-table tbody td {
            padding: 15px 20px;
            border-bottom: 1px solid #e9ecef;
        }

        /* Grade Badge */
        .grade-badge {
            padding: 6px 15px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 12px;
            display: inline-block;
        }
        .grade-A { background: #d1fae5; color: #065f46; }
        .grade-B { background: #dbeafe; color: #1e40af; }
        .grade-C { background: #fed7aa; color: #92400e; }
        .grade-D { background: #fee2e2; color: #991b1b; }
        .grade-F { background: #fecaca; color: #7f1d1d; }

        /* Stats Cards */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        .stat-card {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            padding: 20px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .stat-card:last-child {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }
        .stat-info h4 {
            font-size: 14px;
            opacity: 0.9;
            margin-bottom: 5px;
        }
        .stat-info h2 {
            font-size: 28px;
            font-weight: 700;
            margin: 0;
            color: white;
        }
        .stat-icon {
            font-size: 40px;
            opacity: 0.3;
        }

        /* Alert */
        .modern-alert {
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 16px;
            padding: 40px;
            text-align: center;
            color: #64748b;
        }
        .modern-alert i {
            font-size: 48px;
            color: #94a3b8;
            margin-bottom: 15px;
        }

        /* Select2 Customization */
        .select2-container--default .select2-selection--single {
            height: 48px !important;
            border: 1.5px solid #e2e8f0 !important;
            border-radius: 12px !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 48px !important;
            padding-left: 15px;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 48px !important;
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
            .stats-row {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <script>
        $(document).ready(function() {
            // Initialize Select2 for searchable dropdowns
            $('#studentID, #semesterID').select2({
                placeholder: 'Select an option',
                allowClear: true,
                width: '100%'
            });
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
                        <i class="fas fa-chart-line"></i>
                        Manage Student Results
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Student Results</li>
                        </ol>
                    </nav>
                </div>

                <!-- Selection Card -->
                <div class="selection-card">
                    <form method="post" class="row g-4">
                        <div class="col-md-5">
                            <label><i class="fas fa-user-graduate"></i> SELECT STUDENT</label>
                            <select class="form-select" name="studentID" id="studentID" required>
                                <option value="">Choose Student</option>
                                <?php foreach($students as $stu){ ?>
                                    <option value="<?= $stu['StudentId'] ?>" <?= (isset($_POST['studentID']) && $_POST['studentID']==$stu['StudentId'])?'selected':'' ?>>
                                        <?= $stu['RollId'] ?> - <?= $stu['StudentName'] ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label><i class="fas fa-book-open"></i> SELECT SEMESTER</label>
                            <select class="form-select" name="semesterID" id="semesterID" required>
                                <option value="">Choose Semester</option>
                                <?php foreach($semesters as $sem){ ?>
                                    <option value="<?= $sem['ID'] ?>" <?= (isset($_POST['semesterID']) && $_POST['semesterID']==$sem['ID'])?'selected':'' ?>>
                                        <?= $sem['SemesterName'] ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="search-btn">
                                <i class="fas fa-search"></i> SHOW RESULTS
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Results Display -->
                <?= $resultsTable ?>

                <?php if(!isset($_POST['studentID']) && !isset($resultsTable)){ ?>
                <div class="modern-alert">
                    <i class="fas fa-arrow-up"></i>
                    <p>Please select Student and Semester to view results</p>
                </div>
                <?php } ?>

            </div>

            <!-- Footer -->
            <?php include_once('includes/footer.php'); ?>
        </div>

    </div>
</div>

</body>
</html>