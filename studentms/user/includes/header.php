<!-- StaffHub - Modern Black & Blue Theme Header -->
<nav style="width:100%;
            background:linear-gradient(135deg, #0a1929 0%, #0f2744 50%, #1a3650 100%);
            padding:10px 30px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            position:fixed;
            top:0;
            left:0;
            z-index:999;
            box-shadow:0 4px 20px rgba(0,0,0,0.5);
            font-family:'Inter', 'Poppins', sans-serif;
            border-bottom:1px solid #2d4b6e;">

    <!-- Left Section - Logo & Navigation -->
    <div style="display:flex; align-items:center; gap:25px;">
        <!-- Logo with StaffHub Style -->
        <div style="display:flex; align-items:center;">
            <a href="dashboard.php"
               style="text-decoration:none;
                      font-size:22px;
                      font-weight:700;
                      letter-spacing:0.5px;
                      color:white;
                      display:flex;
                      align-items:center;
                      gap:8px;">
                <span style="background:#2d9cdb; 
                             width:32px; 
                             height:32px; 
                             border-radius:8px; 
                             display:flex; 
                             align-items:center; 
                             justify-content:center;
                             font-weight:600;
                             font-size:18px;">
                    SH
                </span>
                <span style="font-weight:600;">Student</span>
            </a>
        </div>

        <!-- Navigation Links -->
        <div style="display:flex; align-items:center; gap:20px;">
            <a href="dashboard.php" 
               style="color:#fff; 
                      text-decoration:none; 
                      font-size:15px; 
                      font-weight:500;
                      padding:8px 0;
                      border-bottom:2px solid transparent;
                      transition:all 0.3s;
                      opacity:0.9;
                      display:flex;
                      align-items:center;
                      gap:6px;">
                <i class="fas fa-home" style="font-size:14px;"></i>
                Dashboard
            </a>
            
            <a href="apply-leave.php" 
               style="color:#fff; 
                      text-decoration:none; 
                      font-size:15px; 
                      font-weight:500;
                      padding:8px 0;
                      border-bottom:2px solid transparent;
                      transition:all 0.3s;
                      opacity:0.9;
                      display:flex;
                      align-items:center;
                      gap:6px;">
                <i class="fas fa-umbrella-beach" style="font-size:14px;"></i>
                Leave
            </a>
        </div>
    </div>

<?php
// Get staff details from session
$staff_id = $_SESSION['emplogin'] ?? 0;
$sql = "SELECT * from tblemployees where id=:sid";
$query = $dbh->prepare($sql);
$query->bindParam(':sid', $staff_id, PDO::PARAM_INT);
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);
if($query->rowCount() > 0) {
    foreach($results as $row) {
?>

    <!-- Right Section - Staff Info & Profile -->
    <div style="display:flex; align-items:center; gap:20px;">

        <!-- Welcome Message - Simple like Screenshot -->
        <div style="color:#fff; text-align:right;">
            <div style="font-size:14px; color:#8ba0bc;">Welcome back,</div>
            <div style="font-size:16px; font-weight:600; color:#fff;">
                <?php echo htmlentities($row->FirstName . ' ' . $row->LastName); ?>
            </div>
        </div>

        <!-- Profile Dropdown -->
        <div style="position:relative;">
            <div onclick="toggleDropdown()" 
                 style="display:flex;
                        align-items:center;
                        cursor:pointer;
                        color:#fff;
                        background:#1e3a5f;
                        padding:5px 15px 5px 5px;
                        border-radius:40px;
                        border:1px solid #2d4b6e;
                        transition:all 0.3s ease;
                        gap:8px;"
                 onmouseover="this.style.background='#254e7a'"
                 onmouseout="this.style.background='#1e3a5f'">
                
                <img src="images/faces/face8.jpg"
                     style="width:36px;
                            height:36px;
                            border-radius:50%;
                            border:2px solid #2d9cdb;">

                <div style="display:flex; flex-direction:column;">
                    <span style="font-weight:600; font-size:14px;">
                        <?php echo htmlentities($row->FirstName . ' ' . $row->LastName); ?>
                    </span>
                    <span style="font-size:11px; opacity:0.7;">EMPLOYEE</span>
                </div>
                <i class="fas fa-chevron-down" style="font-size:11px; opacity:0.7; margin-left:5px;"></i>
            </div>

            <!-- Dropdown Menu - Dark Theme -->
            <div id="profileDropdown"
                 style="display:none;
                        position:absolute;
                        right:0;
                        top:60px;
                        background:#0f2744;
                        border-radius:12px;
                        padding:8px;
                        width:240px;
                        box-shadow:0 10px 30px rgba(0,0,0,0.5);
                        color:#fff;
                        border:1px solid #2d4b6e;
                        animation: slideDown 0.2s ease;">

                <!-- User Info -->
                <div style="padding:15px 12px; border-bottom:1px solid #2d4b6e;">
                    <div style="display:flex; align-items:center; gap:12px;">
                        <img src="images/faces/face8.jpg"
                             style="width:45px;
                                    height:45px;
                                    border-radius:50%;
                                    border:2px solid #2d9cdb;">
                        <div>
                            <div style="font-weight:600; font-size:15px;">
                                <?php echo htmlentities($row->FirstName . ' ' . $row->LastName); ?>
                            </div>
                            <div style="font-size:12px; color:#8ba0bc;"><?php echo htmlentities($row->EmailId); ?></div>
                        </div>
                    </div>
                </div>

                <!-- Menu Items -->
                <div style="padding:8px 0;">
                    <a href="profile.php"
                       style="display:flex;
                              align-items:center;
                              gap:12px;
                              padding:12px 15px;
                              text-decoration:none;
                              color:#fff;
                              border-radius:8px;
                              transition:all 0.3s;
                              font-size:14px;"
                       onmouseover="this.style.background='#1e3a5f'"
                       onmouseout="this.style.background='transparent'">
                        <i class="fas fa-user" style="color:#2d9cdb; width:20px;"></i>
                        <span style="flex:1;">My Profile</span>
                    </a>

                    

                    

                
                    <div style="height:1px; background:#2d4b6e; margin:8px 0;"></div>

                    <a href="logout.php"
                       style="display:flex;
                              align-items:center;
                              gap:12px;
                              padding:12px 15px;
                              text-decoration:none;
                              color:#ff6b6b;
                              border-radius:8px;
                              transition:all 0.3s;
                              font-size:14px;"
                       onmouseover="this.style.background='#1e3a5f'"
                       onmouseout="this.style.background='transparent'">
                        <i class="fas fa-sign-out-alt" style="width:20px;"></i>
                        <span style="flex:1;">Sign Out</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

<?php }} ?>

