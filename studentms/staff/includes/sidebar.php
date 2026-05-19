<?php
$aid = $_SESSION['emplogin'];
$sql = "SELECT * FROM tblemployees WHERE id=:aid";
$query = $dbh->prepare($sql);
$query->bindParam(':aid',$aid,PDO::PARAM_STR);
$query->execute();
$row = $query->fetch(PDO::FETCH_OBJ);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body style="margin:0; font-family: 'Inter', sans-serif; background:#f5f7fb;">

<style>
/* ===============================
   PREMIUM SIDEBAR 2026 - EMPLOYEE
=================================*/

.premium-sidebar {
    position: fixed;
    top: 70;
    left: 0;
    width: 280px;
    height: 100vh;
    background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
    box-shadow: 5px 0 30px rgba(0, 0, 0, 0.3);
    padding: 25px 20px;
    overflow-y: auto;
    color: #fff;
    z-index: 1000;
    font-family: 'Inter', sans-serif;
    border-right: 1px solid rgba(255, 255, 255, 0.05);
    transition: all 0.3s ease;
}

/* Brand Header */
.sidebar-header {
    display: flex;
    align-items: center;
    gap: 12px;
    padding-bottom: 25px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    margin-bottom: 20px;
}

.header-logo {
    width: 45px;
    height: 45px;
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    color: white;
    box-shadow: 0 10px 20px rgba(59, 130, 246, 0.3);
}

.header-text h4 {
    margin: 0;
    font-size: 18px;
    font-weight: 700;
    background: linear-gradient(135deg, #fff, #94a3b8);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.header-text p {
    margin: 5px 0 0;
    font-size: 11px;
    color: #64748b;
    letter-spacing: 0.5px;
}

/* Modern Scrollbar */
.premium-sidebar::-webkit-scrollbar {
    width: 4px;
}

.premium-sidebar::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.02);
}

.premium-sidebar::-webkit-scrollbar-thumb {
    background: linear-gradient(180deg, #3b82f6, #8b5cf6);
    border-radius: 10px;
}

/* Profile Section */
.sidebar-profile {
    text-align: center;
    margin-bottom: 25px;
    padding: 15px;
    background: rgba(255, 255, 255, 0.02);
    border-radius: 15px;
    border: 1px solid rgba(255, 255, 255, 0.03);
    position: relative;
    overflow: hidden;
}

.sidebar-profile::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(59, 130, 246, 0.1) 0%, transparent 70%);
    animation: rotate 10s linear infinite;
}

