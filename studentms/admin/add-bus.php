<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if (strlen($_SESSION['sturecmsaid']==0)) {
    header('location:logout.php');
} else {

    if(isset($_POST['submit'])){

        $busname=$_POST['bus_name'];
        $drivername=$_POST['driver_name'];
        $drivercontact=$_POST['driver_contact'];
        $startpoint=$_POST['start_point'];
        $endpoint=$_POST['end_point'];
        $route=$_POST['route'];

        $busimage=$_FILES["bus_image"]["name"];
        $extension=substr($busimage,strlen($busimage)-4,strlen($busimage));
        $allowed_extensions=array(".jpg",".jpeg",".png",".gif");

        if(!in_array($extension,$allowed_extensions)){
            echo "<script>alert('Invalid format. Only jpg/jpeg/png/gif allowed');</script>";
        } else {

            $newbusimage=md5($busimage).time().$extension;
            move_uploaded_file($_FILES["bus_image"]["tmp_name"],"uploads/".$newbusimage);

            $sql="INSERT INTO tblbus(BusName,BusImage,DriverName,DriverContact,StartPoint,EndPoint,Route)
            VALUES(:busname,:busimage,:drivername,:drivercontact,:startpoint,:endpoint,:route)";
            $query=$dbh->prepare($sql);

            $query->bindParam(':busname',$busname,PDO::PARAM_STR);
            $query->bindParam(':busimage',$newbusimage,PDO::PARAM_STR);
            $query->bindParam(':drivername',$drivername,PDO::PARAM_STR);
            $query->bindParam(':drivercontact',$drivercontact,PDO::PARAM_STR);
            $query->bindParam(':startpoint',$startpoint,PDO::PARAM_STR);
            $query->bindParam(':endpoint',$endpoint,PDO::PARAM_STR);
            $query->bindParam(':route',$route,PDO::PARAM_STR);

            $query->execute();
            $LastInsertId=$dbh->lastInsertId();

            if ($LastInsertId>0) {
                echo '<script>alert("Bus has been added.")</script>';
                echo "<script>window.location.href ='add-bus.php'</script>";
            } else {
                echo '<script>alert("Something Went Wrong")</script>';
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Management System | Add Bus</title>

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
            background: #f8fafc;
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

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e9ecef;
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
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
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
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }
        .breadcrumb-item.active {
            color: #64748b;
        }

        /* Form Card */
        .form-card {
            background: white;
            border-radius: 24px;
            border: none;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            overflow: hidden;
            max-width: 900px;
            margin: 0 auto;
            transition: transform 0.3s;
        }
        .form-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 50px rgba(102, 126, 234, 0.15);
        }

        /* Card Header */
        .card-header-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 25px 30px;
        }
        .card-header-custom h4 {
            color: white;
            margin: 0;
            font-weight: 600;
            font-size: 22px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .card-header-custom h4 i {
            font-size: 28px;
        }

        /* Card Body */
        .card-body-custom {
            padding: 30px;
        }

        /* Form Grid */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group.full-width {
            grid-column: span 2;
        }
        .form-group label {
            font-weight: 600;
            color: #475569;
            margin-bottom: 8px;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .form-group label i {
            color: #667eea;
            font-size: 16px;
        }
        .form-control {
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 18px;
            font-size: 15px;
            transition: all 0.3s;
            width: 100%;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            outline: none;
        }
        .form-control::placeholder {
            color: #a0aec0;
            font-size: 14px;
        }
        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        /* File Input Styling */
        .file-input-wrapper {
            position: relative;
        }
        .file-input-wrapper input[type="file"] {
            padding: 12px;
            background: #f8fafc;
            border: 1.5px dashed #cbd5e1;
            cursor: pointer;
            border-radius: 12px;
        }
        .file-input-wrapper input[type="file"]::-webkit-file-upload-button {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 8px 20px;
            border: none;
            border-radius: 8px;
            margin-right: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
        }
        .file-input-wrapper input[type="file"]::-webkit-file-upload-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }

        /* Image Preview */
        .image-preview {
            margin-top: 15px;
            padding: 15px;
            background: #f8fafc;
            border-radius: 12px;
            display: none;
            align-items: center;
            gap: 15px;
        }
        .image-preview img {
            width: 80px;
            height: 80px;
            border-radius: 10px;
            object-fit: cover;
            border: 2px solid #667eea;
        }
        .image-preview span {
            font-size: 14px;
            color: #475569;
        }

        /* Submit Button */
        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 16px 30px;
            border-radius: 12px;
            font-size: 16px;
            letter-spacing: 0.5px;
            transition: all 0.3s;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            cursor: pointer;
            margin-top: 20px;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
            color: white;
        }
        .btn-submit i {
            font-size: 18px;
        }

        /* Manage Button */
        .btn-manage {
            background: white;
            border: 1.5px solid #667eea;
            color: #667eea;
            font-weight: 600;
            padding: 14px 30px;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
            margin-top: 15px;
        }
        .btn-manage:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
            border-color: transparent;
        }

        /* Info Box */
        .info-box {
            background: #f8fafc;
            border-radius: 12px;
            padding: 15px 20px;
            margin-top: 25px;
            border: 1px dashed #cbd5e1;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .info-box i {
            font-size: 24px;
            color: #667eea;
        }
        .info-box p {
            margin: 0;
            color: #475569;
            font-size: 14px;
            line-height: 1.5;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-panel {
                margin-left: 0;
                padding: 20px;
            }
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            .form-grid {
                grid-template-columns: 1fr;
            }
            .form-group.full-width {
                grid-column: span 1;
            }
            .card-header-custom h4 {
                font-size: 18px;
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
                        <i class="fas fa-bus"></i>
                        Add Bus
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php"><i class="fas fa-home me-1"></i>Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Add Bus</li>
                        </ol>
                    </nav>
                </div>

                <!-- Form Card -->
                <div class="form-card">
                    <div class="card-header-custom">
                        <h4>
                            <i class="fas fa-plus-circle"></i>
                            Bus Registration Form
                        </h4>
                    </div>
                    <div class="card-body-custom">

                        <form method="post" enctype="multipart/form-data" id="busForm">

                            <div class="form-grid">
                                <!-- Bus Name -->
                                <div class="form-group">
                                    <label>
                                        <i class="fas fa-bus"></i>
                                        Bus Name
                                    </label>
                                    <input type="text" 
                                           name="bus_name" 
                                           class="form-control" 
                                           placeholder="e.g., College Bus 1, Express" 
                                           required>
                                </div>

                                <!-- Driver Name -->
                                <div class="form-group">
                                    <label>
                                        <i class="fas fa-user"></i>
                                        Driver Name
                                    </label>
                                    <input type="text" 
                                           name="driver_name" 
                                           class="form-control" 
                                           placeholder="Enter driver's full name" 
                                           required>
                                </div>

                                <!-- Driver Contact -->
                                <div class="form-group">
                                    <label>
                                        <i class="fas fa-phone"></i>
                                        Driver Contact
                                    </label>
                                    <input type="tel" 
                                           name="driver_contact" 
                                           class="form-control" 
                                           placeholder="10 digit mobile number" 
                                           maxlength="10" 
                                           pattern="[0-9]+"
                                           required>
                                </div>

                                <!-- Starting Point -->
                                <div class="form-group">
                                    <label>
                                        <i class="fas fa-map-marker-alt"></i>
                                        Starting Point
                                    </label>
                                    <input type="text" 
                                           name="start_point" 
                                           class="form-control" 
                                           placeholder="e.g., Main Campus, City Center" 
                                           required>
                                </div>

                                <!-- Ending Point -->
                                <div class="form-group">
                                    <label>
                                        <i class="fas fa-flag-checkered"></i>
                                        Ending Point
                                    </label>
                                    <input type="text" 
                                           name="end_point" 
                                           class="form-control" 
                                           placeholder="e.g., Railway Station, Airport" 
                                           required>
                                </div>

                                <!-- Bus Image -->
                                <div class="form-group">
                                    <label>
                                        <i class="fas fa-image"></i>
                                        Bus Image
                                    </label>
                                    <div class="file-input-wrapper">
                                        <input type="file" 
                                               name="bus_image" 
                                               class="form-control" 
                                               id="busImage" 
                                               accept=".jpg,.jpeg,.png,.gif" 
                                               required>
                                    </div>
                                    <div class="image-preview" id="imagePreview">
                                        <img src="" alt="Preview">
                                        <span>Image selected</span>
                                    </div>
                                </div>

                                <!-- Route Details (Full Width) -->
                                <div class="form-group full-width">
                                    <label>
                                        <i class="fas fa-road"></i>
                                        Route Details
                                    </label>
                                    <textarea name="route" 
                                              class="form-control" 
                                              placeholder="Enter complete route details with stops (e.g., Main Campus → Market → Bus Stand → City Center)" 
                                              required></textarea>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" name="submit" class="btn-submit">
                                <i class="fas fa-save"></i>
                                Add Bus
                            </button>

                        </form>

                        <!-- Manage Buses Button -->
                        <a href="manage-bus.php" class="btn-manage">
                            <i class="fas fa-list"></i>
                            Manage Existing Buses
                        </a>

                        <!-- Info Box -->
                        <div class="info-box">
                            <i class="fas fa-lightbulb"></i>
                            <p>
                                <strong>Tip:</strong> Make sure to provide clear route details with all stops. 
                                The bus image should be clear and show the bus clearly. Allowed formats: JPG, JPEG, PNG, GIF.
                            </p>
                        </div>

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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="js/off-canvas.js"></script>
<script src="js/misc.js"></script>

<script>
$(document).ready(function() {
    // Image Preview
    $('#busImage').change(function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#imagePreview img').attr('src', e.target.result);
                $('#imagePreview').css('display', 'flex');
            }
            reader.readAsDataURL(file);
        }
    });

    // Form validation
    $('#busForm').on('submit', function(e) {
        const busName = $('input[name="bus_name"]').val().trim();
        const driverName = $('input[name="driver_name"]').val().trim();
        const driverContact = $('input[name="driver_contact"]').val().trim();
        
        if(busName === '' || driverName === '' || driverContact === '') {
            e.preventDefault();
            alert('Please fill all required fields');
            return false;
        }
        
        // Validate phone number (10 digits)
        const phoneRegex = /^[0-9]{10}$/;
        if(!phoneRegex.test(driverContact)) {
            e.preventDefault();
            alert('Please enter a valid 10-digit mobile number');
            return false;
        }
    });

    // Auto-format route input (capitalize first letter of sentences)
    $('textarea[name="route"]').on('blur', function() {
        let route = $(this).val();
        if(route) {
            // Capitalize first letter of each sentence
            route = route.replace(/(^\w|\.\s+\w)/g, letter => letter.toUpperCase());
            $(this).val(route);
        }
    });
});
</script>

</body>
</html>
<?php } ?>