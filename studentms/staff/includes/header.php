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
</head>
<body style="margin:0; font-family: 'Inter', sans-serif;">

<style>
/* ===============================
   PREMIUM NAVBAR 2026 - EMPLOYEE
=================================*/

.premium-navbar {
    background: linear-gradient(135deg, #1a1f2e 0%, #2d3349 100%);
    padding: 0 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
    position: fixed;
    width: 100%;
    top: 0;
    left: 0;
    z-index: 999;
    height: 70px;
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}

/* Left Section */
.navbar-left {
    display: flex;
    align-items: center;
    gap: 40px;
}

/* Logo with Icon */
.logo-wrapper {
    display: flex;
    align-items: center;
    gap: 10px;
}

.logo-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #00d4ff, #0099ff);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    color: white;
    box-shadow: 0 5px 15px rgba(0, 212, 255, 0.3);
}

.logo {
    font-size: 20px;
    font-weight: 700;
    background: linear-gradient(135deg, #fff, #e0e0e0);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    text-decoration: none;
    letter-spacing: 1px;
}

/* Navigation Menu */
.nav-menu {
    display: flex;
    gap: 5px;
}

.nav-item {
    padding: 8px 15px;
    border-radius: 8px;
    color: #a0aec0;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    gap: 8px;
}

.nav-item:hover {
    background: rgba(255, 255, 255, 0.05);
    color: #00d4ff;
}

.nav-item.active {
    background: linear-gradient(135deg, rgba(0, 212, 255, 0.15), rgba(0, 153, 255, 0.15));
    color: #00d4ff;
}

/* Right Section */
.navbar-right {
    display: flex;
    align-items: center;
    gap: 20px;
}

/* Notification Bell */
.notification-wrapper {
    position: relative;
    cursor: pointer;
    padding: 8px;
    border-radius: 10px;
    transition: all 0.3s;
}

.notification-wrapper:hover {
    background: rgba(255, 255, 255, 0.05);
}

.notification-icon {
    font-size: 20px;
    color: #a0aec0;
}

.notification-badge {
    position: absolute;
    top: 2px;
    right: 2px;
    background: #ff4757;
    color: white;
    font-size: 10px;
    font-weight: 600;
    padding: 3px 6px;
    border-radius: 12px;
    min-width: 18px;
    text-align: center;
    border: 2px solid #1a1f2e;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}

/* Welcome Badge */
.welcome-badge {
    background: linear-gradient(135deg, rgba(0, 212, 255, 0.1), rgba(0, 153, 255, 0.1));
    padding: 8px 18px;
    border-radius: 50px;
    display: flex;
    align-items: center;
    gap: 10px;
    border: 1px solid rgba(0, 212, 255, 0.2);
    backdrop-filter: blur(5px);
}

.welcome-text {
    color: #a0aec0;
    font-size: 13px;
}

.welcome-name {
    color: #00d4ff;
    font-weight: 600;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 5px;
}

.welcome-name::after {
    content: '●';
    color: #10b981;
    font-size: 8px;
    animation: blink 2s infinite;
}

@keyframes blink {
    0%, 100% { opacity: 1; }
    50% { opacity: 0; }
}

/* Profile Area */
.profile-area {
    position: relative;
}

.profile-btn {
    display: flex;
    align-items: center;
    gap: 12px;
    cursor: pointer;
    padding: 5px 12px 5px 5px;
    border-radius: 50px;
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.05);
    transition: all 0.3s;
}

.profile-btn:hover {
    background: rgba(255, 255, 255, 0.08);
    border-color: rgba(0, 212, 255, 0.3);
}

.profile-info {
    text-align: right;
    line-height: 1.3;
}

.profile-name {
    color: #fff;
    font-weight: 600;
    font-size: 14px;
}

.profile-role {
    color: #a0aec0;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.profile-img-wrapper {
    position: relative;
}

.profile-img {
    width: 35px;
    height: 42px;
    border-radius: 20%;
    object-fit: cover;
    border: 2px solid transparent;
    background: linear-gradient(135deg, #00d4ff, #0099ff) border-box;
    -webkit-mask: linear-gradient(#fff 0 0) padding-box, linear-gradient(#fff 0 0);
    mask: linear-gradient(#fff 0 0) padding-box, linear-gradient(#fff 0 0);
    -webkit-mask-composite: xor;
    mask-composite: exclude;
    transition: transform 0.3s;
}

.profile-img:hover {
    transform: scale(1.05);
}

.online-indicator {
    position: absolute;
    bottom: 2px;
    right: 2px;
    width: 10px;
    height: 10px;
    background: #10b981;
    border-radius: 50%;
    border: 2px solid #1a1f2e;
    box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.2);
}

/* Dropdown Menu */
.profile-dropdown {
    position: absolute;
    right: 0;
    top: 60px;
    background: rgba(26, 31, 46, 0.95);
    backdrop-filter: blur(15px);
    border-radius: 15px;
    padding: 15px 0;
    width: 260px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
    border: 1px solid rgba(255, 255, 255, 0.05);
    opacity: 0;
    visibility: hidden;
    transform: translateY(-10px);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    z-index: 1000;
}

.profile-area:hover .profile-dropdown {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

/* Dropdown Header */
.dropdown-header {
    padding: 15px 20px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    display: flex;
    align-items: center;
    gap: 15px;
}

.dropdown-header img {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    border: 2px solid #00d4ff;
}

.dropdown-header h5 {
    margin: 0;
    color: #fff;
    font-size: 15px;
    font-weight: 600;
}

.dropdown-header p {
    margin: 5px 0 0;
    color: #a0aec0;
    font-size: 12px;
}

/* Dropdown Menu Items */
.dropdown-menu {
    padding: 10px 0;
}

.dropdown-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 20px;
    color: #e0e0e0;
    text-decoration: none;
    font-size: 14px;
    transition: all 0.3s;
    position: relative;
    overflow: hidden;
}

.dropdown-item::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    height: 100%;
    width: 0;
    background: linear-gradient(90deg, rgba(0, 212, 255, 0.1), transparent);
    transition: width 0.3s;
}

.dropdown-item:hover::before {
    width: 100%;
}

.dropdown-item:hover {
    color: #00d4ff;
    transform: translateX(5px);
}

.dropdown-item i {
    font-size: 18px;
    width: 24px;
    text-align: center;
    position: relative;
    z-index: 1;
}

.dropdown-item span {
    position: relative;
    z-index: 1;
}

.dropdown-divider {
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
    margin: 10px 0;
}

/* Logout Button */
.dropdown-item.logout {
    color: #ff6b6b;
}

.dropdown-item.logout:hover {
    color: #ff8a8a;
}

/* Responsive */
@media (max-width: 768px) {
    .premium-navbar {
        padding: 0 15px;
    }
    
    .nav-menu {
        display: none;
    }
    
    .welcome-badge {
        display: none;
    }
}
</style>

<nav class="premium-navbar">
    
    <!-- Left Section -->
    <div class="navbar-left">
        <div class="logo-wrapper">
            <div class="logo-icon">📚</div>
            <a href="dashboard.php" class="logo">StaffHub</a>
        </div>

        <!-- Navigation Menu -->
        <div class="nav-menu">
            <a href="dashboard.php" class="nav-item active">
                <span>🏠</span> Dashboard
            </a>
            <a href="add-attendance.php" class="nav-item">
                <span>📅</span> Attendance
            </a>
            <a href="apply-leave.php" class="nav-item">
                <span>📋</span> Leave
            </a>
        </div>
    </div>

    <!-- Right Section -->
    <div class="navbar-right">

        <!-- Welcome Badge -->
        <div class="welcome-badge">
            <span class="welcome-text">Welcome back,</span>
            <span class="welcome-name"><?php echo htmlentities($row->FirstName); ?></span>
        </div>

        <!-- Notification Bell -->
        <div class="notification-wrapper" onclick="toggleNotifications()">
            <span class="notification-icon">🔔</span>
            <span class="notification-badge">3</span>
        </div>

        <!-- Profile Area with Dropdown -->
        <div class="profile-area">
            <div class="profile-btn">
                <div class="profile-info">
                    <div class="profile-name"><?php echo htmlentities($row->FirstName); ?> <?php echo htmlentities($row->LastName); ?></div>
                    <div class="profile-role">Employee</div>
                </div>
                <div class="profile-img-wrapper">
                    <?php if(!empty($row->ProfilePic)): ?>
                        <img src="<?php echo htmlentities($row->ProfilePic); ?>" class="profile-img">
                    <?php else: ?>
                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($row->FirstName); ?>+<?php echo urlencode($row->LastName); ?>&background=00d4ff&color=fff&size=128" class="profile-img">
                    <?php endif; ?>
                    <span class="online-indicator"></span>
                </div>
            </div>

            <!-- Dropdown Menu -->
            <div class="profile-dropdown">
                <div class="dropdown-header">
                    <?php if(!empty($row->ProfilePic)): ?>
                        <img src="<?php echo htmlentities($row->ProfilePic); ?>" alt="Profile">
                    <?php else: ?>
                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($row->FirstName); ?>+<?php echo urlencode($row->LastName); ?>&background=00d4ff&color=fff&size=128" alt="Profile">
                    <?php endif; ?>
                    <div>
                        <h5><?php echo htmlentities($row->FirstName); ?> <?php echo htmlentities($row->LastName); ?></h5>
                        <p><?php echo htmlentities($row->EmailId); ?></p>
                    </div>
                </div>

                <div class="dropdown-menu">
                    <a href="myprofile.php" class="dropdown-item">
                        <i>👤</i>
                        <span>My Profile</span>
                    </a>
                    
                    <a href="attendance-history.php" class="dropdown-item">
                        <i>📊</i>
                        <span>Attendance History</span>
                    </a>
                    
                    <a href="leave-history.php" class="dropdown-item">
                        <i>📋</i>
                        <span>Leave History</span>
                    </a>
                    
                    <a href="change-password.php" class="dropdown-item">
                        <i>⚙️</i>
                        <span>Settings</span>
                    </a>

                    <div class="dropdown-divider"></div>

                    <a href="logout.php" class="dropdown-item logout">
                        <i>🚪</i>
                        <span>Sign Out</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

</nav>

<!-- Notification Panel -->
<div id="notificationPanel" style="display:none; position:fixed; top:80px; right:30px; width:320px; background:rgba(26,31,46,0.95); backdrop-filter:blur(15px); border-radius:15px; border:1px solid rgba(255,255,255,0.05); box-shadow:0 15px 35px rgba(0,0,0,0.4); z-index:1000;">
    <div style="padding:15px 20px; border-bottom:1px solid rgba(255,255,255,0.05);">
        <h4 style="margin:0; color:#fff; font-size:16px;">Notifications</h4>
    </div>
    <div style="padding:10px 0; max-height:300px; overflow-y:auto;">
        <div style="padding:12px 20px; border-bottom:1px solid rgba(255,255,255,0.02); hover:background:rgba(255,255,255,0.02);">
            <div style="color:#fff; font-size:14px;">Leave request approved</div>
            <div style="color:#a0aec0; font-size:11px;">2 minutes ago</div>
        </div>
        <div style="padding:12px 20px; border-bottom:1px solid rgba(255,255,255,0.02);">
            <div style="color:#fff; font-size:14px;">Meeting at 3 PM</div>
            <div style="color:#a0aec0; font-size:11px;">1 hour ago</div>
        </div>
        <div style="padding:12px 20px;">
            <div style="color:#fff; font-size:14px;">Attendance marked</div>
            <div style="color:#a0aec0; font-size:11px;">3 hours ago</div>
        </div>
    </div>
</div>

<!-- Spacer -->
<div style="height:70px;"></div>

<script>
// Toggle notifications panel
function toggleNotifications() {
    var panel = document.getElementById('notificationPanel');
    if (panel.style.display === 'none' || panel.style.display === '') {
        panel.style.display = 'block';
    } else {
        panel.style.display = 'none';
    }
}

// Close notifications when clicking outside
document.addEventListener('click', function(event) {
    var panel = document.getElementById('notificationPanel');
    var bell = document.querySelector('.notification-wrapper');
    
    if (!bell.contains(event.target) && !panel.contains(event.target)) {
        panel.style.display = 'none';
    }
});

// Add active class to current page
document.addEventListener('DOMContentLoaded', function() {
    const currentPage = window.location.pathname.split('/').pop();
    const navItems = document.querySelectorAll('.nav-item');
    
    navItems.forEach(item => {
        const href = item.getAttribute('href');
        if (href === currentPage) {
            item.classList.add('active');
        }
    });
});
</script>

</body>
</html>