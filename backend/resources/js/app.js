// ══════════════════════════════════════════════════════
//  resources/js/app.js  — AE-FAGARU
//  AlpineJS + Chart.js servis LOCALEMENT (offline-ready)
// ══════════════════════════════════════════════════════

// ── Imports locaux (pas de CDN) ──
import Alpine from 'alpinejs';
import { Chart, registerables } from 'chart.js';
Chart.register(...registerables);

// ── Alpine global ──
window.Alpine = Alpine;
window.Chart  = Chart;

// ── Alpine store (dropdowns) ──
document.addEventListener('alpine:init', () => {
    Alpine.store('dropdowns', {
        openDropdown: null,
        open(n)  { this.openDropdown = n; },
        close(n) { if (this.openDropdown === n) this.openDropdown = null; },
        isOpen(n){ return this.openDropdown === n; }
    });
});

// ── themeManager (utilisé dans <html x-data="themeManager()"> ) ──
window.themeManager = function () {
    return {
        isDark: false,
        initTheme() {
            const t = localStorage.getItem('theme');
            if (t === 'dark') {
                this.isDark = true;
                document.documentElement.classList.add('dark');
            } else if (t === 'light') {
                this.isDark = false;
                document.documentElement.classList.remove('dark');
            } else {
                this.isDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                document.documentElement.classList.toggle('dark', this.isDark);
            }
        },
        toggle() {
            this.isDark = !this.isDark;
            document.documentElement.classList.toggle('dark', this.isDark);
            localStorage.setItem('theme', this.isDark ? 'dark' : 'light');
        }
    };
};

// ── Démarrage Alpine ──
Alpine.start();

// ══════════════════════════════════════════════════════
//  COMMANDES D'INSTALLATION (terminal, une seule fois)
// ══════════════════════════════════════════════════════
//
//  npm install alpinejs chart.js @fortawesome/fontawesome-free \
//              @fontsource/fraunces @fontsource/dm-sans @fontsource/dm-mono
//
// ══════════════════════════════════════════════════════