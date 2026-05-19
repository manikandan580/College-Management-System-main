<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['sturecmsaid']==0)) {
  header('location:logout.php');
} else {
  if(isset($_POST['submit']))
  {
    $nottitle = $_POST['nottitle'];
    $classid = $_POST['classid'];
    $notmsg = $_POST['notmsg'];
    $eid = $_GET['editid'];
    
    $sql = "update tblnotice set NoticeTitle=:nottitle, ClassId=:classid, NoticeMsg=:notmsg where id=:eid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':nottitle', $nottitle, PDO::PARAM_STR);
    $query->bindParam(':classid', $classid, PDO::PARAM_STR);
    $query->bindParam(':notmsg', $notmsg, PDO::PARAM_STR);
    $query->bindParam(':eid', $eid, PDO::PARAM_STR);
    $query->execute();
    
    echo '<script>alert("Notice has been updated successfully!");</script>';
    echo "<script>window.location.href ='manage-notice.php';</script>";
  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Management System | Update Notice</title>

    <!-- Google Fonts - Inter & Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Summernote CSS for Rich Text Editor -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">

    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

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
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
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
            background: linear-gradient(135deg, #f97316, #f59e0b);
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
            border: none;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
            overflow: hidden;
            max-width: 900px;
            margin: 0 auto;
            animation: slideInUp 0.5s ease;
        }

        /* Card Header */
        .card-header-custom {
            background: linear-gradient(135deg, #f97316 0%, #f59e0b 100%);
            padding: 30px;
            position: relative;
            overflow: hidden;
        }
        .card-header-custom::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .card-header-custom h4 {
            color: white;
            margin: 0;
            font-weight: 700;
            font-size: 26px;
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            z-index: 1;
        }
        .card-header-custom h4 i {
            font-size: 32px;
        }

        /* Card Body */
        .card-body-custom {
            padding: 40px;
        }

        /* Current Info Card */
        .current-info {
            background: #fff7ed;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 30px;
            border: 1px solid #fed7aa;
            animation: fadeIn 0.8s ease;
        }
        .current-info h5 {
            color: #9a3412;
            font-weight: 700;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 18px;
        }
        .current-info h5 i {
            color: #f97316;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        .info-item {
            background: white;
            padding: 15px;
            border-radius: 12px;
            border: 1px solid #fed7aa;
        }
        .info-item .label {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .info-item .value {
            font-weight: 700;
            color: #1f2937;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .info-item .value i {
            color: #f97316;
        }

        /* Form Groups */
        .form-group {
            margin-bottom: 30px;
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
        .form-control, .form-select {
            border: 2px solid #e2e8f0;
            border-radius: 14px;
            padding: 14px 18px;
            font-size: 15px;
            transition: all 0.3s;
            width: 100%;
        }
        .form-control:focus, .form-select:focus {
            border-color: #f97316;
            outline: none;
            box-shadow: 0 0 0 4px rgba(249, 115, 22, 0.1);
        }

        /* Textarea */
        textarea.form-control {
            min-height: 200px;
            resize: vertical;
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
            font-weight: 600;
            background: #fee2e2;
        }
        .char-counter.warning i {
            color: #dc2626;
        }

        /* Button Group */
        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        .btn-update, .btn-cancel {
            flex: 1;
            padding: 16px 30px;
            border-radius: 14px;
            font-weight: 600;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s;
            cursor: pointer;
            text-decoration: none;
            position: relative;
            overflow: hidden;
        }
        .btn-update {
            background: linear-gradient(135deg, #f97316, #f59e0b);
            color: white;
            border: none;
        }
        .btn-update::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        .btn-update:hover::before {
            width: 300px;
            height: 300px;
        }
        .btn-update:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(249, 115, 22, 0.4);
        }
        .btn-cancel {
            background: white;
            color: #64748b;
            border: 2px solid #e2e8f0;
        }
        .btn-cancel:hover {
            background: #f8fafc;
            border-color: #94a3b8;
            color: #334155;
            transform: translateY(-2px);
        }

        /* Manage Button */
        .btn-manage {
            background: linear-gradient(135deg, #8b5cf6, #6366f1);
            color: white;
            border: none;
            padding: 14px 25px;
            border-radius: 14px;
            font-weight: 600;
            font-size: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s;
            text-decoration: none;
            margin-top: 20px;
            width: 100%;
        }
        .btn-manage:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(139, 92, 246, 0.4);
        }

        /* Info Box */
        .info-box {
            background: #f5f3ff;
            border-radius: 16px;
            padding: 25px;
            margin-top: 30px;
            border: 1px solid #c7d2fe;
        }
        .info-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }
        .info-title i {
            font-size: 24px;
            color: #8b5cf6;
        }
        .info-title h5 {
            margin: 0;
            color: #4c1d95;
            font-weight: 700;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        .info-item {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #5b21b6;
            font-size: 14px;
        }
        .info-item i {
            color: #8b5cf6;
            width: 20px;
        }

        /* Select2 Customization */
        .select2-container--default .select2-selection--single {
            height: 54px !important;
            border: 2px solid #e2e8f0 !important;
            border-radius: 14px !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 54px !important;
            font-size: 15px;
            padding-left: 18px;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 54px !important;
        }
        .select2-container--default.select2-container--focus .select2-selection--single {
            border-color: #f97316 !important;
        }

        /* Summernote Customization */
        .note-editor.note-frame {
            border: 2px solid #e2e8f0 !important;
            border-radius: 14px !important;
            overflow: hidden;
        }
        .note-editor.note-frame .note-toolbar {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 10px;
        }
        .note-editor.note-frame .note-statusbar {
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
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
                padding: 25px;
            }
            .info-grid {
                grid-template-columns: 1fr;
            }
            .button-group {
                flex-direction: column;
            }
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

        /* Animations */
        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* Edit Badge */
        .edit-badge {
            display: inline-block;
            background: rgba(255,255,255,0.2);
            padding: 5px 15px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 10px;
            border: 1px solid rgba(255,255,255,0.3);
        }
    </style>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap 5 JS -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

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
                        <i class="fas fa-edit"></i>
                        Update Notice
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php"><i class="fas fa-home me-1"></i>Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="manage-notice.php">Manage Notices</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Update Notice</li>
                        </ol>
                    </nav>
                </div>

                <?php
                $eid = $_GET['editid'];
                $sql = "SELECT tblclass.id, tblclass.ClassName, tblclass.Section, 
                               tblnotice.NoticeTitle, tblnotice.CreationDate, 
                               tblnotice.ClassId, tblnotice.NoticeMsg, tblnotice.id as nid 
                        FROM tblnotice 
                        JOIN tblclass ON tblclass.id = tblnotice.ClassId 
                        WHERE tblnotice.id = :eid";
                $query = $dbh->prepare($sql);
                $query->bindParam(':eid', $eid, PDO::PARAM_STR);
                $query->execute();
                $results = $query->fetchAll(PDO::FETCH_OBJ);

                if($query->rowCount() > 0) {
                    foreach($results as $row) { ?>
                
                <!-- Form Card -->
                <div class="form-card">
                    <div class="card-header-custom">
                        <h4>
                            <i class="fas fa-pen-square"></i>
                            Edit Notice Information
                        </h4>
                        <div class="edit-badge">
                            <i class="fas fa-clock me-1"></i> 
                            Created: <?php echo date('d M Y', strtotime($row->CreationDate)); ?>
                        </div>
                    </div>
                    <div class="card-body-custom">

                        <!-- Current Notice Info -->
                        <div class="current-info">
                            <h5>
                                <i class="fas fa-info-circle"></i>
                                Current Notice Details
                            </h5>
                            <div class="info-grid">
                                <div class="info-item">
                                    <div class="label">Notice Title</div>
                                    <div class="value">
                                        <i class="fas fa-heading"></i>
                                        <?php echo htmlentities($row->NoticeTitle); ?>
                                    </div>
                                </div>
                                <div class="info-item">
                                    <div class="label">Target Class</div>
                                    <div class="value">
                                        <i class="fas fa-users"></i>
                                        <?php echo htmlentities($row->ClassName); ?> - Section <?php echo htmlentities($row->Section); ?>
                                    </div>
                                </div>
                            </div>
                        </div>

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
                                       value="<?php echo htmlentities($row->NoticeTitle); ?>"
                                       placeholder="Enter notice title"
                                       maxlength="200"
                                       id="noticeTitle"
                                       required>
                                <div class="char-counter" id="titleCounter">
                                    <i class="fas fa-info-circle"></i>
                                    <span id="titleRemaining">200</span> characters remaining
                                </div>
                            </div>

                            <!-- Class Selection -->
                            <div class="form-group">
                                <label>
                                    <i class="fas fa-users"></i>
                                    Notice For (Class)
                                </label>
                                <select name="classid" class="form-select" id="classSelect" required>
                                    <option value="<?php echo htmlentities($row->ClassId); ?>">
                                        Current: <?php echo htmlentities($row->ClassName); ?> - Section <?php echo htmlentities($row->Section); ?>
                                    </option>
                                    <?php 
                                    $sql2 = "SELECT * FROM tblclass ORDER BY ClassName, Section";
                                    $query2 = $dbh->prepare($sql2);
                                    $query2->execute();
                                    $result2 = $query2->fetchAll(PDO::FETCH_OBJ);

                                    foreach($result2 as $row1) { ?>  
                                        <option value="<?php echo htmlentities($row1->id); ?>">
                                            <?php echo htmlentities($row1->ClassName); ?> - Section <?php echo htmlentities($row1->Section); ?>
                                        </option>
                                    <?php } ?> 
                                </select>
                                <div class="char-counter">
                                    <i class="fas fa-info-circle"></i>
                                    Select the target class for this notice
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
                                          placeholder="Enter detailed notice message"><?php echo htmlentities($row->NoticeMsg); ?></textarea>
                                <div class="char-counter" id="messageCounter">
                                    <i class="fas fa-info-circle"></i>
                                    <span id="messageRemaining">1000</span> characters remaining
                                </div>
                            </div>

                            <!-- Button Group -->
                            <div class="button-group">
                                <a href="manage-notice.php" class="btn-cancel">
                                    <i class="fas fa-times"></i>
                                    Cancel
                                </a>
                                <button type="submit" name="submit" class="btn-update" id="submitBtn">
                                    <i class="fas fa-save"></i>
                                    Update Notice
                                </button>
                            </div>

                        </form>

                        <!-- Manage Button -->
                        <a href="manage-notice.php" class="btn-manage">
                            <i class="fas fa-list"></i>
                            View All Notices
                        </a>

                        <!-- Info Box -->
                        <div class="info-box">
                            <div class="info-title">
                                <i class="fas fa-lightbulb"></i>
                                <h5>Update Guidelines</h5>
                            </div>
                            <div class="info-grid">
                                <div class="info-item">
                                    <i class="fas fa-check-circle"></i>
                                    <span>Changes will be visible immediately</span>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-check-circle"></i>
                                    <span>Keep title clear and concise</span>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-check-circle"></i>
                                    <span>Verify class selection before update</span>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-check-circle"></i>
                                    <span>Previous versions are overwritten</span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <?php 
                    }
                } else {
                    echo "<div class='alert alert-danger'>Notice not found!</div>";
                }
                ?>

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
    // Initialize Select2 for better dropdown
    $('#classSelect').select2({
        placeholder: 'Select a class',
        allowClear: true,
        width: '100%',
        theme: 'classic'
    });

    // Initialize Summernote Rich Text Editor
    $('#summernote').summernote({
        placeholder: 'Edit your notice message here...',
        tabsize: 2,
        height: 250,
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'underline', 'italic', 'strikethrough', 'clear']],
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
        let maxLength = 1000;
        let currentLength = text.length;
        let remaining = maxLength - currentLength;
        
        $('#messageRemaining').text(remaining);
        
        if(remaining <= 100) {
            $('#messageCounter').addClass('warning');
        } else {
            $('#messageCounter').removeClass('warning');
        }
    }

    // Form validation and submission
    $('#noticeForm').on('submit', function(e) {
        let title = $('#noticeTitle').val().trim();
        let classId = $('#classSelect').val();
        let message = $('#summernote').summernote('code');
        let plainMessage = message.replace(/<[^>]*>/g, '').trim();
        
        if(title === '') {
            e.preventDefault();
            alert('Please enter notice title');
            $('#noticeTitle').focus();
            return false;
        }
        
        if(!classId) {
            e.preventDefault();
            alert('Please select a class');
            $('#classSelect').focus();
            return false;
        }
        
        if(plainMessage === '') {
            e.preventDefault();
            alert('Please enter notice message');
            $('#summernote').summernote('focus');
            return false;
        }
        
        // Show loading state
        $('#submitBtn').html('<span class="spinner"></span> Updating...');
        $('#submitBtn').prop('disabled', true);
        
        // Confirm update
        if(!confirm('Are you sure you want to update this notice?')) {
            e.preventDefault();
            $('#submitBtn').html('<i class="fas fa-save"></i> Update Notice');
            $('#submitBtn').prop('disabled', false);
            return false;
        }
        
        return true;
    });

    // Trigger initial counter
    setTimeout(function() {
        let content = $('#summernote').summernote('code');
        updateMessageCounter(content);
    }, 500);

    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 5000);

    // Warn before leaving if form is dirty
    let formChanged = false;
    let originalTitle = $('#noticeTitle').val();
    let originalClass = $('#classSelect').val();
    let originalMessage = $('#summernote').summernote('code');
    
    $('#noticeForm input, #noticeForm select, #noticeForm textarea').on('change input', function() {
        let currentTitle = $('#noticeTitle').val();
        let currentClass = $('#classSelect').val();
        let currentMessage = $('#summernote').summernote('code');
        
        if(currentTitle != originalTitle || 
           currentClass != originalClass || 
           currentMessage != originalMessage) {
            formChanged = true;
        } else {
            formChanged = false;
        }
    });

    $(window).on('beforeunload', function(e) {
        if(formChanged) {
            e.preventDefault();
            e.returnValue = 'You have unsaved changes. Are you sure you want to leave?';
            return 'You have unsaved changes. Are you sure you want to leave?';
        }
    });

    $('#noticeForm').on('submit', function() {
        formChanged = false;
        $(window).off('beforeunload');
    });
});
</script>

</body>
</html>
<?php } ?>