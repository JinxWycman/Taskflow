// Simple form validation
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            const email = document.getElementById('email');
            const password = document.getElementById('password');
            let valid = true;
            
            if (!email.value || email.value.indexOf('@') === -1) {
                alert('Please enter a valid email');
                valid = false;
            }
            
            if (!password.value || password.value.length < 6) {
                alert('Password must be at least 6 characters');
                valid = false;
            }
            
            if (!valid) {
                e.preventDefault();
            }
        });
    }
});