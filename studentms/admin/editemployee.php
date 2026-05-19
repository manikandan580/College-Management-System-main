<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(strlen($_SESSION['sturecmsaid'])==0) {   
    header('location:index.php');
} else {
    $emplogin = intval($_GET['empid']);
    
    if(isset($_POST['update'])) {
        $fname = $_POST['firstName'];
        $lname = $_POST['lastName'];   
        $gender = $_POST['gender']; 
        $dob = $_POST['dob']; 
        $courseid = $_POST['courseid'];
        $departmentid = $_POST['departmentid'];
        $subjects = $_POST['subjects']; 
        $address = $_POST['address']; 
        $city = $_POST['city']; 
        $country = $_POST['country']; 
        $mobileno = $_POST['mobileno']; 
        
        $sql = "UPDATE tblemployees SET 
                FirstName=:fname, 
                LastName=:lname, 
                Gender=:gender, 
                Dob=:dob, 
                CourseId=:courseid, 
                DepartmentId=:departmentid,
                Subjects=:subjects, 
                Address=:address, 
                City=:city, 
                Country=:country, 
                Phonenumber=:mobileno 
                WHERE id=:emplogin";
                
        $query = $dbh->prepare($sql);
        $query->bindParam(':fname', $fname, PDO::PARAM_STR);
        $query->bindParam(':lname', $lname, PDO::PARAM_STR);
        $query->bindParam(':gender', $gender, PDO::PARAM_STR);
        $query->bindParam(':dob', $dob, PDO::PARAM_STR);
        $query->bindParam(':courseid', $courseid, PDO::PARAM_INT);
        $query->bindParam(':departmentid', $departmentid, PDO::PARAM_INT);
        $query->bindParam(':subjects', $subjects, PDO::PARAM_STR);
        $query->bindParam(':address', $address, PDO::PARAM_STR);
        $query->bindParam(':city', $city, PDO::PARAM_STR);
        $query->bindParam(':country', $country, PDO::PARAM_STR);
        $query->bindParam(':mobileno', $mobileno, PDO::PARAM_STR);
        $query->bindParam(':emplogin', $emplogin, PDO::PARAM_INT);
        
        if($query->execute()) {
            $msg = "Employee record updated Successfully";
        } else {
            $error = "Something went wrong!";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Management System | Edit Staff</title>

    <!-- Google Fonts - Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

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
            background: #f4f7fc;
        }

        /* Main Panel */
        .main-panel {
            margin-left: 280px;
            margin-top: 70px;
            padding: 30px;
            min-height: calc(100vh - 70px);
            background: #f4f7fc;
            transition: all 0.3s;
        }

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e0e7ff;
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
            color: #4361ee;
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
            color: #4361ee;
            text-decoration: none;
            font-weight: 500;
        }
        .breadcrumb-item.active {
            color: #64748b;
        }

        /* Alert Messages */
        .alert-custom {
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            animation: slideIn 0.3s ease;
            border: none;
        }
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }
        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #ef4444;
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
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            overflow: hidden;
            border: 1px solid #e9ecef;
            max-width: 900px;
            margin: 0 auto;
        }

        .card-header-custom {
            background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            padding: 25px 30px;
        }
        .card-header-custom h4 {
            color: white;
            margin: 0;
            font-size: 24px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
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
            margin-bottom: 20px;
        }
        .form-group.full-width {
            grid-column: span 2;
        }
        .form-group label {
            font-weight: 600;
            color: #475569;
            margin-bottom: 8px;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .form-group label i {
            color: #4361ee;
            font-size: 16px;
        }

        /* Form Controls */
        .form-control, .form-select {
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 18px;
            font-size: 15px;
            transition: all 0.3s;
            width: 100%;
        }
        .form-control:focus, .form-select:focus {
            border-color: #4361ee;
            outline: none;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }
        
        /* Readonly Field */
        .form-control[readonly] {
            background-color: #f8fafc;
            cursor: not-allowed;
        }

        /* Section Header */
        .section-header {
            grid-column: span 2;
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 20px 0 15px 0;
            padding-bottom: 10px;
            border-bottom: 2px solid #e0e7ff;
        }
        .section-header i {
            font-size: 24px;
            color: #4361ee;
            background: #eef2ff;
            padding: 8px;
            border-radius: 10px;
        }
        .section-header h5 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
            color: #1e293b;
        }

        /* Submit Button */
        .btn-update {
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            color: white;
            border: none;
            padding: 16px 30px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s;
            width: 100%;
            cursor: pointer;
            margin-top: 10px;
        }
        .btn-update:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(67, 97, 238, 0.4);
        }
        .btn-update i {
            font-size: 18px;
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

        /* Select2 Customization */
        .select2-container--default .select2-selection--single {
            height: 52px !important;
            border: 1.5px solid #e2e8f0 !important;
            border-radius: 12px !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 52px !important;
            font-size: 15px;
            padding-left: 18px;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 52px !important;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-panel {
                margin-left: 0;
                padding: 20px;
            }
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            .form-grid {
                grid-template-columns: 1fr;
            }
            .form-group.full-width {
                grid-column: span 1;
            }
            .section-header {
                grid-column: span 1;
            }
            .card-header-custom h4 {
                font-size: 20px;
            }
        }
    </style>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap 5 JS -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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
                <a href="manageemployee.php" class="back-btn">
                    <i class="fas fa-arrow-left"></i>
                    Back to Staff Management
                </a>

                <!-- Page Header -->
                <div class="page-header">
                    <h3>
                        <i class="fas fa-user-edit"></i>
                        Edit Staff
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="manageemployee.php">Staff</a></li>
                            <li class="breadcrumb-item active">Edit Staff</li>
                        </ol>
                    </nav>
                </div>

                <!-- Alert Messages -->
                <?php if(isset($error)){ ?>
                    <div class="alert-custom alert-danger">
                        <i class="fas fa-exclamation-circle fa-lg"></i>
                        <span><?php echo htmlentities($error); ?></span>
                    </div>
                <?php } ?>

                <?php if(isset($msg)){ ?>
                    <div class="alert-custom alert-success">
                        <i class="fas fa-check-circle fa-lg"></i>
                        <span><?php echo htmlentities($msg); ?></span>
                    </div>
                <?php } ?>

                <!-- Form Card -->
                <div class="form-card">
                    <div class="card-header-custom">
                        <h4>
                            <i class="fas fa-user-edit"></i>
                            Edit Staff Information
                        </h4>
                    </div>
                    <div class="card-body-custom">

                        <?php 
                        $emplogin = intval($_GET['empid']);
                        $sql = "SELECT * FROM tblemployees WHERE id = :emplogin";
                        $query = $dbh->prepare($sql);
                        $query->bindParam(':emplogin', $emplogin, PDO::PARAM_INT);
                        $query->execute();
                        $results = $query->fetchAll(PDO::FETCH_OBJ);
                        
                        if($query->rowCount() > 0) {
                            foreach($results as $result) { 
                        ?>

                        <form method="post" id="editForm">

                            <!-- Personal Information Section -->
                            <div class="section-header">
                                <i class="fas fa-user-circle"></i>
                                <h5>Personal Information</h5>
                            </div>

                            <div class="form-grid">
                                <!-- Employee Code (Readonly) -->
                                <div class="form-group">
                                    <label>
                                        <i class="fas fa-id-badge"></i>
                                        Employee Code
                                    </label>
                                    <input type="text" 
                                           name="empcode" 
                                           class="form-control" 
                                           value="<?php echo htmlentities($result->EmpId); ?>" 
                                           readonly>
                                    <span id="empid-availability" style="font-size:12px;"></span> 
                                </div>

                                <!-- First Name -->
                                <div class="form-group">
                                    <label>
                                        <i class="fas fa-user"></i>
                                        First Name
                                    </label>
                                    <input type="text" 
                                           name="firstName" 
                                           class="form-control" 
                                           value="<?php echo htmlentities($result->FirstName); ?>" 
                                           required>
                                </div>

                                <!-- Last Name -->
                                <div class="form-group">
                                    <label>
                                        <i class="fas fa-user"></i>
                                        Last Name
                                    </label>
                                    <input type="text" 
                                           name="lastName" 
                                           class="form-control" 
                                           value="<?php echo htmlentities($result->LastName); ?>" 
                                           required>
                                </div>

                                <!-- Email (Readonly) -->
                                <div class="form-group">
                                    <label>
                                        <i class="fas fa-envelope"></i>
                                        Email
                                    </label>
                                    <input type="email" 
                                           name="email" 
                                           class="form-control" 
                                           value="<?php echo htmlentities($result->EmailId); ?>" 
                                           readonly>
                                    <span id="emailid-availability" style="font-size:12px;"></span> 
                                </div>

                                <!-- Mobile Number -->
                                <div class="form-group">
                                    <label>
                                        <i class="fas fa-phone"></i>
                                        Mobile Number
                                    </label>
                                    <input type="tel" 
                                           name="mobileno" 
                                           class="form-control" 
                                           value="<?php echo htmlentities($result->Phonenumber); ?>" 
                                           maxlength="10" 
                                           pattern="[0-9]{10}"
                                           required>
                                </div>

                                <!-- Gender -->
                                <div class="form-group">
                                    <label>
                                        <i class="fas fa-venus-mars"></i>
                                        Gender
                                    </label>
                                    <select name="gender" class="form-select" required>
                                        <option value="<?php echo htmlentities($result->Gender); ?>">
                                            <?php echo htmlentities($result->Gender); ?> (Current)
                                        </option>                                          
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>

                                <!-- Date of Birth -->
                                <div class="form-group">
                                    <label>
                                        <i class="fas fa-calendar-alt"></i>
                                        Date of Birth
                                    </label>
                                    <input type="date" 
                                           name="dob" 
                                           class="form-control" 
                                           value="<?php echo htmlentities($result->Dob); ?>" 
                                           required>
                                </div>
                            </div>

                            <!-- Academic Information Section -->
                            <div class="section-header">
                                <i class="fas fa-graduation-cap"></i>
                                <h5>Academic Information</h5>
                            </div>

                            <div class="form-grid">
                                <!-- Course -->
                                <div class="form-group">
                                    <label>
                                        <i class="fas fa-book"></i>
                                        Course
                                    </label>
                                    <select name="courseid" class="form-select" required>
                                        <option value="<?php echo htmlentities($result->CourseId); ?>">
                                            Current Course ID: <?php echo htmlentities($result->CourseId); ?>
                                        </option>
                                        <?php 
                                        $sqlCourse = "SELECT * FROM tblcourse ORDER BY CourseName";
                                        $queryCourse = $dbh->prepare($sqlCourse);
                                        $queryCourse->execute();
                                        $courses = $queryCourse->fetchAll(PDO::FETCH_OBJ);
                                        foreach($courses as $course) { ?>
                                            <option value="<?php echo htmlentities($course->id); ?>">
                                                <?php echo htmlentities($course->CourseName); ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>

                                <!-- Department -->
                                <div class="form-group">
                                    <label>
                                        <i class="fas fa-building"></i>
                                        Department
                                    </label>
                                    <select name="departmentid" class="form-select" required>
                                        <option value="<?php echo htmlentities($result->DepartmentId); ?>">
                                            Current Dept ID: <?php echo htmlentities($result->DepartmentId); ?>
                                        </option>
                                        <?php 
                                        $sqlDept = "SELECT * FROM tbldepartments ORDER BY DepartmentName";
                                        $queryDept = $dbh->prepare($sqlDept);
                                        $queryDept->execute();
                                        $departments = $queryDept->fetchAll(PDO::FETCH_OBJ);
                                        foreach($departments as $dept) { ?>
                                            <option value="<?php echo htmlentities($dept->id); ?>">
                                                <?php echo htmlentities($dept->DepartmentName); ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>

                                <!-- Subject -->
                                <div class="form-group">
                                    <label>
                                        <i class="fas fa-book-open"></i>
                                        Subject
                                    </label>
                                    <select name="subjects" class="form-select" required>
                                        <option value="<?php echo htmlentities($result->Subjects); ?>">
                                            <?php echo htmlentities($result->Subjects); ?> (Current)
                                        </option>
                                        <?php 
                                        $sqlSub = "SELECT SubjectName FROM tblsubjects ORDER BY SubjectName";
                                        $querySub = $dbh->prepare($sqlSub);
                                        $querySub->execute();
                                        $subjects = $querySub->fetchAll(PDO::FETCH_OBJ);
                                        foreach($subjects as $subject) { ?>                                            
                                            <option value="<?php echo htmlentities($subject->SubjectName); ?>">
                                                <?php echo htmlentities($subject->SubjectName); ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Address Information Section -->
                            <div class="section-header">
                                <i class="fas fa-map-marker-alt"></i>
                                <h5>Address Information</h5>
                            </div>

                            <div class="form-grid">
                                <!-- Address (Full Width) -->
                                <div class="form-group full-width">
                                    <label>
                                        <i class="fas fa-address-card"></i>
                                        Address
                                    </label>
                                    <input type="text" 
                                           name="address" 
                                           class="form-control" 
                                           value="<?php echo htmlentities($result->Address); ?>" 
                                           required>
                                </div>

                                <!-- City -->
                                <div class="form-group">
                                    <label>
                                        <i class="fas fa-city"></i>
                                        City/Town
                                    </label>
                                    <input type="text" 
                                           name="city" 
                                           class="form-control" 
                                           value="<?php echo htmlentities($result->City); ?>" 
                                           required>
                                </div>

                                <!-- Country -->
                                <div class="form-group">
                                    <label>
                                        <i class="fas fa-globe"></i>
                                        Country
                                    </label>
                                    <input type="text" 
                                           name="country" 
                                           class="form-control" 
                                           value="<?php echo htmlentities($result->Country); ?>" 
                                           required>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" name="update" class="btn-update">
                                <i class="fas fa-save"></i>
                                Update Staff
                            </button>

                        </form>

                        <?php } } else { ?>
                            <div class="alert-custom alert-warning">
                                <i class="fas fa-exclamation-triangle fa-lg"></i>
                                <span>Staff member not found!</span>
                            </div>
                            <a href="manageemployee.php" class="btn-update" style="background: #4361ee; text-decoration: none; text-align: center;">
                                <i class="fas fa-arrow-left"></i> Back to Staff
                            </a>
                        <?php } ?>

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

<script>
$(document).ready(function() {
    // Initialize Select2 for dropdowns
    $('#courseid, #departmentid, #subjects, select[name="gender"]').select2({
        width: '100%',
        placeholder: 'Select an option'
    });

    // Form validation
    $('#editForm').on('submit', function(e) {
        let firstName = $('input[name="firstName"]').val().trim();
        let lastName = $('input[name="lastName"]').val().trim();
        let mobile = $('input[name="mobileno"]').val().trim();
        
        if(firstName === '' || lastName === '') {
            e.preventDefault();
            alert('Please enter full name');
            return false;
        }
        
        // Validate phone number (10 digits)
        const phoneRegex = /^[0-9]{10}$/;
        if(!phoneRegex.test(mobile)) {
            e.preventDefault();
            alert('Please enter a valid 10-digit mobile number');
            return false;
        }
        
        // Confirm update
        if(!confirm('Are you sure you want to update this staff member?')) {
            e.preventDefault();
            return false;
        }
    });

    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        $('.alert-custom').fadeOut('slow');
    }, 5000);
});
</script>

</body>
</html>
<?php } ?>