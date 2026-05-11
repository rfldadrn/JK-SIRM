        </main>
    </div>
</div>
<script>
function toggleNotif() {
    document.getElementById('notif-dropdown').classList.toggle('hidden');
}
document.addEventListener('click', function(e) {
    const w = document.getElementById('notif-wrapper');
    if (w && !w.contains(e.target)) {
        document.getElementById('notif-dropdown').classList.add('hidden');
    }
});

function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    sidebar.classList.toggle('-translate-x-full');
    overlay.classList.toggle('hidden');
}

// Auto-hide flash messages
setTimeout(() => {
    document.querySelectorAll('.flash-msg').forEach(el => {
        el.style.transition = 'opacity 0.5s';
        el.style.opacity = '0';
        setTimeout(() => el.remove(), 500);
    });
}, 5000);
</script>
<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
</body>
</html>
