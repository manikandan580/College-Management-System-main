<?php
session_start();
//error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['emplogin']==0)) {
  header('location:logout.php');
  } else{
   
  ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <title>Student Management System || Dashboard</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- plugins:css -->
    <link rel="stylesheet" href="vendors/simple-line-icons/css/simple-line-icons.css">
    <link rel="stylesheet" href="vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="vendors/css/vendor.bundle.base.css">
    <!-- Plugin css for this page -->
    <link rel="stylesheet" href="vendors/daterangepicker/daterangepicker.css">
    <link rel="stylesheet" href="vendors/chartist/chartist.min.css">
    <!-- Layout styles -->
    <link rel="stylesheet" href="css/style.css">
    
    <style>
        /* ========================================
           MODERN DASHBOARD - BLUE & WHITE THEME
        ======================================== */
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        body {
            background: #f0f5ff;
            margin: 0;
            padding: 0;
        }
        
        /* Main Content Area */
        .main-panel {
            margin-left: 0px;
            margin-top: 0px;
            padding: 0px;
            min-height: calc(100vh - 70px);
            background: linear-gradient(135deg, #f0f5ff 0%, #e6f0ff 100%);
            transition: all 0.3s;
        }
        
        /* Welcome Banner */
        .welcome-banner {
            background: linear-gradient(135deg, #2563eb, #1e40af);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            color: white;
            position: relative;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(37, 99, 235, 0.2);
        }
        
        .welcome-banner::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }
        
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .welcome-content {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .welcome-text h1 {
            font-size: 28px;
            font-weight: 700;
            margin: 0 0 10px 0;
        }
        
        .welcome-text p {
            font-size: 16px;
            opacity: 0.9;
            margin: 0;
        }
        
        .welcome-stats {
            display: flex;
            gap: 30px;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 13px;
            opacity: 0.8;
        }
        
        /* Stats Cards Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            margin-bottom: 30px;
        }
        
        /* Modern Card Design */
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(37, 99, 235, 0.1);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(37, 99, 235, 0.15);
            border-color: rgba(37, 99, 235, 0.3);
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(180deg, #2563eb, #1e40af);
            border-radius: 4px 0 0 4px;
        }
        
        .card-content {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            position: relative;
            z-index: 1;
        }
        
        .card-info h3 {
            font-size: 14px;
            font-weight: 600;
            color: #64748b;
            margin: 0 0 10px 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .card-info .number {
            font-size: 36px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 15px;
            line-height: 1;
        }
        
        .card-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #2563eb;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            padding: 8px 0;
            transition: all 0.3s;
        }
        
        .card-link:hover {
            gap: 12px;
            color: #1e40af;
        }
        
        .card-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: white;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        /* Icon Colors */
        .bg-blue-500 { background: linear-gradient(135deg, #2563eb, #1e40af); }
        .bg-green-500 { background: linear-gradient(135deg, #10b981, #059669); }
        .bg-orange-500 { background: linear-gradient(135deg, #f97316, #ea580c); }
        .bg-purple-500 { background: linear-gradient(135deg, #8b5cf6, #6d28d9); }
        .bg-pink-500 { background: linear-gradient(135deg, #ec4899, #be185d); }
        
        /* Charts Row */
        .charts-row {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .chart-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(37, 99, 235, 0.1);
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
            background: #e6f0ff;
            color: #2563eb;
            padding: 5px 12px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
        }
        
        /* Activity List */
        .activity-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .activity-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #eef2f6;
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            background: #e6f0ff;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2563eb;
            font-size: 18px;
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
        
        .activity-status {
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 600;
        }
        
        .status-success { background: #d1fae5; color: #059669; }
        .status-pending { background: #fff3cd; color: #d97706; }
        
        /* Quick Actions */
        .quick-actions {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }
        
        .actions-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-top: 20px;
        }
        
        .action-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            padding: 20px;
            background: #f8fafc;
            border-radius: 15px;
            text-decoration: none;
            color: #1e293b;
            transition: all 0.3s;
            border: 1px solid transparent;
        }
        
        .action-btn:hover {
            background: white;
            border-color: #2563eb;
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.1);
        }
        
        .action-btn i {
            font-size: 24px;
            color: #2563eb;
        }
        
        .action-btn span {
            font-size: 12px;
            font-weight: 600;
        }
        
        /* Responsive */
        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .charts-row {
                grid-template-columns: 1fr;
            }
            
            .actions-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 768px) {
            .main-panel {
                margin-left: 0;
                padding: 20px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .welcome-content {
                flex-direction: column;
                text-align: center;
                gap: 20px;
            }
            
            .welcome-stats {
                flex-wrap: wrap;
                justify-content: center;
            }
        }
        
        /* Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .stat-card {
            animation: fadeInUp 0.5s ease forwards;
        }
        
        .stat-card:nth-child(1) { animation-delay: 0.1s; }
        .stat-card:nth-child(2) { animation-delay: 0.2s; }
        .stat-card:nth-child(3) { animation-delay: 0.3s; }
        .stat-card:nth-child(4) { animation-delay: 0.4s; }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #2563eb;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #1e40af;
        }
    </style>
  </head>
  <body>
    <div class="container-scroller">
      <!-- Navbar -->
      <?php include_once('includes/header.php');?>
      
      <div class="container-fluid page-body-wrapper">
        <!-- Sidebar -->
        <?php include_once('includes/sidebar.php');?>
        
        <!-- Main Panel -->
        <div class="main-panel">
          <div class="content-wrapper">
            
            <!-- Welcome Banner -->
            <div class="welcome-banner">
                <div class="welcome-content">
                    <div class="welcome-text">
                        <h1>Welcome back, Admin! 👋</h1>
                        <p>Here's what's happening with your institution today</p>
                    </div>
                    <div class="welcome-stats">
                        <div class="stat-item">
                            <div class="stat-number">24</div>
                            <div class="stat-label">Active Students</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">12</div>
                            <div class="stat-label">Classes Today</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">85%</div>
                            <div class="stat-label">Attendance</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Stats Cards -->
            <div class="stats-grid">
                <?php 
                // Total Class
                $sql1 = "SELECT * FROM tblcourse";
                $query1 = $dbh->prepare($sql1);
                $query1->execute();
                $totclass = $query1->rowCount();
                ?>
                <div class="stat-card">
                    <div class="card-content">
                        <div class="card-info">
                            <h3>Total Courses</h3>
                            <div class="number"><?php echo htmlentities($totclass); ?></div>
                            <a href="manage-class.php" class="card-link">
                                View Details <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                        <div class="card-icon bg-blue-500">
                            <i class="fas fa-book"></i>
                        </div>
                    </div>
                </div>

                <?php 
                // Total Students
                $sql2 = "SELECT * FROM tblstudent";
                $query2 = $dbh->prepare($sql2);
                $query2->execute();
                $totstu = $query2->rowCount();
                ?>
                <div class="stat-card">
                    <div class="card-content">
                        <div class="card-info">
                            <h3>Total Students</h3>
                            <div class="number"><?php echo htmlentities($totstu); ?></div>
                            <a href="manage-students.php" class="card-link">
                                View Details <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                        <div class="card-icon bg-green-500">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                    </div>
                </div>

                <?php 
                // Total Class Notice
                $sql3 = "SELECT * FROM tblnotice";
                $query3 = $dbh->prepare($sql3);
                $query3->execute();
                $totnotice = $query3->rowCount();
                ?>
                <div class="stat-card">
                    <div class="card-content">
                        <div class="card-info">
                            <h3>Class Notices</h3>
                            <div class="number"><?php echo htmlentities($totnotice); ?></div>
                            <a href="manage-notice.php" class="card-link">
                                View Details <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                        <div class="card-icon bg-orange-500">
                            <i class="fas fa-bullhorn"></i>
                        </div>
                    </div>
                </div>

                <?php 
                // Total Public Notice
                $sql4 = "SELECT * FROM tblpublicnotice";
                $query4 = $dbh->prepare($sql4);
                $query4->execute();
                $totpublicnotice = $query4->rowCount();
                ?>
                <div class="stat-card">
                    <div class="card-content">
                        <div class="card-info">
                            <h3>Public Notices</h3>
                            <div class="number"><?php echo htmlentities($totpublicnotice); ?></div>
                            <a href="manage-public-notice.php" class="card-link">
                                View Details <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                        <div class="card-icon bg-purple-500">
                            <i class="fas fa-globe"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts and Activity Row -->
            <div class="charts-row">
                <!-- Attendance Chart -->
                <div class="chart-card">
                    <div class="chart-header">
                        <h3>Attendance Overview</h3>
                        <span class="badge">This Week</span>
                    </div>
                    <canvas id="attendanceChart" style="height: 300px;"></canvas>
                </div>

                <!-- Recent Activity -->
                <div class="chart-card">
                    <div class="chart-header">
                        <h3>Recent Activity</h3>
                        <span class="badge">Live</span>
                    </div>
                    <ul class="activity-list">
                        <li class="activity-item">
                            <div class="activity-icon"><i class="fas fa-user-plus"></i></div>
                            <div class="activity-details">
                                <div class="activity-title">New student registered</div>
                                <div class="activity-time">5 minutes ago</div>
                            </div>
                            <span class="activity-status status-success">New</span>
                        </li>
                        <li class="activity-item">
                            <div class="activity-icon"><i class="fas fa-edit"></i></div>
                            <div class="activity-details">
                                <div class="activity-title">Attendance marked for Class 10</div>
                                <div class="activity-time">1 hour ago</div>
                            </div>
                            <span class="activity-status status-success">Completed</span>
                        </li>
                        <li class="activity-item">
                            <div class="activity-icon"><i class="fas fa-file"></i></div>
                            <div class="activity-details">
                                <div class="activity-title">Fee payment received</div>
                                <div class="activity-time">3 hours ago</div>
                            </div>
                            <span class="activity-status status-success">Processed</span>
                        </li>
                        <li class="activity-item">
                            <div class="activity-icon"><i class="fas fa-calendar"></i></div>
                            <div class="activity-details">
                                <div class="activity-title">Leave request pending</div>
                                <div class="activity-time">5 hours ago</div>
                            </div>
                            <span class="activity-status status-pending">Pending</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <h3 style="margin:0; color:#1e293b;">Quick Actions</h3>
                <div class="actions-grid">
                    
                    <a href="add-attendance.php" class="action-btn">
                        <i class="fas fa-calendar-check"></i>
                        <span>Mark Attendance</span>
                    </a>
                    
                    <a href="add-result.php" class="action-btn">
                        <i class="fas fa-chart-line"></i>
                        <span>Add Result</span>
                    </a>
                    
                    
                   
                    
                    </a>
                </div>
            </div>

          </div>
          <!-- content-wrapper ends -->
          
          <!-- Footer -->
          <?php include_once('includes/footer.php');?>
        </div>
        <!-- main-panel ends -->
      </div>
      <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->

    <!-- Scripts -->
    <script src="vendors/js/vendor.bundle.base.js"></script>
    <script src="vendors/chart.js/Chart.min.js"></script>
    <script src="vendors/moment/moment.min.js"></script>
    <script src="vendors/daterangepicker/daterangepicker.js"></script>
    <script src="vendors/chartist/chartist.min.js"></script>
    <script src="js/off-canvas.js"></script>
    <script src="js/misc.js"></script>
    <script src="js/dashboard.js"></script>
    
    <!-- Chart.js Configuration -->
    <script>
    // Attendance Chart
    const ctx = document.getElementById('attendanceChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
            datasets: [{
                label: 'Attendance %',
                data: [85, 92, 88, 95, 89, 78],
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37, 99, 235, 0.1)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#2563eb',
                pointBorderColor: 'white',
                pointBorderWidth: 2,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    grid: {
                        display: true,
                        color: 'rgba(0,0,0,0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Add animation to cards
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.stat-card');
        cards.forEach((card, index) => {
            card.style.animation = `fadeInUp 0.5s ease forwards ${index * 0.1}s`;
        });
    });
    </script>
  </body>
</html>
<?php } ?>