@keyframes rotate {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.profile-wrapper {
    position: relative;
    width: 90px;
    height: 90px;
    margin: 0 auto 15px;
}

.profile-img {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    border: 3px solid transparent;
    background: linear-gradient(135deg, #3b82f6, #8b5cf6) border-box;
    -webkit-mask: linear-gradient(#fff 0 0) padding-box, linear-gradient(#fff 0 0);
    mask: linear-gradient(#fff 0 0) padding-box, linear-gradient(#fff 0 0);
    -webkit-mask-composite: xor;
    mask-composite: exclude;
    object-fit: cover;
    box-shadow: 0 15px 25px rgba(59, 130, 246, 0.3);
    transition: transform 0.3s;
}

.profile-img:hover {
    transform: scale(1.05);
}

.online-indicator {
    position: absolute;
    bottom: 5px;
    right: 5px;
    width: 14px;
    height: 14px;
    background: #10b981;
    border-radius: 50%;
    border: 2px solid #1e293b;
    box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.2);
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
    70% { box-shadow: 0 0 0 10px rgba(16, 185, 129, 0); }
    100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
}

.profile-role {
    background: rgba(59, 130, 246, 0.2);
    color: #3b82f6;
    font-size: 11px;
    padding: 4px 12px;
    border-radius: 50px;
    display: inline-block;
    font-weight: 600;
    margin-top: 8px;
}

.sidebar-profile h5 {
    margin: 10px 0 5px 0;
    font-size: 18px;
    font-weight: 600;
    color: #fff;
}

.sidebar-profile small {
    color: #94a3b8;
    font-size: 12px;
    display: block;
    margin-bottom: 5px;
}

/* Search Box */
.sidebar-search {
    margin-bottom: 20px;
    position: relative;
}

.search-wrapper {
    position: relative;
}

.search-icon {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #64748b;
    font-size: 14px;
}

.search-input {
    width: 100%;
    padding: 12px 15px 12px 40px;
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.05);
    border-radius: 12px;
    color: #fff;
    font-size: 13px;
    transition: all 0.3s;
    box-sizing: border-box;
}

.search-input:focus {
    outline: none;
    border-color: #3b82f6;
    background: rgba(255, 255, 255, 0.05);
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.search-input::placeholder {
    color: #64748b;
}

/* Divider */
.sidebar-divider {
    border: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
    margin: 20px 0;
}

/* Menu Label */
.menu-label {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 10px;
    margin-bottom: 15px;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: #64748b;
}

.menu-count {
    background: rgba(255, 255, 255, 0.05);
    padding: 2px 8px;
    border-radius: 20px;
    font-size: 10px;
}

/* Menu Items */
.sidebar-menu {
    list-style: none;
    padding: 0;
    margin: 0;
}

.sidebar-menu li {
    margin-bottom: 3px;
    animation: slideIn 0.3s ease forwards;
    opacity: 0;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateX(-10px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

/* Main Menu Links */
.menu-link {
    display: flex;
    align-items: center;
    padding: 12px 15px;
    border-radius: 12px;
    text-decoration: none;
    color: #cbd5e1;
    transition: all 0.3s;
    font-weight: 500;
    font-size: 14px;
    border: 1px solid transparent;
}

.menu-link i {
    width: 24px;
    font-size: 16px;
    margin-right: 12px;
    color: #3b82f6;
    text-align: center;
}

.menu-link:hover {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(139, 92, 246, 0.1));
    border-color: rgba(59, 130, 246, 0.3);
    color: #fff;
    transform: translateX(5px);
}

/* Dropdown Styles */
.sidebar-menu details {
    margin-bottom: 3px;
}

.sidebar-menu details summary {
    list-style: none;
    display: flex;
    align-items: center;
    padding: 12px 15px;
    border-radius: 12px;
    cursor: pointer;
    color: #cbd5e1;
    font-weight: 500;
    font-size: 14px;
    border: 1px solid transparent;
    transition: all 0.3s;
}

.sidebar-menu details summary::-webkit-details-marker {
    display: none;
}

.sidebar-menu details summary i {
    width: 24px;
    font-size: 16px;
    margin-right: 12px;
    color: #3b82f6;
    text-align: center;
}

.sidebar-menu details summary .menu-text {
    flex: 1;
}

.sidebar-menu details summary .dropdown-icon {
    font-size: 12px;
    color: #64748b;
    transition: transform 0.3s;
}

.sidebar-menu details[open] summary .dropdown-icon {
    transform: rotate(180deg);
}

.sidebar-menu details summary:hover {
    background: rgba(255, 255, 255, 0.03);
    border-color: rgba(255, 255, 255, 0.05);
    color: #fff;
}

/* Submenu */
.submenu {
    margin-left: 40px;
    margin-top: 5px;
    margin-bottom: 5px;
    padding-left: 15px;
    border-left: 1px dashed rgba(255, 255, 255, 0.1);
}

.submenu a {
    display: flex;
    align-items: center;
    padding: 10px 15px;
    color: #94a3b8;
    text-decoration: none;
    font-size: 13px;
    border-radius: 10px;
    transition: all 0.3s;
    margin-bottom: 2px;
    position: relative;
    overflow: hidden;
}

.submenu a::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    height: 100%;
    width: 0;
    background: linear-gradient(90deg, rgba(59, 130, 246, 0.1), transparent);
    transition: width 0.3s;
}

.submenu a:hover::before {
    width: 100%;
}

.submenu a:hover {
    color: #fff;
    transform: translateX(5px);
}

.submenu a i {
    width: 20px;
    font-size: 12px;
    margin-right: 10px;
    color: #3b82f6;
    position: relative;
    z-index: 1;
}

.submenu a span {
    position: relative;
    z-index: 1;
}

/* Active States */
.menu-link.active,
.sidebar-menu details[open] > summary,
.submenu a.active {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.15), rgba(139, 92, 246, 0.15));
    color: #fff;
    border-left: 3px solid #3b82f6;
}

/* Footer */
.sidebar-footer {
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid rgba(255, 255, 255, 0.05);
}

.logout-btn {
    display: flex;
    align-items: center;
    padding: 12px 15px;
    border-radius: 12px;
    text-decoration: none;
    color: #f87171;
    transition: all 0.3s;
    font-weight: 500;
    font-size: 14px;
    background: rgba(248, 113, 113, 0.05);
    border: 1px solid transparent;
}

.logout-btn i {
    width: 24px;
    font-size: 16px;
    margin-right: 12px;
    color: #f87171;
}

.logout-btn:hover {
    background: rgba(248, 113, 113, 0.1);
    color: #fca5a5;
    border-color: rgba(248, 113, 113, 0.3);
    transform: translateY(-2px);
}

.logout-btn .version {
    margin-left: auto;
    font-size: 10px;
    color: #64748b;
}

/* Toggle Button for Mobile */
.sidebar-toggle {
    display: none;
    position: fixed;
    top: 20px;
    left: 20px;
    z-index: 1001;
    background: #3b82f6;
    color: white;
    border: none;
    border-radius: 10px;
    width: 45px;
    height: 45px;
    font-size: 20px;
    cursor: pointer;
    box-shadow: 0 5px 15px rgba(59, 130, 246, 0.3);
}

/* Responsive */
@media (max-width: 768px) {
    .premium-sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s;
    }
    
    .premium-sidebar.active {
        transform: translateX(0);
    }
    
    .sidebar-toggle {
        display: block;
    }
}

