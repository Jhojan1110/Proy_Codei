    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const btn  = document.getElementById('theme-toggle');
        const icon = document.getElementById('theme-icon');
        function applyTheme(t) {
            document.documentElement.setAttribute('data-bs-theme', t);
            icon.className = t === 'dark' ? 'bi bi-moon-fill fs-5' : 'bi bi-sun-fill fs-5';
        }
        applyTheme(localStorage.getItem('theme') || 'dark');
        btn.addEventListener('click', () => {
            let t = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
            localStorage.setItem('theme', t);
            applyTheme(t);
        });
    </script>
</body>
</html>
