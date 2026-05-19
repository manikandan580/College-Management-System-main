<!-- Premium Sidebar 2026 - Ultra Modern Design -->
<nav class="premium-sidebar">

    <!-- Brand Header -->
    <div class="sidebar-brand">
        <div class="brand-logo">
            <span class="logo-icon">🎓</span>
        </div>
        <div class="brand-text">
            <h4>COLLEGE ADMIN</h4>
            <p>Administration Panel</p>
        </div>
        <div class="brand-toggle" onclick="toggleSidebar()">
            <i class="toggle-icon">◀</i>
        </div>
    </div>

    <div class="sidebar-profile">
        <?php
        $aid= $_SESSION['sturecmsaid'];
        $sql="SELECT * from tbladmin where id=:aid";
        $query = $dbh->prepare($sql);
        $query->bindParam(':aid',$aid,PDO::PARAM_STR);
        $query->execute();
        $results=$query->fetchAll(PDO::FETCH_OBJ);
        if($query->rowCount() > 0){
        foreach($results as $row){ ?>
        
        <div class="profile-wrapper">
            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($row->AdminName);?>&background=00c6fb&color=fff&size=128" class="profile-img">
            <div class="online-indicator"></div>
            <div class="profile-status">Active</div>
        </div>
        <div class="profile-info">
            <h5><?php echo htmlentities($row->AdminName);?></h5>
            <small><?php echo htmlentities($row->Email);?></small>
            <span class="role-badge">Administrator</span>
        </div>

        <?php }} ?>

    </div>

    <!-- Search Bar -->
    <div class="sidebar-search">
        <div class="search-wrapper">
            <span class="search-icon">🔍</span>
            <input type="text" class="search-input" placeholder="Search menu..." id="sidebarSearch">
            <span class="search-shortcut">⌘K</span>
        </div>
    </div>

    <hr class="sidebar-divider">

    <div class="menu-label">
        <span>MAIN MENU</span>
        <span class="menu-count">16</span>
    </div>

    <ul class="sidebar-menu" id="sidebarMenu">

        <li class="menu-item" data-tooltip="Dashboard">
            <a href="dashboard.php" class="menu-link">
                <span class="menu-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="7"></rect>
                        <rect x="14" y="3" width="7" height="7"></rect>
                        <rect x="14" y="14" width="7" height="7"></rect>
                        <rect x="3" y="14" width="7" height="7"></rect>
                    </svg>
                </span>
                <span class="menu-text">Dashboard</span>
                <span class="menu-badge">3</span>
            </a>
        </li>

        <li class="menu-item dropdown">
            <details>
                <summary class="menu-link">
                    <span class="menu-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </span>
                    <span class="menu-text">Students</span>
                    <span class="menu-badge">12</span>
                    <span class="dropdown-icon">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </span>
                </summary>
                <div class="submenu">
                    <a href="add-students.php">
                        <span class="submenu-icon">➕</span>
                        <span>Add Students</span>
                        <span class="submenu-badge">New</span>
                    </a>
                    <a href="manage-students.php">
                        <span class="submenu-icon">📋</span>
                        <span>List Students</span>
                        <span class="submenu-badge">234</span>
                    </a>
                    
                </div>
            </details>
        </li>

        <li class="menu-item dropdown">
            <details>
                <summary class="menu-link">
                    <span class="menu-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </span>
                    <span class="menu-text">Staff</span>
                    <span class="menu-badge">8</span>
                    <span class="dropdown-icon">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </span>
                </summary>
                <div class="submenu">
                    <a href="addemployee.php"><span class="submenu-icon">➕</span> Add Staff</a>
                    <a href="manageemployee.php"><span class="submenu-icon">📋</span> Manage Staff</a>
                </div>
            </details>
        </li>

        <li class="menu-item dropdown">
            <details>
                <summary class="menu-link">
                    <span class="menu-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                        </svg>
                    </span>
                    <span class="menu-text">Course</span>
                    <span class="dropdown-icon">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </span>
                </summary>
                <div class="submenu">
                    <a href="add-course.php"><span class="submenu-icon">➕</span> Add Course</a>
                    <a href="manage-class.php"><span class="submenu-icon">📋</span> List Course</a>
                </div>
            </details>
        </li>

        <li class="menu-item dropdown">
            <details>
                <summary class="menu-link">
                    <span class="menu-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="3" y1="9" x2="21" y2="9"></line>
                            <line x1="3" y1="15" x2="21" y2="15"></line>
                            <line x1="9" y1="21" x2="9" y2="9"></line>
                        </svg>
                    </span>
                    <span class="menu-text">Department</span>
                    <span class="dropdown-icon">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </span>
                </summary>
                <div class="submenu">
                    <a href="adddepartment.php"><span class="submenu-icon">➕</span> Add Department</a>
                    <a href="managedepartments.php"><span class="submenu-icon">📋</span> Manage Department</a>
                </div>
            </details>
        </li>

        <li class="menu-item dropdown">
            <details>
                <summary class="menu-link">
                    <span class="menu-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="16" y1="13" x2="8" y2="13"></line>
                            <line x1="16" y1="17" x2="8" y2="17"></line>
                            <polyline points="10 9 9 9 8 9"></polyline>
                        </svg>
                    </span>
                    <span class="menu-text">Attendance</span>
                    <span class="dropdown-icon">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </span>
                </summary>
                <div class="submenu">
                    <a href="attendance-report.php"><span class="submenu-icon">➕</span>  Attendance Student Report </a>
                    <a href="manage-attendance.php"><span class="submenu-icon">📋</span> Manage Attendance</a>
                </div>
            </details>
        </li>

        <li class="menu-item dropdown">
            <details>
                <summary class="menu-link">
                    <span class="menu-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                        </svg>
                    </span>
                    <span class="menu-text">Subjects</span>
                    <span class="dropdown-icon">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </span>
                </summary>
                <div class="submenu">
                    <a href="create-subject.php"><span class="submenu-icon">➕</span> Add Subject</a>
                    <a href="manage-subjects.php"><span class="submenu-icon">📋</span> Manage Subjects</a>
                </div>
            </details>
        </li>

        <li class="menu-item dropdown">
            <details>
                <summary class="menu-link">
                    <span class="menu-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                            <polyline points="3.29 7 12 12 20.71 7"></polyline>
                            <line x1="12" y1="22" x2="12" y2="12"></line>
                        </svg>
                    </span>
                    <span class="menu-text">Collaboration</span>
                    <span class="dropdown-icon">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </span>
                </summary>
                <div class="submenu">
                    <a href="add-subjectcombination.php"><span class="submenu-icon">➕</span> Add Collaboration</a>
                    <a href="manage-subjectcombination.php"><span class="submenu-icon">📋</span> Manage Collaboration</a>
                </div>
            </details>
        </li>

        <li class="menu-item dropdown">
            <details>
                <summary class="menu-link">
                    <span class="menu-icon">🚌</span>
                    <span class="menu-text">Bus</span>
                    <span class="dropdown-icon">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </span>
                </summary>
                <div class="submenu">
                    <a href="add-bus.php"><span class="submenu-icon">➕</span> Add Bus</a>
                    <a href="manage-bus.php"><span class="submenu-icon">📋</span> Manage Bus</a>
                </div>
            </details>
        </li>

        <li class="menu-item dropdown">
            <details>
                <summary class="menu-link">
                    <span class="menu-icon">💰</span>
                    <span class="menu-text">Fees</span>
                    <span class="menu-badge">5</span>
                    <span class="dropdown-icon">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </span>
                </summary>
                <div class="submenu">
                    <a href="add-fees.php"><span class="submenu-icon">➕</span> Add Fees</a>
                    <a href="manage-fees.php"><span class="submenu-icon">📋</span> Manage Fees</a>
                    <a href="manage-student-fees.php"><span class="submenu-icon">💳</span> Student Fees</a>
                </div>
            </details>
        </li>

        <li class="menu-item dropdown">
            <details>
                <summary class="menu-link">
                    <span class="menu-icon">📋</span>
                    <span class="menu-text">Leave Management</span>
                    <span class="dropdown-icon">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </span>
                </summary>
                <div class="submenu">
                    <a href="apply-leave.php"><span class="submenu-icon">📝</span> Apply Leave</a>
                    <a href="addleavetype.php"><span class="submenu-icon">⚙️</span> Leave Type</a>
                    <a href="leaves.php"><span class="submenu-icon">📊</span> All Leaves</a>
                    <a href="pending-leavehistory.php"><span class="submenu-icon">⏳</span> Pending</a>
                    <a href="approvedleave-history.php"><span class="submenu-icon">✅</span> Approved</a>
                    <a href="notapproved-leaves.php"><span class="submenu-icon">❌</span> Rejected</a>
                </div>
            </details>
        </li>

        <li class="menu-item dropdown">
            <details>
                <summary class="menu-link">
                    <span class="menu-icon">📊</span>
                    <span class="menu-text">Results</span>
                    <span class="dropdown-icon">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </span>
                </summary>
                <div class="submenu">
                    <a href="add-result.php"><span class="submenu-icon">➕</span> Add/Edit Result</a>
                    <a href="manage-results.php"><span class="submenu-icon">📋</span> Manage Result</a>
                   
                </div>
            </details>
        </li>

        

        <li class="menu-item dropdown">
            <details>
                <summary class="menu-link">
                    <span class="menu-icon">📊</span>
                    <span class="menu-text">Public Notice</span>
                    <span class="dropdown-icon">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </span>
                </summary>
                <div class="submenu">
                    <a href="add-public-notice.php"><span class="submenu-icon">➕</span> Add/Edit Public notice</a>
                    <a href="manage-public-notice.php"><span class="submenu-icon">📋</span> Manage notice 
                </a>
                   
                </div>
            </details>
        </li>

        

        <li class="menu-item">
            <a href="search.php" class="menu-link">
                <span class="menu-icon">🔍</span>
                <span class="menu-text">Search</span>
            </a>
        </li>

    </ul>

   

    <div class="sidebar-footer">
        <a href="logout.php" class="logout-btn">
            <span class="menu-icon">🚪</span>
            <span class="menu-text">Logout</span>
            <span class="logout-time">v3.0.0</span>
        </a>
    </div>

