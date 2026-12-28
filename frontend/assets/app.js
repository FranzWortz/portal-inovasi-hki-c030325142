window.STATUS_STYLES = {
  Granted: 'bg-status-granted-bg text-status-granted',
  Terdaftar: 'bg-status-terdaftar-bg text-status-terdaftar',
  Diajukan: 'bg-status-diajukan-bg text-status-diajukan',
  Draft: 'bg-status-draft-bg text-status-draft',
  Ditolak: 'bg-status-ditolak-bg text-status-ditolak'
};

window.statusStyle = function (status) {
  return window.STATUS_STYLES[status] || 'bg-status-draft-bg text-status-draft';
};

window.formatDate = function (iso) {
  if (!iso) return '—';
  const parts = iso.split('-');
  if (parts.length !== 3) return iso;
  const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
  const month = months[parseInt(parts[1], 10) - 1];
  return parts[2] + ' ' + month + ' ' + parts[0];
};

window.escapeHtml = function (value) {
  return String(value == null ? '' : value)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
};

window.navMenu = function () {
  return {
    menuOpen: false,
    close() { this.menuOpen = false; }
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
        if (el && el.getBoundingClientRect().top <= line) current = id;
      }
      const atBottom = window.scrollY + window.innerHeight >= document.documentElement.scrollHeight - 8;
      if (atBottom) {
        const visible = this.sections.filter((id) => {
          const el = document.getElementById(id);
          return el && el.getBoundingClientRect().bottom > headerHeight;
        });
        if (visible.length) current = visible[visible.length - 1];
      }
      this.activeSection = current;
    },
    init() {
      this.updateActive();
      window.addEventListener('scroll', () => this.updateActive(), { passive: true });
      window.addEventListener('resize', () => this.updateActive());
      window.addEventListener('hashchange', () => this.updateActive());
    }
  };
};

window.catalogApp = function () {
  return {
    query: '',
    jenis: 'Semua',
    status: 'Semua',
    page: 1,
    perPage: 6,
    get filtered() {
      const q = this.query.trim().toLowerCase();
      return (window.INNOVATIONS || []).filter((item) => {
        const haystack = (item.title + ' ' + item.inventor + ' ' + item.registration_number).toLowerCase();
        const matchQuery = !q || haystack.includes(q);
        const matchJenis = this.jenis === 'Semua' || item.ip_type === this.jenis;
        const matchStatus = this.status === 'Semua' || item.status === this.status;
        return matchQuery && matchJenis && matchStatus;
      });
    },
    get totalPages() {
      return Math.max(1, Math.ceil(this.filtered.length / this.perPage));
    },
    get paged() {
      const start = (this.page - 1) * this.perPage;
      return this.filtered.slice(start, start + this.perPage);
    },
    resetPage() {
      this.page = 1;
    },
    goToPage(n) {
      if (n >= 1 && n <= this.totalPages) this.page = n;
    },
    clearFilters() {
      this.query = '';
      this.jenis = 'Semua';
      this.status = 'Semua';
      this.page = 1;
    }
  };
};

window.detailApp = function () {
  const params = new URLSearchParams(window.location.search);
  const requestedSlug = params.get('slug');
  const requestedId = params.get('id');
  const found = (window.INNOVATIONS || []).find((item) =>
    requestedSlug ? item.slug === requestedSlug : String(item.id) === String(requestedId)
  );
  return {
    item: found || (window.INNOVATIONS || [])[0] || null
  };
};
