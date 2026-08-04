<?php
// download.php
require_once 'includes/auth.php';
require_login();
require_once 'includes/config.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid request.");
}

$file_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Fetch file from database, ensuring it belongs to the logged-in user
$stmt = $pdo->prepare("SELECT * FROM files WHERE id = ? AND user_id = ?");
$stmt->execute([$file_id, $user_id]);
$file = $stmt->fetch();

if (!$file) {
    die("File not found or you do not have permission to access it.");
}

$file_path = __DIR__ . '/' . $file['file_path'];

if (!file_exists($file_path)) {
    die("File does not exist on the server.");
}

// Serve the file for download
header('Content-Description: File Transfer');
header('Content-Type: ' . $file['file_type']);
header('Content-Disposition: attachment; filename="' . basename($file['original_name']) . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($file_path));

// Clear output buffer to prevent corrupted files
ob_clean();
flush();
readfile($file_path);
exit;
?>
