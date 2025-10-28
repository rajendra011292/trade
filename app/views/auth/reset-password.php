<?php
/** @var string $pageTitle */
$pageTitle = 'Reset Password';
$token = $_GET['token'] ?? '';
?>

<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="w-20 h-20 mx-auto mb-4 bg-indigo-600 rounded-2xl flex items-center justify-center shadow-lg">
                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-gray-800">Reset Password</h1>
            <p class="text-gray-600 mt-2">Create a new password for your account</p>
        </div>

        <!-- Card -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <?php if (isset($error)): ?>
                <div class="bg-red-50 border-l-4 border-red-500 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-red-700">
                                <?= htmlspecialchars($error) ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="p-8">
                <form class="space-y-5" action="/reset-password" method="post" id="resetPasswordForm" novalidate>
                    <?= \App\Core\CSRF::getTokenField() ?>
                    <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
                    
                    <!-- New Password Field -->
                    <div class="space-y-2">
                        <label for="password" class="block text-sm font-medium text-gray-700">
                            New Password
                            <span class="text-xs text-gray-500">(minimum 8 characters with uppercase, lowercase & number)</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <input type="password" 
                                   id="password" 
                                   name="password" 
                                   required
                                   minlength="8"
                                   pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$"
                                   class="block w-full pl-10 pr-12 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition duration-150"
                                   placeholder="••••••••">
                            <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center text-sm leading-5" id="togglePassword">
                                <span id="showPassword" class="text-indigo-600 hover:text-indigo-500 transition-colors">Show</span>
                                <span id="hidePassword" class="text-indigo-600 hover:text-indigo-500 transition-colors hidden">Hide</span>
                            </button>
                        </div>
                        <p class="mt-1 text-xs text-gray-500" id="passwordStrength">
                            Use at least 8 characters with a mix of uppercase, lowercase & numbers
                        </p>
                    </div>

                    <!-- Confirm New Password -->
                    <div class="space-y-2">
                        <label for="confirm_password" class="block text-sm font-medium text-gray-700">
                            Confirm New Password
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <input type="password" 
                                   id="confirm_password" 
                                   name="confirm_password" 
                                   required
                                   minlength="8"
                                   class="block w-full pl-10 pr-12 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition duration-150"
                                   placeholder="••••••••">
                            <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center text-sm leading-5" id="toggleConfirmPassword">
                                <span id="showConfirmPassword" class="text-indigo-600 hover:text-indigo-500 transition-colors">Show</span>
                                <span id="hideConfirmPassword" class="text-indigo-600 hover:text-indigo-500 transition-colors hidden">Hide</span>
                            </button>
                        </div>
                        <p class="mt-1 text-sm" id="passwordMatch"></p>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-2">
                        <button type="submit"
                                class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors duration-150 transform hover:scale-[1.02]">
                            Reset Password
                        </button>
                    </div>
                </form>

                <!-- Back to Login Link -->
                <div class="mt-6 text-center">
                    <a href="/login" class="text-sm font-medium text-indigo-600 hover:text-indigo-500 transition-colors">
                        <span aria-hidden="true">&larr;</span> Back to login
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Password visibility toggle
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');
    const showPassword = document.getElementById('showPassword');
    const hidePassword = document.getElementById('hidePassword');
    
    const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
    const confirmPassword = document.getElementById('confirm_password');
    const showConfirmPassword = document.getElementById('showConfirmPassword');
    const hideConfirmPassword = document.getElementById('hideConfirmPassword');
    
    const passwordMatch = document.getElementById('passwordMatch');
    
    // Toggle password visibility
    function setupPasswordToggle(button, input, show, hide) {
        button.addEventListener('click', function() {
            const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);
            
            if (type === 'password') {
                show.classList.remove('hidden');
                hide.classList.add('hidden');
            } else {
                show.classList.add('hidden');
                hide.classList.remove('hidden');
            }
        });
    }
    
    if (togglePassword && password && showPassword && hidePassword) {
        setupPasswordToggle(togglePassword, password, showPassword, hidePassword);
    }
    
    if (toggleConfirmPassword && confirmPassword && showConfirmPassword && hideConfirmPassword) {
        setupPasswordToggle(toggleConfirmPassword, confirmPassword, showConfirmPassword, hideConfirmPassword);
    }
    
    // Password validation
    function validatePasswords() {
        const pwd = password.value;
        const confirmPwd = confirmPassword.value;
        let isValid = true;
        
        // Check password strength
        const hasUpperCase = /[A-Z]/.test(pwd);
        const hasLowerCase = /[a-z]/.test(pwd);
        const hasNumbers = /\d/.test(pwd);
        const isLengthValid = pwd.length >= 8;
        
        // Update strength indicator
        const strengthIndicator = document.getElementById('passwordStrength');
        if (pwd.length > 0) {
            if (!isLengthValid || !hasUpperCase || !hasLowerCase || !hasNumbers) {
                strengthIndicator.className = 'mt-1 text-xs text-amber-600';
                strengthIndicator.textContent = 'Password must be at least 8 characters with uppercase, lowercase & numbers';
                isValid = false;
            } else {
                strengthIndicator.className = 'mt-1 text-xs text-green-600';
                strengthIndicator.textContent = 'Strong password!';
            }
        } else {
            strengthIndicator.className = 'mt-1 text-xs text-gray-500';
            strengthIndicator.textContent = 'Use at least 8 characters with a mix of uppercase, lowercase & numbers';
        }
        
        // Check password match
        if (confirmPwd) {
            if (pwd !== confirmPwd) {
                passwordMatch.textContent = 'Passwords do not match';
                passwordMatch.className = 'text-red-600 text-sm';
                confirmPassword.setCustomValidity("Passwords don't match");
                isValid = false;
            } else if (pwd) {
                passwordMatch.textContent = 'Passwords match';
                passwordMatch.className = 'text-green-600 text-sm';
                confirmPassword.setCustomValidity('');
            }
        } else {
            passwordMatch.textContent = '';
            confirmPassword.setCustomValidity('');
        }
        
        return isValid;
    }
    
    // Add event listeners
    if (password && confirmPassword) {
        password.addEventListener('input', validatePasswords);
        confirmPassword.addEventListener('input', validatePasswords);
        
        // Form submission
        const form = document.getElementById('resetPasswordForm');
        if (form) {
            form.addEventListener('submit', function(event) {
                const isFormValid = validatePasswords() && form.checkValidity();
                
                if (!isFormValid) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                
                form.classList.add('validated');
            }, false);
        }
    }
});
</script>

