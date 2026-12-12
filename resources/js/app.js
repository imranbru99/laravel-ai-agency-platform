const registerThemeStore = (AlpineInstance) => {
    if (!AlpineInstance || AlpineInstance.store('theme')) {
        return;
    }

    AlpineInstance.store('theme', {
        dark: document.documentElement.classList.contains('dark'),
        toggle() {
            this.dark = !this.dark;
            localStorage.setItem('site_theme', this.dark ? 'dark' : 'light');
            document.documentElement.classList.toggle('dark', this.dark);
        },
    });
};

document.addEventListener('alpine:init', () => {
    registerThemeStore(window.Alpine);
});

if (window.Alpine) {
    registerThemeStore(window.Alpine);
}
