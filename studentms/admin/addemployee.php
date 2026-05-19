<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if(strlen($_SESSION['sturecmsaid'])==0)
{   
    header('location:index.php');
}
else{
    if(isset($_POST['add']))
    {
        $empid=$_POST['empcode'];
        $fname=$_POST['firstName'];
        $lname=$_POST['lastName'];   
        $email=$_POST['email']; 
        $courseid=$_POST['courseid'];
        $departmentid=$_POST['departmentid'];
        $password=md5($_POST['password']); 
        $gender=$_POST['gender']; 
        $dob=$_POST['dob']; 
        $subjects=$_POST['subjects']; 
        $address=$_POST['address']; 
        $city=$_POST['city']; 
        $country=$_POST['country']; 
        $mobileno=$_POST['mobileno']; 
        $status=1;

        $sql="INSERT INTO tblemployees(EmpId,FirstName,LastName,EmailId,CourseId,DepartmentId,Password,Gender,Dob,Subjects,Address,City,Country,Phonenumber,Status) VALUES(:empid,:fname,:lname,:email,:courseid,:departmentid,:password,:gender,:dob,:subjects,:address,:city,:country,:mobileno,:status)";
        $query = $dbh->prepare($sql);
        $query->bindParam(':empid',$empid,PDO::PARAM_STR);
        $query->bindParam(':fname',$fname,PDO::PARAM_STR);
        $query->bindParam(':lname',$lname,PDO::PARAM_STR);
        $query->bindParam(':email',$email,PDO::PARAM_STR);
        $query->bindParam(':courseid',$courseid,PDO::PARAM_STR);
        $query->bindParam(':departmentid',$departmentid,PDO::PARAM_STR);
        $query->bindParam(':password',$password,PDO::PARAM_STR);
        $query->bindParam(':gender',$gender,PDO::PARAM_STR);
        $query->bindParam(':dob',$dob,PDO::PARAM_STR);
        $query->bindParam(':subjects',$subjects,PDO::PARAM_STR);
        $query->bindParam(':address',$address,PDO::PARAM_STR);
        $query->bindParam(':city',$city,PDO::PARAM_STR);
        $query->bindParam(':country',$country,PDO::PARAM_STR);
        $query->bindParam(':mobileno',$mobileno,PDO::PARAM_STR);
        $query->bindParam(':status',$status,PDO::PARAM_STR);
        $query->execute();
        $lastInsertId = $dbh->lastInsertId();
        if($lastInsertId)
        {
            $msg="Employee record added Successfully";
        }
        else 
        {
            $error="Something went wrong. Please try again";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Management System | Add Staff</title>

    <!-- Google Fonts - Inter & Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f8fafc;
        }

        /* Main Panel */
        .main-panel {
            margin-left: 280px;
            margin-top: 70px;
            padding: 30px;
            min-height: calc(100vh - 70px);
            background: #f8fafc;
            transition: all 0.3s;
        }

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e9ecef;
        }
        .page-header h3 {
            font-size: 28px;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .page-header h3 i {
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 32px;
        }
        .breadcrumb {
            margin: 0;
            background: white;
            padding: 10px 20px;
            border-radius: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .breadcrumb-item a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }
        .breadcrumb-item.active {
            color: #64748b;
        }

        /* Alert Messages */
        .errorWrap, .succWrap {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideIn 0.3s ease;
        }
        .errorWrap {
            background: #fee2e2;
            border-left: 4px solid #ef4444;
            color: #991b1b;
        }
        .succWrap {
            background: #dcfce7;
            border-left: 4px solid #22c55e;
            color: #166534;
        }
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Form Card */
        .form-card {
            background: white;
            border-radius: 24px;
            border: none;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            overflow: hidden;
            transition: transform 0.3s;
        }
        .form-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 50px rgba(102, 126, 234, 0.15);
        }
        .card-header-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 25px 30px;
        }
        .card-header-custom h4 {
            color: white;
            margin: 0;
            font-weight: 600;
            font-size: 22px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .card-header-custom h4 i {
            font-size: 28px;
        }
        .card-body-custom {
            padding: 30px;
        }

        /* Form Grid */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        .form-group {
            margin-bottom: 0;
        }
        .form-group.full-width {
            grid-column: span 2;
        }
        .form-group label {
            font-weight: 600;
            color: #475569;
            margin-bottom: 8px;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .form-group label i {
            color: #667eea;
            font-size: 16px;
        }
        .form-control, .form-select {
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            transition: all 0.3s;
            background: white;
            width: 100%;
        }
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            outline: none;
        }

        /* Section Divider */
        .section-divider {
            grid-column: span 2;
            margin: 10px 0 15px 0;
            position: relative;
        }
        .section-divider h5 {
            font-size: 18px;
            font-weight: 600;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
        }
        .section-divider h5 i {
            color: #667eea;
            font-size: 20px;
        }
        .section-divider .divider-line {
            height: 1px;
            background: linear-gradient(90deg, #667eea 0%, transparent 100%);
            margin-top: 8px;
        }

        /* Submit Button */
        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 15px 40px;
            border-radius: 12px;
            font-size: 16px;
            letter-spacing: 0.5px;
            transition: all 0.3s;
            margin-top: 30px;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            cursor: pointer;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
            color: white;
        }
        .btn-submit i {
            font-size: 18px;
        }

        /* Availability Status */
        #empid-availability, #emailid-availability {
            font-size: 12px;
            margin-top: 5px;
            display: block;
        }

        /* Select2 Customization */
        .select2-container--default .select2-selection--single {
            height: 48px !important;
            border: 1.5px solid #e2e8f0 !important;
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
        @media (max-width: 768px) {
            .main-panel {
                margin-left: 0;
                padding: 20px;
            }
            .form-grid {
                grid-template-columns: 1fr;
            }
            .form-group.full-width {
                grid-column: span 1;
            }
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
        }

        /* Loader */
        #loaderIcon {
            margin-left: 10px;
        }
    </style>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        function valid() {
            if(document.addemp.password.value != document.addemp.confirmpassword.value) {
                alert("New Password and Confirm Password Field do not match !!");
                document.addemp.confirmpassword.focus();
                return false;
            }
            return true;
        }

        function checkAvailabilityEmpid() {
            $("#loaderIcon").show();
            jQuery.ajax({
                url: "check_availability.php",
                data: 'empcode='+$("#empcode").val(),
                type: "POST",
                success: function(data) {
                    $("#empid-availability").html(data);
                    $("#loaderIcon").hide();
                },
                error: function() {}
            });
        }

        function checkAvailabilityEmailid() {
            $("#loaderIcon").show();
            jQuery.ajax({
                url: "check_availability.php",
                data: 'emailid='+$("#email").val(),
                type: "POST",
                success: function(data) {
                    $("#emailid-availability").html(data);
                    $("#loaderIcon").hide();
                },
                error: function() {}
            });
        }

        $(document).ready(function() {
            // Initialize Select2 for better dropdowns
            $('select').select2({
                width: '100%',
                theme: 'default'
            });
        });
    </script>
