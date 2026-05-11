// SIMR UNP - Common JS
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide flash messages after 5s
    document.querySelectorAll('[data-flash]').forEach(function(el) {
        setTimeout(function() { el.style.display = 'none'; }, 5000);
    });
});
