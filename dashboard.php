<?php
// dashboard.php
require_once 'includes/auth.php';
require_login();
require_once 'includes/config.php';

$user_id = $_SESSION['user_id'];
$search_query = trim($_GET['q'] ?? '');

if ($search_query !== '') {
    $stmt = $pdo->prepare("SELECT * FROM files WHERE user_id = ? AND original_name LIKE ? ORDER BY created_at DESC");
    $stmt->execute([$user_id, '%' . $search_query . '%']);
} else {
    $stmt = $pdo->prepare("SELECT * FROM files WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
}

$files = $stmt->fetchAll();

// Helper function to format file sizes
function formatBytes($bytes, $precision = 2) { 
    $units = array('B', 'KB', 'MB', 'GB', 'TB'); 
    
    $bytes = max($bytes, 0); 
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024)); 
    $pow = min($pow, count($units) - 1); 
    
    $bytes /= pow(1024, $pow);
    
    return round($bytes, $precision) . ' ' . $units[$pow]; 
}

require_once 'includes/header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="card bg-primary text-white shadow">
            <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-center p-4">
                <div class="mb-3 mb-md-0">
                    <h2 class="mb-0">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>
                    <p class="mb-0 text-white-50">Manage your uploaded files and storage from this dashboard.</p>
                </div>
                <div>
                    <a href="upload.php" class="btn btn-light text-primary fw-bold px-4 py-2 shadow-sm">
                        Upload New File
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex flex-column flex-md-row justify-content-between align-items-center">
                <h5 class="mb-2 mb-md-0 fw-bold text-secondary">My Files</h5>
                <form class="d-flex" action="dashboard.php" method="GET">
                    <input class="form-control me-2" type="search" name="q" placeholder="Search files..." value="<?php echo htmlspecialchars($search_query); ?>" aria-label="Search">
                    <button class="btn btn-outline-primary" type="submit">Search</button>
                    <?php if ($search_query): ?>
                        <a href="dashboard.php" class="btn btn-outline-secondary ms-2">Clear</a>
                    <?php endif; ?>
                </form>
            </div>
            <div class="card-body p-0">
                <?php if (count($files) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">File Name</th>
                                    <th>Size</th>
                                    <th>Uploaded On</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($files as $file): ?>
                                    <tr>
                                        <td class="ps-4 text-truncate" style="max-width: 250px;" title="<?php echo htmlspecialchars($file['original_name']); ?>">
                                            <?php echo htmlspecialchars($file['original_name']); ?>
                                        </td>
                                        <td><?php echo formatBytes($file['file_size']); ?></td>
                                        <td><?php echo date('M j, Y g:i A', strtotime($file['created_at'])); ?></td>
                                        <td class="text-end pe-4">
                                            <!-- Buttons disabled until implemented in Modules 8 & 9 -->
                                            <a href="download.php?id=<?php echo $file['id']; ?>" class="btn btn-sm btn-success">Download</a>
                                            <a href="share.php?id=<?php echo $file['id']; ?>" class="btn btn-sm btn-info text-white">Share</a>
                                            <a href="delete.php?id=<?php echo $file['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this file?');">Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center p-5">
                        <h4 class="text-muted">
                            <?php echo $search_query ? 'No files match your search.' : "You haven't uploaded any files yet."; ?>
                        </h4>
                        <?php if (!$search_query): ?>
                            <p class="text-muted mb-4">Click the upload button above to get started.</p>
                            <a href="upload.php" class="btn btn-primary">Upload File</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
