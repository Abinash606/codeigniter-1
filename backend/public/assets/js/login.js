// Password toggle functionality
document.addEventListener('DOMContentLoaded', function () {
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');

    if (togglePassword && password && eyeIcon) {
        togglePassword.addEventListener('click', function () {
            // Toggle the type attribute
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);

            // Toggle the eye icon
            if (type === 'password') {
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            } else {
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            }
        });
    }
});

// Add smooth focus animation to inputs
const inputs = document.querySelectorAll('.form-control-custom');
inputs.forEach(input => {
    input.addEventListener('focus', function () {
        this.parentElement.querySelector('.input-icon').style.transform = 'translateY(-50%) scale(1.05)';
    });

    input.addEventListener('blur', function () {
        this.parentElement.querySelector('.input-icon').style.transform = 'translateY(-50%) scale(1)';
    });
});

// Form validation feedback
const loginForm = document.querySelector('form');
if (loginForm) {
    loginForm.addEventListener('submit', function (e) {
        const email = document.querySelector('input[name="email"]');
        const password = document.querySelector('input[name="password"]');

        // Basic validation
        if (!email.value || !password.value) {
            e.preventDefault();

            // Show error animation
            if (!email.value) {
                email.classList.add('error-shake');
                setTimeout(() => email.classList.remove('error-shake'), 500);
            }
            if (!password.value) {
                password.classList.add('error-shake');
                setTimeout(() => password.classList.remove('error-shake'), 500);
            }
        }
    });
}