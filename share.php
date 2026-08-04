<?php
// share.php
require_once 'includes/config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Case 1: Downloading via a share code (Public Access)
if (isset($_GET['code'])) {
    $code = $_GET['code'];
    
    $stmt = $pdo->prepare("SELECT * FROM files WHERE share_code = ?");
    $stmt->execute([$code]);
    $file = $stmt->fetch();
    
    if (!$file) {
        die("Invalid or expired share link.");
    }
    
    $file_path = __DIR__ . '/' . $file['file_path'];
    if (!file_exists($file_path)) {
        die("File does not exist on the server.");
    }
    
    // Serve the file
    header('Content-Description: File Transfer');
    header('Content-Type: ' . $file['file_type']);
    header('Content-Disposition: attachment; filename="' . basename($file['original_name']) . '"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($file_path));
    
    ob_clean();
    flush();
    readfile($file_path);
    exit;
}

// Case 2: Generating a share link (Requires Login)
require_once 'includes/auth.php';
require_login();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$file_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Fetch the file to ensure ownership
$stmt = $pdo->prepare("SELECT * FROM files WHERE id = ? AND user_id = ?");
$stmt->execute([$file_id, $user_id]);
$file = $stmt->fetch();

if (!$file) {
    header("Location: dashboard.php");
    exit;
}

// Generate a share code if one doesn't exist
if (empty($file['share_code'])) {
    $share_code = bin2hex(random_bytes(16)); // Secure random 32-character string
    
    $update_stmt = $pdo->prepare("UPDATE files SET share_code = ? WHERE id = ?");
    $update_stmt->execute([$share_code, $file_id]);
    
    $file['share_code'] = $share_code;
}

$share_link = APP_URL . "share.php?code=" . $file['share_code'];

require_once 'includes/header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Share File</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-info">Share Link Generated</h5>
            </div>
            <div class="card-body p-4 text-center">
                <h5 class="mb-3">File: <strong><?php echo htmlspecialchars($file['original_name']); ?></strong></h5>
                <p class="text-muted">Anyone with the link below can download this file. No login required.</p>
                
                <div class="input-group mb-4 mt-4">
                    <input type="text" id="shareLink" class="form-control form-control-lg bg-light" value="<?php echo htmlspecialchars($share_link); ?>" readonly>
                    <button class="btn btn-outline-secondary" type="button" onclick="copyLink()">Copy Link</button>
                </div>
                
                <a href="dashboard.php" class="btn btn-primary mt-2">Back to Dashboard</a>
            </div>
        </div>
    </div>
</div>

<script>
function copyLink() {
    var copyText = document.getElementById("shareLink");
    copyText.select();
    copyText.setSelectionRange(0, 99999); /* For mobile devices */
    navigator.clipboard.writeText(copyText.value).then(function() {
        alert("Copied to clipboard!");
    });
}
</script>

<?php require_once 'includes/footer.php'; ?>
