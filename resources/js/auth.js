// Authentication form enhancements
document.addEventListener('DOMContentLoaded', function() {
    // Password toggle functionality
    function setupPasswordToggle(toggleId, inputId, eyeIconId, eyeOffIconId) {
        const toggle = document.getElementById(toggleId);
        const input = document.getElementById(inputId);
        const eyeIcon = document.getElementById(eyeIconId);
        const eyeOffIcon = document.getElementById(eyeOffIconId);

        if (toggle && input && eyeIcon && eyeOffIcon) {
            toggle.addEventListener('click', function() {
                const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                input.setAttribute('type', type);
                
                eyeIcon.classList.toggle('hidden');
                eyeOffIcon.classList.toggle('hidden');
            });
        }
    }

    // Setup password toggles for login form
    setupPasswordToggle('togglePassword', 'password', 'eyeIcon', 'eyeOffIcon');

    // Setup password toggles for register form
    setupPasswordToggle('togglePassword', 'password', 'eyeIcon', 'eyeOffIcon');
    setupPasswordToggle('toggleConfirmPassword', 'password_confirmation', 'eyeIconConfirm', 'eyeOffIconConfirm');

    // Password strength checker
    const passwordInput = document.getElementById('password');
    const strengthBar = document.getElementById('strengthBar');
    const strengthText = document.getElementById('strengthText');

    if (passwordInput && strengthBar && strengthText) {
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            const strength = calculatePasswordStrength(password);
            updatePasswordStrength(strength);
        });
    }

    // Password confirmation checker
    const passwordConfirmInput = document.getElementById('password_confirmation');
    const passwordMatch = document.getElementById('passwordMatch');
    const matchIcon = document.getElementById('matchIcon');
    const matchText = document.getElementById('matchText');

    if (passwordConfirmInput && passwordInput && passwordMatch && matchIcon && matchText) {
        passwordConfirmInput.addEventListener('input', function() {
            const password = passwordInput.value;
            const confirmPassword = this.value;
            
            if (confirmPassword.length > 0) {
                passwordMatch.classList.remove('hidden');
                
                if (password === confirmPassword) {
                    matchIcon.innerHTML = '<svg class="w-4 h-4 text-green-500 inline" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>';
                    matchText.textContent = 'Passwords match';
                    matchText.className = 'text-green-500';
                } else {
                    matchIcon.innerHTML = '<svg class="w-4 h-4 text-red-500 inline" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>';
                    matchText.textContent = 'Passwords do not match';
                    matchText.className = 'text-red-500';
                }
            } else {
                passwordMatch.classList.add('hidden');
            }
        });
    }

    // Form validation feedback
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const submitButton = form.querySelector('button[type="submit"]');
            if (submitButton) {
                submitButton.disabled = true;
                submitButton.innerHTML = '<svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Processing...';
            }
        });
    });

    // Email validation feedback
    const emailInputs = document.querySelectorAll('input[type="email"]');
    emailInputs.forEach(input => {
        input.addEventListener('blur', function() {
            const email = this.value;
            if (email && !isValidEmail(email)) {
                this.classList.add('border-red-500');
                this.classList.remove('border-gray-300');
            } else {
                this.classList.remove('border-red-500');
                this.classList.add('border-gray-300');
            }
        });
    });
});

function calculatePasswordStrength(password) {
    let strength = 0;
    
    // Length check
    if (password.length >= 8) strength += 1;
    if (password.length >= 12) strength += 1;
    
    // Character variety checks
    if (/[a-z]/.test(password)) strength += 1;
    if (/[A-Z]/.test(password)) strength += 1;
    if (/[0-9]/.test(password)) strength += 1;
    if (/[^a-zA-Z0-9]/.test(password)) strength += 1;
    
    return Math.min(strength, 5);
}

function updatePasswordStrength(strength) {
    const strengthBar = document.getElementById('strengthBar');
    const strengthText = document.getElementById('strengthText');
    
    const strengthLevels = {
        0: { width: '0%', color: 'bg-gray-600', text: 'None', textColor: 'text-gray-500' },
        1: { width: '20%', color: 'bg-red-600', text: 'Very Weak', textColor: 'text-red-400' },
        2: { width: '40%', color: 'bg-orange-600', text: 'Weak', textColor: 'text-orange-400' },
        3: { width: '60%', color: 'bg-yellow-600', text: 'Fair', textColor: 'text-yellow-400' },
        4: { width: '80%', color: 'bg-blue-600', text: 'Good', textColor: 'text-blue-400' },
        5: { width: '100%', color: 'bg-green-600', text: 'Strong', textColor: 'text-green-400' }
    };
    
    const level = strengthLevels[strength];
    
    strengthBar.style.width = level.width;
    strengthBar.className = `h-2 rounded-full transition-all duration-300 ${level.color}`;
    strengthText.textContent = level.text;
    strengthText.className = `text-xs font-medium ${level.textColor}`;
}

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}
