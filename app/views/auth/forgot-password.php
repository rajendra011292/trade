<?php
$pageTitle = 'Forgot Password';
ob_start();
?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <h2>Forgot Password</h2>
                    <p class="text-muted">Enter your email address and we'll send you a link to reset your password.</p>
                </div>

                <form action="/forgot-password" method="post" id="forgotPasswordForm" novalidate>
                    <div class="mb-4">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" 
                               class="form-control <?= isset($_POST['email']) && empty(trim($_POST['email'])) ? 'is-invalid' : '' ?>" 
                               id="email" 
                               name="email" 
                               required
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                        <div class="invalid-feedback">
                            Please enter a valid email address.
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-paper-plane me-2"></i>Send Reset Link
                        </button>
                    </div>
                </form>

                <div class="text-center mt-4">
                    <a href="/login" class="text-decoration-none">
                        <i class="fas fa-arrow-left me-1"></i> Back to Login
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Form validation
    const form = document.getElementById('forgotPasswordForm');
    if (form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    }
});
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/base.php';
?>