<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if (strlen($_SESSION['sturecmsaid'])==0) {
    header('location:logout.php');
} else {
    if(isset($_POST['submit'])){

        $stuname=$_POST['stuname'];
        $stuemail=$_POST['stuemail'];
        $roolid=$_POST['rollid'];
        $gender=$_POST['gender'];
        $courseid=$_POST['courseid'];
        $departmentid=$_POST['departmentid'];
        $dob=$_POST['dob'];
        $stuid=$_POST['stuid'];
        $fname=$_POST['fname'];
        $mname=$_POST['mname'];
        $connum=$_POST['connum'];
        $altconnum=$_POST['altconnum'];
        $address=$_POST['address'];
        $uname=$_POST['uname'];
        $password=md5($_POST['password']);
        $image=$_FILES["image"]["name"];

        // Duplicate check
        $ret="SELECT UserName,StuID FROM tblstudent WHERE UserName=:uname OR StuID=:stuid";
        $query= $dbh->prepare($ret);
        $query->bindParam(':uname',$uname,PDO::PARAM_STR);
        $query->bindParam(':stuid',$stuid,PDO::PARAM_STR);
        $query->execute();

        if($query->rowCount() == 0){
            $extension = strtolower(pathinfo($image, PATHINFO_EXTENSION));
            $allowed_extensions = array("jpg","jpeg","png","gif");

            if(!in_array($extension,$allowed_extensions)){
                echo "<script>alert('Only JPG, JPEG, PNG, GIF allowed');</script>";
            } else {
                $image=md5($image).time().".".$extension;
                move_uploaded_file($_FILES["image"]["tmp_name"],"images/".$image);

                $sql="INSERT INTO tblstudent
                (StudentName,StudentEmail,RollId,Gender,CourseId,DepartmentId,
                DOB,StuID,FatherName,MotherName,ContactNumber,AltenateNumber,
                Address,UserName,Password,Image)
                VALUES
                (:stuname,:stuemail,:roolid,:gender,:courseid,:departmentid,
                :dob,:stuid,:fname,:mname,:connum,:altconnum,
                :address,:uname,:password,:image)";

                $query=$dbh->prepare($sql);
                $query->bindParam(':stuname',$stuname,PDO::PARAM_STR);
                $query->bindParam(':stuemail',$stuemail,PDO::PARAM_STR);
                $query->bindParam(':roolid',$roolid,PDO::PARAM_STR);
                $query->bindParam(':gender',$gender,PDO::PARAM_STR);
                $query->bindParam(':courseid',$courseid,PDO::PARAM_INT);
                $query->bindParam(':departmentid',$departmentid,PDO::PARAM_INT);
                $query->bindParam(':dob',$dob,PDO::PARAM_STR);
                $query->bindParam(':stuid',$stuid,PDO::PARAM_STR);
                $query->bindParam(':fname',$fname,PDO::PARAM_STR);
                $query->bindParam(':mname',$mname,PDO::PARAM_STR);
                $query->bindParam(':connum',$connum,PDO::PARAM_STR);
                $query->bindParam(':altconnum',$altconnum,PDO::PARAM_STR);
                $query->bindParam(':address',$address,PDO::PARAM_STR);
                $query->bindParam(':uname',$uname,PDO::PARAM_STR);
                $query->bindParam(':password',$password,PDO::PARAM_STR);
                $query->bindParam(':image',$image,PDO::PARAM_STR);

                $query->execute();

                $LastInsertId=$dbh->lastInsertId();

                if ($LastInsertId>0) {
                    echo "<script>alert('Student added successfully');</script>";
                    echo "<script>window.location.href='add-students.php'</script>";
                } else {
                    echo "<script>alert('Something went wrong');</script>";
                }
            }
        } else {
            echo "<script>alert('Username or Student ID already exists');</script>";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Management System | Add Students</title>

    <!-- Google Fonts - Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: #f3f6f9;
        }

        /* Main Panel */
        .main-panel {
            margin-left: 260px;
            padding: 30px;
            min-height: 100vh;
            background: #f3f6f9;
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
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 32px;
        }
        .breadcrumb {
            margin: 0;
            background: transparent;
            padding: 8px 15px;
            border-radius: 30px;
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .breadcrumb-item a {
            color: #4361ee;
            text-decoration: none;
            font-weight: 500;
        }
        .breadcrumb-item.active {
            color: #64748b;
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
            box-shadow: 0 15px 50px rgba(0,0,0,0.12);
        }
        .form-header {
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            padding: 25px 30px;
        }
        .form-header h4 {
            color: white;
            margin: 0;
            font-weight: 600;
            font-size: 22px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .form-header h4 i {
            font-size: 28px;
        }
        .form-body {
            padding: 30px;
        }

        /* Section Headers */
        .section-header {
            background: #f8fafc;
            padding: 15px 20px;
            border-radius: 12px;
            margin: 20px 0 25px 0;
            display: flex;
            align-items: center;
            gap: 12px;
            border-left: 5px solid #4361ee;
        }
        .section-header:first-of-type {
            margin-top: 0;
        }
        .section-header i {
            font-size: 24px;
            color: #4361ee;
            background: white;
            padding: 10px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(67, 97, 238, 0.1);
        }
        .section-header h3 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
            color: #1e293b;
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
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .form-group label i {
            color: #4361ee;
            font-size: 16px;
        }
        .form-control, .form-select {
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            transition: all 0.3s;
            background: white;
        }
        .form-control:focus, .form-select:focus {
            border-color: #4361ee;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
            outline: none;
        }
        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        /* File Input */
        .file-input-wrapper {
            position: relative;
        }
        .file-input-wrapper input[type="file"] {
            padding: 10px;
            background: #f8fafc;
            border: 1.5px dashed #cbd5e1;
            cursor: pointer;
        }
        .file-input-wrapper input[type="file"]::-webkit-file-upload-button {
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            color: white;
            padding: 8px 20px;
            border: none;
            border-radius: 8px;
            margin-right: 15px;
            font-weight: 500;
            cursor: pointer;
        }

        /* Submit Button */
        .btn-submit {
            background: linear-gradient(135deg, #06d6a0, #1b9aaa);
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
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(6, 214, 160, 0.3);
            color: white;
        }
        .btn-submit i {
            font-size: 18px;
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
        @media (max-width: 768px) {
            .main-panel {
                margin-left: 0;
                padding: 15px;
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
    </style>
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
                        Add Students
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php"><i class="fas fa-home me-1"></i>Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Add Students</li>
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
                    <div class="form-header">
                        <h4>
                            <i class="fas fa-graduation-cap"></i>
                            Student Registration Form
                        </h4>
                    </div>
                    <div class="form-body">
                        <form method="post" enctype="multipart/form-data">

                            <!-- Student Information Section -->
                            <div class="section-header">
                                <i class="fas fa-user"></i>
                                <h3>Student Information</h3>
                            </div>

                            <div class="form-grid">
                                <div class="form-group">
                                    <label><i class="fas fa-user-tag"></i> Student Name</label>
                                    <input type="text" name="stuname" class="form-control" placeholder="Enter full name" required>
                                </div>

                                <div class="form-group">
                                    <label><i class="fas fa-envelope"></i> Student Email</label>
                                    <input type="email" name="stuemail" class="form-control" placeholder="Enter email address" required>
                                </div>

                                <div class="form-group">
                                    <label><i class="fas fa-book"></i> Course</label>
                                    <select name="courseid" class="form-select" required>
                                        <option value="">Select Course</option>
                                        <?php
                                        $sql = "SELECT * FROM tblcourse";
                                        $query = $dbh->prepare($sql);
                                        $query->execute();
                                        $results=$query->fetchAll(PDO::FETCH_OBJ);
                                        foreach($results as $result){
                                            echo "<option value='".htmlentities($result->id)."'>".htmlentities($result->CourseName)."</option>";
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label><i class="fas fa-building"></i> Department</label>
                                    <select name="departmentid" class="form-select" required>
                                        <option value="">Select Department</option>
                                        <?php
                                        $sql = "SELECT * FROM tbldepartments";
                                        $query = $dbh->prepare($sql);
                                        $query->execute();
                                        $results=$query->fetchAll(PDO::FETCH_OBJ);
                                        foreach($results as $result){
                                            echo "<option value='".htmlentities($result->id)."'>".htmlentities($result->DepartmentName)."</option>";
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label><i class="fas fa-id-card"></i> Roll ID</label>
                                    <input type="text" name="rollid" class="form-control" placeholder="Enter roll number" maxlength="5" required>
                                </div>

                                <div class="form-group">
                                    <label><i class="fas fa-venus-mars"></i> Gender</label>
                                    <select name="gender" class="form-select" required>
                                        <option value="">Select Gender</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label><i class="fas fa-calendar-alt"></i> Date of Birth</label>
                                    <input type="date" name="dob" class="form-control" required>
                                </div>

                                <div class="form-group">
                                    <label><i class="fas fa-id-badge"></i> Student ID</label>
                                    <input type="text" name="stuid" class="form-control" placeholder="Enter student ID" required>
                                </div>

                                <div class="form-group full-width">
                                    <label><i class="fas fa-camera"></i> Student Photo</label>
                                    <div class="file-input-wrapper">
                                        <input type="file" name="image" class="form-control" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Parents Details Section -->
                            <div class="section-header">
                                <i class="fas fa-users"></i>
                                <h3>Parents / Guardian's Details</h3>
                            </div>

                            <div class="form-grid">
                                <div class="form-group">
                                    <label><i class="fas fa-male"></i> Father's Name</label>
                                    <input type="text" name="fname" class="form-control" placeholder="Enter father's name" required>
                                </div>

                                <div class="form-group">
                                    <label><i class="fas fa-female"></i> Mother's Name</label>
                                    <input type="text" name="mname" class="form-control" placeholder="Enter mother's name" required>
                                </div>

                                <div class="form-group">
                                    <label><i class="fas fa-phone"></i> Contact Number</label>
                                    <input type="text" name="connum" class="form-control" placeholder="10 digit mobile number" maxlength="10" pattern="[0-9]+" required>
                                </div>

                                <div class="form-group">
                                    <label><i class="fas fa-phone-alt"></i> Alternate Contact Number</label>
                                    <input type="text" name="altconnum" class="form-control" placeholder="10 digit mobile number" maxlength="10" pattern="[0-9]+" required>
                                </div>

                                <div class="form-group full-width">
                                    <label><i class="fas fa-map-marker-alt"></i> Address</label>
                                    <textarea name="address" class="form-control" placeholder="Enter complete address" required></textarea>
                                </div>
                            </div>

                            <!-- Login Details Section -->
                            <div class="section-header">
                                <i class="fas fa-lock"></i>
                                <h3>Login Details</h3>
                            </div>

                            <div class="form-grid">
                                <div class="form-group">
                                    <label><i class="fas fa-user-circle"></i> Username</label>
                                    <input type="text" name="uname" class="form-control" placeholder="Choose username" required>
                                </div>

                                <div class="form-group">
                                    <label><i class="fas fa-key"></i> Password</label>
                                    <input type="password" name="password" class="form-control" placeholder="Choose password" required>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" name="submit" class="btn-submit">
                                <i class="fas fa-save"></i>
                                Add Student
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
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        // Initialize Select2 for better dropdowns
        $('select').select2({
            width: '100%',
            theme: 'bootstrap-5'
        });
    });
</script>

</body>
</html>
<?php } ?>