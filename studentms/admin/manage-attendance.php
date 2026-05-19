<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(strlen($_SESSION['emplogin'])==0){
    header('location:logout.php');
    exit();
}

// Delete attendance
if(isset($_GET['delid']))
{
    $id = $_GET['delid'];
    $sql = "DELETE FROM tblattendance WHERE ID=:id";
    $query = $dbh->prepare($sql);
    $query->bindParam(':id',$id,PDO::PARAM_STR);
    $query->execute();
    
    echo "<script>alert('Attendance deleted successfully');</script>";
    echo "<script>window.location.href='manage-attendance.php';</script>";
}

// Update attendance
if(isset($_POST['update']))
{
    $id = $_POST['id'];
    $status = $_POST['status'];
    
    $sql = "UPDATE tblattendance SET Status=:status WHERE ID=:id";
    $query = $dbh->prepare($sql);
    $query->bindParam(':status',$status,PDO::PARAM_STR);
    $query->bindParam(':id',$id,PDO::PARAM_STR);
    $query->execute();
    
    echo "<script>alert('Attendance updated successfully');</script>";
}

$today = date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Attendance</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #f4f7fc; }
        .main-panel { margin-left: 280px; margin-top: 70px; padding: 30px; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .filter-section { background: white; padding: 25px; border-radius: 20px; margin-bottom: 25px; }
        .badge-present { background: #d4edda; color: #155724; padding: 8px 15px; border-radius: 50px; }
        .badge-absent { background: #f8d7da; color: #721c24; padding: 8px 15px; border-radius: 50px; }
        .badge-leave { background: #fff3cd; color: #856404; padding: 8px 15px; border-radius: 50px; }
        .action-btn { padding: 5px 10px; border-radius: 8px; margin: 0 2px; }
        .table th { background: #f8f9fa; }
    </style>
</head>
<body>
    <?php include_once('includes/header.php'); ?>
    <?php include_once('includes/sidebar.php'); ?>

    <div class="main-panel">
        <div class="container-fluid">
            
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-clipboard-list text-primary me-2"></i> Manage Attendance</h2>
                <a href="add-attendance.php" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Mark New Attendance
                </a>
            </div>

            <!-- Filter Section -->
            <div class="filter-section">
                <form method="post" id="filterForm">
                    <div class="row g-3">
                        <div class="col-md-2">
                            <label class="form-label fw-bold">🏢 Department</label>
                            <select name="department" class="form-select">
                                <option value="">All Departments</option>
                                <?php
                                $sql="SELECT * FROM tbldepartments";
                                $query=$dbh->prepare($sql);
                                $query->execute();
                                $result=$query->fetchAll(PDO::FETCH_OBJ);
                                foreach($result as $row){
                                    $selected = (isset($_POST['department']) && $_POST['department']==$row->ID) ? 'selected' : '';
                                ?>
                                <option value="<?php echo $row->ID;?>" <?php echo $selected; ?>>
                                    <?php echo $row->DepartmentName;?>
                                </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label fw-bold">📚 Course</label>
                            <select name="course" class="form-select">
                                <option value="">All Courses</option>
                                <?php
                                $sql="SELECT * FROM tblcourse";
                                $query=$dbh->prepare($sql);
                                $query->execute();
                                $result=$query->fetchAll(PDO::FETCH_OBJ);
                                foreach($result as $row){
                                    $selected = (isset($_POST['course']) && $_POST['course']==$row->ID) ? 'selected' : '';
                                ?>
                                <option value="<?php echo $row->ID;?>" <?php echo $selected; ?>>
                                    <?php echo $row->CourseName;?>
                                </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="col-md-1">
                            <label class="form-label fw-bold">📅 Year</label>
                            <select name="year" class="form-select">
                                <option value="">All</option>
                                <?php for($i=1; $i<=4; $i++): 
                                    $selected = (isset($_POST['year']) && $_POST['year']==$i) ? 'selected' : '';
                                ?>
                                <option value="<?php echo $i; ?>" <?php echo $selected; ?>>
                                    <?php echo $i; ?> Year
                                </option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label fw-bold">📆 From Date</label>
                            <input type="date" name="fromdate" class="form-control" 
                                   value="<?php echo isset($_POST['fromdate']) ? $_POST['fromdate'] : date('Y-m-01'); ?>">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label fw-bold">📆 To Date</label>
                            <input type="date" name="todate" class="form-control" 
                                   value="<?php echo isset($_POST['todate']) ? $_POST['todate'] : $today; ?>">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label fw-bold">👨‍🏫 Staff</label>
                            <select name="staff" class="form-select">
                                <option value="">All Staff</option>
                                <?php
                                $sql="SELECT * FROM tblemployees";
                                $query=$dbh->prepare($sql);
                                $query->execute();
                                $result=$query->fetchAll(PDO::FETCH_OBJ);
                                foreach($result as $row){
                                    $selected = (isset($_POST['staff']) && $_POST['staff']==$row->id) ? 'selected' : '';
                                ?>
                                <option value="<?php echo $row->id;?>" <?php echo $selected; ?>>
                                    <?php echo $row->FirstName; ?> <?php echo $row->LastName; ?>
                                </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="col-md-1 d-flex align-items-end">
                            <button type="submit" name="filter" class="btn btn-primary w-100">
                                <i class="fas fa-filter"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Search Box -->
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
                                <input type="text" id="searchInput" class="form-control" 
                                       placeholder="Search by student name, roll number, department...">
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Attendance Table -->
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="attendanceTable">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Date</th>
                                    <th>Student</th>
                                    <th>Roll No</th>
                                    <th>Department</th>
                                    <th>Course</th>
                                    <th>Year</th>
                                    <th>Status</th>
                                    <th>Marked By</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $where = "WHERE 1=1";
                                
                                if(isset($_POST['filter']))
                                {
                                    if(!empty($_POST['department'])){
                                        $where .= " AND a.DepartmentId = ".$_POST['department'];
                                    }
                                    if(!empty($_POST['course'])){
                                        $where .= " AND a.CourseId = ".$_POST['course'];
                                    }
                                    if(!empty($_POST['year'])){
                                        $where .= " AND a.Year = ".$_POST['year'];
                                    }
                                    if(!empty($_POST['staff'])){
                                        $where .= " AND a.StaffId = ".$_POST['staff'];
                                    }
                                    if(!empty($_POST['fromdate']) && !empty($_POST['todate'])){
                                        $where .= " AND a.AttendanceDate BETWEEN '".$_POST['fromdate']."' AND '".$_POST['todate']."'";
                                    }
                                }
                                
                                $sql = "SELECT a.*, 
                                               s.StudentName, s.RollId,
                                               d.DepartmentName,
                                               c.CourseName,
                                               e.FirstName, e.LastName
                                        FROM tblattendance a
                                        JOIN tblstudent s ON a.StudentId = s.StudentId
                                        JOIN tbldepartments d ON a.DepartmentId = d.ID
                                        JOIN tblcourse c ON a.CourseId = c.ID
                                        JOIN tblemployees e ON a.StaffId = e.id
                                        $where
                                        ORDER BY a.AttendanceDate DESC, a.ID DESC";
                                
                                $query = $dbh->prepare($sql);
                                $query->execute();
                                $results = $query->fetchAll(PDO::FETCH_OBJ);
                                
                                if($query->rowCount() > 0){
                                    $cnt = 1;
                                    foreach($results as $row){
                                        
                                        // Status badge class
                                        $statusClass = '';
                                        $statusIcon = '';
                                        if($row->Status == 'P'){
                                            $statusClass = 'badge-present';
                                            $statusIcon = 'fa-check-circle';
                                        } elseif($row->Status == 'A'){
                                            $statusClass = 'badge-absent';
                                            $statusIcon = 'fa-times-circle';
                                        } else {
                                            $statusClass = 'badge-leave';
                                            $statusIcon = 'fa-clock';
                                        }
                                ?>
                                <tr class="attendance-row">
                                    <td><?php echo $cnt++; ?></td>
                                    <td><strong><?php echo date('d-m-Y', strtotime($row->AttendanceDate)); ?></strong></td>
                                    <td><?php echo $row->StudentName; ?></td>
                                    <td><?php echo $row->RollId; ?></td>
                                    <td><?php echo $row->DepartmentName; ?></td>
                                    <td><?php echo $row->CourseName; ?></td>
                                    <td><?php echo $row->Year; ?><?php echo ($row->Year==1)?'st':(($row->Year==2)?'nd':(($row->Year==3)?'rd':'th')); ?></td>
                                    <td>
                                        <span class="<?php echo $statusClass; ?>">
                                            <i class="fas <?php echo $statusIcon; ?> me-1"></i>
                                            <?php 
                                                if($row->Status == 'P') echo 'Present';
                                                elseif($row->Status == 'A') echo 'Absent';
                                                else echo 'Leave';
                                            ?>
                                        </span>
                                    </td>
                                    <td>
                                        <i class="fas fa-user-circle me-1"></i>
                                        <?php echo $row->FirstName; ?> <?php echo $row->LastName; ?>
                                    </td>
                                    <td>
                                        <!-- Edit Button (opens modal) -->
                                        <button class="btn btn-sm btn-warning action-btn" 
                                                onclick="editAttendance(<?php echo $row->ID; ?>, '<?php echo $row->Status; ?>')"
                                                data-bs-toggle="modal" data-bs-target="#editModal">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        
                                        <!-- Delete Button -->
                                        <a href="?delid=<?php echo $row->ID; ?>" 
                                           class="btn btn-sm btn-danger action-btn"
                                           onclick="return confirm('Are you sure you want to delete this record?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php 
                                    }
                                } else {
                                    echo "<tr><td colspan='10' class='text-center p-5'>No attendance records found</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Attendance</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="post">
                    <div class="modal-body">
                        <input type="hidden" name="id" id="editId">
                        
                        <div class="mb-3">
                            <label class="form-label">Attendance Status</label>
                            <select name="status" id="editStatus" class="form-select" required>
                                <option value="P">Present</option>
                                <option value="A">Absent</option>
                                <option value="L">Leave</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="update" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Search functionality
        document.getElementById('searchInput').addEventListener('keyup', function() {
            let searchText = this.value.toLowerCase();
            let rows = document.querySelectorAll('.attendance-row');
            
            rows.forEach(row => {
                let text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchText) ? '' : 'none';
            });
        });

        // Edit function
        function editAttendance(id, status) {
            document.getElementById('editId').value = id;
            document.getElementById('editStatus').value = status;
        }

        // Export to Excel
        function exportToExcel() {
            // Add export functionality if needed
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>