import Alpine from 'alpinejs';

window.navMenu = function () {
    return {
        menuOpen: false,
        close() {
            this.menuOpen = false;
        },
    };
};

window.homeNav = function () {
    return {
        ...window.navMenu(),
        activeSection: 'beranda',
        sections: ['berita', 'visi-misi', 'fasilitas'],
        navLinkClass(section) {
            return this.activeSection === section
                ? 'text-light-secondary border-b-2 border-light-secondary'
                : 'text-light-on-surface-variant border-b-2 border-transparent hover:text-light-primary';
        },
        mobileLinkClass(section) {
            return this.activeSection === section
                ? 'bg-light-surface-container-low text-light-secondary'
                : 'text-light-on-surface-variant hover:bg-light-surface-container-low';
        },
        setActive(section) {
            this.activeSection = section;
        },
        updateActive() {
            const header = document.querySelector('header');
            const headerHeight = header ? header.offsetHeight : 64;
            const line = headerHeight + window.innerHeight * 0.3;
            let current = 'beranda';

            for (const id of this.sections) {
                const el = document.getElementById(id);
                if (el && el.getBoundingClientRect().top <= line) {
                    current = id;
                }
            }

            const atBottom =
                window.scrollY + window.innerHeight >=
                document.documentElement.scrollHeight - 8;
            if (atBottom) {
                const visible = this.sections.filter((id) => {
                    const el = document.getElementById(id);
                    return el && el.getBoundingClientRect().bottom > headerHeight;
                });
                if (visible.length) {
                    current = visible[visible.length - 1];
                }
            }

            this.activeSection = current;
        },
        init() {
            this.updateActive();
            window.addEventListener('scroll', () => this.updateActive(), { passive: true });
            window.addEventListener('resize', () => this.updateActive());
            window.addEventListener('hashchange', () => this.updateActive());
        },
    };
};

window.Alpine = Alpine;
Alpine.start();
