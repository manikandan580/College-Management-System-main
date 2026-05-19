<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(isset($_POST['login'])){

$stuid = trim($_POST['stuid']);
$password = md5($_POST['password']);

$sql ="SELECT StuID,StudentId,CourseId FROM tblstudent 
WHERE (UserName=:stuid OR StuID=:stuid) AND Password=:password";

$query=$dbh->prepare($sql);
$query->bindParam(':stuid',$stuid,PDO::PARAM_STR);
$query->bindParam(':password',$password,PDO::PARAM_STR);
$query->execute();

$result=$query->fetch(PDO::FETCH_OBJ);

if($query->rowCount()>0){

$_SESSION['sturecmsstuid']=$result->StuID;
$_SESSION['sturecmsuid']=$result->StudentId;
$_SESSION['courseid']=$result->CourseId;
$_SESSION['login']=$stuid;

if(!empty($_POST["remember"])){

setcookie("user_login",$stuid,time()+(10*365*24*60*60));
setcookie("userpassword",$_POST["password"],time()+(10*365*24*60*60));

}else{

setcookie("user_login","");
setcookie("userpassword","");

}

echo "<script>window.location='dashboard.php';</script>";

}else{

echo "<script>alert('Invalid Login Details');</script>";

}

}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Login</title>

<style>

/* Background */

body{
margin:0;
padding:0;
font-family:'Segoe UI',sans-serif;
background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
height:100vh;
display:flex;
justify-content:center;
align-items:center;
}

/* Card */

.login-card{
background:rgba(255,255,255,0.08);
padding:40px;
width:380px;
border-radius:20px;
backdrop-filter:blur(12px);
box-shadow:0 10px 40px rgba(0,0,0,0.6);
text-align:center;
color:#fff;
}

/* Heading */

.login-card h2{
color:#00f5c4;
letter-spacing:2px;
margin-bottom:5px;
}

.subtitle{
font-size:14px;
color:#ccc;
margin-bottom:25px;
}

/* Inputs */

.input-group{
margin-bottom:20px;
}

.input-group input{
width:100%;
padding:12px;
border-radius:10px;
border:none;
outline:none;
background:rgba(255,255,255,0.15);
color:#fff;
font-size:14px;
}

.input-group input::placeholder{
color:#ccc;
}

/* Options */

.options{
display:flex;
justify-content:space-between;
align-items:center;
font-size:13px;
margin-bottom:20px;
}

.options a{
color:#00f5c4;
text-decoration:none;
}

/* Button */

.login-btn{
width:100%;
padding:12px;
border-radius:30px;
border:none;
background:linear-gradient(90deg,#00f5c4,#00c9a7);
color:#000;
font-weight:bold;
font-size:15px;
cursor:pointer;
transition:0.3s;
}

.login-btn:hover{
transform:scale(1.05);
box-shadow:0 0 20px #00f5c4;
}

/* Back Home */

.back-home{
margin-top:20px;
font-size:13px;
}

.back-home a{
color:#ccc;
text-decoration:none;
}

.back-home a:hover{
color:#00f5c4;
}

</style>

</head>

<body>

<div class="login-card">

<h2>Student LOGIN</h2>
<p class="subtitle">Sign in to continue</p>

<form method="post">

<div class="input-group">
<input type="text" name="stuid"
placeholder="Student ID or Username"
required
value="<?php if(isset($_COOKIE['user_login'])){echo $_COOKIE['user_login'];} ?>">
</div>

<div class="input-group">
<input type="password" name="password"
placeholder="Password"
required
value="<?php if(isset($_COOKIE['userpassword'])){echo $_COOKIE['userpassword'];} ?>">
</div>

<div class="options">

<label>
<input type="checkbox" name="remember"
<?php if(isset($_COOKIE['user_login'])){ ?> checked <?php } ?>>
Remember Me
</label>

<a href="forgot-password.php">Forgot Password?</a>

</div>

<button type="submit" name="login" class="login-btn">Login</button>

<div class="back-home">
<a href="../index.php">⬅ Back Home</a>
</div>

</form>

</div>

</body>
</html>