import Alpine from 'alpinejs';

if (!window.Alpine) {
    window.Alpine = Alpine;

    Alpine.store('theme', {
        dark: false,
        init() {
            const saved = localStorage.getItem('site_theme');
            if (saved === 'dark') {
                this.dark = true;
            } else if (saved === 'light') {
                this.dark = false;
            } else {
                this.dark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            }
            this.apply();
        },
        toggle() {
            this.dark = !this.dark;
            localStorage.setItem('site_theme', this.dark ? 'dark' : 'light');
            this.apply();
        },
        apply() {
            document.documentElement.classList.toggle('dark', this.dark);
        },
    });

    Alpine.start();
}
