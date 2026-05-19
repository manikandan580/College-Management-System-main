<!-- Modern Premium Sidebar - Professional Design -->
<nav id="sidebar"
     style="width:280px;
            height:100vh;
            position:fixed;
            top:20;
            left:0;
            overflow-y:auto;
            background:linear-gradient(180deg, #0b1a2e 0%, #1a3a4f 50%, #1e4b5e 100%);
            padding:25px 20px;
            box-shadow:5px 0 25px rgba(0,0,0,0.3);
            font-family:'Inter', 'Poppins', sans-serif;
            z-index:1000;
            border-right:1px solid rgba(255,255,255,0.05);">

    <!-- Logo Section -->
    <div style="display:flex; align-items:center; margin-bottom:30px; padding-bottom:20px; border-bottom:1px solid rgba(255,255,255,0.1);">
        <div style="background:linear-gradient(135deg, #00d4ff, #00f5a0); 
                    width:45px; 
                    height:45px; 
                    border-radius:12px; 
                    display:flex; 
                    align-items:center; 
                    justify-content:center;
                    margin-right:15px;
                    font-weight:700;
                    font-size:18px;
                    color:#0b1a2e;
                    box-shadow:0 5px 15px rgba(0,212,255,0.3);">
            CMS
        </div>
        <div>
            <span style="font-weight:700; font-size:18px; color:#fff; letter-spacing:0.5px;">College MS</span>
            <span style="display:block; font-size:11px; color:#00f5a0; opacity:0.8;">Student  Portal</span>
        </div>
    </div>

    <!-- PROFILE SECTION - Enhanced -->
    <?php
    $uid = $_SESSION['sturecmsuid'] ?? 0;
    $sql = "SELECT * from tblstudent where StudentId=:uid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':uid', $uid, PDO::PARAM_INT);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);
    if($query->rowCount() > 0) {
        foreach($results as $row) { ?>
    <div style="margin-bottom:30px; background:rgba(255,255,255,0.05); border-radius:16px; padding:15px;">
        <div style="display:flex; align-items:center;">
            <div style="position:relative; margin-right:15px;">
                <img src="images/faces/face8.jpg"
                     style="width:65px;
                            height:65px;
                            border-radius:50%;
                            border:3px solid #00f5a0;
                            object-fit:cover;
                            box-shadow:0 0 20px rgba(0,245,160,0.3);">
                <span style="position:absolute;
                             bottom:5px;
                             right:5px;
                             width:14px;
                             height:14px;
                             background:#00ff00;
                             border-radius:50%;
                             border:2px solid #0b1a2e;
                             box-shadow:0 0 0 2px rgba(0,255,0,0.3);
                             animation: pulse 2s infinite;"></span>
            </div>
            <div style="flex:1;">
                <div style="font-weight:600; font-size:16px; color:#fff; margin-bottom:3px;">
                    <?php echo htmlentities($row->StudentName); ?>
                </div>
                <div style="font-size:12px; color:#00f5a0; margin-bottom:5px;">
                    Student
                </div>
                <div style="font-size:11px; color:rgba(255,255,255,0.6); display:flex; align-items:center; gap:5px;">
                    <i class="fas fa-envelope" style="font-size:10px;"></i>
                    <?php echo htmlentities($row->StudentEmail); ?>
                </div>
            </div>
        </div>
    </div>
    <?php }} else { ?>
    <div style="margin-bottom:30px; background:rgba(255,255,255,0.05); border-radius:16px; padding:15px;">
        <div style="display:flex; align-items:center;">
            <div style="position:relative; margin-right:15px;">
                <img src="images/faces/logo.svg"
                     style="width:65px;
                            height:65px;
                            border-radius:50%;
                            border:3px solid #00f5a0;
                            object-fit:cover;">
                <span style="position:absolute;
                             bottom:5px;
                             right:5px;
                             width:14px;
                             height:14px;
                             background:#00ff00;
                             border-radius:50%;
                             border:2px solid #0b1a2e;"></span>
            </div>
            <div style="flex:1;">
                <div style="font-weight:600; font-size:16px; color:#fff; margin-bottom:3px;">
                    Guest User
                </div>
                <div style="font-size:12px; color:#00f5a0; margin-bottom:5px;">
                    Visitor
                </div>
                <div style="font-size:11px; color:rgba(255,255,255,0.6);">
                    guest@example.com
                </div>
            </div>
        </div>
    </div>
    <?php } ?>

    <!-- DASHBOARD TITLE -->
    <div style="margin:15px 0 10px 0; color:#00f5a0; font-size:12px; font-weight:600; letter-spacing:1px; text-transform:uppercase; padding-left:5px;">
        <i class="fas fa-compass" style="margin-right:8px; font-size:11px;"></i> MAIN MENU
    </div>

    <!-- MENU ITEMS - Styled with Icons -->
    <ul style="list-style:none; padding:0; margin:0;">

        <!-- Dashboard -->
        <li style="margin-bottom:5px;">
            <a href="dashboard.php"
               style="display:flex;
                      align-items:center;
                      padding:12px 15px;
                      border-radius:12px;
                      color:#e0e0e0;
                      text-decoration:none;
                      transition:all 0.3s;
                      font-size:14px;
                      font-weight:500;
                      background:transparent;
                      border-left:3px solid transparent;">
                <i class="fas fa-home" style="width:25px; font-size:16px; color:#00f5a0;"></i>
                <span style="flex:1;">Dashboard</span>
                <i class="fas fa-chevron-right" style="font-size:10px; opacity:0.5;"></i>
            </a>
        </li>

        <!-- View Course -->
        <li style="margin-bottom:5px;">
            <a href="manage-class.php"
               style="display:flex;
                      align-items:center;
                      padding:12px 15px;
                      border-radius:12px;
                      color:#e0e0e0;
                      text-decoration:none;
                      transition:all 0.3s;
                      font-size:14px;
                      font-weight:500;">
                <i class="fas fa-book-open" style="width:25px; font-size:16px; color:#00f5a0;"></i>
                <span style="flex:1;">View Course</span>
                <i class="fas fa-chevron-right" style="font-size:10px; opacity:0.5;"></i>
            </a>
        </li>

        <!-- View Subjects -->
        <li style="margin-bottom:5px;">
            <a href="manage-subjects.php"
               style="display:flex;
                      align-items:center;
                      padding:12px 15px;
                      border-radius:12px;
                      color:#e0e0e0;
                      text-decoration:none;
                      transition:all 0.3s;
                      font-size:14px;
                      font-weight:500;">
                <i class="fas fa-book" style="width:25px; font-size:16px; color:#00f5a0;"></i>
                <span style="flex:1;">View Subjects</span>
                <i class="fas fa-chevron-right" style="font-size:10px; opacity:0.5;"></i>
            </a>
        </li>

        <!-- View Staff -->
        <li style="margin-bottom:5px;">
            <a href="manageemployee.php"
               style="display:flex;
                      align-items:center;
                      padding:12px 15px;
                      border-radius:12px;
                      color:#e0e0e0;
                      text-decoration:none;
                      transition:all 0.3s;
                      font-size:14px;
                      font-weight:500;">
                <i class="fas fa-chalkboard-teacher" style="width:25px; font-size:16px; color:#00f5a0;"></i>
                <span style="flex:1;">View Staff</span>
                <i class="fas fa-chevron-right" style="font-size:10px; opacity:0.5;"></i>
            </a>
        </li>

        <!-- Apply Leave -->
        <li style="margin-bottom:5px;">
            <a href="apply-leave.php"
               style="display:flex;
                      align-items:center;
                      padding:12px 15px;
                      border-radius:12px;
                      color:#e0e0e0;
                      text-decoration:none;
                      transition:all 0.3s;
                      font-size:14px;
                      font-weight:500;">
                <i class="fas fa-calendar-alt" style="width:25px; font-size:16px; color:#00f5a0;"></i>
                <span style="flex:1;">Apply Leave</span>
                <i class="fas fa-chevron-right" style="font-size:10px; opacity:0.5;"></i>
            </a>
        </li>

        <!-- View Leave Types -->
        <li style="margin-bottom:5px;">
            <a href="manageleavetype.php"
               style="display:flex;
                      align-items:center;
                      padding:12px 15px;
                      border-radius:12px;
                      color:#e0e0e0;
                      text-decoration:none;
                      transition:all 0.3s;
                      font-size:14px;
                      font-weight:500;">
                <i class="fas fa-tags" style="width:25px; font-size:16px; color:#00f5a0;"></i>
                <span style="flex:1;">View Leave Types</span>
                <i class="fas fa-chevron-right" style="font-size:10px; opacity:0.5;"></i>
            </a>
        </li>

        <!-- View Department -->
        <li style="margin-bottom:5px;">
            <a href="managedepartments.php"
               style="display:flex;
                      align-items:center;
                      padding:12px 15px;
                      border-radius:12px;
                      color:#e0e0e0;
                      text-decoration:none;
                      transition:all 0.3s;
                      font-size:14px;
                      font-weight:500;">
                <i class="fas fa-building" style="width:25px; font-size:16px; color:#00f5a0;"></i>
                <span style="flex:1;">View Department</span>
                <i class="fas fa-chevron-right" style="font-size:10px; opacity:0.5;"></i>
            </a>
        </li>

        <!-- View Fees -->
        <li style="margin-bottom:5px;">
            <a href="manage-fees.php"
               style="display:flex;
                      align-items:center;
                      padding:12px 15px;
                      border-radius:12px;
                      color:#e0e0e0;
                      text-decoration:none;
                      transition:all 0.3s;
                      font-size:14px;
                      font-weight:500;">
                <i class="fas fa-rupee-sign" style="width:25px; font-size:16px; color:#00f5a0;"></i>
                <span style="flex:1;">View Fees</span>
                <i class="fas fa-chevron-right" style="font-size:10px; opacity:0.5;"></i>
            </a>
        </li>

        <!-- View Bus -->
        <li style="margin-bottom:5px;">
            <a href="manage-bus.php"
               style="display:flex;
                      align-items:center;
                      padding:12px 15px;
                      border-radius:12px;
                      color:#e0e0e0;
                      text-decoration:none;
                      transition:all 0.3s;
                      font-size:14px;
                      font-weight:500;">
                <i class="fas fa-bus" style="width:25px; font-size:16px; color:#00f5a0;"></i>
                <span style="flex:1;">View Bus</span>
                <i class="fas fa-chevron-right" style="font-size:10px; opacity:0.5;"></i>
            </a>
        </li>

        <!-- View Subject Combination -->
        <li style="margin-bottom:5px;">
            <a href="manage-subjectcombination.php"
               style="display:flex;
                      align-items:center;
                      padding:12px 15px;
                      border-radius:12px;
                      color:#e0e0e0;
                      text-decoration:none;
                      transition:all 0.3s;
                      font-size:14px;
                      font-weight:500;">
                <i class="fas fa-link" style="width:25px; font-size:16px; color:#00f5a0;"></i>
                <span style="flex:1;">Subject Combination</span>
                <i class="fas fa-chevron-right" style="font-size:10px; opacity:0.5;"></i>
            </a>
        </li>

        <!-- View Result -->
        <li style="margin-bottom:5px;">
            <a href="manage-results.php"
               style="display:flex;
                      align-items:center;
                      padding:12px 15px;
                      border-radius:12px;
                      color:#e0e0e0;
                      text-decoration:none;
                      transition:all 0.3s;
                      font-size:14px;
                      font-weight:500;">
                <i class="fas fa-chart-bar" style="width:25px; font-size:16px; color:#00f5a0;"></i>
                <span style="flex:1;">View Result</span>
                <i class="fas fa-chevron-right" style="font-size:10px; opacity:0.5;"></i>
            </a>
        </li>

        <!-- View Notice -->
        <li style="margin-bottom:5px;">
            <a href="manage-public-notice.php"
               style="display:flex;
                      align-items:center;
                      padding:12px 15px;
                      border-radius:12px;
                      color:#e0e0e0;
                      text-decoration:none;
                      transition:all 0.3s;
                      font-size:14px;
                      font-weight:500;">
                <i class="fas fa-bullhorn" style="width:25px; font-size:16px; color:#00f5a0;"></i>
                <span style="flex:1;">View Notice</span>
                <i class="fas fa-chevron-right" style="font-size:10px; opacity:0.5;"></i>
            </a>
        </li>
    </ul>

    <!-- Footer Note -->
    <div style="margin-top:30px; padding-top:15px; border-top:1px solid rgba(255,255,255,0.1); text-align:center;">
        <p style="font-size:11px; color:rgba(255,255,255,0.4);">
            <i class="far fa-copyright"></i> 2026 College MS<br>
            v2.0.0
        </p>
    </div>

</nav>

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
/* Main Content Adjustment */
.main-panel {
    margin-left: 280px;
    margin-top: 0;
    padding: 30px;
    min-height: 100vh;
    background: #f4f7fc;
    transition: all 0.3s;
}

/* Hover effect for menu items */
#sidebar ul li a:hover {
    background: rgba(255,255,255,0.08);
    color: #fff !important;
    transform: translateX(5px);
    border-left: 3px solid #00f5a0;
}

