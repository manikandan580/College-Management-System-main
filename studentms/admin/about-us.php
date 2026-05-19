<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if (strlen($_SESSION['sturecmsaid'])==0) {
    header('location:logout.php');
} else {
    if(isset($_POST['submit'])) {
        $pagetitle = $_POST['pagetitle'];
        $pagedes = $_POST['pagedes'];
        
        $sql = "UPDATE tblpage SET PageTitle=:pagetitle, PageDescription=:pagedes WHERE PageType='aboutus'";
        $query = $dbh->prepare($sql);
        $query->bindParam(':pagetitle', $pagetitle, PDO::PARAM_STR);
        $query->bindParam(':pagedes', $pagedes, PDO::PARAM_STR);
        $query->execute();
        
        echo '<script>alert("About us has been updated successfully");</script>';
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Management System | Update About Us</title>

    <!-- Google Fonts - Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">

    <!-- NicEdit Editor -->
    <script src="http://js.nicedit.com/nicEdit-latest.js" type="text/javascript"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f4f7fc;
        }

        /* Main Panel */
        .main-panel {
            margin-left: 280px;
            margin-top: 70px;
            padding: 30px;
            min-height: calc(100vh - 70px);
            background: #f4f7fc;
            transition: all 0.3s;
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
            color: #4361ee;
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
            color: #4361ee;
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
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            overflow: hidden;
            border: 1px solid #e9ecef;
            max-width: 900px;
            margin: 0 auto;
        }

        .card-header-custom {
            background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            padding: 25px 30px;
        }
        .card-header-custom h4 {
            color: white;
            margin: 0;
            font-size: 24px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .card-header-custom h4 i {
            font-size: 28px;
        }

        .card-body-custom {
            padding: 30px;
        }

        /* Form Groups */
        .form-group {
            margin-bottom: 25px;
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
            color: #4361ee;
            font-size: 16px;
        }

        /* Form Controls */
        .form-control {
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 18px;
            font-size: 15px;
            transition: all 0.3s;
            width: 100%;
        }
        .form-control:focus {
            border-color: #4361ee;
            outline: none;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }

        /* Textarea - NicEdit will replace this */
        textarea.form-control {
            min-height: 300px;
            resize: vertical;
        }

        /* NicEdit Customization */
        .nicEdit-main {
            background: white !important;
            border: 1.5px solid #e2e8f0 !important;
            border-radius: 12px !important;
            padding: 14px 18px !important;
            font-family: 'Inter', sans-serif !important;
        }

        /* Submit Button */
        .btn-update {
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            color: white;
            border: none;
            padding: 16px 30px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s;
            width: 100%;
            cursor: pointer;
            margin-top: 10px;
        }
        .btn-update:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(67, 97, 238, 0.4);
        }
        .btn-update i {
            font-size: 18px;
        }

        /* Info Box */
        .info-box {
            background: #f8fafc;
            border-radius: 12px;
            padding: 20px;
            margin-top: 25px;
            border: 1px dashed #4361ee;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .info-box i {
            font-size: 24px;
            color: #4361ee;
        }
        .info-box p {
            margin: 0;
            color: #475569;
            font-size: 14px;
            line-height: 1.6;
        }
        .info-box p strong {
            color: #4361ee;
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
            .card-header-custom h4 {
                font-size: 20px;
            }
            .info-box {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap 5 JS -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script type="text/javascript">
        // Initialize NicEdit
        bkLib.onDomLoaded(function() {
            nicEditors.allTextAreas({
                iconsPath: 'http://js.nicedit.com/nicEditIcons-latest.gif',
                buttonList: [
                    'fontSize', 'fontFamily', 'fontFormat', 'bold', 'italic', 'underline',
                    'strikeThrough', 'subscript', 'superscript', 'ol', 'ul', 'indent',
                    'outdent', 'justifyLeft', 'justifyCenter', 'justifyRight', 'justifyFull',
                    'link', 'unlink', 'forecolor', 'bgcolor', 'xhtml', 'image'
                ]
            });
        });
    </script>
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
                        <i class="fas fa-info-circle"></i>
                        Update About Us
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Update About Us</li>
                        </ol>
                    </nav>
                </div>

                <!-- Form Card -->
                <div class="form-card">
                    <div class="card-header-custom">
                        <h4>
                            <i class="fas fa-pen-alt"></i>
                            Edit About Us Content
                        </h4>
                    </div>
                    <div class="card-body-custom">

                        <?php
                        $sql = "SELECT * FROM tblpage WHERE PageType='aboutus'";
                        $query = $dbh->prepare($sql);
                        $query->execute();
                        $results = $query->fetchAll(PDO::FETCH_OBJ);
                        
                        if($query->rowCount() > 0) {
                            foreach($results as $row) { 
                        ?>

                        <form method="post" id="aboutForm">

                            <!-- Page Title -->
                            <div class="form-group">
                                <label>
                                    <i class="fas fa-heading"></i>
                                    Page Title
                                </label>
                                <input type="text" 
                                       name="pagetitle" 
                                       class="form-control" 
                                       value="<?php echo htmlspecialchars($row->PageTitle); ?>" 
                                       placeholder="Enter page title"
                                       required>
                            </div>

                            <!-- Page Description with NicEdit -->
                            <div class="form-group">
                                <label>
                                    <i class="fas fa-file-alt"></i>
                                    Page Description
                                </label>
                                <textarea name="pagedes" 
                                          class="form-control" 
                                          rows="15"
                                          required><?php echo htmlspecialchars($row->PageDescription); ?></textarea>
                                <small class="text-muted mt-2 d-block">
                                    <i class="fas fa-info-circle"></i>
                                    You can format text using the editor toolbar above
                                </small>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" name="submit" class="btn-update">
                                <i class="fas fa-save"></i>
                                Update About Us
                            </button>

                        </form>

                        <?php } } ?>

                        <!-- Info Box -->
                        <div class="info-box">
                            <i class="fas fa-lightbulb"></i>
                            <div>
                                <p><strong>About Us Page Tips:</strong></p>
                                <p class="mb-0">✓ Use the editor to format text (bold, italic, lists, etc.)</p>
                                <p class="mb-0">✓ Include information about your college's history, mission, and values</p>
                                <p class="mb-0">✓ You can add images using the image button in the editor</p>
                                <p class="mb-0">✓ Changes will be visible immediately on the About Us page</p>
                            </div>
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
<script src="js/off-canvas.js"></script>
<script src="js/misc.js"></script>

<script>
$(document).ready(function() {
    // Form validation
    $('#aboutForm').on('submit', function(e) {
        let title = $('input[name="pagetitle"]').val().trim();
        
        if(title === '') {
            e.preventDefault();
            alert('Please enter page title');
            return false;
        }
        
        // Get content from NicEdit
        var nicInstance = nicEditors.findEditor('pagedes');
        if(nicInstance) {
            var content = nicInstance.getContent();
            if(content === '') {
                e.preventDefault();
                alert('Please enter page description');
                return false;
            }
        }
        
        // Confirm update
        if(!confirm('Are you sure you want to update the About Us page?')) {
            e.preventDefault();
            return false;
        }
    });

    // Auto-resize textarea (NicEdit will handle this)
});
</script>

</body>
</html>
<?php } ?>