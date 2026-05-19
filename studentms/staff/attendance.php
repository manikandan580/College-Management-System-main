<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if (strlen($_SESSION['sturecmsaid']==0)) {
  header('location:logout.php');
} else {

if(isset($_POST['submit'])){

$type=$_POST['person_type'];
$department=$_POST['department'];
$date=$_POST['date'];

foreach($_POST['status'] as $id => $status){

$sql="INSERT INTO tblattendance
(PersonType,PersonId,DepartmentId,AttendanceDate,Status)
VALUES(:type,:pid,:dept,:adate,:status)";

$query=$dbh->prepare($sql);
$query->bindParam(':type',$type,PDO::PARAM_STR);
$query->bindParam(':pid',$id,PDO::PARAM_INT);
$query->bindParam(':dept',$department,PDO::PARAM_INT);
$query->bindParam(':adate',$date,PDO::PARAM_STR);
$query->bindParam(':status',$status,PDO::PARAM_STR);
$query->execute();
}

echo '<script>alert("Attendance Saved Successfully")</script>';
echo "<script>window.location.href ='add-attendance.php'</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>Student Management System || Add Attendance</title>
<link rel="stylesheet" href="vendors/css/vendor.bundle.base.css">
<link rel="stylesheet" href="css/style.css" />
</head>

<body>
<div class="container-scroller">

<?php include_once('includes/header.php');?>

<div class="container-fluid page-body-wrapper">
<?php include_once('includes/sidebar.php');?>

<div class="main-panel">
<div class="content-wrapper">

<div class="page-header">
<h3 class="page-title"> Add Attendance </h3>
</div>

<div class="row">
<div class="col-12 grid-margin stretch-card">
<div class="card">
<div class="card-body">

<h4 class="card-title" style="text-align:center;">Mark Attendance</h4>

<form method="post">

<div class="form-group">
<label>Type</label>
<select name="person_type" class="form-control" required>
<option value="">Select Type</option>
<option value="Student">Student</option>
<option value="Employee">Employee</option>
</select>
</div>

<div class="form-group">
<label>Department</label>
<select name="department" class="form-control" required>
<option value="">Select Department</option>
<?php
$sql="SELECT * FROM tbldepartment";
$query=$dbh->prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
foreach($results as $row){
?>
<option value="<?php echo $row->id;?>">
<?php echo $row->DepartmentName;?>
</option>
<?php } ?>
</select>
</div>

<div class="form-group">
<label>Date</label>
<input type="date" name="date" class="form-control" required>
</div>

<hr>

<h5>Students List</h5>

<table class="table table-bordered">
<tr>
<th>Name</th>
<th>Status</th>
</tr>

<?php
$sql="SELECT StudentId,StudentName FROM tblstudents";
$query=$dbh->prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
foreach($results as $row){
?>

<tr>
<td><?php echo $row->StudentName;?></td>
<td>
<select name="status[<?php echo $row->StudentId;?>]" class="form-control">
<option value="Present">Present</option>
<option value="Absent">Absent</option>
</select>
</td>
</tr>

<?php } ?>
</table>

<br>
<button type="submit" name="submit" class="btn btn-primary">Save Attendance</button>

</form>

</div>
</div>
</div>
</div>

</div>
</div>

<?php include_once('includes/footer.php');?>

</div>
</body>
</html>

<?php } ?>