<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['sturecmsaid']==0)) {
    header('location:logout.php');
} else {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Management System | Dashboard</title>
    
    <!-- Google Fonts - Inter & Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f0f2f5;
            font-family: 'Inter', sans-serif;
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

        /* Welcome Banner */
        .welcome-banner {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 24px;
            padding: 30px;
            margin-bottom: 30px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.2);
        }
        .welcome-text h2 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .welcome-text p {
            font-size: 16px;
            opacity: 0.9;
            margin: 0;
        }
        .welcome-icon {
            background: rgba(255,255,255,0.2);
            width: 70px;
            height: 70px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            backdrop-filter: blur(10px);
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.03);
            transition: all 0.3s;
            border: 1px solid rgba(0,0,0,0.03);
            position: relative;
            overflow: hidden;
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.1);
        }
        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        .stat-header h4 {
            font-size: 14px;
            color: #64748b;
            font-weight: 500;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .stat-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: white;
        }
        .stat-number {
            font-size: 32px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 10px;
        }
        .stat-link {
            font-size: 13px;
            color: #667eea;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 5px;
            font-weight: 500;
        }
        .stat-link:hover {
            gap: 10px;
            color: #764ba2;
        }

        /* Gradient Colors for Icons */
        .bg-gradient-1 { background: linear-gradient(135deg, #667eea, #764ba2); }
        .bg-gradient-2 { background: linear-gradient(135deg, #f093fb, #f5576c); }
        .bg-gradient-3 { background: linear-gradient(135deg, #4facfe, #00f2fe); }
        .bg-gradient-4 { background: linear-gradient(135deg, #43e97b, #38f9d7); }
        .bg-gradient-5 { background: linear-gradient(135deg, #fa709a, #fee140); }

        /* Charts Row */
        .charts-row {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }
        .chart-card {
            background: white;
            border-radius: 24px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border: 1px solid rgba(0,0,0,0.03);
        }
        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .chart-header h3 {
            font-size: 18px;
            font-weight: 600;
            color: #1e293b;
            margin: 0;
        }
        .chart-header .badge {
            background: #eef2ff;
            color: #667eea;
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 500;
        }
        .chart-container {
            height: 300px;
            position: relative;
        }

        /* Activity Card */
        .activity-card {
            background: white;
            border-radius: 24px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border: 1px solid rgba(0,0,0,0.03);
        }
        .activity-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .activity-header h3 {
            font-size: 18px;
            font-weight: 600;
            color: #1e293b;
            margin: 0;
        }
        .activity-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .activity-item {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #e9ecef;
        }
        .activity-item:last-child {
            border-bottom: none;
        }
        .activity-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            background: #eef2ff;
            color: #667eea;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-right: 15px;
        }
        .activity-details {
            flex: 1;
        }
        .activity-title {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 5px;
        }
        .activity-time {
            font-size: 12px;
            color: #94a3b8;
        }

        /* Quick Actions */
        .quick-actions {
            background: white;
            border-radius: 24px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            margin-top: 30px;
        }
        .actions-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-top: 20px;
        }
        .action-btn {
            background: #f8fafc;
            border-radius: 16px;
            padding: 20px;
            text-align: center;
            text-decoration: none;
            transition: all 0.3s;
            border: 1px solid #e9ecef;
        }
        .action-btn:hover {
            background: #667eea;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.2);
        }
        .action-btn:hover i,
        .action-btn:hover span {
            color: white;
        }
        .action-btn i {
            font-size: 28px;
            color: #667eea;
            margin-bottom: 10px;
            transition: all 0.3s;
        }
        .action-btn span {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: #1e293b;
            transition: all 0.3s;
        }

        /* Responsive */
        @media (max-width: 1400px) {
            .stats-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
        @media (max-width: 1200px) {
            .charts-row {
                grid-template-columns: 1fr;
            }
        }
        @media (max-width: 768px) {
            .main-panel {
                margin-left: 0;
                padding: 20px;
            }
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .actions-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .welcome-banner {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
        }
        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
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
                
                <?php
                // Get counts for stats
                $sql1 = "SELECT * FROM tblcourse";
                $query1 = $dbh->prepare($sql1);
                $query1->execute();
                $totcourse = $query1->rowCount();
                
                $sql2 = "SELECT * FROM tblstudent";
                $query2 = $dbh->prepare($sql2);
                $query2->execute();
                $totstudent = $query2->rowCount();
                
                $sql3 = "SELECT * FROM tblemployees";
                $query3 = $dbh->prepare($sql3);
                $query3->execute();
                $totstaff = $query3->rowCount();
                
                $sql4 = "SELECT * FROM tblnotice";
                $query4 = $dbh->prepare($sql4);
                $query4->execute();
                $totnotice = $query4->rowCount();
                
                $sql5 = "SELECT * FROM tblpublicnotice";
                $query5 = $dbh->prepare($sql5);
                $query5->execute();
                $totpublicnotice = $query5->rowCount();
                
                // Get admin name for welcome message
                $aid = $_SESSION['sturecmsaid'];
                $sqladmin = "SELECT AdminName FROM tbladmin WHERE id=:aid";
                $queryadmin = $dbh->prepare($sqladmin);
                $queryadmin->bindParam(':aid', $aid, PDO::PARAM_STR);
                $queryadmin->execute();
                $admin = $queryadmin->fetch(PDO::FETCH_OBJ);
                $adminName = $admin ? $admin->AdminName : 'Admin';
                ?>
                
                <!-- Welcome Banner -->
                <div class="welcome-banner">
                    <div class="welcome-text">
                        <h2>Welcome back, <?php echo htmlentities($adminName); ?>! 👋</h2>
                        <p>Here's what's happening with your college management system today.</p>
                    </div>
                    <div class="welcome-icon">
                        <i class="fas fa-school"></i>
                    </div>
                </div>
                
                <!-- Stats Cards -->
                <div class="stats-grid">
                    <!-- Total Course -->
                    <div class="stat-card">
                        <div class="stat-header">
                            <h4>Total Courses</h4>
                            <div class="stat-icon bg-gradient-1">
                                <i class="fas fa-book"></i>
                            </div>
                        </div>
                        <div class="stat-number"><?php echo htmlentities($totcourse); ?></div>
                        <a href="manage-class.php" class="stat-link">
                            View Details <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                    
                    <!-- Total Students -->
                    <div class="stat-card">
                        <div class="stat-header">
                            <h4>Total Students</h4>
                            <div class="stat-icon bg-gradient-2">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                        </div>
                        <div class="stat-number"><?php echo htmlentities($totstudent); ?></div>
                        <a href="manage-students.php" class="stat-link">
                            View Details <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                    
                    <!-- Total Staff -->
                    <div class="stat-card">
                        <div class="stat-header">
                            <h4>Total Staff</h4>
                            <div class="stat-icon bg-gradient-3">
                                <i class="fas fa-chalkboard-teacher"></i>
                            </div>
                        </div>
                        <div class="stat-number"><?php echo htmlentities($totstaff); ?></div>
                        <a href="manageemployee.php" class="stat-link">
                            View Details <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                    
                    <!-- Class Notices -->
                    <div class="stat-card">
                        <div class="stat-header">
                            <h4>Class Notices</h4>
                            <div class="stat-icon bg-gradient-4">
                                <i class="fas fa-bullhorn"></i>
                            </div>
                        </div>
                        <div class="stat-number"><?php echo htmlentities($totnotice); ?></div>
                        <a href="manage-notice.php" class="stat-link">
                            View Details <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                    
                    <!-- Public Notices -->
                    <div class="stat-card">
                        <div class="stat-header">
                            <h4>Public Notices</h4>
                            <div class="stat-icon bg-gradient-5">
                                <i class="fas fa-globe"></i>
                            </div>
                        </div>
                        <div class="stat-number"><?php echo htmlentities($totpublicnotice); ?></div>
                        <a href="manage-public-notice.php" class="stat-link">
                            View Details <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Charts Row -->
                <div class="charts-row">
                    <!-- Student Distribution Chart -->
                    <div class="chart-card">
                        <div class="chart-header">
                            <h3>Student Distribution</h3>
                            <span class="badge">By Course</span>
                        </div>
                        <div class="chart-container">
                            <canvas id="studentChart"></canvas>
                        </div>
                    </div>
                    
                    <!-- Recent Activities -->
                    <div class="activity-card">
                        <div class="activity-header">
                            <h3>Recent Activities</h3>
                            <span class="badge">Today</span>
                        </div>
                        <ul class="activity-list">
                            <?php
                            // Get recent students
                            $recentStudents = $dbh->prepare("SELECT StudentName, RegDate FROM tblstudent ORDER BY StudentId DESC LIMIT 3");
                            $recentStudents->execute();
                            $students = $recentStudents->fetchAll(PDO::FETCH_OBJ);
                            
                            foreach($students as $student) {
                                $date = date('d M Y', strtotime($student->RegDate));
                            ?>
                            <li class="activity-item">
                                <div class="activity-icon">
                                    <i class="fas fa-user-plus"></i>
                                </div>
                                <div class="activity-details">
                                    <div class="activity-title">New Student Added</div>
                                    <div class="activity-time"><?php echo htmlentities($student->StudentName); ?> • <?php echo $date; ?></div>
                                </div>
                            </li>
                            <?php } ?>
                            
                            <?php
                            // Get recent notices
                            $recentNotices = $dbh->prepare("SELECT NoticeTitle, CreationDate FROM tblnotice ORDER BY id DESC LIMIT 2");
                            $recentNotices->execute();
                            $notices = $recentNotices->fetchAll(PDO::FETCH_OBJ);
                            
                            foreach($notices as $notice) {
                                $date = date('d M Y', strtotime($notice->CreationDate));
                            ?>
                            <li class="activity-item">
                                <div class="activity-icon">
                                    <i class="fas fa-file-alt"></i>
                                </div>
                                <div class="activity-details">
                                    <div class="activity-title">Notice Published</div>
                                    <div class="activity-time"><?php echo htmlentities($notice->NoticeTitle); ?> • <?php echo $date; ?></div>
                                </div>
                            </li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="quick-actions">
                    <h3>Quick Actions</h3>
                    <div class="actions-grid">
                        <a href="add-students.php" class="action-btn">
                            <i class="fas fa-user-plus"></i>
                            <span>Add Student</span>
                        </a>
                        <a href="addemployee.php" class="action-btn">
                            <i class="fas fa-user-tie"></i>
                            <span>Add Staff</span>
                        </a>
                        <a href="add-course.php" class="action-btn">
                            <i class="fas fa-book"></i>
                            <span>Add Course</span>
                        </a>
                        <a href="adddepartment.php" class="action-btn">
                            <i class="fas fa-building"></i>
                            <span>Add Department</span>
                        </a>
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
// Student Distribution Chart
const ctx = document.getElementById('studentChart').getContext('2d');
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['<?php echo $totstudent; ?> Total Students', '<?php echo $totcourse; ?> Courses', '<?php echo $totstaff; ?> Staff'],
        datasets: [{
            data: [<?php echo $totstudent; ?>, <?php echo $totcourse; ?>, <?php echo $totstaff; ?>],
            backgroundColor: [
                'rgba(102, 126, 234, 0.8)',
                'rgba(240, 147, 251, 0.8)',
                'rgba(79, 172, 254, 0.8)'
            ],
            borderColor: [
                'rgba(102, 126, 234, 1)',
                'rgba(240, 147, 251, 1)',
                'rgba(79, 172, 254, 1)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    font: {
                        family: 'Inter',
                        size: 12
                    }
                }
            }
        },
        cutout: '65%'
    }
});
</script>

</body>
</html>
<?php } ?>