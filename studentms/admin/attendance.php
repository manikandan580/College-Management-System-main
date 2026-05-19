<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(strlen($_SESSION['sturecmsaid']==0)){
    header('location:logout.php');
    exit();
}

/* ================= SAVE ATTENDANCE ================= */

if(isset($_POST['save_attendance']) && isset($_POST['status'])){

    $subject_id = $_POST['subject_id'];
    $attendance_date = $_POST['attendance_date'];

    foreach($_POST['status'] as $student_id => $status){

        // Check Duplicate
        $sql ="SELECT id FROM attendance 
               WHERE student_id=:student_id 
               AND subject_id=:subject_id 
               AND attendance_date=:attendance_date";
        $query = $dbh->prepare($sql);
        $query->bindParam(':student_id',$student_id,PDO::PARAM_INT);
        $query->bindParam(':subject_id',$subject_id,PDO::PARAM_INT);
        $query->bindParam(':attendance_date',$attendance_date,PDO::PARAM_STR);
        $query->execute();

        if($query->rowCount()==0){

            $insert="INSERT INTO attendance(student_id,subject_id,attendance_date,status)
                     VALUES(:student_id,:subject_id,:attendance_date,:status)";
            $query=$dbh->prepare($insert);
            $query->bindParam(':student_id',$student_id,PDO::PARAM_INT);
            $query->bindParam(':subject_id',$subject_id,PDO::PARAM_INT);
            $query->bindParam(':attendance_date',$attendance_date,PDO::PARAM_STR);
            $query->bindParam(':status',$status,PDO::PARAM_STR);
            $query->execute();
        }
    }

    echo "<script>alert('Attendance Saved Successfully');</script>";
}
?>

<div class="card-body">
<h4 class="card-title text-center">Staff Attendance Allocation</h4>

<!-- ================= FILTER FORM ================= -->

<form method="post">

<div class="form-group">
<label>Department</label>
<select name="department_id" class="form-control" required>
<option value="">Select Department</option>
<?php
$sql="SELECT * FROM departments";
$query=$dbh->prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
foreach($results as $row){
?>
<option value="<?php echo $row->id;?>"
<?php if($_POST['department_id']==$row->id) echo "selected";?>>
<?php echo $row->department_name;?>
</option>
<?php } ?>
</select>
</div>

<div class="form-group">
<label>Course</label>
<select name="course_id" class="form-control" required>
<option value="">Select Course</option>
<?php
$sql="SELECT * FROM courses";
$query=$dbh->prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
foreach($results as $row){
?>
<option value="<?php echo $row->id;?>"
<?php if($_POST['course_id']==$row->id) echo "selected";?>>
<?php echo $row->course_name;?>
</option>
<?php } ?>
</select>
</div>

<div class="form-group">
<label>Subject</label>
<select name="subject_id" class="form-control" required>
<option value="">Select Subject</option>
<?php
$sql="SELECT * FROM subjects";
$query=$dbh->prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
foreach($results as $row){
?>
<option value="<?php echo $row->id;?>"
<?php if($_POST['subject_id']==$row->id) echo "selected";?>>
<?php echo $row->subject_name;?>
</option>
<?php } ?>
</select>
</div>

<div class="form-group">
<label>Date</label>
<input type="date" name="attendance_date" class="form-control"
value="<?php echo $_POST['attendance_date']; ?>" required>
</div>

<button type="submit" name="load_students" class="btn btn-primary">
Load Students
</button>

</form>

<?php
/* ================= LOAD STUDENTS ================= */

if(isset($_POST['load_students'])){

$course_id=$_POST['course_id'];
$subject_id=$_POST['subject_id'];
$attendance_date=$_POST['attendance_date'];

$sql="SELECT * FROM students WHERE course_id=:course_id";
$query=$dbh->prepare($sql);
$query->bindParam(':course_id',$course_id,PDO::PARAM_INT);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);

if($query->rowCount()>0){
?>

<form method="post" class="mt-4">
<input type="hidden" name="subject_id" value="<?php echo $subject_id;?>">
<input type="hidden" name="attendance_date" value="<?php echo $attendance_date;?>">

<table class="table table-bordered">
<tr>
<th>S.No</th>
<th>Student Name</th>
<th>Present</th>
<th>Absent</th>
</tr>

<?php
$cnt=1;
foreach($results as $row){
?>
<tr>
<td><?php echo $cnt;?></td>
<td><?php echo htmlentities($row->student_name);?></td>
<td>
<input type="radio" name="status[<?php echo $row->id;?>]" value="Present" required>
</td>
<td>
<input type="radio" name="status[<?php echo $row->id;?>]" value="Absent">
</td>
</tr>
<?php $cnt++; } ?>
</table>

<button type="submit" name="save_attendance" class="btn btn-success">
Save Attendance
</button>

</form>

<?php } else { ?>

<div class="alert alert-danger mt-3">
No Students Found!
</div>

<?php } } ?>