</nav>

<style>
/* ===============================
   PREMIUM SIDEBAR 2026 - ULTRA MODERN
=================================*/

@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

.premium-sidebar {
    position: fixed;
    top: 70px;
    left: 0;
    width: 270px;
    height: 100vh;
    background: linear-gradient(180deg, #0b1430 0%, #1a2442 50%, #1f2b4a 100%);
    box-shadow: 5px 0 30px rgba(0, 100, 255, 0.15);
    padding: 0;
    overflow-y: auto;
    color: #fff;
    z-index: 1000;
    font-family: 'Inter', sans-serif;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border-right: 1px solid rgba(0, 198, 251, 0.15);
}

/* Brand Header */
.sidebar-brand {
    padding: 25px 20px;
    display: flex;
    align-items: center;
    gap: 12px;
    background: rgba(0, 198, 251, 0.05);
    border-bottom: 1px solid rgba(0, 198, 251, 0.1);
    position: relative;
    overflow: hidden;
}

.sidebar-brand::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(0, 198, 251, 0.1) 0%, transparent 70%);
    animation: rotate 20s linear infinite;
}

@keyframes rotate {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.brand-logo {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, #00c6fb, #005bea);
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    box-shadow: 0 10px 20px rgba(0, 198, 251, 0.3);
    position: relative;
    z-index: 1;
}

.brand-text h4 {
    margin: 0;
    font-size: 18px;
    font-weight: 700;
    background: linear-gradient(135deg, #fff, #e0e0e0);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.brand-text p {
    margin: 5px 0 0;
    font-size: 11px;
    color: #00c6fb;
    letter-spacing: 0.5px;
}

.brand-toggle {
    margin-left: auto;
    width: 32px;
    height: 32px;
    background: rgba(255, 255, 255, 0.05);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s;
    border: 1px solid rgba(0, 198, 251, 0.2);
}

.brand-toggle:hover {
    background: rgba(0, 198, 251, 0.2);
    transform: scale(1.1);
}

/* Modern Scrollbar */
.premium-sidebar::-webkit-scrollbar {
    width: 4px;
}

.premium-sidebar::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.02);
}

