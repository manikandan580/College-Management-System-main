<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if (strlen($_SESSION['sturecmsaid'])==0) {
    header('location:logout.php');
} else {
    if(isset($_POST['submit'])) {
        $adminid = $_SESSION['sturecmsaid'];
        $AName = $_POST['adminname'];
        $mobno = $_POST['mobilenumber'];
        $email = $_POST['email'];
        
        $sql = "UPDATE tbladmin SET AdminName=:adminname, MobileNumber=:mobilenumber, Email=:email WHERE id=:aid";
        $query = $dbh->prepare($sql);
        $query->bindParam(':adminname', $AName, PDO::PARAM_STR);
        $query->bindParam(':email', $email, PDO::PARAM_STR);
        $query->bindParam(':mobilenumber', $mobno, PDO::PARAM_STR);
        $query->bindParam(':aid', $adminid, PDO::PARAM_INT);
        $query->execute();

        echo '<script>alert("Your profile has been updated successfully")</script>';
        echo "<script>window.location.href ='profile.php'</script>";
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Management System | Admin Profile</title>

    <!-- Google Fonts - Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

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

        /* Profile Card */
        .profile-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            overflow: hidden;
            border: 1px solid #e9ecef;
            max-width: 800px;
            margin: 0 auto;
        }

        /* Profile Header */
        .profile-header {
            background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            padding: 30px;
            text-align: center;
            position: relative;
        }
        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        .profile-avatar i {
            font-size: 50px;
            color: #4361ee;
        }
        .profile-header h4 {
            color: white;
            margin: 10px 0 5px;
            font-size: 24px;
            font-weight: 600;
        }
        .profile-header p {
            color: rgba(255,255,255,0.8);
            margin: 0;
            font-size: 14px;
        }
        .profile-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 5px 15px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
            backdrop-filter: blur(5px);
        }

        /* Profile Body */
        .profile-body {
            padding: 30px;
        }

        /* Form Groups */
        .form-group {
            margin-bottom: 25px;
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
        .form-control {
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 18px;
            font-size: 15px;
            transition: all 0.3s;
            width: 100%;
        }
        .form-control:focus {
            border-color: #4361ee;
            outline: none;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }
        .form-control[readonly] {
            background-color: #f8fafc;
            cursor: not-allowed;
        }

        /* Info Grid */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-top: 10px;
        }
        .info-item {
            background: #f8fafc;
            border-radius: 12px;
            padding: 15px;
            border: 1px solid #e9ecef;
        }
        .info-label {
            font-size: 12px;
            color: #64748b;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .info-label i {
            color: #4361ee;
        }
        .info-value {
            font-size: 16px;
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
            margin-top: 20px;
        }
        .btn-update:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(67, 97, 238, 0.4);
        }

        /* Password Change Link */
        .password-link {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
        }
        .password-link a {
            color: #4361ee;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }
        .password-link a:hover {
            color: #3a0ca3;
            gap: 12px;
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
            .info-grid {
                grid-template-columns: 1fr;
            }
            .profile-avatar {
                width: 80px;
                height: 80px;
            }
            .profile-avatar i {
                font-size: 40px;
            }
        }
    </style>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap 5 JS -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>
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
                        <i class="fas fa-user-circle"></i>
                        Admin Profile
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Admin Profile</li>
                        </ol>
                    </nav>
                </div>

                <!-- Profile Card -->
                <div class="profile-card">
                    
                    <?php
                    $sql = "SELECT * FROM tbladmin WHERE id = :aid";
                    $query = $dbh->prepare($sql);
                    $query->bindParam(':aid', $_SESSION['sturecmsaid'], PDO::PARAM_INT);
                    $query->execute();
                    $results = $query->fetchAll(PDO::FETCH_OBJ);
                    
                    if($query->rowCount() > 0) {
                        foreach($results as $row) { 
                    ?>

                    <!-- Profile Header -->
                    <div class="profile-header">
                        <span class="profile-badge">
                            <i class="fas fa-shield-alt"></i> Administrator
                        </span>
                        <div class="profile-avatar">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <h4><?php echo htmlentities($row->AdminName); ?></h4>
                        <p><i class="fas fa-envelope me-2"></i><?php echo htmlentities($row->Email); ?></p>
                    </div>

                    <!-- Profile Body -->
                    <div class="profile-body">

                        <!-- Quick Info -->
                        <div class="info-grid">
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-id-card"></i> Admin ID
                                </div>
                                <div class="info-value">#<?php echo str_pad($row->id, 3, '0', STR_PAD_LEFT); ?></div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-calendar-alt"></i> Registered
                                </div>
                                <div class="info-value"><?php echo date('d M Y', strtotime($row->AdminRegdate)); ?></div>
                            </div>
                        </div>

                        <!-- Edit Profile Form -->
                        <form method="post" id="profileForm">

                            <!-- Admin Name -->
                            <div class="form-group">
                                <label>
                                    <i class="fas fa-user"></i>
                                    Full Name
                                </label>
                                <input type="text" 
                                       name="adminname" 
                                       class="form-control" 
                                       value="<?php echo htmlentities($row->AdminName); ?>" 
                                       placeholder="Enter admin name"
                                       required>
                            </div>

                            <!-- Username (Readonly) -->
                            <div class="form-group">
                                <label>
                                    <i class="fas fa-user-circle"></i>
                                    Username
                                </label>
                                <input type="text" 
                                       name="username" 
                                       class="form-control" 
                                       value="<?php echo htmlentities($row->UserName); ?>" 
                                       readonly>
                                <small class="text-muted mt-2 d-block">
                                    <i class="fas fa-info-circle"></i> Username cannot be changed
                                </small>
                            </div>

                            <!-- Mobile Number -->
                            <div class="form-group">
                                <label>
                                    <i class="fas fa-phone"></i>
                                    Mobile Number
                                </label>
                                <input type="tel" 
                                       name="mobilenumber" 
                                       class="form-control" 
                                       value="<?php echo htmlentities($row->MobileNumber); ?>" 
                                       maxlength="10" 
                                       pattern="[0-9]{10}" 
                                       placeholder="Enter 10 digit mobile number"
                                       required>
                            </div>

                            <!-- Email -->
                            <div class="form-group">
                                <label>
                                    <i class="fas fa-envelope"></i>
                                    Email Address
                                </label>
                                <input type="email" 
                                       name="email" 
                                       class="form-control" 
                                       value="<?php echo htmlentities($row->Email); ?>" 
                                       placeholder="Enter email address"
                                       required>
                            </div>

                            <!-- Registration Date (Readonly) -->
                            <div class="form-group">
                                <label>
                                    <i class="fas fa-calendar-alt"></i>
                                    Registration Date
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       value="<?php echo date('d F Y, h:i A', strtotime($row->AdminRegdate)); ?>" 
                                       readonly>
                            </div>

                            <!-- Update Button -->
                            <button type="submit" name="submit" class="btn-update">
                                <i class="fas fa-save"></i>
                                Update Profile
                            </button>

                        </form>

                        <!-- Password Change Link -->
                        <div class="password-link">
                            <a href="change-password.php">
                                <i class="fas fa-key"></i>
                                Click here to change password
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>

                    <?php } } ?>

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
    // Form validation
    $('#profileForm').on('submit', function(e) {
        let name = $('input[name="adminname"]').val().trim();
        let mobile = $('input[name="mobilenumber"]').val().trim();
        let email = $('input[name="email"]').val().trim();
        
        if(name === '') {
            e.preventDefault();
            alert('Please enter admin name');
            return false;
        }
        
        // Validate phone number (10 digits)
        const phoneRegex = /^[0-9]{10}$/;
        if(!phoneRegex.test(mobile)) {
            e.preventDefault();
            alert('Please enter a valid 10-digit mobile number');
            return false;
        }
        
        // Validate email format
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if(!emailRegex.test(email)) {
            e.preventDefault();
            alert('Please enter a valid email address');
            return false;
        }
        
        // Confirm update
        if(!confirm('Are you sure you want to update your profile?')) {
            e.preventDefault();
            return false;
        }
    });

    // Auto-format mobile number (allow only digits)
    $('input[name="mobilenumber"]').on('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
    });
});
</script>

</body>
</html>
<?php } ?>