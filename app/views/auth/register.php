<?php ob_start(); ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4>Register</h4>
            </div>
            <div class="card-body">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger">
                        <?= $error ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="/register">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password (minimum 8 characters)</label>
                        <input type="password" class="form-control" id="password" name="password" required minlength="8">
                        <div class="form-text">Password must be at least 8 characters long</div>
                    </div>
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required minlength="8">
                        <div id="passwordMatch" class="form-text"></div>
                    </div>
                    <button type="submit" class="btn btn-primary" id="registerBtn" disabled>Register</button>
                    <script>
                        const password = document.getElementById('password');
                        const confirmPassword = document.getElementById('confirm_password');
                        const passwordMatch = document.getElementById('passwordMatch');
                        const registerBtn = document.getElementById('registerBtn');
                        
                        function validatePassword() {
                            if (password.value !== confirmPassword.value) {
                                passwordMatch.textContent = 'Passwords do not match';
                                passwordMatch.className = 'form-text text-danger';
                                registerBtn.disabled = true;
                                return false;
                            } else if (password.value.length < 8) {
                                passwordMatch.textContent = 'Password must be at least 8 characters';
                                passwordMatch.className = 'form-text text-danger';
                                registerBtn.disabled = true;
                                return false;
                            } else {
                                passwordMatch.textContent = 'Passwords match';
                                passwordMatch.className = 'form-text text-success';
                                registerBtn.disabled = false;
                                return true;
                            }
                        }
                        
                        password.addEventListener('input', validatePassword);
                        confirmPassword.addEventListener('input', validatePassword);
                    </script>
                </form>
                <div class="mt-3">
                    Already have an account? <a href="/login">Login here</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
$title = 'Register';
require_once __DIR__ . '/../layouts/main.php';
?>
