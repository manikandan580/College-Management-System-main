<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(strlen($_SESSION['emplogin'])==0){
    header('location:logout.php');
    exit();
}

$staffid = $_SESSION['emplogin'];

// Get staff details
$staffSql = "SELECT * FROM tblemployees WHERE id=:staffid";
$staffQuery = $dbh->prepare($staffSql);
$staffQuery->bindParam(':staffid',$staffid,PDO::PARAM_STR);
$staffQuery->execute();
$staffDetails = $staffQuery->fetch(PDO::FETCH_OBJ);

// Save Attendance
if(isset($_POST['save']))
{
    $date = $_POST['date'];
    $department = $_POST['department'];
    $course = $_POST['course'];
    $year = $_POST['year'];
    $staff_id = $_POST['staff_id'];
    
    $successCount = 0;
    $updateCount = 0;

    foreach($_POST['status'] as $studentid => $status)
    {
        // Check if attendance already exists
        $check = $dbh->prepare("SELECT ID FROM tblattendance 
                                WHERE StudentId=:sid AND AttendanceDate=:date");
        $check->bindParam(':sid',$studentid,PDO::PARAM_STR);
        $check->bindParam(':date',$date,PDO::PARAM_STR);
        $check->execute();

        if($check->rowCount()==0)
        {
            // Insert new attendance
            $sql="INSERT INTO tblattendance(StudentId,AttendanceDate,Status,StaffId,DepartmentId,CourseId,Year)
                  VALUES(:sid,:date,:status,:staffid,:dept,:course,:year)";
            $query=$dbh->prepare($sql);
            $query->bindParam(':sid',$studentid,PDO::PARAM_STR);
            $query->bindParam(':date',$date,PDO::PARAM_STR);
            $query->bindParam(':status',$status,PDO::PARAM_STR);
            $query->bindParam(':staffid',$staff_id,PDO::PARAM_STR);
            $query->bindParam(':dept',$department,PDO::PARAM_STR);
            $query->bindParam(':course',$course,PDO::PARAM_STR);
            $query->bindParam(':year',$year,PDO::PARAM_STR);
            
            if($query->execute()){
                $successCount++;
            }
        } else {
            // Update existing attendance
            $sql="UPDATE tblattendance SET Status=:status, StaffId=:staffid 
                  WHERE StudentId=:sid AND AttendanceDate=:date";
            $query=$dbh->prepare($sql);
            $query->bindParam(':sid',$studentid,PDO::PARAM_STR);
            $query->bindParam(':date',$date,PDO::PARAM_STR);
            $query->bindParam(':status',$status,PDO::PARAM_STR);
            $query->bindParam(':staffid',$staff_id,PDO::PARAM_STR);
            
            if($query->execute()){
                $updateCount++;
            }
        }
    }

    echo "<script>alert('Attendance Saved Successfully! New: $successCount, Updated: $updateCount');</script>";
}

$today = date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Mark Attendance</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #f4f7fc; }
        .main-panel { margin-left: 280px; margin-top: 70px; padding: 30px; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .btn-primary { background: linear-gradient(135deg, #667eea, #764ba2); border: none; border-radius: 12px; padding: 12px 25px; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(102,126,234,0.3); }
        .table th { background: #f8f9fa; color: #2c3e50; font-weight: 600; }
        .status-badge { padding: 8px 15px; border-radius: 50px; font-weight: 600; }
        .present { background: #d4edda; color: #155724; }
        .absent { background: #f8d7da; color: #721c24; }
        .leave { background: #fff3cd; color: #856404; }
        .search-box { border-radius: 50px; border: 2px solid #e0e0e0; padding: 10px 20px; width: 300px; }
        .filter-section { background: white; padding: 25px; border-radius: 20px; margin-bottom: 25px; }
    </style>
</head>
<body>
    <?php include_once('includes/header.php'); ?>
    <?php include_once('includes/sidebar.php'); ?>

    <div class="main-panel">
        <div class="container-fluid">
            
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-calendar-check text-primary me-2"></i> Mark Attendance</h2>
                <div>
                    <span class="badge bg-primary p-3">
                        <i class="fas fa-user me-2"></i>Marking by: <?php echo $staffDetails->FirstName; ?>
                    </span>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="filter-section">
                <form method="post" id="filterForm">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label fw-bold">🏢 Department</label>
                            <select name="department" class="form-select" required>
                                <option value="">Select Department</option>
                                <?php
                                $sql="SELECT * FROM tbldepartments";
                                $query=$dbh->prepare($sql);
                                $query->execute();
                                $result=$query->fetchAll(PDO::FETCH_OBJ);
                                foreach($result as $row){
                                    $selected = (isset($_POST['department']) && $_POST['department']==$row->ID) ? 'selected' : '';
                                ?>
                                <option value="<?php echo $row->ID;?>" <?php echo $selected; ?>>
                                    <?php echo $row->DepartmentName;?>
                                </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold">📚 Course</label>
                            <select name="course" class="form-select" required>
                                <option value="">Select Course</option>
                                <?php
                                $sql="SELECT * FROM tblcourse";
                                $query=$dbh->prepare($sql);
                                $query->execute();
                                $result=$query->fetchAll(PDO::FETCH_OBJ);
                                foreach($result as $row){
                                    $selected = (isset($_POST['course']) && $_POST['course']==$row->ID) ? 'selected' : '';
                                ?>
                                <option value="<?php echo $row->ID;?>" <?php echo $selected; ?>>
                                    <?php echo $row->CourseName;?>
                                </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label fw-bold">📅 Year</label>
                            <select name="year" class="form-select" required>
                                <option value="">Select</option>
                                <?php for($i=1; $i<=4; $i++): 
                                    $selected = (isset($_POST['year']) && $_POST['year']==$i) ? 'selected' : '';
                                ?>
                                <option value="<?php echo $i; ?>" <?php echo $selected; ?>>
                                    <?php echo $i; ?><?php echo ($i==1)?'st':(($i==2)?'nd':(($i==3)?'rd':'th')); ?> Year
                                </option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label fw-bold">📆 Date</label>
                            <input type="date" name="date" class="form-control" 
                                   value="<?php echo isset($_POST['date']) ? $_POST['date'] : $today; ?>" 
                                   max="<?php echo $today; ?>" required>
                        </div>

                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" name="load" class="btn btn-primary w-100">
                                <i class="fas fa-search me-2"></i>Load Students
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <?php
            if(isset($_POST['load']) || isset($_POST['save']))
            {
                $dept = $_POST['department'];
                $course = $_POST['course'];
                $year = $_POST['year'];
                $selectedDate = $_POST['date'];

                // Get Department and Course names
                $deptSql = "SELECT DepartmentName FROM tbldepartments WHERE ID=:dept";
                $deptQuery = $dbh->prepare($deptSql);
                $deptQuery->bindParam(':dept',$dept,PDO::PARAM_STR);
                $deptQuery->execute();
                $deptName = $deptQuery->fetch(PDO::FETCH_OBJ);

                $courseSql = "SELECT CourseName FROM tblcourse WHERE ID=:course";
                $courseQuery = $dbh->prepare($courseSql);
                $courseQuery->bindParam(':course',$course,PDO::PARAM_STR);
                $courseQuery->execute();
                $courseName = $courseQuery->fetch(PDO::FETCH_OBJ);

                // Get Students
                $sql = "SELECT * FROM tblstudent 
                        WHERE DepartmentId=:dept 
                        AND CourseId=:course 
                        AND Year=:year 
                        ORDER BY RollId ASC";
                $query = $dbh->prepare($sql);
                $query->bindParam(':dept',$dept,PDO::PARAM_STR);
                $query->bindParam(':course',$course,PDO::PARAM_STR);
                $query->bindParam(':year',$year,PDO::PARAM_STR);
                $query->execute();
                $result = $query->fetchAll(PDO::FETCH_OBJ);

                if($query->rowCount() > 0){
            ?>

            <!-- Info Bar -->
            <div class="alert alert-info d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-info-circle me-2"></i>
                    <strong><?php echo $deptName->DepartmentName; ?></strong> - 
                    <strong><?php echo $courseName->CourseName; ?></strong> - 
                    <strong><?php echo $year; ?><?php echo ($year==1)?'st':(($year==2)?'nd':(($year==3)?'rd':'th')); ?> Year</strong>
                    <br>Date: <strong><?php echo date('d-m-Y', strtotime($selectedDate)); ?></strong>
                </div>
                <div>
                    <span class="badge bg-primary p-2">Total Students: <?php echo $query->rowCount(); ?></span>
                </div>
            </div>

            <!-- Attendance Form -->
            <form method="post" id="attendanceForm">
                <input type="hidden" name="department" value="<?php echo $dept; ?>">
                <input type="hidden" name="course" value="<?php echo $course; ?>">
                <input type="hidden" name="year" value="<?php echo $year; ?>">
                <input type="hidden" name="date" value="<?php echo $selectedDate; ?>">
                <input type="hidden" name="staff_id" value="<?php echo $staffid; ?>">

                <div class="card">
                    <div class="card-body">
                        <!-- Search Box -->
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
                                    <input type="text" id="studentSearch" class="form-control" 
                                           placeholder="Search by name or roll number...">
                                </div>
                            </div>
                            <div class="col-md-8 text-end">
                                <button type="button" class="btn btn-outline-success me-2" onclick="markAllPresent()">
                                    <i class="fas fa-check-circle"></i> All Present
                                </button>
                                <button type="button" class="btn btn-outline-danger me-2" onclick="markAllAbsent()">
                                    <i class="fas fa-times-circle"></i> All Absent
                                </button>
                                <button type="button" class="btn btn-outline-warning" onclick="markAllLeave()">
                                    <i class="fas fa-clock"></i> All Leave
                                </button>
                            </div>
                        </div>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table table-hover" id="studentTable">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Roll No</th>
                                        <th>Student Name</th>
                                        <th>Father's Name</th>
                                        <th>Contact</th>
                                        <th class="text-center">Present</th>
                                        <th class="text-center">Absent</th>
                                        <th class="text-center">Leave</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $count = 1;
                                    foreach($result as $row){ 
                                        // Check existing attendance
                                        $checkSql = "SELECT Status FROM tblattendance 
                                                    WHERE StudentId=:sid AND AttendanceDate=:date";
                                        $checkQuery = $dbh->prepare($checkSql);
                                        $checkQuery->bindParam(':sid',$row->StudentId,PDO::PARAM_STR);
                                        $checkQuery->bindParam(':date',$selectedDate,PDO::PARAM_STR);
                                        $checkQuery->execute();
                                        $existing = $checkQuery->fetch(PDO::FETCH_OBJ);
                                        
                                        $presentChecked = ($existing && $existing->Status=='P') ? 'checked' : '';
                                        $absentChecked = ($existing && $existing->Status=='A') ? 'checked' : '';
                                        $leaveChecked = ($existing && $existing->Status=='L') ? 'checked' : '';
                                    ?>
                                    <tr class="student-row">
                                        <td><?php echo $count++; ?></td>
                                        <td><strong><?php echo $row->RollId; ?></strong></td>
                                        <td><?php echo $row->StudentName; ?></td>
                                        <td><?php echo $row->FatherName; ?></td>
                                        <td><?php echo $row->Contact; ?></td>
                                        <td class="text-center">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input present-radio" type="radio" 
                                                       name="status[<?php echo $row->StudentId; ?>]" 
                                                       value="P" <?php echo $presentChecked; ?> required>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input absent-radio" type="radio" 
                                                       name="status[<?php echo $row->StudentId; ?>]" 
                                                       value="A" <?php echo $absentChecked; ?>>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input leave-radio" type="radio" 
                                                       name="status[<?php echo $row->StudentId; ?>]" 
                                                       value="L" <?php echo $leaveChecked; ?>>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Summary and Save -->
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="d-flex gap-3">
                                    <div class="p-3 bg-success text-white rounded">
                                        <i class="fas fa-user-check"></i> Present: <span id="presentCount">0</span>
                                    </div>
                                    <div class="p-3 bg-danger text-white rounded">
                                        <i class="fas fa-user-times"></i> Absent: <span id="absentCount">0</span>
                                    </div>
                                    <div class="p-3 bg-warning text-white rounded">
                                        <i class="fas fa-clock"></i> Leave: <span id="leaveCount">0</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 text-end">
                                <button type="submit" name="save" class="btn btn-primary btn-lg" onclick="return confirmSave()">
                                    <i class="fas fa-save me-2"></i>Save Attendance
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <?php
                } else {
                    echo "<div class='alert alert-warning text-center p-5'>
                            <i class='fas fa-exclamation-triangle fa-3x mb-3'></i>
                            <h4>No Students Found</h4>
                            <p>No students match the selected criteria.</p>
                          </div>";
                }
            }
            ?>
        </div>
    </div>

    <script>
        // Search functionality
        document.getElementById('studentSearch').addEventListener('keyup', function() {
            let searchText = this.value.toLowerCase();
            let rows = document.querySelectorAll('.student-row');
            
            rows.forEach(row => {
                let text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchText) ? '' : 'none';
            });
        });

        // Mark all present
        function markAllPresent() {
            document.querySelectorAll('.present-radio').forEach(radio => radio.checked = true);
            updateSummary();
        }

        // Mark all absent
        function markAllAbsent() {
            document.querySelectorAll('.absent-radio').forEach(radio => radio.checked = true);
            updateSummary();
        }

        // Mark all leave
        function markAllLeave() {
            document.querySelectorAll('.leave-radio').forEach(radio => radio.checked = true);
            updateSummary();
        }

        // Update summary counts
        function updateSummary() {
            let present = document.querySelectorAll('.present-radio:checked').length;
            let absent = document.querySelectorAll('.absent-radio:checked').length;
            let leave = document.querySelectorAll('.leave-radio:checked').length;
            
            document.getElementById('presentCount').textContent = present;
            document.getElementById('absentCount').textContent = absent;
            document.getElementById('leaveCount').textContent = leave;
        }

        // Confirm save
        function confirmSave() {
            return confirm('Are you sure you want to save attendance?');
        }

        // Auto update summary on radio change
        document.querySelectorAll('input[type=radio]').forEach(radio => {
            radio.addEventListener('change', updateSummary);
        });

        // Initialize summary
        updateSummary();
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>