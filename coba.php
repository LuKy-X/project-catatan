<button class="theme-switcher" onclick="toggleTheme()">
    <i id="theme-icon" class="bx bx-sun"></i>
    Switch Theme
</button>

<script>
    function toggleTheme() {
        const body = document.body;
        const currentTheme = body.classList.contains('dark') ? 'dark' : 'light';
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
    
        body.classList.remove(currentTheme);
        body.classList.add(newTheme);
    
        const icon = document.getElementById('theme-icon');
        if (newTheme === 'dark') {
            icon.classList.remove('bx-sun');
            icon.classList.add('bx-moon');
        } else {
            icon.classList.remove('bx-moon');
            icon.classList.add('bx-sun');
        }
    
        localStorage.setItem('theme', newTheme);
    }
</script>