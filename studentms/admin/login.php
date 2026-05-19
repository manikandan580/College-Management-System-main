<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(isset($_POST['login'])) 
  {
    $username=$_POST['username'];
    $password=md5($_POST['password']);
    $sql ="SELECT id FROM tbladmin WHERE UserName=:username and Password=:password";
    $query=$dbh->prepare($sql);
    $query-> bindParam(':username', $username, PDO::PARAM_STR);
$query-> bindParam(':password', $password, PDO::PARAM_STR);
    $query-> execute();
    $results=$query->fetchAll(PDO::FETCH_OBJ);
    if($query->rowCount() > 0)
{
foreach ($results as $result) {
$_SESSION['sturecmsaid']=$result->id;
}

  if(!empty($_POST["remember"])) {
//COOKIES for username
setcookie ("user_login",$_POST["username"],time()+ (10 * 365 * 24 * 60 * 60));
//COOKIES for password
setcookie ("userpassword",$_POST["password"],time()+ (10 * 365 * 24 * 60 * 60));
} else {
if(isset($_COOKIE["user_login"])) {
setcookie ("user_login","");
if(isset($_COOKIE["userpassword"])) {
setcookie ("userpassword","");
        }
      }
}
$_SESSION['login']=$_POST['username'];
echo "<script type='text/javascript'> document.location ='dashboard.php'; </script>";
} else{
echo "<script>alert('Invalid Details');</script>";
}
}

?>
<!DOCTYPE html>
<html lang="en">
  <head>
  
    <title>College  Management System|| Login Page</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="vendors/simple-line-icons/css/simple-line-icons.css">
    <link rel="stylesheet" href="vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="vendors/css/vendor.bundle.base.css">
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <!-- endinject -->
    <!-- Layout styles -->
    <link rel="stylesheet" href="css/style.css">
   
  </head>
  
    
    <!-- container-scroller -->
    <!-- plugins:js -->
    <script src="vendors/js/vendor.bundle.base.js"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="js/off-canvas.js"></script>
    <script src="js/misc.js"></script>
    <!-- endinject -->

    <body style="margin:0;
             font-family:'Poppins',sans-serif;
             background:linear-gradient(135deg,#141e30,#243b55);
             height:100vh;
             display:flex;
             justify-content:center;
             align-items:center;">

<div style="width:100%;
            max-width:420px;
            padding:40px;
            border-radius:20px;
            backdrop-filter:blur(20px);
            background:rgba(255,255,255,0.08);
            box-shadow:0 8px 32px rgba(0,0,0,0.4);
            border:1px solid rgba(255,255,255,0.2);
            color:#fff;
            animation:fadeIn 1s ease-in-out;">

    <!-- Logo -->
    <div style="text-align:center; margin-bottom:20px;">
        <h2 style="margin:0;
                   font-size:28px;
                   font-weight:800;
                   letter-spacing:2px;
                   background:linear-gradient(45deg,#00f5a0,#00d9f5,#ffd200);
                   -webkit-background-clip:text;
                   -webkit-text-fill-color:transparent;">
            ADMIN LOGIN
        </h2>
        <p style="opacity:0.8;">Welcome back! Please login</p>
    </div>

    <!-- Form -->
    <form method="post">

        <div style="margin-bottom:20px;">
            <input type="text" name="username"
                   placeholder="Enter Username"
                   required
                   value="<?php if(isset($_COOKIE["user_login"])) { echo $_COOKIE["user_login"]; } ?>"
                   style="width:100%;
                          padding:12px;
                          border-radius:10px;
                          border:none;
                          outline:none;
                          background:rgba(255,255,255,0.15);
                          color:#fff;">
        </div>

        <div style="margin-bottom:20px;">
            <input type="password" name="password"
                   placeholder="Enter Password"
                   required
                   value="<?php if(isset($_COOKIE["userpassword"])) { echo $_COOKIE["userpassword"]; } ?>"
                   style="width:100%;
                          padding:12px;
                          border-radius:10px;
                          border:none;
                          outline:none;
                          background:rgba(255,255,255,0.15);
                          color:#fff;">
        </div>

        <!-- Remember & Forgot -->
        <div style="display:flex; justify-content:space-between; align-items:center; font-size:14px; margin-bottom:20px;">
            <label>
                <input type="checkbox" name="remember"
                <?php if(isset($_COOKIE["user_login"])) { ?> checked <?php } ?> >
                Remember me
            </label>
            <a href="forgot-password.php" style="color:#00f5a0; text-decoration:none;">Forgot?</a>
        </div>

        <!-- Login Button -->
        <button type="submit" name="login"
                style="width:100%;
                       padding:12px;
                       border:none;
                       border-radius:25px;
                       background:linear-gradient(45deg,#00f5a0,#00d9f5);
                       color:#000;
                       font-weight:700;
                       font-size:16px;
                       cursor:pointer;
                       transition:0.3s;"
                onmouseover="this.style.transform='scale(1.05)'"
                onmouseout="this.style.transform='scale(1)'">
            LOGIN
        </button>

        <!-- Back Home -->
        <div style="text-align:center; margin-top:20px;">
            <a href="../index.php"
               style="color:#fff; text-decoration:none; opacity:0.8;">
               ← Back to Home
            </a>
        </div>

    </form>
</div>

<style>
@keyframes fadeIn {
  from { opacity:0; transform:translateY(20px); }
  to { opacity:1; transform:translateY(0); }
}
</style>
  </body>
</html>