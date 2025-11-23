document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    if (toggleBtn && passwordInput) {
        // Initialize with filled eye (password hidden)
        updateEyeIcon(true);
        
        toggleBtn.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Add blink animation
            toggleBtn.classList.add('blink');
            
            // Remove animation class after it finishes
            setTimeout(() => {
                toggleBtn.classList.remove('blink');
            }, 400);
            
            // Toggle between password and text
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                updateEyeIcon(false); // Show outline
            } else {
                passwordInput.type = 'password';
                updateEyeIcon(true); // Show filled
            }
            
            // Keep focus on input
            passwordInput.focus();
        });
    }
    
    function updateEyeIcon(isHidden) {
        if (isHidden) {
            // Filled eye (password is hidden)
            toggleBtn.innerHTML = `
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                </svg>
            `;
            toggleBtn.title = 'Show password';
        } else {
            // Outline eye (password is visible)
            toggleBtn.innerHTML = `
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                </svg>
            `;
            toggleBtn.title = 'Hide password';
        }
    }
});
