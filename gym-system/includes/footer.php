    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Custom JS -->
    <script>
        // Toggle Sidebar
        document.addEventListener("DOMContentLoaded", function () {
            const sidebarCollapse = document.getElementById('sidebarCollapse');
            if(sidebarCollapse) {
                sidebarCollapse.addEventListener('click', function () {
                    document.getElementById('sidebar').classList.toggle('active');
                });
            }

            // Theme Toggle
            const themeToggle = document.getElementById('themeToggle');
            const body = document.body;
            
            // Check local storage
            if (localStorage.getItem('theme') === 'light') {
                body.classList.add('light-mode');
                if(themeToggle) themeToggle.checked = false;
            }

            if(themeToggle) {
                themeToggle.addEventListener('change', function() {
                    if(this.checked) {
                        body.classList.remove('light-mode');
                        localStorage.setItem('theme', 'dark');
                    } else {
                        body.classList.add('light-mode');
                        localStorage.setItem('theme', 'light');
                    }
                });
            }
        });
    </script>
</body>
</html>
