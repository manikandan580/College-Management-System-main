<?php
include('includes/dbconnection.php');

if(isset($_POST['studentID'], $_POST['semesterID'])){
    $studentID = $_POST['studentID'];
    $semesterID = $_POST['semesterID'];

    $stu = $dbh->prepare("SELECT * FROM tblstudent WHERE StudentId=?");
    $stu->execute([$studentID]);
    $student = $stu->fetch(PDO::FETCH_ASSOC);

    $stmt = $dbh->prepare("SELECT * FROM tblsubjects 
        WHERE DepartmentID=? AND CourseID=? AND Year=? AND SemesterID=?");
    $stmt->execute([$student['DepartmentId'], $student['CourseId'], $student['Year'], $semesterID]);
    $subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if($subjects){
        echo '<h4>Subjects</h4>';
        foreach($subjects as $sub){
            echo '<div class="mb-2">';
            echo '<label>'.$sub['SubjectName'].' Marks</label>';
            echo '<input type="number" name="marks_'.$sub['ID'].'" class="form-control" required>';
            echo '<label>Grade</label>';
            echo '<input type="text" name="grade_'.$sub['ID'].'" class="form-control" required>';
            echo '</div>';
        }
    } else {
        echo 'No subjects found for this semester.';
    }
}
?>