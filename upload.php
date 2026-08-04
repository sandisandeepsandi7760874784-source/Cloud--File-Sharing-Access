<?php
// upload.php
require_once 'includes/auth.php';
require_login();
require_once 'includes/config.php';

$error = '';
$success = '';

// Define upload directory and create if it doesn't exist
$upload_dir = __DIR__ . '/uploads/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
    // Secure the directory from direct execution/access (Apache)
    file_put_contents($upload_dir . '.htaccess', "Options -Indexes\nRequire all denied");
    file_put_contents($upload_dir . 'index.html', "");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $file = $_FILES['file'];
    
    // Allowed extensions and MIME types
    $allowed_extensions = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'zip', 'txt'];
    $allowed_mimes = [
        'application/pdf', 
        'application/msword', 
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'image/jpeg', 
        'image/png', 
        'application/zip',
        'text/plain'
    ];
    
    $max_size = 10 * 1024 * 1024; // 10MB
    
    $original_name = basename($file['name']);
    $file_size = $file['size'];
    $file_tmp = $file['tmp_name'];
    
    $file_ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = "Upload failed with error code " . $file['error'];
    } elseif ($file_size > $max_size) {
        $error = "File is too large. Maximum size is 10MB.";
    } elseif (!in_array($file_ext, $allowed_extensions)) {
        $error = "File extension not allowed.";
    } else {
        // More secure MIME check using finfo
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $file_tmp);
        finfo_close($finfo);
        
        if (!in_array($mime_type, $allowed_mimes)) {
            $error = "Invalid file content type.";
        } else {
            // Generate a unique file name to prevent overwriting and path traversal
            $new_file_name = uniqid('file_', true) . '.' . $file_ext;
            $destination = $upload_dir . $new_file_name;
            
            if (move_uploaded_file($file_tmp, $destination)) {
                // Save to database
                $stmt = $pdo->prepare("INSERT INTO files (user_id, file_name, original_name, file_type, file_size, file_path) VALUES (?, ?, ?, ?, ?, ?)");
                if ($stmt->execute([
                    $_SESSION['user_id'], 
                    $new_file_name, 
                    $original_name, 
                    $mime_type, 
                    $file_size, 
                    'uploads/' . $new_file_name
                ])) {
                    $success = "File uploaded successfully!";
                } else {
                    // Database error, remove uploaded file
                    unlink($destination);
                    $error = "Failed to save file information to database.";
                }
            } else {
                $error = "Failed to move uploaded file.";
            }
        }
    }
}

require_once 'includes/header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Upload File</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-primary">Upload New File</h5>
            </div>
            <div class="card-body p-4">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <?php echo htmlspecialchars($success); ?>
                        <br><a href="dashboard.php" class="alert-link">Return to Dashboard</a>
                    </div>
                <?php endif; ?>

                <form action="upload.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-4">
                        <label for="file" class="form-label">Select File (Max 10MB)</label>
                        <input class="form-control form-control-lg" type="file" id="file" name="file" required>
                        <div class="form-text">Allowed types: PDF, DOC, DOCX, JPG, PNG, ZIP, TXT.</div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg">
                        Upload File
                    </button>
                    <a href="dashboard.php" class="btn btn-light btn-lg ms-2">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
