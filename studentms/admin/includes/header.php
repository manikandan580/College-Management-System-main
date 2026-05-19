<nav style="position:fixed;
            top:0;
            width:100%;
            z-index:999;
            background:linear-gradient(135deg, #0a0c0f 0%, #1a1e24 50%, #0f1217 100%);
            box-shadow:0 4px 30px rgba(0,0,0,0.5);
            padding:0 30px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            height:70px;
            font-family:'Inter', 'Segoe UI', sans-serif;
            border-bottom:1px solid rgba(255,255,255,0.05);">

    <!-- Logo with Glow Effect -->
    <div style="display:flex; align-items:center;">
        <a href="dashboard.php"
           style="text-decoration:none;
                  font-size:24px;
                  font-weight:700;
                  letter-spacing:1px;
                  background:linear-gradient(135deg, #3bbaf5, #f300d3, #ff6b6b);
                  -webkit-background-clip:text;
                  -webkit-text-fill-color:transparent;
                  transition:all 0.3s;
                  text-shadow:0 0 20px rgba(102,126,234,0.3);
                  display:flex;
                  align-items:center;
                  gap:10px;">
            <span style="font-size:28px;">🎓</span>
            <span>COLLEGE MANAGE MENAGEMENT SYSTEM </span>
        </a>
    </div>

<?php
$aid= $_SESSION['sturecmsaid'];
$sql="SELECT * from tbladmin where id=:aid";
$query = $dbh -> prepare($sql);
$query->bindParam(':aid',$aid,PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
if($query->rowCount() > 0)
{
foreach($results as $row)
{ ?>

    <!-- Right Section -->
    <div style="display:flex; align-items:center; gap:25px; color:#fff;">

        <!-- Search Bar -->
        <div style="position:relative;">
            <input type="text" 
                   placeholder="Search..." 
                   style="background:rgba(255,255,255,0.05);
                          border:1px solid rgba(255,255,255,0.1);
                          border-radius:50px;
                          padding:8px 15px 8px 35px;
                          color:#fff;
                          font-size:13px;
                          width:200px;
                          outline:none;
                          transition:all 0.3s;">
            <span style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:rgba(255,255,255,0.5); font-size:14px;">🔍</span>
        </div>

        <!-- Notification Bell with Glow -->
        <div style="position:relative; cursor:pointer;" onclick="toggleNotifications()">
            <div style="background:rgba(255,255,255,0.05); padding:8px; border-radius:50%; border:1px solid rgba(255,255,255,0.1); transition:all 0.3s;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
                    <path d="M18 8C18 6.4087 17.3679 4.88258 16.2426 3.75736C15.1174 2.63214 13.5913 2 12 2C10.4087 2 8.88258 2.63214 7.75736 3.75736C6.63214 4.88258 6 6.4087 6 8C6 15 3 17 3 17H21C21 17 18 15 18 8Z"></path>
                    <path d="M13.73 21C13.5542 21.3031 13.3019 21.5547 12.9982 21.7295C12.6946 21.9044 12.3504 21.9965 12 21.9965C11.6496 21.9965 11.3054 21.9044 11.0018 21.7295C10.6982 21.5547 10.4458 21.3031 10.27 21"></path>
                </svg>
            </div>
            <span style="position:absolute; top:0; right:0; background:#ff4757; color:white; border-radius:50%; width:18px; height:18px; font-size:11px; display:flex; align-items:center; justify-content:center; border:2px solid #0a0c0f;">3</span>
            <div style="position:absolute; top:0; right:0; width:18px; height:18px; background:#ff4757; border-radius:50%; filter:blur(5px); opacity:0.5;"></div>
        </div>

        <!-- Welcome Text -->
        <div style="text-align:right; border-right:1px solid rgba(255,255,255,0.1); padding-right:20px;">
            <div style="font-size:12px; opacity:0.6; letter-spacing:0.5px;">WELCOME BACK</div>
            <div style="font-weight:700; font-size:16px; background:linear-gradient(135deg, #fff, #e0e0e0); -webkit-background-clip:text; -webkit-text-fill-color:transparent;"><?php echo htmlentities($row->AdminName);?></div>
        </div>

        <!-- Profile Dropdown -->
        <div style="position:relative;">
            <div onclick="toggleDropdown()" 
                 style="display:flex;
                        align-items:center;
                        cursor:pointer;
                        gap:10px;
                        padding:5px 15px 5px 5px;
                        border-radius:50px;
                        background:rgba(255,255,255,0.03);
                        border:1px solid rgba(255,255,255,0.05);
                        transition:all 0.3s;
                        hover:background:rgba(255,255,255,0.08);
                        hover:border-color:rgba(102,126,234,0.3);">

                <div style="position:relative;">
                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($row->AdminName);?>&background=667eea&color=fff&size=128&bold=true"
                         style="width:42px;
                                height:42px;
                                border-radius:50%;
                                border:2px solid #667eea;
                                object-fit:cover;
                                box-shadow:0 0 20px rgba(102,126,234,0.3);">
                    <span style="position:absolute; bottom:2px; right:2px; width:10px; height:10px; background:#10b981; border-radius:50%; border:2px solid #0a0c0f;"></span>
                </div>

                <div style="display:flex; flex-direction:column;">
                    <span style="color:#fff; font-weight:600; font-size:14px;"><?php echo htmlentities($row->AdminName);?></span>
                    <span style="color:#667eea; font-size:11px;">Administrator</span>
                </div>

                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#a0aec0" stroke-width="2">
                    <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
            </div>

            <!-- Premium Dropdown -->
            <div id="profileDropdown"
                 style="display:none;
                        position:absolute;
                        right:0;
                        top:70px;
                        background:#0f1217;
                        border-radius:15px;
                        width:280px;
                        padding:15px 0;
                        box-shadow:0 20px 60px rgba(0,0,0,0.5);
                        animation:slideDown 0.3s ease;
                        z-index:1000;
                        border:1px solid rgba(255,255,255,0.05);
                        backdrop-filter:blur(10px);">

                <!-- User Info with Gradient -->
                <div style="padding:0 20px 20px; border-bottom:1px solid rgba(255,255,255,0.05);">
                    <div style="display:flex; align-items:center; gap:15px;">
                        <div style="position:relative;">
                            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($row->AdminName);?>&background=667eea&color=fff&size=128"
                                 style="width:60px; height:60px; border-radius:50%; border:3px solid #667eea; box-shadow:0 0 30px rgba(102,126,234,0.3);">
                            <span style="position:absolute; bottom:5px; right:5px; width:12px; height:12px; background:#10b981; border-radius:50%; border:2px solid #0f1217;"></span>
                        </div>
                        <div>
                            <div style="font-weight:700; color:#fff; font-size:16px;"><?php echo htmlentities($row->AdminName);?></div>
                            <div style="font-size:12px; color:#a0aec0; margin:5px 0;"><?php echo htmlentities($row->Email);?></div>
                            <span style="background:rgba(102,126,234,0.2); color:#667eea; font-size:11px; padding:3px 10px; border-radius:50px; font-weight:600;">Administrator</span>
                        </div>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px; padding:15px 20px; border-bottom:1px solid rgba(255,255,255,0.05);">
                    <div style="background:rgba(255,255,255,0.02); padding:10px; border-radius:10px; text-align:center;">
                        <div style="color:#667eea; font-size:18px; font-weight:700;">24</div>
                        <div style="color:#a0aec0; font-size:11px;">Tasks</div>
                    </div>
                    <div style="background:rgba(255,255,255,0.02); padding:10px; border-radius:10px; text-align:center;">
                        <div style="color:#667eea; font-size:18px; font-weight:700;">3</div>
                        <div style="color:#a0aec0; font-size:11px;">Projects</div>
                    </div>
                </div>

                <!-- Menu Items -->
                <div style="padding:10px 0;">
                    <a href="profile.php"
                       style="display:flex;
                              align-items:center;
                              gap:12px;
                              padding:12px 25px;
                              color:#e0e0e0;
                              text-decoration:none;
                              transition:all 0.3s;
                              hover:background:rgba(102,126,234,0.1);
                              hover:color:#667eea;
                              hover:transform:translateX(5px);">
                       <span style="font-size:18px; width:24px;">👤</span>
                       <span style="flex:1; font-size:14px;">My Profile</span>
                       <span style="color:#667eea; font-size:12px;">→</span>
                    </a>

                    <a href="dashboard.php"
                       style="display:flex;
                              align-items:center;
                              gap:12px;
                              padding:12px 25px;
                              color:#e0e0e0;
                              text-decoration:none;
                              transition:all 0.3s;
                              hover:background:rgba(102,126,234,0.1);
                              hover:color:#667eea;
                              hover:transform:translateX(5px);">
                       <span style="font-size:18px; width:24px;">📊</span>
                       <span style="flex:1; font-size:14px;">Dashboard</span>
                    </a>

                    <a href="change-password.php"
                       style="display:flex;
                              align-items:center;
                              gap:12px;
                              padding:12px 25px;
                              color:#e0e0e0;
                              text-decoration:none;
                              transition:all 0.3s;
                              hover:background:rgba(102,126,234,0.1);
                              hover:color:#667eea;
                              hover:transform:translateX(5px);">
                       <span style="font-size:18px; width:24px;">⚙️</span>
                       <span style="flex:1; font-size:14px;">Settings</span>
                    </a>

                    <a href="activity-log.php"
                       style="display:flex;
                              align-items:center;
                              gap:12px;
                              padding:12px 25px;
                              color:#e0e0e0;
                              text-decoration:none;
                              transition:all 0.3s;
                              hover:background:rgba(102,126,234,0.1);
                              hover:color:#667eea;
                              hover:transform:translateX(5px);">
                       <span style="font-size:18px; width:24px;">📋</span>
                       <span style="flex:1; font-size:14px;">Activity Log</span>
                    </a>

                    <div style="border-top:1px solid rgba(255,255,255,0.05); margin:10px 0;"></div>

                    <a href="logout.php"
                       style="display:flex;
                              align-items:center;
                              gap:12px;
                              padding:12px 25px;
                              color:#ff6b6b;
                              text-decoration:none;
                              transition:all 0.3s;
                              hover:background:rgba(255,107,107,0.1);
                              hover:transform:translateX(5px);">
                       <span style="font-size:18px; width:24px;">🚪</span>
                       <span style="flex:1; font-size:14px; font-weight:600;">Sign Out</span>
                       <span style="color:#666; font-size:11px;">v2.0</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

<?php }} ?>

</nav>

<!-- Premium Notifications Dropdown -->
<div id="notificationsDropdown"
     style="display:none;
            position:fixed;
            top:80px;
            right:120px;
            background:#0f1217;
            border-radius:15px;
            width:340px;
            box-shadow:0 20px 60px rgba(0,0,0,0.5);
            z-index:1000;
            animation:slideDown 0.3s ease;
            border:1px solid rgba(255,255,255,0.05);
            backdrop-filter:blur(10px);">
    
    <div style="padding:18px 20px; border-bottom:1px solid rgba(255,255,255,0.05);">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <h4 style="margin:0; color:#fff; font-size:16px; font-weight:600;">Notifications</h4>
            <div style="display:flex; gap:10px; align-items:center;">
                <span style="background:#667eea; color:white; padding:3px 10px; border-radius:50px; font-size:11px; font-weight:600;">3 new</span>
                <span style="color:#667eea; font-size:12px; cursor:pointer;">Mark all read</span>
            </div>
        </div>
    </div>
    
    <div style="padding:10px 0; max-height:350px; overflow-y:auto;">
        <!-- Notification Items -->
        <div style="padding:15px 20px; border-bottom:1px solid rgba(255,255,255,0.02); hover:background:rgba(102,126,234,0.05); cursor:pointer; transition:all 0.3s;">
            <div style="display:flex; gap:12px;">
                <div style="width:40px; height:40px; background:rgba(102,126,234,0.1); border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:20px;">👨‍🎓</div>
                <div style="flex:1;">
                    <div style="font-weight:600; color:#fff; font-size:14px;">New Student Registration</div>
                    <div style="font-size:12px; color:#a0aec0; margin:3px 0;">John Doe registered for Computer Science</div>
                    <div style="font-size:11px; color:#667eea;">5 minutes ago</div>
                </div>
                <div style="width:8px; height:8px; background:#667eea; border-radius:50%;"></div>
            </div>
        </div>

        <div style="padding:15px 20px; border-bottom:1px solid rgba(255,255,255,0.02); hover:background:rgba(102,126,234,0.05); cursor:pointer; transition:all 0.3s;">
            <div style="display:flex; gap:12px;">
                <div style="width:40px; height:40px; background:rgba(102,126,234,0.1); border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:20px;">📅</div>
                <div style="flex:1;">
                    <div style="font-weight:600; color:#fff; font-size:14px;">Exam Schedule Updated</div>
                    <div style="font-size:12px; color:#a0aec0; margin:3px 0;">Final exam timetable has been published</div>
                    <div style="font-size:11px; color:#667eea;">1 hour ago</div>
                </div>
                <div style="width:8px; height:8px; background:#667eea; border-radius:50%;"></div>
            </div>
        </div>

        <div style="padding:15px 20px; hover:background:rgba(102,126,234,0.05); cursor:pointer; transition:all 0.3s;">
            <div style="display:flex; gap:12px;">
                <div style="width:40px; height:40px; background:rgba(102,126,234,0.1); border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:20px;">💰</div>
                <div style="flex:1;">
                    <div style="font-weight:600; color:#fff; font-size:14px;">Fee Payment Received</div>
                    <div style="font-size:12px; color:#a0aec0; margin:3px 0;">Payment of $500 received from Sarah Smith</div>
                    <div style="font-size:11px; color:#667eea;">3 hours ago</div>
                </div>
                <div style="width:8px; height:8px; background:#667eea; border-radius:50%;"></div>
            </div>
        </div>
    </div>
    
    <div style="padding:15px 20px; border-top:1px solid rgba(255,255,255,0.05); text-align:center;">
        <a href="#" style="color:#667eea; text-decoration:none; font-weight:600; font-size:13px;">View All Notifications →</a>
    </div>
</div>

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

* {
    font-family: 'Inter', sans-serif;
}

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

/* Custom scrollbar for dark theme */
#notificationsDropdown::-webkit-scrollbar,
#profileDropdown::-webkit-scrollbar {
    width: 4px;
}

#notificationsDropdown::-webkit-scrollbar-track,
#profileDropdown::-webkit-scrollbar-track {
    background: #0a0c0f;
}

#notificationsDropdown::-webkit-scrollbar-thumb,
#profileDropdown::-webkit-scrollbar-thumb {
    background: #667eea;
    border-radius: 10px;
}

