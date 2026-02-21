// Dark / Light mode untuk dashboard
document.addEventListener('DOMContentLoaded', function () {
    const body = document.body;
    const toggle = document.getElementById('themeToggle');

    const savedTheme = localStorage.getItem('artikel_theme');
    if (savedTheme === 'light') {
        body.classList.add('light-theme');
    }

    if (toggle) {
        toggle.addEventListener('click', () => {
            body.classList.toggle('light-theme');
            const mode = body.classList.contains('light-theme') ? 'light' : 'dark';
            localStorage.setItem('artikel_theme', mode);
        });
    }
});