<?php
session_start();
include('includes/dbconnection.php');

if(strlen($_SESSION['sturecmsaid'])==0){
    header('location:index.php');
    exit();
}

$msg="";
$error="";

if(isset($_POST['allocate']))
{
    $studentid=$_POST['studentid'];
    $courseid=$_POST['courseid'];
    $departmentid=$_POST['departmentid'];
    $year=$_POST['year'];

    // Fetch total fees from tblfeesstructure
    $sql="SELECT TotalFees FROM tblfeesstructure 
          WHERE CourseID=:courseid 
          AND DepartmentID=:departmentid 
          AND Year=:year";
    $query=$dbh->prepare($sql);
    $query->bindParam(':courseid',$courseid,PDO::PARAM_INT);
    $query->bindParam(':departmentid',$departmentid,PDO::PARAM_INT);
    $query->bindParam(':year',$year,PDO::PARAM_STR);
    $query->execute();
    $fee=$query->fetch(PDO::FETCH_OBJ);

    if($fee){
        $totalFees = $fee->TotalFees;

        // Duplicate Check
        $check="SELECT ID FROM tblstudentfees WHERE StuID=:studentid AND CourseID=:courseid AND DepartmentID=:departmentid AND Year=:year";
        $q=$dbh->prepare($check);
        $q->bindParam(':studentid',$studentid,PDO::PARAM_INT);
        $q->bindParam(':courseid',$courseid,PDO::PARAM_INT);
        $q->bindParam(':departmentid',$departmentid,PDO::PARAM_INT);
        $q->bindParam(':year',$year,PDO::PARAM_STR);
        $q->execute();

        if($q->rowCount()>0){
            $error="Fees Already Allocated!";
        } else {
            $sql="INSERT INTO tblstudentfees (StuID, CourseID, DepartmentID, Year, TotalFees) 
                  VALUES(:stu, :course, :dept, :year, :total)";
            $query=$dbh->prepare($sql);
            $query->bindParam(':stu',$studentid,PDO::PARAM_INT);
            $query->bindParam(':course',$courseid,PDO::PARAM_INT);
            $query->bindParam(':dept',$departmentid,PDO::PARAM_INT);
            $query->bindParam(':year',$year,PDO::PARAM_STR);
            $query->bindParam(':total',$totalFees,PDO::PARAM_STR);
            if($query->execute()){
                $msg="Fees Allocated Successfully!";
            } else {
                $error="Something Went Wrong!";
            }
        }
    } else {
        $error="Fees Structure Not Found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Allocate Fees</title>
</head>
<body>

<h2>Allocate Fees to Student</h2>

<?php if($msg!=""){ echo "<p style='color:green;'>$msg</p>"; } ?>
<?php if($error!=""){ echo "<p style='color:red;'>$error</p>"; } ?>

<form method="post">
<label>Student</label>
<select name="studentid" required>
<option value="">Select Student</option>
<?php
$sql="SELECT ID, FullName FROM tblstudent";
$query=$dbh->prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
foreach($results as $row){
    echo "<option value='".$row->ID."'>".$row->FullName."</option>";
}
?>
</select>
<br><br>

<label>Course</label>
<select name="courseid" required>
<option value="">Select Course</option>
<?php
$sql="SELECT ID, CourseName FROM tblcourse";
$query=$dbh->prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
foreach($results as $row){
    echo "<option value='".$row->ID."'>".$row->CourseName."</option>";
}
?>
</select>
<br><br>

<label>Department</label>
<select name="departmentid" required>
<option value="">Select Department</option>
<?php
$sql="SELECT ID, DepartmentName FROM tbldepartments";
$query=$dbh->prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
foreach($results as $row){
    echo "<option value='".$row->ID."'>".$row->DepartmentName."</option>";
}
?>
</select>
<br><br>

<label>Year</label>
<select name="year" required>
<option value="">Select Year</option>
<option value="1">1 Year</option>
<option value="2">2 Year</option>
<option value="3">3 Year</option>
</select>
<br><br>

<button type="submit" name="allocate">Allocate Fees</button>
</form>

</body>
</html>