</nav>

<!-- Add Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<!-- Animation Styles -->
<style>
@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

body {
    margin: 0;
    padding: 0;
    background: #f5f7fa;
    padding-top: 70px;
}

/* Active link style */
.nav-link-active {
    border-bottom: 2px solid #2d9cdb !important;
    opacity: 1 !important;
}
</style>

<script>
function toggleDropdown() {
    var x = document.getElementById("profileDropdown");
    if (x.style.display === "block") {
        x.style.display = "none";
    } else {
        x.style.display = "block";
    }
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    var dropdown = document.getElementById('profileDropdown');
    var profileBtn = event.target.closest('div[onclick="toggleDropdown()"]');
    
    if (!profileBtn && dropdown && dropdown.style.display === 'block') {
        dropdown.style.display = 'none';
    }
});

// Prevent closing when clicking inside dropdown
document.getElementById('profileDropdown')?.addEventListener('click', function(event) {
    event.stopPropagation();
});

// Set active navigation based on current page
document.addEventListener('DOMContentLoaded', function() {
    const currentPage = window.location.pathname.split('/').pop();
    const navLinks = document.querySelectorAll('nav a[href]');
    
    navLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href === currentPage) {
            link.style.borderBottom = '2px solid #2d9cdb';
            link.style.opacity = '1';
        }
    });
});
</script>