/* Active menu item */
#sidebar ul li a.active {
    background: rgba(255,255,255,0.08);
    color: #fff !important;
    border-left: 3px solid #00f5a0;
}

/* Cards Row Fix */
.row {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}

/* Card Design */
.card {
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    background: #fff;
    border: 1px solid #e9ecef;
    transition: all 0.3s;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

/* Custom Scrollbar */
#sidebar::-webkit-scrollbar {
    width: 4px;
}

#sidebar::-webkit-scrollbar-track {
    background: #0b1a2e;
}

#sidebar::-webkit-scrollbar-thumb {
    background: #00f5a0;
    border-radius: 4px;
}

#sidebar::-webkit-scrollbar-thumb:hover {
    background: #00d4ff;
}

/* Pulse Animation for online indicator */
@keyframes pulse {
    0% { box-shadow: 0 0 0 0 rgba(0,255,0,0.7); }
    70% { box-shadow: 0 0 0 10px rgba(0,255,0,0); }
    100% { box-shadow: 0 0 0 0 rgba(0,255,0,0); }
}

/* Responsive */
@media (max-width: 992px) {
    .main-panel {
        margin-left: 280px;
    }
}

@media (max-width: 768px) {
    #sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s ease;
        box-shadow: none;
    }
    
    #sidebar.active {
        transform: translateX(0);
        box-shadow: 5px 0 25px rgba(0,0,0,0.3);
    }
    
    .main-panel {
        margin-left: 0;
        padding: 20px;
    }
    
    /* Toggle button for mobile */
    .sidebar-toggle {
        display: block;
        position: fixed;
        top: 15px;
        left: 15px;
        z-index: 1001;
        background: linear-gradient(135deg, #00d4ff, #00f5a0);
        color: #0b1a2e;
        border: none;
        border-radius: 8px;
        width: 40px;
        height: 40px;
        cursor: pointer;
        font-size: 18px;
        box-shadow: 0 5px 15px rgba(0,212,255,0.3);
    }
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
    color: #00f5a0;
    font-size: 32px;
}

/* Breadcrumb */
.breadcrumb {
    margin: 0;
    background: white;
    padding: 10px 20px;
    border-radius: 30px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.breadcrumb-item a {
    color: #00f5a0;
    text-decoration: none;
    font-weight: 500;
}

.breadcrumb-item.active {
    color: #64748b;
}
</style>

<!-- Mobile Toggle Button -->
<button class="sidebar-toggle" onclick="toggleSidebar()" style="display:none;">
    <i class="fas fa-bars"></i>
</button>

<script>
// Add active class based on current page
document.addEventListener('DOMContentLoaded', function() {
    const currentPage = window.location.pathname.split('/').pop();
    const menuLinks = document.querySelectorAll('#sidebar ul li a');
    
    menuLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href === currentPage) {
            link.classList.add('active');
        }
    });
});

// Mobile sidebar toggle
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('active');
}

// Close sidebar when clicking outside on mobile
document.addEventListener('click', function(event) {
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.querySelector('.sidebar-toggle');
    
    if (window.innerWidth <= 768) {
        if (!sidebar.contains(event.target) && !toggleBtn.contains(event.target)) {
            sidebar.classList.remove('active');
        }
    }
});
</script>