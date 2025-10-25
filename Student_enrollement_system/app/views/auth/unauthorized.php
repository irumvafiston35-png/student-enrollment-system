<?php include 'app/views/templates/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6 text-center">
        <div class="card">
            <div class="card-body py-5">
                <i class="bi bi-shield-exclamation display-1 text-warning"></i>
                <h1 class="display-4 text-warning">Access Denied</h1>
                <p class="lead">You don't have permission to access this page.</p>
                <p class="text-muted">Your current role: <strong><?= $_SESSION['user_role'] ?></strong></p>
                <div class="mt-4">
                    <a href="index.php" class="btn btn-primary">
                        <i class="bi bi-house"></i> Go Home
                    </a>
                    <a href="index.php?action=logout" class="btn btn-outline-secondary">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/templates/footer.php'; ?>