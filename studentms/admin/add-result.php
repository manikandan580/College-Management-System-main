<?php
session_start();
include('includes/dbconnection.php');

if(strlen($_SESSION['sturecmsaid'])==0){
    header('location:index.php');
    exit();
}

// Fetch students and semesters
$students = $dbh->query("SELECT StudentId, RollId, StudentName FROM tblstudent ORDER BY RollId")->fetchAll(PDO::FETCH_ASSOC);
$semesters = $dbh->query("SELECT ID, SemesterName FROM tblsemester ORDER BY ID")->fetchAll(PDO::FETCH_ASSOC);

// Save results
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action']=='save_results'){
    $studentID = $_POST['studentID'];
    $semesterID = $_POST['semesterID'];

    $stu = $dbh->prepare("SELECT * FROM tblstudent WHERE StudentId=?");
    $stu->execute([$studentID]);
    $student = $stu->fetch(PDO::FETCH_ASSOC);

    $stmt = $dbh->prepare("SELECT * FROM tblsubjects 
        WHERE DepartmentID=? AND CourseID=? AND Year=? AND SemesterID=?");
    $stmt->execute([$student['DepartmentId'], $student['CourseId'], $student['Year'], $semesterID]);
    $subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach($subjects as $sub){
        $marks = $_POST['marks_'.$sub['ID']];
        $grade = $_POST['grade_'.$sub['ID']];

        // Check existing
        $check = $dbh->prepare("SELECT * FROM tblresult WHERE StudentId=? AND SubjectID=?");
        $check->execute([$studentID, $sub['ID']]);
        if($check->rowCount() > 0){
            $update = $dbh->prepare("UPDATE tblresult SET Marks=?, Grade=? WHERE StudentId=? AND SubjectID=?");
            $update->execute([$marks, $grade, $studentID, $sub['ID']]);
        } else {
            $insert = $dbh->prepare("INSERT INTO tblresult (StudentId, SubjectID, Marks, Grade) VALUES (?,?,?,?)");
            $insert->execute([$studentID, $sub['ID'], $marks, $grade]);
        }
    }
    echo "✅ Results saved successfully!";
    exit;
}

