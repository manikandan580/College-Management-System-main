<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(strlen($_SESSION['emplogin'])==0){
    header('location:logout.php');
    exit();
}

// Get student details for report
if(isset($_POST['search']))
{
    $studentId = $_POST['student_id'];
    $fromDate = $_POST['fromdate'];
    $toDate = $_POST['todate'];
}

// AJAX handler for student search
if(isset($_GET['ajax_search']))
{
    $searchTerm = $_GET['term'];
    $sql = "SELECT StudentId, StudentName, RollId, 
                   (SELECT DepartmentName FROM tbldepartments WHERE ID = s.DepartmentId) as DepartmentName,
                   (SELECT CourseName FROM tblcourse WHERE ID = s.CourseId) as CourseName,
                   Year 
            FROM tblstudent s 
            WHERE StudentName LIKE :term 
            OR RollId LIKE :term 
            OR StudentId LIKE :term 
            LIMIT 10";
    $query = $dbh->prepare($sql);
    $query->bindValue(':term', '%'.$searchTerm.'%', PDO::PARAM_STR);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($results);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Attendance Report</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #f4f7fc; }
        .main-panel { margin-left: 280px; margin-top: 70px; padding: 30px; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .filter-section { background: white; padding: 25px; border-radius: 20px; margin-bottom: 25px; }
        .stat-card { padding: 20px; border-radius: 15px; color: white; position: relative; overflow: hidden; }
        .stat-present { background: linear-gradient(135deg, #28a745, #20c997); }
        .stat-absent { background: linear-gradient(135deg, #dc3545, #e74c3c); }
        .stat-leave { background: linear-gradient(135deg, #ffc107, #fd7e14); }
        .stat-total { background: linear-gradient(135deg, #17a2b8, #00bcd4); }
        
        /* Search Section */
        .search-section {
            background: linear-gradient(135deg, #667eea, #764ba2);
            padding: 30px;
            border-radius: 20px;
            color: white;
            margin-bottom: 25px;
        }
        
        .search-label {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }
        
        .search-input-group {
            position: relative;
            display: flex;
            align-items: center;
        }
        
        .search-input {
            flex: 1;
            padding: 15px 20px;
            border: none;
            border-radius: 15px 0 0 15px;
            font-size: 16px;
            outline: none;
        }
        
        .search-btn {
            padding: 15px 30px;
            background: #2c3e50;
            color: white;
            border: none;
            border-radius: 0 15px 15px 0;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }
        
        .search-btn:hover {
            background: #1e2b37;
        }
        
        .search-results {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border-radius: 0 0 15px 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            z-index: 1000;
            max-height: 300px;
            overflow-y: auto;
            display: none;
        }
        
        .search-result-item {
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
            transition: 0.3s;
        }
        
        .search-result-item:hover {
            background: #f8f9fa;
        }
        
        .result-name {
            font-weight: 600;
            color: #2c3e50;
        }
        
        .result-details {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
        
        .result-details span {
            margin-right: 15px;
        }
        
        /* Quick Registration Section */
        .quick-reg-section {
            background: white;
            padding: 20px;
            border-radius: 15px;
            margin-top: 20px;
            border: 2px dashed #667eea;
        }
        
        .reg-input-group {
            display: flex;
            gap: 10px;
        }
        
        .reg-input {
            flex: 1;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 14px;
        }
        
        .reg-input:focus {
            border-color: #667eea;
            outline: none;
        }
        
        .reg-btn {
            padding: 12px 25px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }
        
        .reg-btn:hover {
            background: #5a67d8;
        }
        
        /* Student Info Badge */
        .student-badge {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            gap: 20px;
            border-left: 5px solid #667eea;
        }
        
        .student-avatar {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            font-weight: 700;
        }
        
        .student-info h4 {
            margin: 0 0 5px 0;
            color: #2c3e50;
        }
        
        .student-info p {
            margin: 0;
            color: #666;
            font-size: 13px;
        }
        
        .student-info p i {
            width: 20px;
            color: #667eea;
        }
        
        /* jQuery UI Autocomplete customization */
        .ui-autocomplete {
            max-height: 300px;
            overflow-y: auto;
            overflow-x: hidden;
            border-radius: 10px;
            font-family: 'Inter', sans-serif;
        }
        
        .ui-menu-item {
            padding: 10px 15px;
            border-bottom: 1px solid #eee;
        }
        
        .ui-menu-item:last-child {
            border-bottom: none;
        }
        
        .ui-state-active {
            background: #667eea !important;
            color: white !important;
            border: none !important;
        }
    </style>
</head>
<body>
    <?php include_once('includes/header.php'); ?>
    <?php include_once('includes/sidebar.php'); ?>

    <div class="main-panel">
        <div class="container-fluid">
            
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-chart-bar text-primary me-2"></i> Attendance Report</h2>
            </div>

            <!-- Advanced Search Section -->
            <div class="search-section">
                <div class="row">
                    <div class="col-md-8">
                        <div class="search-label">
                            <i class="fas fa-search me-2"></i>Search Student by Name, Roll Number, or Registration ID
                        </div>
                        <div class="search-input-group">
                            <input type="text" id="studentSearch" class="search-input" 
                                   placeholder="Type student name, roll number (e.g., John, 2021001, STU001)...">
                            <button class="search-btn" onclick="searchStudent()">
                                <i class="fas fa-search me-2"></i>Search
                            </button>
                            <div id="searchResults" class="search-results"></div>
                        </div>
                        <div class="quick-reg-section">
                            <div class="row align-items-center">
                                <div class="col-md-4">
                                    <strong><i class="fas fa-qrcode me-2"></i>Quick Registration No:</strong>
                                </div>
                                <div class="col-md-8">
                                    <div class="reg-input-group">
                                        <input type="text" id="regNo" class="reg-input" 
                                               placeholder="Enter Registration Number (e.g., REG2021001)">
                                        <button class="reg-btn" onclick="searchByRegNo()">
                                            <i class="fas fa-arrow-right me-2"></i>Go
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-end">
                            <i class="fas fa-users fa-4x opacity-50"></i>
                            <p class="mt-2">Find any student instantly</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="filter-section">
                <form method="post" id="reportForm">
                    <input type="hidden" name="student_id" id="selectedStudentId" 
                           value="<?php echo isset($_POST['student_id']) ? $_POST['student_id'] : ''; ?>">
                    
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label fw-bold">
                                <i class="fas fa-user-graduate me-2"></i>Selected Student
                            </label>
                            <div class="form-control bg-light" id="selectedStudentDisplay" style="height: auto; min-height: 38px;">
                                <?php 
                                if(isset($_POST['student_id']) && !empty($_POST['student_id'])){
                                    $stuSql = "SELECT StudentName, RollId FROM tblstudent WHERE StudentId = :sid";
                                    $stuQuery = $dbh->prepare($stuSql);
                                    $stuQuery->bindParam(':sid', $_POST['student_id'], PDO::PARAM_STR);
                                    $stuQuery->execute();
                                    $stu = $stuQuery->fetch(PDO::FETCH_OBJ);
                                    if($stu){
                                        echo $stu->StudentName . ' (' . $stu->RollId . ')';
                                    }
                                } else {
                                    echo '<span class="text-muted">No student selected</span>';
                                }
                                ?>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label fw-bold"><i class="fas fa-calendar-alt me-2"></i>From Date</label>
                            <input type="date" name="fromdate" class="form-control" 
                                   value="<?php echo isset($_POST['fromdate']) ? $_POST['fromdate'] : date('Y-m-01'); ?>" required>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label fw-bold"><i class="fas fa-calendar-alt me-2"></i>To Date</label>
                            <input type="date" name="todate" class="form-control" 
                                   value="<?php echo isset($_POST['todate']) ? $_POST['todate'] : date('Y-m-d'); ?>" required>
                        </div>

                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" name="search" class="btn btn-primary w-100" id="generateBtn" <?php echo (!isset($_POST['student_id']) || empty($_POST['student_id'])) ? 'disabled' : ''; ?>>
                                <i class="fas fa-chart-line me-2"></i>Generate Report
                            </button>
                        </div>

                        <div class="col-md-3 d-flex align-items-end">
                            <?php if(isset($_POST['search']) && isset($_POST['student_id']) && !empty($_POST['student_id'])) { ?>
                            <button type="button" class="btn btn-success w-100" onclick="window.print()">
                                <i class="fas fa-print me-2"></i>Print Report
                            </button>
                            <button type="button" class="btn btn-info w-100 ms-2" onclick="exportToPDF()">
                                <i class="fas fa-file-pdf me-2"></i>PDF
                            </button>
                            <?php } ?>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Quick Stats for Selected Student (if any) -->
            <?php if(isset($_POST['student_id']) && !empty($_POST['student_id'])): ?>
            <?php
            $quickStatsSql = "SELECT 
                                COUNT(*) as total,
                                SUM(CASE WHEN Status='P' THEN 1 ELSE 0 END) as present,
                                SUM(CASE WHEN Status='A' THEN 1 ELSE 0 END) as absent,
                                SUM(CASE WHEN Status='L' THEN 1 ELSE 0 END) as leavedays
                              FROM tblattendance 
                              WHERE StudentId = :sid";
            $quickStatsQuery = $dbh->prepare($quickStatsSql);
            $quickStatsQuery->bindParam(':sid', $_POST['student_id'], PDO::PARAM_STR);
            $quickStatsQuery->execute();
            $quickStats = $quickStatsQuery->fetch(PDO::FETCH_OBJ);
            ?>
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="student-badge">
                        <div class="student-avatar">
                            <?php 
                            $stuSql = "SELECT StudentName FROM tblstudent WHERE StudentId = :sid";
                            $stuQuery = $dbh->prepare($stuSql);
                            $stuQuery->bindParam(':sid', $_POST['student_id'], PDO::PARAM_STR);
                            $stuQuery->execute();
                            $stu = $stuQuery->fetch(PDO::FETCH_OBJ);
                            if($stu){
                                echo strtoupper(substr($stu->StudentName, 0, 2));
                            }
                            ?>
                        </div>
                        <div class="student-info">
                            <h4>Quick Stats</h4>
                            <p><i class="fas fa-calendar-check"></i> Total: <?php echo $quickStats->total ?? 0; ?> days</p>
                            <p><i class="fas fa-check-circle text-success"></i> Present: <?php echo $quickStats->present ?? 0; ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <?php
            if(isset($_POST['search']) && isset($_POST['student_id']) && !empty($_POST['student_id']))
            {
                $studentId = $_POST['student_id'];
                $fromDate = $_POST['fromdate'];
                $toDate = $_POST['todate'];

                // Get student details
                $studentSql = "SELECT s.*, d.DepartmentName, c.CourseName 
                              FROM tblstudent s
                              JOIN tbldepartments d ON s.DepartmentId = d.ID
                              JOIN tblcourse c ON s.CourseId = c.ID
                              WHERE s.StudentId = :sid";
                $studentQuery = $dbh->prepare($studentSql);
                $studentQuery->bindParam(':sid',$studentId,PDO::PARAM_STR);
                $studentQuery->execute();
                $student = $studentQuery->fetch(PDO::FETCH_OBJ);

                if($student)
                {
                    // Get attendance records
                    $attSql = "SELECT a.*, e.FirstName, e.LastName 
                              FROM tblattendance a
                              JOIN tblemployees e ON a.StaffId = e.id
                              WHERE a.StudentId = :sid 
                              AND a.AttendanceDate BETWEEN :fromdate AND :todate
                              ORDER BY a.AttendanceDate DESC";
                    $attQuery = $dbh->prepare($attSql);
                    $attQuery->bindParam(':sid',$studentId,PDO::PARAM_STR);
                    $attQuery->bindParam(':fromdate',$fromDate,PDO::PARAM_STR);
                    $attQuery->bindParam(':todate',$toDate,PDO::PARAM_STR);
                    $attQuery->execute();
                    $attendance = $attQuery->fetchAll(PDO::FETCH_OBJ);

                    // Calculate totals
                    $totalDays = $attQuery->rowCount();
                    $present = 0;
                    $absent = 0;
                    $leave = 0;

                    foreach($attendance as $att){
                        if($att->Status == 'P') $present++;
                        elseif($att->Status == 'A') $absent++;
                        else $leave++;
                    }

                    $percentage = ($totalDays > 0) ? round(($present / $totalDays) * 100, 2) : 0;
            ?>

            <!-- Student Info Card -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h4 class="mb-3"><?php echo $student->StudentName; ?></h4>
                            <div class="row">
                                <div class="col-md-3"><strong>Roll No:</strong> <?php echo $student->RollId; ?></div>
                                <div class="col-md-3"><strong>Reg ID:</strong> <?php echo $student->StudentId; ?></div>
                                <div class="col-md-3"><strong>Department:</strong> <?php echo $student->DepartmentName; ?></div>
                                <div class="col-md-3"><strong>Course:</strong> <?php echo $student->CourseName; ?></div>
                                <div class="col-md-3"><strong>Year:</strong> <?php echo $student->Year; ?></div>
                            </div>
                        </div>
                        <div class="col-md-4 text-end">
                            <h2 class="text-primary"><?php echo $percentage; ?>%</h2>
                            <p>Attendance Percentage</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="stat-card stat-total">
                        <h2><?php echo $totalDays; ?></h2>
                        <p>Total Days</p>
                        <i class="fas fa-calendar fa-2x position-absolute" style="right: 20px; top: 20px; opacity: 0.3;"></i>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card stat-present">
                        <h2><?php echo $present; ?></h2>
                        <p>Present Days</p>
                        <i class="fas fa-check-circle fa-2x position-absolute" style="right: 20px; top: 20px; opacity: 0.3;"></i>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card stat-absent">
                        <h2><?php echo $absent; ?></h2>
                        <p>Absent Days</p>
                        <i class="fas fa-times-circle fa-2x position-absolute" style="right: 20px; top: 20px; opacity: 0.3;"></i>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card stat-leave">
                        <h2><?php echo $leave; ?></h2>
                        <p>Leave Days</p>
                        <i class="fas fa-clock fa-2x position-absolute" style="right: 20px; top: 20px; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>

            <!-- Attendance Details Table -->
            <div class="card">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-list-alt me-2 text-primary"></i>
                        Attendance Details (<?php echo date('d-m-Y', strtotime($fromDate)); ?> to <?php echo date('d-m-Y', strtotime($toDate)); ?>)
                    </h5>
                    <span class="badge bg-primary p-2">Total Records: <?php echo $totalDays; ?></span>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Date</th>
                                    <th>Day</th>
                                    <th>Status</th>
                                    <th>Marked By</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $cnt = 1;
                                foreach($attendance as $att){ 
                                    $dayName = date('l', strtotime($att->AttendanceDate));
                                ?>
                                <tr>
                                    <td><?php echo $cnt++; ?></td>
                                    <td><?php echo date('d-m-Y', strtotime($att->AttendanceDate)); ?></td>
                                    <td><?php echo $dayName; ?></td>
                                    <td>
                                        <?php if($att->Status == 'P') { ?>
                                            <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Present</span>
                                        <?php } elseif($att->Status == 'A') { ?>
                                            <span class="badge bg-danger"><i class="fas fa-times-circle me-1"></i>Absent</span>
                                        <?php } else { ?>
                                            <span class="badge bg-warning"><i class="fas fa-clock me-1"></i>Leave</span>
                                        <?php } ?>
                                    </td>
                                    <td><i class="fas fa-user-circle me-1"></i><?php echo $att->FirstName; ?> <?php echo $att->LastName; ?></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <?php
                } else {
                    echo "<div class='alert alert-danger'>Student not found!</div>";
                }
            }
            ?>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Autocomplete for student search
            $("#studentSearch").autocomplete({
                source: function(request, response) {
                    $.ajax({
                        url: window.location.href,
                        dataType: "json",
                        data: {
                            ajax_search: true,
                            term: request.term
                        },
                        success: function(data) {
                            response($.map(data, function(item) {
                                return {
                                    label: item.StudentName + " (" + item.RollId + ")",
                                    value: item.StudentName,
                                    id: item.StudentId,
                                    roll: item.RollId,
                                    dept: item.DepartmentName,
                                    course: item.CourseName,
                                    year: item.Year
                                };
                            }));
                        }
                    });
                },
                minLength: 2,
                select: function(event, ui) {
                    selectStudent(ui.item.id, ui.item.label);
                    return false;
                }
            }).autocomplete("instance")._renderItem = function(ul, item) {
                return $("<li>").append(
                    "<div class='p-2'>" +
                        "<strong>" + item.label + "</strong><br>" +
                        "<small class='text-muted'>" + item.dept + " | " + item.course + " | Year " + item.year + "</small>" +
                    "</div>"
                ).appendTo(ul);
            };
        });

        // Function to select student
        function selectStudent(studentId, displayName) {
            document.getElementById('selectedStudentId').value = studentId;
            document.getElementById('selectedStudentDisplay').innerHTML = displayName;
            document.getElementById('generateBtn').disabled = false;
            
            // Hide search results
            document.getElementById('searchResults').style.display = 'none';
            
            // Optional: Auto-submit form
            // document.getElementById('reportForm').submit();
        }

        // Search by registration number
        function searchByRegNo() {
            var regNo = document.getElementById('regNo').value.trim();
            if(regNo === '') {
                alert('Please enter a registration number');
                return;
            }
            
            // AJAX search by registration number
            $.ajax({
                url: window.location.href,
                dataType: "json",
                data: {
                    ajax_search: true,
                    term: regNo
                },
                success: function(data) {
                    if(data.length > 0) {
                        selectStudent(data[0].StudentId, data[0].StudentName + " (" + data[0].RollId + ")");
                    } else {
                        alert('No student found with this registration number');
                    }
                }
            });
        }

        // Search function
        function searchStudent() {
            var searchTerm = document.getElementById('studentSearch').value;
            if(searchTerm.length < 2) {
                alert('Please enter at least 2 characters');
                return;
            }
            
            // Show loading
            document.getElementById('searchResults').style.display = 'block';
            document.getElementById('searchResults').innerHTML = '<div class="p-3 text-center">Searching...</div>';
            
            // AJAX search
            $.ajax({
                url: window.location.href,
                dataType: "json",
                data: {
                    ajax_search: true,
                    term: searchTerm
                },
                success: function(data) {
                    if(data.length > 0) {
                        var html = '';
                        data.forEach(function(item) {
                            html += '<div class="search-result-item" onclick="selectStudent(\'' + item.StudentId + '\', \'' + item.StudentName + ' (' + item.RollId + ')\')">';
                            html += '<div class="result-name">' + item.StudentName + ' (' + item.RollId + ')</div>';
                            html += '<div class="result-details">';
                            html += '<span><i class="fas fa-building me-1"></i>' + item.DepartmentName + '</span>';
                            html += '<span><i class="fas fa-book me-1"></i>' + item.CourseName + '</span>';
                            html += '<span><i class="fas fa-calendar me-1"></i>Year ' + item.Year + '</span>';
                            html += '</div></div>';
                        });
                        document.getElementById('searchResults').innerHTML = html;
                    } else {
                        document.getElementById('searchResults').innerHTML = '<div class="p-3 text-center text-muted">No students found</div>';
                    }
                }
            });
        }

        // Hide search results when clicking outside
        document.addEventListener('click', function(event) {
            var searchBox = document.getElementById('studentSearch');
            var results = document.getElementById('searchResults');
            if(event.target !== searchBox && !results.contains(event.target)) {
                results.style.display = 'none';
            }
        });

        // Show results when focusing on search box
        document.getElementById('studentSearch').addEventListener('focus', function() {
            if(this.value.length >= 2) {
                document.getElementById('searchResults').style.display = 'block';
            }
        });

        // Export to PDF function
        function exportToPDF() {
            window.print(); // Simple print for now, can be enhanced with jsPDF
        }

        // Enter key in reg number field
        document.getElementById('regNo').addEventListener('keypress', function(e) {
            if(e.key === 'Enter') {
                searchByRegNo();
            }
        });
    </script>
</body>
</html>