</head>
<body>

<div class="container-scroller">
    
    <!-- Header -->
    <?php include_once('includes/header.php'); ?>
    
    <div class="container-fluid page-body-wrapper">
        
        <!-- Sidebar -->
        <?php include_once('includes/sidebar.php'); ?>
        
        <!-- Main Panel -->
        <div class="main-panel">
            <div class="content-wrapper">

                <!-- Page Header -->
                <div class="page-header">
                    <h3>
                        <i class="fas fa-user-plus"></i>
                        Add Staff
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php"><i class="fas fa-home me-1"></i>Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Add Staff</li>
                        </ol>
                    </nav>
                </div>

                <!-- Alert Messages -->
                <?php if($error){ ?>
                    <div class="errorWrap">
                        <i class="fas fa-exclamation-circle"></i>
                        <strong>ERROR:</strong> <?php echo htmlentities($error); ?>
                    </div>
                <?php } else if($msg){ ?>
                    <div class="succWrap">
                        <i class="fas fa-check-circle"></i>
                        <strong>SUCCESS:</strong> <?php echo htmlentities($msg); ?>
                    </div>
                <?php }?>

                <!-- Form Card -->
                <div class="form-card">
                    <div class="card-header-custom">
                        <h4>
                            <i class="fas fa-chalkboard-teacher"></i>
                            Staff Registration Form
                        </h4>
                    </div>
                    <div class="card-body-custom">
                        <form class="forms-sample" method="post" enctype="multipart/form-data" name="addemp">

                            <!-- Personal Information Section -->
                            <div class="section-divider">
                                <h5>
                                    <i class="fas fa-user-circle"></i>
                                    Personal Information
                                </h5>
                                <div class="divider-line"></div>
                            </div>

                            <div class="form-grid">
                                <div class="form-group">
                                    <label><i class="fas fa-id-badge"></i> Employee Code</label>
                                    <input type="text" name="empcode" id="empcode" onBlur="checkAvailabilityEmpid()" class="form-control" placeholder="Enter unique employee code" required>
                                    <span id="empid-availability" style="font-size:12px;"></span>
                                </div>

                                <div class="form-group">
                                    <label><i class="fas fa-user-tag"></i> First Name</label>
                                    <input type="text" name="firstName" class="form-control" placeholder="Enter first name" required>
                                </div>

                                <div class="form-group">
                                    <label><i class="fas fa-user-tag"></i> Last Name</label>
                                    <input type="text" name="lastName" class="form-control" placeholder="Enter last name" required>
                                </div>

                                <div class="form-group">
                                    <label><i class="fas fa-envelope"></i> Email</label>
                                    <input type="email" name="email" id="email" onBlur="checkAvailabilityEmailid()" class="form-control" placeholder="Enter email address" required>
                                    <span id="emailid-availability" style="font-size:12px;"></span>
                                </div>

                                <div class="form-group">
                                    <label><i class="fas fa-venus-mars"></i> Gender</label>
                                    <select name="gender" class="form-select" required>
                                        <option value="">Select Gender</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label><i class="fas fa-calendar-alt"></i> Date of Birth</label>
                                    <input type="date" name="dob" class="form-control">
                                </div>

                                <div class="form-group">
                                    <label><i class="fas fa-phone"></i> Mobile Number</label>
                                    <input type="tel" name="mobileno" maxlength="10" class="form-control" placeholder="Enter 10 digit mobile number" required>
                                </div>
                            </div>

                            <!-- Academic Information Section -->
                            <div class="section-divider" style="margin-top: 25px;">
                                <h5>
                                    <i class="fas fa-graduation-cap"></i>
                                    Academic Information
                                </h5>
                                <div class="divider-line"></div>
                            </div>

                            <div class="form-grid">
                                <div class="form-group">
                                    <label><i class="fas fa-book"></i> Course</label>
                                    <select name="courseid" class="form-select" required>
                                        <option value="">Select Course</option>
                                        <?php 
                                        $sql = "SELECT * from tblcourse";
                                        $query = $dbh->prepare($sql);
                                        $query->execute();
                                        $results = $query->fetchAll(PDO::FETCH_OBJ);
                                        if($query->rowCount() > 0) {
                                            foreach($results as $result) { ?>
                                                <option value="<?php echo htmlentities($result->id); ?>">
                                                    <?php echo htmlentities($result->CourseName); ?>
                                                </option>
                                        <?php }} ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label><i class="fas fa-building"></i> Department</label>
                                    <select name="departmentid" class="form-select" required>
                                        <option value="">Select Department</option>
                                        <?php 
                                        $sql = "SELECT * from tbldepartments";
                                        $query = $dbh->prepare($sql);
                                        $query->execute();
                                        $results = $query->fetchAll(PDO::FETCH_OBJ);
                                        if($query->rowCount() > 0) {
                                            foreach($results as $result) { ?>
                                                <option value="<?php echo htmlentities($result->id); ?>">
                                                    <?php echo htmlentities($result->DepartmentName); ?>
                                                </option>
                                        <?php }} ?>
                                    </select>
                                </div>

                                <div class="form-group full-width">
                                    <label><i class="fas fa-book-open"></i> Subject</label>
                                    <select name="subjects" class="form-select">
                                        <option value="">Select Subject</option>
                                        <?php 
                                        $sql = "SELECT SubjectName from tblsubjects";
                                        $query = $dbh->prepare($sql);
                                        $query->execute();
                                        $results = $query->fetchAll(PDO::FETCH_OBJ);
                                        if($query->rowCount() > 0) {
                                            foreach($results as $result) { ?>
                                                <option value="<?php echo htmlentities($result->SubjectName); ?>">
                                                    <?php echo htmlentities($result->SubjectName); ?>
                                                </option>
                                        <?php }} ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Address Information Section -->
                            <div class="section-divider" style="margin-top: 25px;">
                                <h5>
                                    <i class="fas fa-map-marker-alt"></i>
                                    Address Information
                                </h5>
                                <div class="divider-line"></div>
                            </div>

                            <div class="form-grid">
                                <div class="form-group full-width">
                                    <label><i class="fas fa-address-card"></i> Address</label>
                                    <input type="text" name="address" class="form-control" placeholder="Enter address" required>
                                </div>

                                <div class="form-group">
                                    <label><i class="fas fa-city"></i> City/Town</label>
                                    <input type="text" name="city" class="form-control" placeholder="Enter city" required>
                                </div>

                                <div class="form-group">
                                    <label><i class="fas fa-globe"></i> Country</label>
                                    <input type="text" name="country" class="form-control" placeholder="Enter country" required>
                                </div>
                            </div>

                            <!-- Login Information Section -->
                            <div class="section-divider" style="margin-top: 25px;">
                                <h5>
                                    <i class="fas fa-lock"></i>
                                    Login Information
                                </h5>
                                <div class="divider-line"></div>
                            </div>

                            <div class="form-grid">
                                <div class="form-group">
                                    <label><i class="fas fa-key"></i> Password</label>
                                    <input type="password" name="password" id="password" class="form-control" placeholder="Enter password" required>
                                </div>

                                <div class="form-group">
                                    <label><i class="fas fa-redo-alt"></i> Confirm Password</label>
                                    <input type="password" name="confirmpassword" id="confirm" class="form-control" placeholder="Re-enter password" required>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" name="add" onclick="return valid();" class="btn-submit">
                                <i class="fas fa-save"></i>
                                Add Staff
                            </button>

                        </form>
                    </div>
                </div>

            </div>

            <!-- Footer -->
            <?php include_once('includes/footer.php'); ?>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="vendors/js/vendor.bundle.base.js"></script>
<script src="js/off-canvas.js"></script>
<script src="js/misc.js"></script>

</body>
</html>
<?php } ?>