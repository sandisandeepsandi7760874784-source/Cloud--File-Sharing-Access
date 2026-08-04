<?php
// delete.php
require_once 'includes/auth.php';
require_login();
require_once 'includes/config.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$file_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Fetch file details first to get the file path
$stmt = $pdo->prepare("SELECT * FROM files WHERE id = ? AND user_id = ?");
$stmt->execute([$file_id, $user_id]);
$file = $stmt->fetch();

if ($file) {
    $file_path = __DIR__ . '/' . $file['file_path'];
    
    // Delete from filesystem
    if (file_exists($file_path)) {
        unlink($file_path);
    }
    
    // Delete from database
    $delete_stmt = $pdo->prepare("DELETE FROM files WHERE id = ? AND user_id = ?");
    $delete_stmt->execute([$file_id, $user_id]);
}

header("Location: dashboard.php");
exit;
?>