/* Loading Animation */
@keyframes shimmer {
    0% { background-position: -1000px 0; }
    100% { background-position: 1000px 0; }
}

.loading {
    animation: shimmer 2s infinite;
    background: linear-gradient(to right, rgba(255,255,255,0.02) 8%, rgba(255,255,255,0.05) 18%, rgba(255,255,255,0.02) 33%);
    background-size: 1000px 100%;
}

/* Tooltip */
[data-tooltip] {
    position: relative;
}

[data-tooltip]:hover::after {
    content: attr(data-tooltip);
    position: absolute;
    left: 100%;
    top: 50%;
    transform: translateY(-50%);
    background: #1e293b;
    color: #fff;
    padding: 5px 10px;
    border-radius: 5px;
    font-size: 11px;
    white-space: nowrap;
    margin-left: 10px;
    border: 1px solid rgba(59, 130, 246, 0.3);
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    z-index: 1000;
}
</style>

<!-- Sidebar Toggle Button (Mobile) -->
<button class="sidebar-toggle" onclick="toggleSidebar()">
    <i class="fas fa-bars"></i>
</button>

<!-- Premium Sidebar -->
<nav class="premium-sidebar" id="premiumSidebar">

    <!-- Header -->
    <div class="sidebar-header">
        <div class="header-logo">
            <i class="fas fa-graduation-cap"></i>
        </div>
        <div class="header-text">
            <h4>StaffHub</h4>
            <p>Employee Portal</p>
        </div>
    </div>

    <!-- Profile -->
    <div class="sidebar-profile">
        <div class="profile-wrapper">
            <?php if(!empty($row->ProfilePic)): ?>
                <img src="<?php echo htmlentities($row->ProfilePic); ?>" class="profile-img">
            <?php else: ?>
                <img src="https://img.freepik.com/premium-vector/professional-business-man-avatar-vector-illustration-isolated-white-background_1322553-77267.jpg?w=360"<?php echo urlencode($row->FirstName); ?>+<?php echo urlencode($row->LastName); ?> class="profile-img">
            <?php endif; ?>
            <span class="online-indicator"></span>
        </div>
        <h5><?php echo htmlentities($row->FirstName); ?> <?php echo htmlentities($row->LastName); ?></h5>
        <small><?php echo htmlentities($row->EmailId); ?></small>
        <span class="profile-role">Employee</span>
    </div>

    <!-- Search -->
    <div class="sidebar-search">
        <div class="search-wrapper">
            <i class="fas fa-search search-icon"></i>
            <input type="text" class="search-input" placeholder="Search menu..." id="menuSearch">
        </div>
    </div>

    <hr class="sidebar-divider">

    <div class="menu-label">
        <span>MAIN MENU</span>
        <span class="menu-count">12</span>
    </div>

    <ul class="sidebar-menu" id="menuList">

        <li><a href="dashboard.php" class="menu-link"><i class="fas fa-home"></i> Dashboard</a></li>

        <li>
            <details>
                <summary>
                    <i class="fas fa-user-graduate"></i>
                    <span class="menu-text">Students</span>
                    <i class="fas fa-chevron-down dropdown-icon"></i>
                </summary>
                <div class="submenu">
                    
                    <a href="manage-students.php"><i class="fas fa-list"></i> List Students</a>
                    
                </div>
            </details>
        </li>

        <li>
            <details>
                <summary>
                    <i class="fas fa-chalkboard-teacher"></i>
                    <span class="menu-text">Staff</span>
                    <i class="fas fa-chevron-down dropdown-icon"></i>
                </summary>
                <div class="submenu">
                    
                    <a href="manageemployee.php"><i class="fas fa-list"></i> Manage Staff</a>
                </div>
            </details>
        </li>

        <li>
            <details>
                <summary>
                    <i class="fas fa-book"></i>
                    <span class="menu-text">Course</span>
                    <i class="fas fa-chevron-down dropdown-icon"></i>
                </summary>
                <div class="submenu">
                   
                    <a href="manage-class.php"><i class="fas fa-list"></i> List Course</a>
                </div>
            </details>
        </li>

        <li>
            <details>
                <summary>
                    <i class="fas fa-building"></i>
                    <span class="menu-text">Department</span>
                    <i class="fas fa-chevron-down dropdown-icon"></i>
                </summary>
                <div class="submenu">
                   
                    <a href="managedepartments.php"><i class="fas fa-list"></i> Manage Department</a>
                </div>
            </details>
        </li>

        <li>
            <details>
                <summary>
                    <i class="fas fa-calendar-alt"></i>
                    <span class="menu-text">Attendance</span>
                    <i class="fas fa-chevron-down dropdown-icon"></i>
                </summary>
                <div class="submenu">
                    <a href="add-attendance.php"><i class="fas fa-plus-circle"></i> Add Attendance</a>
                    <a href="attendance-report.php"><i class="fas fa-chart-bar"></i> Report Attendance</a>
                    <a href="manage-attendance.php"><i class="fas fa-edit"></i> Manage Attendance</a>
                </div>
            </details>
        </li>

        <li>
            <details>
                <summary>
                    <i class="fas fa-book-open"></i>
                    <span class="menu-text">Subjects</span>
                    <i class="fas fa-chevron-down dropdown-icon"></i>
                </summary>
                <div class="submenu">
                   
                    <a href="manage-subjects.php"><i class="fas fa-list"></i> Manage Subjects</a>
                </div>
            </details>
        </li>

        <li>
            <details>
                <summary>
                    <i class="fas fa-project-diagram"></i>
                    <span class="menu-text">Subject Collaboration</span>
                    <i class="fas fa-chevron-down dropdown-icon"></i>
                </summary>
                <div class="submenu">
                    
                    <a href="manage-subjectcombination.php"><i class="fas fa-list"></i> Manage Collaboration</a>
                </div>
            </details>
        </li>

        <li>
            <details>
                <summary>
                    <i class="fas fa-bus"></i>
                    <span class="menu-text">Bus</span>
                    <i class="fas fa-chevron-down dropdown-icon"></i>
                </summary>
                <div class="submenu">
                   
                    <a href="manage-bus.php"><i class="fas fa-list"></i> Manage Bus</a>
                </div>
            </details>
        </li>

        <li>
            <details>
                <summary>
                    <i class="fas fa-dollar-sign"></i>
                    <span class="menu-text">Fees</span>
                    <i class="fas fa-chevron-down dropdown-icon"></i>
                </summary>
                <div class="submenu">
                    
                    <a href="manage-fees.php"><i class="fas fa-list"></i> Manage Fees</a>
                </div>
            </details>
        </li>

        <li>
            <details>
                <summary>
                    <i class="fas fa-sign-out-alt"></i>
                    <span class="menu-text">Leave</span>
                    <i class="fas fa-chevron-down dropdown-icon"></i>
                </summary>
                <div class="submenu">
                    <a href="apply-leave.php"><i class="fas fa-paper-plane"></i> Apply Leave</a>
                    
                </div>
            </details>
        </li>

        <li>
            <details>
                <summary>
                    <i class="fas fa-sign-out-alt"></i>
                    <span class="menu-text">Leave</span>
                    <i class="fas fa-chevron-down dropdown-icon"></i>
                </summary>
                <div class="submenu">
                    <a href="leavess.php"><i class="fas fa-paper-plane"></i> All Leaves Student </a>
                    <a href="approvedleave-history.php"><i class="fas fa-list"></i> Approved Leave History</a>
                    <a href="notapproved-leaves"><i class="fas fa-history"></i>  Not Leave History</a>
                    <a href="pending-leavehistory.php"><i class="fas fa-history"></i> Leave History</a>

                </div>
            </details>
        </li>

        <li>
            <details>
                <summary>
                    <i class="fas fa-chart-line"></i>
                    <span class="menu-text">Results</span>
                    <i class="fas fa-chevron-down dropdown-icon"></i>
                </summary>
                <div class="submenu">
                    <a href="add-result.php"><i class="fas fa-plus-circle"></i> Add/edit  Result</a>
                    <a href="manage-results.php"><i class="fas fa-list"></i> Cheack Result</a>
                   
                </div>
            </details>
        </li>

        
        <li><a href="search.php" class="menu-link"><i class="fas fa-search"></i> Search</a></li>

    </ul>

    <div class="sidebar-footer">
        <a href="logout.php" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
            <span class="version">v2.0.6</span>
        </a>
    </div>

