<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

/* Student Login Check */
if(strlen($_SESSION['sturecmsstuid'])==0){
header('location:logout.php');
}else{

$studentid = $_SESSION['stuid'];

?>
<!DOCTYPE html>
<html>
<head>
<title>My Fees Details</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container-scroller">

<?php include_once('includes/student-header.php'); ?>
<div class="container-fluid page-body-wrapper">
<?php include_once('includes/student-sidebar.php'); ?>

<div class="main-panel">
<div class="content-wrapper">

<div class="card">
<div class="card-body">

<h3 style="text-align:center;">My Fees Details</h3>

<table class="table table-bordered">
<thead>
<tr>
<th>#</th>
<th>Course</th>
<th>Department</th>
<th>Total Fees</th>
<th>Paid</th>
<th>Balance</th>
<th>Status</th>
</tr>
</thead>
<tbody>

<?php
$sql="SELECT tblstudentfees.*, 
tblcourse.CourseName, 
tbldepartments.DepartmentName
FROM tblstudentfees
JOIN tblcourse ON tblcourse.id=tblstudentfees.CourseId
JOIN tbldepartments ON tbldepartments.id=tblstudentfees.DepartmentId
WHERE tblstudentfees.StudentId=:studentid";

$query=$dbh->prepare($sql);
$query->bindParam(':studentid',$studentid,PDO::PARAM_INT);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;

foreach($results as $row){

$balance = $row->TotalFees - $row->PaidAmount;

if($balance <= 0){
$status = "<span style='color:green;font-weight:bold;'>Paid</span>";
}else{
$status = "<span style='color:red;font-weight:bold;'>Pending</span>";
}
?>

<tr>
<td><?php echo $cnt;?></td>
<td><?php echo $row->CourseName;?></td>
<td><?php echo $row->DepartmentName;?></td>
<td>₹<?php echo $row->TotalFees;?></td>
<td>₹<?php echo $row->PaidAmount;?></td>
<td>₹<?php echo $balance;?></td>
<td><?php echo $status;?></td>
</tr>

<?php $cnt++; } ?>

</tbody>
</table>

</div>
</div>

</div>
</div>

<?php include_once('includes/footer.php'); ?>
</div>
</div>
</div>

<style>
.main-panel{
margin-left:240px;
margin-top:60px;
padding:25px;
background:#f4f6f9;
}
.card{
border-radius:15px;
box-shadow:0 5px 20px rgba(0,0,0,0.1);
padding:20px;
}
</style>

</body>
</html>

<?php } ?>