.premium-sidebar::-webkit-scrollbar-thumb {
    background: linear-gradient(180deg, #00c6fb, #005bea);
    border-radius: 10px;
}

/* Profile Section */
.sidebar-profile {
    padding: 25px 20px;
    text-align: center;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    position: relative;
}

.profile-wrapper {
    position: relative;
    width: 100px;
    height: 100px;
    margin: 0 auto 15px;
}

.profile-img {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    border: 3px solid transparent;
    background: linear-gradient(135deg, #00c6fb, #005bea) border-box;
    -webkit-mask: linear-gradient(#fff 0 0) padding-box, linear-gradient(#fff 0 0);
    mask: linear-gradient(#fff 0 0) padding-box, linear-gradient(#fff 0 0);
    -webkit-mask-composite: xor;
    mask-composite: exclude;
    object-fit: cover;
    box-shadow: 0 15px 25px rgba(0, 198, 251, 0.3);
    transition: transform 0.3s;
}

.profile-img:hover {
    transform: scale(1.05);
}

.online-indicator {
    position: absolute;
    bottom: 5px;
    right: 5px;
    width: 16px;
    height: 16px;
    background: #00f5a0;
    border-radius: 50%;
    border: 3px solid #0b1430;
    box-shadow: 0 0 0 2px rgba(0, 245, 160, 0.3);
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { box-shadow: 0 0 0 0 rgba(0, 245, 160, 0.7); }
    70% { box-shadow: 0 0 0 10px rgba(0, 245, 160, 0); }
    100% { box-shadow: 0 0 0 0 rgba(0, 245, 160, 0); }
}

.profile-status {
    position: absolute;
    bottom: -5px;
    left: 50%;
    transform: translateX(-50%);
    background: rgba(0, 245, 160, 0.2);
    color: #00f5a0;
    font-size: 10px;
    padding: 2px 12px;
    border-radius: 20px;
    white-space: nowrap;
    border: 1px solid rgba(0, 245, 160, 0.3);
}

.profile-info h5 {
    margin: 15px 0 5px 0;
    font-size: 18px;
    font-weight: 600;
    color: #fff;
}

.profile-info small {
    color: #a0aec0;
    font-size: 12px;
    display: block;
    margin-bottom: 8px;
}

.role-badge {
    background: linear-gradient(135deg, rgba(0, 198, 251, 0.2), rgba(0, 91, 234, 0.2));
    color: #00c6fb;
    font-size: 11px;
    padding: 4px 15px;
    border-radius: 50px;
    font-weight: 600;
    display: inline-block;
    border: 1px solid rgba(0, 198, 251, 0.3);
}

/* Search Section */
.sidebar-search {
    padding: 15px 20px;
}

.search-wrapper {
    position: relative;
    background: rgba(255, 255, 255, 0.03);
    border-radius: 12px;
    border: 1px solid rgba(0, 198, 251, 0.1);
    transition: all 0.3s;
}

.search-wrapper:focus-within {
    border-color: #00c6fb;
    box-shadow: 0 0 0 3px rgba(0, 198, 251, 0.1);
    background: rgba(255, 255, 255, 0.05);
}

.search-icon {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 14px;
    color: #64748b;
}

.search-input {
    width: 100%;
    padding: 12px 12px 12px 35px;
    background: transparent;
    border: none;
    border-radius: 12px;
    color: #fff;
    font-size: 13px;
    outline: none;
}

.search-input::placeholder {
    color: #64748b;
}

.search-shortcut {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(255, 255, 255, 0.05);
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 10px;
    color: #64748b;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

/* Divider */
.sidebar-divider {
    border: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(0, 198, 251, 0.3), transparent);
    margin: 10px 20px;
}

/* Menu Label */
.menu-label {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 20px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: #00c6fb;
}

.menu-count {
    background: rgba(0, 198, 251, 0.1);
    padding: 3px 8px;
    border-radius: 20px;
    font-size: 10px;
    color: #00c6fb;
    border: 1px solid rgba(0, 198, 251, 0.2);
}

/* Menu Items */
.sidebar-menu {
    list-style: none;
    padding: 0 10px;
    margin: 0;
}

.menu-item {
    margin-bottom: 3px;
    border-radius: 12px;
    transition: all 0.3s;
    animation: slideIn 0.3s ease forwards;
    animation-delay: calc(var(--item-index) * 0.02s);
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

.menu-link {
    display: flex;
    align-items: center;
    padding: 12px 15px;
    border-radius: 12px;
    text-decoration: none;
    color: #cbd5e1;
    transition: all 0.3s;
    cursor: pointer;
    font-weight: 500;
    font-size: 14px;
    border: 1px solid transparent;
}

.menu-link:hover {
    background: linear-gradient(135deg, rgba(0, 198, 251, 0.1), rgba(0, 91, 234, 0.1));
    border-color: rgba(0, 198, 251, 0.3);
    color: #00c6fb;
    transform: translateX(5px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
}

.menu-icon {
    width: 35px;
    font-size: 18px;
    text-align: center;
    margin-right: 10px;
    color: #00c6fb;
}

.menu-text {
    flex: 1;
}

.menu-badge {
    background: #ef4444;
    color: white;
    font-size: 10px;
    padding: 2px 6px;
    border-radius: 10px;
    min-width: 20px;
    text-align: center;
    margin-right: 8px;
}

.menu-badge.new {
    background: linear-gradient(135deg, #00c6fb, #005bea);
}

.dropdown-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.3s;
    color: #64748b;
}

details[open] .dropdown-icon {
    transform: rotate(180deg);
    color: #00c6fb;
}

/* Submenu */
.submenu {
    margin-left: 45px;
    margin-top: 5px;
    margin-bottom: 5px;
    padding-left: 15px;
    border-left: 1px dashed rgba(0, 198, 251, 0.3);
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
    background: linear-gradient(90deg, rgba(0, 198, 251, 0.1), transparent);
    transition: width 0.3s;
}

.submenu a:hover::before {
    width: 100%;
}

.submenu a:hover {
    color: #00c6fb;
    transform: translateX(5px);
}

.submenu-icon {
    width: 25px;
    font-size: 14px;
    margin-right: 8px;
    position: relative;
    z-index: 1;
}

.submenu-badge {
    margin-left: auto;
    background: rgba(0, 198, 251, 0.1);
    color: #00c6fb;
    font-size: 10px;
    padding: 2px 6px;
    border-radius: 10px;
    border: 1px solid rgba(0, 198, 251, 0.2);
}

/* Active Menu Item */
.menu-item.active .menu-link,
.submenu a.active {
    background: linear-gradient(135deg, rgba(0, 198, 251, 0.15), rgba(0, 91, 234, 0.15));
    color: #00c6fb;
    border-left: 3px solid #00c6fb;
}

/* Upgrade Card */
.upgrade-card {
    margin: 20px;
    padding: 20px;
    background: linear-gradient(135deg, rgba(0, 198, 251, 0.1), rgba(0, 91, 234, 0.1));
    border-radius: 16px;
    border: 1px solid rgba(0, 198, 251, 0.2);
    text-align: center;
    position: relative;
    overflow: hidden;
}

.upgrade-card::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(0, 198, 251, 0.1) 0%, transparent 70%);
    animation: rotate 15s linear infinite;
}

.upgrade-content {
    position: relative;
    z-index: 1;
}

.upgrade-icon {
    font-size: 32px;
    margin-bottom: 10px;
    display: block;
}

.upgrade-card h4 {
    margin: 10px 0 5px;
    color: #fff;
    font-size: 16px;
}

.upgrade-card p {
    color: #a0aec0;
    font-size: 12px;
    margin-bottom: 15px;
}

.upgrade-btn {
    display: inline-block;
    padding: 8px 20px;
    background: linear-gradient(135deg, #00c6fb, #005bea);
    color: white;
    text-decoration: none;
    border-radius: 50px;
    font-size: 12px;
    font-weight: 600;
    transition: all 0.3s;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.upgrade-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 198, 251, 0.4);
}

/* Sidebar Footer */
.sidebar-footer {
    margin: 20px 10px;
    padding: 15px 10px;
    border-top: 1px solid rgba(0, 198, 251, 0.1);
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

.logout-btn:hover {
    background: rgba(248, 113, 113, 0.1);
    color: #fca5a5;
    border-color: rgba(248, 113, 113, 0.3);
    transform: translateY(-2px);
}

.logout-time {
    margin-left: auto;
    font-size: 10px;
    color: #64748b;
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
    background: #1a2442;
    color: #00c6fb;
    padding: 5px 10px;
    border-radius: 6px;
    font-size: 11px;
    white-space: nowrap;
    margin-left: 10px;
    border: 1px solid rgba(0, 198, 251, 0.3);
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    z-index: 1000;
    font-weight: 500;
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
}

/* Dropdown details styling */
details > summary {
    list-style: none;
}

details > summary::-webkit-details-marker {
    display: none;
}

/* No results message */
.no-results {
    padding: 20px;
    text-align: center;
    color: #64748b;
    font-size: 13px;
}
</style>

<script>
// Toggle sidebar
function toggleSidebar() {
    document.querySelector('.premium-sidebar').classList.toggle('collapsed');
}

// Search functionality
document.getElementById('sidebarSearch').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const menuItems = document.querySelectorAll('#sidebarMenu > .menu-item');
    let visibleCount = 0;
    
    menuItems.forEach(item => {
        const text = item.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            item.style.display = '';
            visibleCount++;
        } else {
            item.style.display = 'none';
        }
    });
    
    // Show no results message if needed
    let noResults = document.querySelector('.no-results');
    if (visibleCount === 0) {
        if (!noResults) {
            noResults = document.createElement('div');
            noResults.className = 'no-results';
            noResults.textContent = 'No menu items found';
            document.getElementById('sidebarMenu').appendChild(noResults);
        }
    } else if (noResults) {
        noResults.remove();
    }
});

// Add active class based on current page
document.addEventListener('DOMContentLoaded', function() {
    const currentPage = window.location.pathname.split('/').pop();
    const menuLinks = document.querySelectorAll('.menu-link, .submenu a');
    
    menuLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href === currentPage) {
            link.classList.add('active');
            
            // Open parent dropdown if exists
            const parentDetails = link.closest('details');
            if (parentDetails) {
                parentDetails.setAttribute('open', '');
            }
            
            // Add active class to parent menu item
            const parentMenuItem = link.closest('.menu-item');
            if (parentMenuItem) {
                parentMenuItem.classList.add('active');
            }
        }
    });
    
    // Add animation delays
    document.querySelectorAll('#sidebarMenu > .menu-item').forEach((item, index) => {
        item.style.setProperty('--item-index', index);
    });
});

// Keyboard shortcut for search (Ctrl+K)
document.addEventListener('keydown', function(e) {
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        document.getElementById('sidebarSearch').focus();
    }
});

// Close sidebar when clicking outside on mobile
document.addEventListener('click', function(event) {
    const sidebar = document.querySelector('.premium-sidebar');
    const toggle = document.querySelector('.brand-toggle');
    
    if (window.innerWidth <= 768) {
        if (!sidebar.contains(event.target) && !toggle.contains(event.target)) {
            sidebar.classList.remove('active');
        }
    }
});
</script>