// Wait for DOM to load
document.addEventListener('DOMContentLoaded', () => {
    
    // Auto-dismiss alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    if (alerts.length > 0) {
        setTimeout(() => {
            alerts.forEach(alert => {
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 300); // Wait for transition
            });
        }, 5000);
    }

    // Number plate formatter (optional enhancement)
    const numberPlateInputs = document.querySelectorAll('input[name="number_plate"]');
    numberPlateInputs.forEach(input => {
        input.addEventListener('input', function() {
            this.value = this.value.toUpperCase().replace(/[^A-Z0-9- ]/g, '');
        });
    });

    // Auto-refresh the dashboard every 15 seconds if on index.php
    if (window.location.pathname.endsWith('index.php') || window.location.pathname === '/' || window.location.pathname.endsWith('parking management system/')) {
        // setInterval(() => {
        //     window.location.reload();
        // }, 15000);
        // Note: Commented out to prevent annoying reloads during active demo, uncomment if needed.
    }
});
