{{-- Dark Mode Toggle Component --}}
<button id="dark-toggle-btn" class="material-symbols-outlined text-on-surface-variant dark:text-on-surface-variant hover:bg-surface-container-low dark:hover:bg-surface-container transition-all duration-200 p-2 rounded-full" title="Toggle dark mode">
    light_mode
</button>

<script>
    const toggleBtn = document.getElementById('dark-toggle-btn');
    const html = document.documentElement;

    function updateToggleIcon() {
        const isDark = html.classList.contains('dark');
        toggleBtn.textContent = isDark ? 'dark_mode' : 'light_mode';
    }

    toggleBtn?.addEventListener('click', function() {
        const isDark = html.classList.contains('dark');
        const newTheme = isDark ? 'light' : 'dark';
        html.classList.remove('light', 'dark');
        html.classList.add(newTheme);
        localStorage.setItem('theme', newTheme);
        updateToggleIcon();
    });

    updateToggleIcon();
</script>