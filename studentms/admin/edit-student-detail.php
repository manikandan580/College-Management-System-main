<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if (strlen($_SESSION['sturecmsaid'])==0) {
    header('location:logout.php');
} else {

    // Handle Edit - Fetch student data
    $editid = isset($_GET['editid']) ? intval($_GET['editid']) : 0;
    $studentData = null;
    
    if($editid > 0) {
        $sql = "SELECT s.*, c.CourseName, d.DepartmentName 
                FROM tblstudent s
                LEFT JOIN tblcourse c ON c.ID = s.CourseId
                LEFT JOIN tbldepartments d ON d.ID = s.DepartmentId
                WHERE s.StudentId = :editid";
        $query = $dbh->prepare($sql);
        $query->bindParam(':editid', $editid, PDO::PARAM_INT);
        $query->execute();
        $studentData = $query->fetch(PDO::FETCH_OBJ);
        
        if(!$studentData) {
            echo "<script>alert('Student not found!');</script>";
            echo "<script>window.location.href='manage-students.php'</script>";
            exit();
        }
    }

    // Handle Add/Update
    if(isset($_POST['submit'])) {
        $stuname = $_POST['stuname'];
        $stuemail = $_POST['stuemail'];
        $roolid = $_POST['rollid'];
        $gender = $_POST['gender'];
        $courseid = $_POST['courseid'];
        $departmentid = $_POST['departmentid'];
        $year = $_POST['year'];
        $dob = $_POST['dob'];
        $stuid = $_POST['stuid'];
        $fname = $_POST['fname'];
        $mname = $_POST['mname'];
        $connum = $_POST['connum'];
        $altconnum = $_POST['altconnum'];
        $address = $_POST['address'];
        $uname = $_POST['uname'];
        
        $editid = $_POST['editid'] ?? 0;

        // Handle Image Upload
        $image = $_FILES["image"]["name"];
        $old_image = $_POST['old_image'] ?? '';

        // Check for duplicate username/stuid only for new entries
        if($editid == 0) {
            $ret = "SELECT UserName, StuID FROM tblstudent WHERE UserName=:uname OR StuID=:stuid";
            $query = $dbh->prepare($ret);
            $query->bindParam(':uname', $uname, PDO::PARAM_STR);
            $query->bindParam(':stuid', $stuid, PDO::PARAM_STR);
            $query->execute();

            if($query->rowCount() > 0) {
                echo "<script>alert('Username or Student ID already exists');</script>";
                exit();
            }
        }

        // Handle Image Upload
        if(!empty($image)) {
            $extension = strtolower(pathinfo($image, PATHINFO_EXTENSION));
            $allowed_extensions = array("jpg", "jpeg", "png", "gif");

            if(!in_array($extension, $allowed_extensions)) {
                echo "<script>alert('Only JPG, JPEG, PNG, GIF allowed');</script>";
                exit();
            }
            
            $image = md5($image) . time() . "." . $extension;
            move_uploaded_file($_FILES["image"]["tmp_name"], "images/" . $image);
        } else {
            $image = $old_image;
        }

        if($editid > 0) {
            // Update existing student
            $password = !empty($_POST['password']) ? md5($_POST['password']) : $studentData->Password;
            
            $sql = "UPDATE tblstudent SET 
                    StudentName=:stuname,
                    StudentEmail=:stuemail,
                    RollId=:roolid,
                    Gender=:gender,
                    CourseId=:courseid,
                    DepartmentId=:departmentid,
                    Year=:year,
                    DOB=:dob,
                    StuID=:stuid,
                    FatherName=:fname,
                    MotherName=:mname,
                    ContactNumber=:connum,
                    AltenateNumber=:altconnum,
                    Address=:address,
                    UserName=:uname,
                    Password=:password,
                    Image=:image
                    WHERE StudentId=:editid";
                    
            $query = $dbh->prepare($sql);
            $query->bindParam(':editid', $editid, PDO::PARAM_INT);
        } else {
            // Insert new student
            $password = md5($_POST['password']);
            
            $sql = "INSERT INTO tblstudent
                    (StudentName, StudentEmail, RollId, Gender, CourseId, DepartmentId, Year,
                    DOB, StuID, FatherName, MotherName, ContactNumber, AltenateNumber,
                    Address, UserName, Password, Image)
                    VALUES
                    (:stuname, :stuemail, :roolid, :gender, :courseid, :departmentid, :year,
                    :dob, :stuid, :fname, :mname, :connum, :altconnum,
                    :address, :uname, :password, :image)";
                    
            $query = $dbh->prepare($sql);
        }

        // Bind common parameters
        $query->bindParam(':stuname', $stuname, PDO::PARAM_STR);
        $query->bindParam(':stuemail', $stuemail, PDO::PARAM_STR);
        $query->bindParam(':roolid', $roolid, PDO::PARAM_STR);
        $query->bindParam(':gender', $gender, PDO::PARAM_STR);
        $query->bindParam(':courseid', $courseid, PDO::PARAM_INT);
        $query->bindParam(':departmentid', $departmentid, PDO::PARAM_INT);
        $query->bindParam(':year', $year, PDO::PARAM_STR);
        $query->bindParam(':dob', $dob, PDO::PARAM_STR);
        $query->bindParam(':stuid', $stuid, PDO::PARAM_STR);
        $query->bindParam(':fname', $fname, PDO::PARAM_STR);
        $query->bindParam(':mname', $mname, PDO::PARAM_STR);
        $query->bindParam(':connum', $connum, PDO::PARAM_STR);
        $query->bindParam(':altconnum', $altconnum, PDO::PARAM_STR);
        $query->bindParam(':address', $address, PDO::PARAM_STR);
        $query->bindParam(':uname', $uname, PDO::PARAM_STR);
        $query->bindParam(':password', $password, PDO::PARAM_STR);
        $query->bindParam(':image', $image, PDO::PARAM_STR);

        if($query->execute()) {
            if($editid > 0) {
                echo "<script>alert('Student updated successfully');</script>";
                echo "<script>window.location.href='manage-students.php'</script>";
            } else {
                echo "<script>alert('Student added successfully');</script>";
                echo "<script>window.location.href='add-students.php'</script>";
            }
        } else {
            echo "<script>alert('Something went wrong');</script>";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Management System | <?php echo $editid > 0 ? 'Edit' : 'Add'; ?> Students</title>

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

        /* Back Button */
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: white;
            color: #4361ee;
            border: 1.5px solid #4361ee;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s;
            margin-bottom: 20px;
        }
        .back-btn:hover {
            background: #4361ee;
            color: white;
            transform: translateX(-3px);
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

        /* Readonly fields */
        .form-control[readonly] {
            background-color: #f8fafc;
            cursor: not-allowed;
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

        /* Current Image */
        .current-image {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-top: 10px;
        }
        .current-image img {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            object-fit: cover;
            border: 2px solid #e2e8f0;
        }
        .current-image span {
            font-size: 14px;
            color: #64748b;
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

                <!-- Back Button -->
                <a href="manage-students.php" class="back-btn">
                    <i class="fas fa-arrow-left"></i>
                    Back to Students Management
                </a>

                <!-- Page Header -->
                <div class="page-header">
                    <h3>
                        <i class="fas fa-user-plus"></i>
                        <?php echo $editid > 0 ? 'Edit Student' : 'Add New Student'; ?>
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php"><i class="fas fa-home me-1"></i>Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="manage-students.php">Students</a></li>
                            <li class="breadcrumb-item active"><?php echo $editid > 0 ? 'Edit' : 'Add'; ?> Student</li>
                        </ol>
                    </nav>
                </div>

                <!-- Form Card -->
                <div class="form-card">
                    <div class="form-header">
                        <h4>
                            <i class="fas fa-graduation-cap"></i>
                            <?php echo $editid > 0 ? 'Edit Student Information' : 'Student Registration Form'; ?>
                        </h4>
                    </div>
                    <div class="form-body">
                        <form method="post" enctype="multipart/form-data">
                            
                            <input type="hidden" name="editid" value="<?php echo $editid; ?>">
                            
                            <?php if($editid > 0 && $studentData) { ?>
                            <input type="hidden" name="old_image" value="<?php echo $studentData->Image; ?>">
                            <?php } ?>

                            <!-- Student Information Section -->
                            <div class="section-header">
                                <i class="fas fa-user"></i>
                                <h3>Student Information</h3>
                            </div>

                            <div class="form-grid">
                                <div class="form-group">
                                    <label><i class="fas fa-user-tag"></i> Student Name</label>
                                    <input type="text" name="stuname" class="form-control" 
                                           value="<?php echo $editid > 0 ? htmlentities($studentData->StudentName) : ''; ?>" 
                                           placeholder="Enter full name" required>
                                </div>

                                <div class="form-group">
                                    <label><i class="fas fa-envelope"></i> Student Email</label>
                                    <input type="email" name="stuemail" class="form-control" 
                                           value="<?php echo $editid > 0 ? htmlentities($studentData->StudentEmail) : ''; ?>" 
                                           placeholder="Enter email address" required>
                                </div>

                                <div class="form-group">
                                    <label><i class="fas fa-book"></i> Course</label>
                                    <select name="courseid" class="form-select" required>
                                        <option value="">Select Course</option>
                                        <?php
                                        $sql = "SELECT * FROM tblcourse";
                                        $query = $dbh->prepare($sql);
                                        $query->execute();
                                        $results = $query->fetchAll(PDO::FETCH_OBJ);
                                        foreach($results as $result) {
                                            $selected = ($editid > 0 && $studentData->CourseId == $result->id) ? 'selected' : '';
                                            echo "<option value='".htmlentities($result->id)."' $selected>".htmlentities($result->CourseName)."</option>";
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
                                        $results = $query->fetchAll(PDO::FETCH_OBJ);
                                        foreach($results as $result) {
                                            $selected = ($editid > 0 && $studentData->DepartmentId == $result->id) ? 'selected' : '';
                                            echo "<option value='".htmlentities($result->id)."' $selected>".htmlentities($result->DepartmentName)."</option>";
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label><i class="fas fa-calendar-alt"></i> Year</label>
                                    <select name="year" class="form-select" required>
                                        <option value="">Select Year</option>
                                        <?php for($y = 1; $y <= 4; $y++) { 
                                            $selected = ($editid > 0 && $studentData->Year == $y) ? 'selected' : '';
                                        ?>
                                        <option value="<?php echo $y; ?>" <?php echo $selected; ?>><?php echo $y; ?><?php echo $y == 1 ? 'st' : ($y == 2 ? 'nd' : ($y == 3 ? 'rd' : 'th')); ?> Year</option>
                                        <?php } ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label><i class="fas fa-id-card"></i> Roll ID</label>
                                    <input type="text" name="rollid" class="form-control" 
                                           value="<?php echo $editid > 0 ? htmlentities($studentData->RollId) : ''; ?>" 
                                           placeholder="Enter roll number" maxlength="5" required>
                                </div>

                                <div class="form-group">
                                    <label><i class="fas fa-venus-mars"></i> Gender</label>
                                    <select name="gender" class="form-select" required>
                                        <option value="">Select Gender</option>
                                        <option value="Male" <?php echo ($editid > 0 && $studentData->Gender == 'Male') ? 'selected' : ''; ?>>Male</option>
                                        <option value="Female" <?php echo ($editid > 0 && $studentData->Gender == 'Female') ? 'selected' : ''; ?>>Female</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label><i class="fas fa-calendar-alt"></i> Date of Birth</label>
                                    <input type="date" name="dob" class="form-control" 
                                           value="<?php echo $editid > 0 ? htmlentities($studentData->DOB) : ''; ?>" required>
                                </div>

                                <div class="form-group">
                                    <label><i class="fas fa-id-badge"></i> Student ID</label>
                                    <input type="text" name="stuid" class="form-control" 
                                           value="<?php echo $editid > 0 ? htmlentities($studentData->StuID) : ''; ?>" 
                                           placeholder="Enter student ID" <?php echo $editid > 0 ? 'readonly' : 'required'; ?>>
                                    <?php if($editid > 0) { ?>
                                    <small class="text-muted">Student ID cannot be changed</small>
                                    <?php } ?>
                                </div>

                                <div class="form-group full-width">
                                    <label><i class="fas fa-camera"></i> Student Photo</label>
                                    <div class="file-input-wrapper">
                                        <input type="file" name="image" class="form-control" <?php echo $editid > 0 ? '' : 'required'; ?>>
                                    </div>
                                    <?php if($editid > 0 && $studentData->Image) { ?>
                                    <div class="current-image">
                                        <img src="images/<?php echo $studentData->Image; ?>" alt="Current Photo">
                                        <span>Current Photo (Leave empty to keep current)</span>
                                    </div>
                                    <?php } ?>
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
                                    <input type="text" name="fname" class="form-control" 
                                           value="<?php echo $editid > 0 ? htmlentities($studentData->FatherName) : ''; ?>" 
                                           placeholder="Enter father's name" required>
                                </div>

                                <div class="form-group">
                                    <label><i class="fas fa-female"></i> Mother's Name</label>
                                    <input type="text" name="mname" class="form-control" 
                                           value="<?php echo $editid > 0 ? htmlentities($studentData->MotherName) : ''; ?>" 
                                           placeholder="Enter mother's name" required>
                                </div>

                                <div class="form-group">
                                    <label><i class="fas fa-phone"></i> Contact Number</label>
                                    <input type="text" name="connum" class="form-control" 
                                           value="<?php echo $editid > 0 ? htmlentities($studentData->ContactNumber) : ''; ?>" 
                                           placeholder="10 digit mobile number" maxlength="10" pattern="[0-9]+" required>
                                </div>

                                <div class="form-group">
                                    <label><i class="fas fa-phone-alt"></i> Alternate Contact Number</label>
                                    <input type="text" name="altconnum" class="form-control" 
                                           value="<?php echo $editid > 0 ? htmlentities($studentData->AltenateNumber) : ''; ?>" 
                                           placeholder="10 digit mobile number" maxlength="10" pattern="[0-9]+" required>
                                </div>

                                <div class="form-group full-width">
                                    <label><i class="fas fa-map-marker-alt"></i> Address</label>
                                    <textarea name="address" class="form-control" placeholder="Enter complete address" required><?php echo $editid > 0 ? htmlentities($studentData->Address) : ''; ?></textarea>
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
                                    <input type="text" name="uname" class="form-control" 
                                           value="<?php echo $editid > 0 ? htmlentities($studentData->UserName) : ''; ?>" 
                                           placeholder="Choose username" <?php echo $editid > 0 ? 'readonly' : 'required'; ?>>
                                    <?php if($editid > 0) { ?>
                                    <small class="text-muted">Username cannot be changed</small>
                                    <?php } ?>
                                </div>

                                <div class="form-group">
                                    <label><i class="fas fa-key"></i> Password</label>
                                    <input type="password" name="password" class="form-control" 
                                           placeholder="<?php echo $editid > 0 ? 'Leave empty to keep current' : 'Choose password'; ?>">
                                    <?php if($editid > 0) { ?>
                                    <small class="text-muted">Leave empty to keep current password</small>
                                    <?php } ?>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" name="submit" class="btn-submit">
                                <i class="fas fa-save"></i>
                                <?php echo $editid > 0 ? 'Update Student' : 'Add Student'; ?>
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

        // Form validation
        $('form').on('submit', function(e) {
            let name = $('input[name="stuname"]').val().trim();
            let email = $('input[name="stuemail"]').val().trim();
            let rollid = $('input[name="rollid"]').val().trim();
            let contact = $('input[name="connum"]').val().trim();
            
            if(name === '') {
                e.preventDefault();
                alert('Please enter student name');
                return false;
            }
            
            if(email === '') {
                e.preventDefault();
                alert('Please enter email address');
                return false;
            }
            
            if(rollid === '') {
                e.preventDefault();
                alert('Please enter roll ID');
                return false;
            }
            
            // Validate phone number (10 digits)
            const phoneRegex = /^[0-9]{10}$/;
            if(!phoneRegex.test(contact)) {
                e.preventDefault();
                alert('Please enter a valid 10-digit contact number');
                return false;
            }
            
            <?php if($editid == 0) { ?>
            let password = $('input[name="password"]').val().trim();
            if(password === '') {
                e.preventDefault();
                alert('Please enter password');
                return false;
            }
            
            if(password.length < 6) {
                e.preventDefault();
                alert('Password must be at least 6 characters long');
                return false;
            }
            <?php } ?>
            
            // Confirm for edit
            <?php if($editid > 0) { ?>
            if(!confirm('Are you sure you want to update this student?')) {
                e.preventDefault();
                return false;
            }
            <?php } ?>
        });
    });
</script>

</body>
</html>
<?php } ?>