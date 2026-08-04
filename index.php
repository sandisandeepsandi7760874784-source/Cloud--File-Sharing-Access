<?php
// index.php
require_once 'includes/auth.php';

// If logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

require_once 'includes/header.php';
?>

<div class="row align-items-center mt-5">
    <div class="col-md-6 text-center text-md-start">
        <h1 class="display-4 fw-bold text-primary mb-3">Secure Cloud File Sharing</h1>
        <p class="lead text-muted mb-4">Store, share, and manage your files securely from anywhere. Experience lightning-fast uploads and reliable cloud storage.</p>
        <div class="d-grid gap-2 d-md-flex justify-content-md-start">
            <a href="register.php" class="btn btn-primary btn-lg px-4 me-md-2">Get Started</a>
            <a href="login.php" class="btn btn-outline-secondary btn-lg px-4">Login</a>
        </div>
    </div>
    <div class="col-md-6 mt-5 mt-md-0 d-none d-md-block text-center">
        <!-- Using custom generated hero image -->
        <img src="cloud_storage_hero.jpg" class="img-fluid rounded shadow-lg" alt="Cloud Storage Illustration">
    </div>
</div>

<div class="row mt-5 pt-5 text-center">
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm border-0 bg-light">
            <div class="card-body p-4">
                <h3 class="h5 mt-3 fw-bold">Secure Storage</h3>
                <p class="text-muted">Your files are securely stored on our servers with industry-standard protection.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm border-0 bg-light">
            <div class="card-body p-4">
                <h3 class="h5 mt-3 fw-bold">Easy Sharing</h3>
                <p class="text-muted">Generate unique, secure links to share your files with colleagues or friends instantly.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm border-0 bg-light">
            <div class="card-body p-4">
                <h3 class="h5 mt-3 fw-bold">Lightning Fast</h3>
                <p class="text-muted">Optimized upload and download speeds ensure you spend less time waiting.</p>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