// Fetch subjects + existing results dynamically
if(isset($_POST['action']) && $_POST['action']=='fetch_subjects'){
    $studentID = $_POST['studentID'];
    $semesterID = $_POST['semesterID'];

    $stu = $dbh->prepare("SELECT s.*, d.DepartmentName, c.CourseName 
        FROM tblstudent s
        LEFT JOIN tbldepartments d ON s.DepartmentId = d.ID
        LEFT JOIN tblcourse c ON s.CourseId = c.ID
        WHERE s.StudentId=?");
    $stu->execute([$studentID]);
    $student = $stu->fetch(PDO::FETCH_ASSOC);

    if(!$student){
        echo '<div class="alert alert-danger mt-3">❌ Student not found!</div>';
        exit;
    }

    // Get Semester Name
    $semQuery = $dbh->prepare("SELECT SemesterName FROM tblsemester WHERE ID=?");
    $semQuery->execute([$semesterID]);
    $semester = $semQuery->fetch(PDO::FETCH_ASSOC);

    $stmt = $dbh->prepare("SELECT * FROM tblsubjects 
        WHERE DepartmentID=? AND CourseID=? AND Year=? AND SemesterID=?
        ORDER BY SubjectName");
    $stmt->execute([$student['DepartmentId'], $student['CourseId'], $student['Year'], $semesterID]);
    $subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if($subjects){
        // Student Info Card
        echo '<div class="student-info-card">';
        echo '<div class="info-header">';
        echo '<i class="fas fa-user-graduate me-2"></i> Student Information';
        echo '</div>';
        echo '<div class="info-body">';
        echo '<div class="info-grid">';
        echo '<div class="info-item"><span class="info-label">Student Name</span><span class="info-value">'.htmlspecialchars($student['StudentName']).'</span></div>';
        echo '<div class="info-item"><span class="info-label">Roll No</span><span class="info-value">'.htmlspecialchars($student['RollId']).'</span></div>';
        echo '<div class="info-item"><span class="info-label">Department</span><span class="info-value">'.htmlspecialchars($student['DepartmentName'] ?? 'N/A').'</span></div>';
        echo '<div class="info-item"><span class="info-label">Course</span><span class="info-value">'.htmlspecialchars($student['CourseName'] ?? 'N/A').'</span></div>';
        echo '<div class="info-item"><span class="info-label">Year</span><span class="info-value">'.htmlspecialchars($student['Year']).'</span></div>';
        echo '<div class="info-item"><span class="info-label">Semester</span><span class="info-value">'.htmlspecialchars($semester['SemesterName']).'</span></div>';
        echo '</div>';
        echo '</div>';
        echo '</div>';

        // Marks Entry Card
        echo '<div class="marks-card">';
        echo '<div class="marks-header">';
        echo '<i class="fas fa-pen-alt me-2"></i> Enter Marks & Grades';
        echo '</div>';
        echo '<div class="marks-body">';
        
        foreach($subjects as $sub){
            $res = $dbh->prepare("SELECT * FROM tblresult WHERE StudentId=? AND SubjectID=?");
            $res->execute([$studentID, $sub['ID']]);
            $result = $res->fetch(PDO::FETCH_ASSOC);

            $marks_val = $result ? $result['Marks'] : '';
            $grade_val = $result ? $result['Grade'] : '';

            echo '<div class="subject-row">';
            echo '<div class="subject-name">'.htmlspecialchars($sub['SubjectName']).'</div>';
            echo '<div class="subject-inputs">';
            echo '<div class="marks-input">';
            echo '<input type="number" name="marks_'.$sub['ID'].'" class="form-control marks-field" value="'.$marks_val.'" required min="0" max="100" placeholder="Marks">';
            echo '</div>';
            echo '<div class="grade-select">';
            echo '<select name="grade_'.$sub['ID'].'" class="form-select grade-field" required>';
            echo '<option value="">Grade</option>';
            echo '<option value="A+" '.($grade_val=='A+'?'selected':'').'>A+</option>';
            echo '<option value="A" '.($grade_val=='A'?'selected':'').'>A</option>';
            echo '<option value="B+" '.($grade_val=='B+'?'selected':'').'>B+</option>';
            echo '<option value="B" '.($grade_val=='B'?'selected':'').'>B</option>';
            echo '<option value="C" '.($grade_val=='C'?'selected':'').'>C</option>';
            echo '<option value="D" '.($grade_val=='D'?'selected':'').'>D</option>';
            echo '<option value="F" '.($grade_val=='F'?'selected':'').'>F</option>';
            echo '</select>';
            echo '</div>';
            echo '</div>';
            echo '</div>';
        }
        echo '</div>';
        echo '</div>';
    } else {
        echo '<div class="alert warning-alert">⚠️ No subjects found for this semester.</div>';
    }
    exit;
}
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Manage Student Result</title>

<!-- Google Fonts - Poppins (Modern Font) -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- Bootstrap 5 -->
<link rel="stylesheet" href="assets/css/bootstrap.min.css">

<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<!-- Custom CSS -->
<link rel="stylesheet" href="css/style.css">

<style>
* {
    font-family: 'Poppins', sans-serif;
}

body { 
    background-color: #f8f9fc; 
}

.main-panel { 
    margin-left: 240px; 
    padding: 30px; 
    min-height: 100vh; 
}

/* Page Title */
.page-title { 
    text-align: center; 
    margin-bottom: 35px; 
    color: #1e293b; 
    font-weight: 700;
    font-size: 32px;
    letter-spacing: -0.5px;
    position: relative;
    padding-bottom: 15px;
}
.page-title:after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 120px;
    height: 4px;
    background: linear-gradient(90deg, #4361ee, #f72585);
    border-radius: 4px;
}

/* Selection Card */
.selection-card { 
    background: white; 
    border-radius: 20px; 
    border: none; 
    box-shadow: 0 10px 30px rgba(0,0,0,0.05); 
    margin-bottom: 25px;
    padding: 25px;
}
.selection-card label { 
    color: #475569; 
    font-weight: 500;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 8px;
}
.selection-card .btn-primary { 
    background: linear-gradient(135deg, #4361ee, #3a0ca3); 
    border: none; 
    font-weight: 500;
    padding: 12px;
    border-radius: 12px;
    transition: all 0.3s;
}
.selection-card .btn-primary:hover { 
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(67, 97, 238, 0.3);
}

/* Student Info Card */
.student-info-card {
    background: white;
    border-radius: 20px;
    border: none;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    margin-top: 20px;
    overflow: hidden;
}
.info-header {
    background: linear-gradient(135deg, #4361ee, #3a0ca3);
    color: white;
    padding: 18px 25px;
    font-weight: 600;
    font-size: 18px;
}
.info-body {
    padding: 25px;
}
.info-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}
.info-item {
    display: flex;
    flex-direction: column;
}
.info-label {
    font-size: 13px;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 5px;
}
.info-value {
    font-size: 18px;
    font-weight: 600;
    color: #1e293b;
}

/* Marks Card */
.marks-card {
    background: white;
    border-radius: 20px;
    border: none;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    margin-top: 25px;
    margin-bottom: 25px;
    overflow: hidden;
}
.marks-header {
    background: linear-gradient(135deg, #f72585, #b5179e);
    color: white;
    padding: 18px 25px;
    font-weight: 600;
    font-size: 18px;
}
.marks-body {
    padding: 25px;
}
.subject-row {
    display: flex;
    align-items: center;
    padding: 15px;
    border-bottom: 1px solid #e9ecef;
    transition: background 0.3s;
}
.subject-row:hover {
    background: #f8f9fa;
}
.subject-row:last-child {
    border-bottom: none;
}
.subject-name {
    flex: 1;
    font-weight: 500;
    color: #1e293b;
    font-size: 16px;
}
.subject-inputs {
    display: flex;
    gap: 15px;
    width: 300px;
}
.marks-input {
    flex: 1;
}
.grade-select {
    flex: 1;
}
.marks-field, .grade-field {
    border-radius: 12px;
    border: 1.5px solid #e2e8f0;
    padding: 10px 15px;
    font-size: 14px;
    transition: all 0.3s;
}
.marks-field:focus, .grade-field:focus {
    border-color: #4361ee;
    box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
}

/* Save Button */
.save-btn {
    background: linear-gradient(135deg, #06d6a0, #1b9aaa);
    border: none;
    font-weight: 600;
    padding: 15px 40px;
    border-radius: 12px;
    font-size: 16px;
    letter-spacing: 0.5px;
    transition: all 0.3s;
    margin-top: 20px;
}
.save-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(6, 214, 160, 0.3);
}

/* Alert */
.warning-alert {
    background: #fff3cd;
    border: 1px solid #ffeeba;
    color: #856404;
    padding: 15px 20px;
    border-radius: 12px;
    margin-top: 20px;
}

/* Select2 Customization */
.select2-container--default .select2-selection--single {
    height: 48px !important;
    border: 1.5px solid #e2e8f0;
    border-radius: 12px !important;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 48px !important;
    font-size: 14px;
    padding-left: 15px;
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 48px !important;
}

/* Responsive */
@media(max-width:768px) { 
    .main-panel { margin-left: 0; padding: 15px; } 
    .info-grid { grid-template-columns: 1fr; }
    .subject-row { flex-direction: column; align-items: flex-start; gap: 10px; }
    .subject-inputs { width: 100%; }
    .page-title { font-size: 24px; }
}
</style>

<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

</head>
<body>

<div class="container-scroller">

    <!-- Header -->
    <?php include_once('includes/header.php'); ?>

    <div class="container-fluid page-body-wrapper">

        <!-- Sidebar -->
        <?php include_once('includes/sidebar.php'); ?>

        <div class="main-panel">
            <div class="content-wrapper">

                <h2 class="page-title">
                    <i class="fas fa-chart-line me-3 text-primary"></i>
                    Manage Student Result
                </h2>

                <!-- Selection Card -->
                <div class="selection-card">
                    <form id="resultForm" method="post">
                        <div class="row g-4">
                            <div class="col-md-5">
                                <label class="form-label">
                                    <i class="fas fa-user-graduate me-2"></i>STUDENT
                                </label>
                                <select class="form-select" id="studentID" name="studentID" required style="width:100%">
                                    <option value="">Select Student</option>
                                    <?php foreach($students as $stu){ ?>
                                        <option value="<?= $stu['StudentId'] ?>">
                                            <?= $stu['RollId'].' - '.$stu['StudentName'] ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="col-md-5">
                                <label class="form-label">
                                    <i class="fas fa-book-open me-2"></i>SEMESTER
                                </label>
                                <select class="form-select" id="semesterID" name="semesterID" required style="width:100%">
                                    <option value="">Select Semester</option>
                                    <?php foreach($semesters as $sem){ ?>
                                        <option value="<?= $sem['ID'] ?>"><?= $sem['SemesterName'] ?></option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="col-md-2 d-flex align-items-end">
                                <button type="button" id="fetchSubjects" class="btn btn-primary w-100">
                                    <i class="fas fa-search me-2"></i>LOAD
                                </button>
                            </div>
                        </div>

                        <!-- Subject Container -->
                        <div id="subjectContainer"></div>

                        <!-- Save Button Container -->
                        <div id="saveButtonContainer" class="text-center" style="display:none;">
                            <button type="submit" class="btn save-btn">
                                <i class="fas fa-save me-2"></i>SAVE RESULTS
                            </button>
                        </div>
                    </form>
                </div>

            </div>

            <!-- Footer -->
            <?php include_once('includes/footer.php'); ?>
        </div>
    </div>
</div>

<script>
$(document).ready(function(){
    // Initialize Select2
    $('#studentID, #semesterID').select2({
        placeholder: 'Select an option',
        allowClear: true,
        width: '100%'
    });

    // Fetch subjects button click
    $('#fetchSubjects').click(function(){
        var studentID = $('#studentID').val();
        var semesterID = $('#semesterID').val();
        
        if(studentID && semesterID){
            $('#subjectContainer').html(`
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-3 text-muted">Loading subjects...</p>
                </div>
            `);
            $('#saveButtonContainer').hide();
            
            $.post('', {action:'fetch_subjects', studentID:studentID, semesterID:semesterID}, function(data){
                $('#subjectContainer').html(data);
                $('#saveButtonContainer').show();
            });
        } else {
            alert('⚠️ Please select both Student and Semester');
        }
    });

    // Submit form via AJAX
    $('#resultForm').submit(function(e){
        e.preventDefault();
        
        const $btn = $(this).find('button[type="submit"]');
        const originalText = $btn.html();
        $btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Saving...').prop('disabled', true);
        
        $.post('', $(this).serialize()+'&action=save_results', function(resp){
            alert(resp);
            $('#subjectContainer').html('');
            $('#saveButtonContainer').hide();
            $('#resultForm')[0].reset();
            $('#studentID, #semesterID').val(null).trigger('change');
            $btn.html(originalText).prop('disabled', false);
        }).fail(function(){
            alert('❌ Error saving results. Please try again.');
            $btn.html(originalText).prop('disabled', false);
        });
    });
});
</script>

</body>
</html>