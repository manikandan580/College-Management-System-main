<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if (strlen($_SESSION['sturecmsstuid'])==0) {
    header('location:logout.php');
} else {
    
    $sid = $_SESSION['sturecmsstuid'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile | College Management System</title>

    <!-- Google Fonts - Inter & Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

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
        }

        .profile-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 30px;
            color: white;
            position: relative;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 4px solid white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            object-fit: cover;
            margin-bottom: 15px;
        }

        .profile-name {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .profile-role {
            font-size: 16px;
            opacity: 0.9;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .profile-role i {
            font-size: 18px;
        }

        .profile-body {
            padding: 30px;
        }

        /* Section Title */
        .section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 30px 0 20px 0;
        }
        .section-title:first-child {
            margin-top: 0;
        }
        .section-title i {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
        .section-title h4 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
            color: #1e293b;
        }

        /* Info Grid */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .info-item {
            background: #f8fafc;
            border-radius: 16px;
            padding: 20px;
            border: 1px solid #e9ecef;
            transition: all 0.3s;
        }
        .info-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(67, 97, 238, 0.1);
        }
        .info-label {
            font-size: 12px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .info-label i {
            color: #4361ee;
            font-size: 14px;
        }
        .info-value {
            font-size: 18px;
            font-weight: 600;
            color: #1e293b;
        }

        /* Full width item */
        .info-item.full-width {
            grid-column: span 2;
        }

        /* Image Preview */
        .profile-image-section {
            display: flex;
            align-items: center;
            gap: 30px;
            flex-wrap: wrap;
            background: #f8fafc;
            border-radius: 16px;
            padding: 20px;
            border: 1px solid #e9ecef;
        }
        .profile-image {
            width: 150px;
            height: 150px;
            border-radius: 20px;
            object-fit: cover;
            border: 3px solid #667eea;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.2);
        }
        .profile-image-info {
            flex: 1;
        }
        .profile-image-info h5 {
            font-size: 18px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 10px;
        }
        .profile-image-info p {
            color: #64748b;
            margin-bottom: 5px;
        }

        /* Badge */
        .status-badge {
            background: #d1fae5;
            color: #065f46;
            padding: 5px 15px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-panel {
                margin-left: 0;
                padding: 20px;
            }
            .info-grid {
                grid-template-columns: 1fr;
            }
            .info-item.full-width {
                grid-column: span 1;
            }
            .profile-image-section {
                flex-direction: column;
                text-align: center;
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
                        <i class="fas fa-user-circle"></i>
                        Student Profile
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Student Profile</li>
                        </ol>
                    </nav>
                </div>

                <?php
                $sql = "SELECT 
                            s.StudentName,
                            s.StudentEmail,
                            s.CourseId,
                            s.Gender,
                            s.DOB,
                            s.StuID,
                            s.FatherName,
                            s.MotherName,
                            s.ContactNumber,
                            s.AltenateNumber,
                            s.Address,
                            s.UserName,
                            s.Password,
                            s.Image,
                            s.DateofAdmission,
                            c.ClassName,
                            c.Section,
                            d.DepartmentName,
                            co.CourseName,
                            s.Year
                        FROM tblstudent s 
                        JOIN tblclass c ON c.id = s.ClassId 
                        LEFT JOIN tbldepartments d ON d.id = s.DepartmentId
                        LEFT JOIN tblcourse co ON co.id = s.CourseId
                        WHERE s.StuID = :sid";
                $query = $dbh->prepare($sql);
                $query->bindParam(':sid', $sid, PDO::PARAM_STR);
                $query->execute();
                $results = $query->fetchAll(PDO::FETCH_OBJ);
                
                if($query->rowCount() > 0) {
                    foreach($results as $row) { 
                ?>

                <!-- Profile Card -->
                <div class="profile-card">
                    
                    <!-- Profile Header -->
                    <div class="profile-header text-center">
                        <img src="../admin/images/<?php echo $row->Image; ?>" class="profile-avatar" alt="Profile">
                        <div class="profile-name"><?php echo htmlentities($row->StudentName); ?></div>
                        <div class="profile-role justify-content-center">
                            <i class="fas fa-graduation-cap"></i>
                            <span>Student - <?php echo htmlentities($row->ClassName . ' ' . $row->Section); ?></span>
                        </div>
                        <span class="status-badge mt-3">
                            <i class="fas fa-check-circle"></i> Active Student
                        </span>
                    </div>

                    <!-- Profile Body -->
                    <div class="profile-body">

                        <!-- Personal Information Section -->
                        <div class="section-title">
                            <i class="fas fa-user"></i>
                            <h4>Personal Information</h4>
                        </div>

                        <div class="info-grid">
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-envelope"></i> Email Address
                                </div>
                                <div class="info-value">
                                    <?php echo htmlentities($row->StudentEmail); ?>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-venus-mars"></i> Gender
                                </div>
                                <div class="info-value">
                                    <?php echo htmlentities($row->Gender); ?>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-calendar-alt"></i> Date of Birth
                                </div>
                                <div class="info-value">
                                    <?php echo date('d F Y', strtotime($row->DOB)); ?>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-id-card"></i> Student ID
                                </div>
                                <div class="info-value">
                                    <span class="badge bg-primary"><?php echo htmlentities($row->StuID); ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- Academic Information Section -->
                        <div class="section-title">
                            <i class="fas fa-graduation-cap"></i>
                            <h4>Academic Information</h4>
                        </div>

                        <div class="info-grid">
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-building"></i> Department
                                </div>
                                <div class="info-value">
                                    <?php echo htmlentities($row->DepartmentName ?? 'Not Assigned'); ?>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-book"></i> Course
                                </div>
                                <div class="info-value">
                                    <?php echo htmlentities($row->CourseName ?? 'Not Assigned'); ?>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-layer-group"></i> Class
                                </div>
                                <div class="info-value">
                                    <?php echo htmlentities($row->ClassName . ' - Section ' . $row->Section); ?>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-calendar"></i> Year
                                </div>
                                <div class="info-value">
                                    <?php echo htmlentities($row->Year); ?> Year
                                </div>
                            </div>

                            <div class="info-item full-width">
                                <div class="info-label">
                                    <i class="fas fa-calendar-check"></i> Date of Admission
                                </div>
                                <div class="info-value">
                                    <?php echo date('d F Y', strtotime($row->DateofAdmission)); ?>
                                </div>
                            </div>
                        </div>

                        <!-- Parents Information Section -->
                        <div class="section-title">
                            <i class="fas fa-users"></i>
                            <h4>Parents / Guardian Information</h4>
                        </div>

                        <div class="info-grid">
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-male"></i> Father's Name
                                </div>
                                <div class="info-value">
                                    <?php echo htmlentities($row->FatherName); ?>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-female"></i> Mother's Name
                                </div>
                                <div class="info-value">
                                    <?php echo htmlentities($row->MotherName); ?>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-phone"></i> Contact Number
                                </div>
                                <div class="info-value">
                                    <?php echo htmlentities($row->ContactNumber); ?>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-phone-alt"></i> Alternate Number
                                </div>
                                <div class="info-value">
                                    <?php echo htmlentities($row->AltenateNumber); ?>
                                </div>
                            </div>

                            <div class="info-item full-width">
                                <div class="info-label">
                                    <i class="fas fa-map-marker-alt"></i> Address
                                </div>
                                <div class="info-value">
                                    <?php echo nl2br(htmlentities($row->Address)); ?>
                                </div>
                            </div>
                        </div>

                        <!-- Login Information Section -->
                        <div class="section-title">
                            <i class="fas fa-lock"></i>
                            <h4>Login Information</h4>
                        </div>

                        <div class="info-grid">
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-user-circle"></i> Username
                                </div>
                                <div class="info-value">
                                    <code><?php echo htmlentities($row->UserName); ?></code>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-key"></i> Password
                                </div>
                                <div class="info-value">
                                    <code>••••••••</code>
                                    <small class="text-muted ms-2">(hidden for security)</small>
                                </div>
                            </div>
                        </div>

                        <!-- Profile Image Section -->
                        <div class="section-title">
                            <i class="fas fa-camera"></i>
                            <h4>Profile Photo</h4>
                        </div>

                        <div class="profile-image-section">
                            <img src="../admin/images/<?php echo $row->Image; ?>" class="profile-image" alt="Profile Photo">
                            <div class="profile-image-info">
                                <h5>Current Profile Photo</h5>
                                <p><i class="fas fa-image text-primary me-2"></i> Filename: <?php echo basename($row->Image); ?></p>
                                <p><i class="fas fa-calendar text-primary me-2"></i> Uploaded: <?php echo date('d F Y', strtotime($row->DateofAdmission)); ?></p>
                            </div>
                        </div>

                    </div>
                </div>

                <?php } } else { ?>
                <div class="alert alert-danger">Student record not found!</div>
                <?php } ?>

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
<script src="vendors/select2/select2.min.js"></script>
<script src="vendors/typeahead.js/typeahead.bundle.min.js"></script>
<script src="js/typeahead.js"></script>
<script src="js/select2.js"></script>

</body>
</html>
<?php } ?>