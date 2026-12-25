export function themeManager() {
    return {
        isDark: false,

        initTheme() {
            // priorité : DB > localStorage > système
            if (window.userTheme) {
                this.isDark = window.userTheme === 'dark';
            } else if (localStorage.theme) {
                this.isDark = localStorage.theme === 'dark';
            } else {
                this.isDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            }
            this.apply();
        },

        toggle() {
            this.isDark = !this.isDark;
            this.persist();
            this.apply();
        },

        apply() {
            document.documentElement.classList.toggle('dark', this.isDark);
        },

        persist() {
            localStorage.theme = this.isDark ? 'dark' : 'light';

            // utilisateur connecté → DB
            if (window.isAuthenticated) {
                fetch('/theme', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document
                            .querySelector('meta[name=csrf-token]').content,
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        theme: this.isDark ? 'dark' : 'light'
                    })
                });
            }
        }
    }
}