#notificationsDropdown::-webkit-scrollbar-thumb:hover,
#profileDropdown::-webkit-scrollbar-thumb:hover {
    background: #764ba2;
}

/* Search input focus effect */
input:focus {
    border-color: #667eea !important;
    box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
}

/* Hover effects */
[hover] {
    transition: all 0.3s;
}

/* Pulse animation for notification dot */
@keyframes pulse {
    0% { transform: scale(1); opacity: 0.5; }
    50% { transform: scale(1.5); opacity: 0.2; }
    100% { transform: scale(1); opacity: 0.5; }
}
</style>

<script>
function toggleDropdown() {
    var dropdown = document.getElementById("profileDropdown");
    var isVisible = dropdown.style.display === "block";
    
    // Close notifications if open
    document.getElementById("notificationsDropdown").style.display = "none";
    
    // Toggle dropdown
    dropdown.style.display = isVisible ? "none" : "block";
}

function toggleNotifications() {
    var notifications = document.getElementById("notificationsDropdown");
    var isVisible = notifications.style.display === "block";
    
    // Close profile dropdown if open
    document.getElementById("profileDropdown").style.display = "none";
    
    // Toggle notifications
    notifications.style.display = isVisible ? "none" : "block";
}

window.onclick = function(e) {
    var profileDropdown = document.getElementById("profileDropdown");
    var notificationsDropdown = document.getElementById("notificationsDropdown");
    
    if (!e.target.closest('#profileDropdown') && !e.target.closest('[onclick="toggleDropdown()"]')) {
        profileDropdown.style.display = "none";
    }
    
    if (!e.target.closest('#notificationsDropdown') && !e.target.closest('[onclick="toggleNotifications()"]')) {
        notificationsDropdown.style.display = "none";
    }
}

// Close dropdowns on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.getElementById("profileDropdown").style.display = "none";
        document.getElementById("notificationsDropdown").style.display = "none";
    }
});

// Add active class to current page
document.addEventListener('DOMContentLoaded', function() {
    const currentPage = window.location.pathname.split('/').pop();
    const menuLinks = document.querySelectorAll('.menu-link');
    
    menuLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href === currentPage) {
            link.style.background = 'rgba(102,126,234,0.1)';
            link.style.color = '#667eea';
        }
    });
});
</script>