</nav>

<!-- Main Content Spacer -->
<div style="margin-left: 280px; padding: 20px;">
    <!-- Your main content goes here -->
</div>

<script>
// Toggle sidebar on mobile
function toggleSidebar() {
    document.getElementById('premiumSidebar').classList.toggle('active');
}

// Search functionality
document.getElementById('menuSearch').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const menuItems = document.querySelectorAll('#menuList > li');
    
    menuItems.forEach(item => {
        const text = item.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            item.style.display = '';
        } else {
            item.style.display = 'none';
        }
    });
});

// Close sidebar when clicking outside on mobile
document.addEventListener('click', function(event) {
    const sidebar = document.getElementById('premiumSidebar');
    const toggle = document.querySelector('.sidebar-toggle');
    
    if (window.innerWidth <= 768) {
        if (!sidebar.contains(event.target) && !toggle.contains(event.target)) {
            sidebar.classList.remove('active');
        }
    }
});

// Highlight active menu item
document.addEventListener('DOMContentLoaded', function() {
    const currentPage = window.location.pathname.split('/').pop();
    const menuLinks = document.querySelectorAll('.menu-link, .submenu a');
    
    menuLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href === currentPage) {
            link.classList.add('active');
            
            // Open parent details if exists
            const parentDetails = link.closest('details');
            if (parentDetails) {
                parentDetails.setAttribute('open', '');
            }
        }
    });
});

// Add animation delays
document.querySelectorAll('#menuList > li').forEach((item, index) => {
    item.style.animationDelay = `${index * 0.05}s`;
});
</script>

</body>
</html>