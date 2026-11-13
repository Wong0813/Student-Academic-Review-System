// Student Academic Review System (SARS) - Frontend Scripts

document.addEventListener('DOMContentLoaded', function () {
    // Confirm delete handler for Member 5 (Delete Academic Review Request)
    const deleteButtons = document.querySelectorAll('.btn-confirm-delete');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            const subject = this.getAttribute('data-subject') || 'this review request';
            if (!confirm(`Are you sure you want to permanently delete the academic review request for "${subject}"? This action cannot be undone.`)) {
                e.preventDefault();
            }
        });
    });

    // Auto-dismiss alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });

    // Quick fill demo accounts on login page
    window.quickFill = function (username, password) {
        const userInput = document.getElementById('username');
        const passInput = document.getElementById('password');
        if (userInput && passInput) {
            userInput.value = username;
            passInput.value = password;
        }
    };
});
