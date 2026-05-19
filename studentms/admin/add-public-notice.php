<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if (strlen($_SESSION['sturecmsaid'])==0) {
    header('location:logout.php');
} else {
    if(isset($_POST['submit'])) {
        $nottitle = $_POST['nottitle'];
        $notmsg = $_POST['notmsg'];
        
        $sql = "INSERT INTO tblpublicnotice(NoticeTitle, NoticeMessage) VALUES(:nottitle, :notmsg)";
        $query = $dbh->prepare($sql);
        $query->bindParam(':nottitle', $nottitle, PDO::PARAM_STR);
        $query->bindParam(':notmsg', $notmsg, PDO::PARAM_STR);
        $query->execute();
        $LastInsertId = $dbh->lastInsertId();
        
        if ($LastInsertId > 0) {
            echo '<script>alert("Public Notice has been added successfully.")</script>';
            echo "<script>window.location.href ='add-public-notice.php'</script>";
        } else {
            echo '<script>alert("Something Went Wrong. Please try again")</script>';
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Management System | Add Public Notice</title>

    <!-- Google Fonts - Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Summernote CSS for Rich Text Editor -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">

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
            color: #f97316;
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
            color: #f97316;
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
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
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
            color: #f97316;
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
            border-color: #f97316;
            outline: none;
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.1);
        }

        /* Character Counter */
        .char-counter {
            font-size: 12px;
            color: #64748b;
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 5px;
            background: #f8fafc;
            padding: 6px 12px;
            border-radius: 30px;
            width: fit-content;
        }
        .char-counter i {
            color: #f97316;
        }
        .char-counter.warning {
            color: #dc2626;
            background: #fee2e2;
        }
        .char-counter.warning i {
            color: #dc2626;
        }

        /* Submit Button */
        .btn-submit {
            background: linear-gradient(135deg, #f97316, #ea580c);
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
            margin-top: 20px;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(249, 115, 22, 0.4);
        }
        .btn-submit i {
            font-size: 18px;
        }
        .btn-submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        /* Manage Button */
        .btn-manage {
            background: white;
            color: #f97316;
            border: 1.5px solid #f97316;
            padding: 14px 25px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s;
            text-decoration: none;
            margin-top: 15px;
        }
        .btn-manage:hover {
            background: linear-gradient(135deg, #f97316, #ea580c);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(249, 115, 22, 0.3);
        }

        /* Info Box */
        .info-box {
            background: #fff7ed;
            border-radius: 16px;
            padding: 20px;
            margin-top: 25px;
            border: 1px solid #fed7aa;
        }
        .info-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }
        .info-title i {
            font-size: 24px;
            color: #f97316;
        }
        .info-title h5 {
            margin: 0;
            color: #9a3412;
            font-weight: 600;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        .info-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #7b341e;
            font-size: 13px;
        }
        .info-item i {
            color: #f97316;
        }

        /* Summernote Customization */
        .note-editor.note-frame {
            border: 1.5px solid #e2e8f0 !important;
            border-radius: 12px !important;
            overflow: hidden;
        }
        .note-editor.note-frame .note-toolbar {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 8px;
        }
        .note-editor.note-frame .note-statusbar {
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
        }
        .note-editor.note-frame .note-toolbar .note-btn {
            border-radius: 6px;
        }
        .note-editor.note-frame .note-toolbar .note-btn:hover {
            background: #e2e8f0;
        }

        /* Loading Spinner */
        .spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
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
            .card-body-custom {
                padding: 20px;
            }
            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap 5 JS -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>

    <!-- Summernote JS -->
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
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
                        <i class="fas fa-globe"></i>
                        Add Public Notice
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Add Public Notice</li>
                        </ol>
                    </nav>
                </div>

                <!-- Form Card -->
                <div class="form-card">
                    <div class="card-header-custom">
                        <h4>
                            <i class="fas fa-plus-circle"></i>
                            Create Public Notice
                        </h4>
                    </div>
                    <div class="card-body-custom">

                        <form method="post" id="noticeForm">

                            <!-- Notice Title -->
                            <div class="form-group">
                                <label>
                                    <i class="fas fa-heading"></i>
                                    Notice Title
                                </label>
                                <input type="text" 
                                       name="nottitle" 
                                       class="form-control" 
                                       placeholder="e.g., College Holiday, Exam Schedule, Important Announcement"
                                       maxlength="200"
                                       id="noticeTitle"
                                       required>
                                <div class="char-counter" id="titleCounter">
                                    <i class="fas fa-info-circle"></i>
                                    <span id="titleRemaining">200</span> characters remaining
                                </div>
                            </div>

                            <!-- Notice Message - Summernote Editor -->
                            <div class="form-group">
                                <label>
                                    <i class="fas fa-file-alt"></i>
                                    Notice Message
                                </label>
                                <textarea name="notmsg" 
                                          class="form-control" 
                                          id="summernote"
                                          placeholder="Enter detailed public notice message"></textarea>
                                <div class="char-counter" id="messageCounter">
                                    <i class="fas fa-info-circle"></i>
                                    <span id="messageRemaining">2000</span> characters remaining
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" name="submit" class="btn-submit" id="submitBtn">
                                <i class="fas fa-paper-plane"></i>
                                Publish Notice
                            </button>

                        </form>

                        <!-- Manage Button -->
                        <a href="manage-public-notice.php" class="btn-manage">
                            <i class="fas fa-list"></i>
                            Manage Notices
                        </a>

                        <!-- Info Box -->
                        <div class="info-box">
                            <div class="info-title">
                                <i class="fas fa-lightbulb"></i>
                                <h5>Guidelines</h5>
                            </div>
                            <div class="info-grid">
                                <div class="info-item">
                                    <i class="fas fa-check-circle"></i>
                                    <span>Clear and professional language</span>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-check-circle"></i>
                                    <span>Max 200 characters for title</span>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-check-circle"></i>
                                    <span>Max 2000 characters for message</span>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-check-circle"></i>
                                    <span>Visible to everyone</span>
                                </div>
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
    // Initialize Summernote
    $('#summernote').summernote({
        placeholder: 'Write your public notice message here...',
        tabsize: 2,
        height: 250,
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'underline', 'italic', 'clear']],
            ['fontname', ['fontname']],
            ['fontsize', ['fontsize']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'picture']],
            ['view', ['fullscreen', 'codeview', 'help']]
        ],
        callbacks: {
            onChange: function(contents) {
                updateMessageCounter(contents);
            }
        }
    });

    // Title character counter
    $('#noticeTitle').on('input', function() {
        let maxLength = 200;
        let currentLength = $(this).val().length;
        let remaining = maxLength - currentLength;
        
        $('#titleRemaining').text(remaining);
        
        if(remaining <= 20) {
            $('#titleCounter').addClass('warning');
        } else {
            $('#titleCounter').removeClass('warning');
        }
    });

    // Message character counter
    function updateMessageCounter(content) {
        let text = content.replace(/<[^>]*>/g, '');
        let maxLength = 2000;
        let currentLength = text.length;
        let remaining = maxLength - currentLength;
        
        $('#messageRemaining').text(remaining);
        
        if(remaining <= 100) {
            $('#messageCounter').addClass('warning');
        } else {
            $('#messageCounter').removeClass('warning');
        }
        
        if(currentLength > maxLength) {
            let trimmed = text.substring(0, maxLength);
            $('#summernote').summernote('code', trimmed);
        }
    }

    // Form validation
    $('#noticeForm').on('submit', function(e) {
        let title = $('#noticeTitle').val().trim();
        let message = $('#summernote').summernote('code');
        let plainMessage = message.replace(/<[^>]*>/g, '').trim();
        
        if(title === '') {
            e.preventDefault();
            alert('Please enter notice title');
            $('#noticeTitle').focus();
            return false;
        }
        
        if(plainMessage === '') {
            e.preventDefault();
            alert('Please enter notice message');
            $('#summernote').summernote('focus');
            return false;
        }
        
        // Show loading
        $('#submitBtn').html('<span class="spinner"></span> Publishing...');
        $('#submitBtn').prop('disabled', true);
        
        return true;
    });

    // Auto-dismiss alerts
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 5000);
});
</script>

</body>
</html>
<?php } ?>