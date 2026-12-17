const STORAGE_KEY = 'admin-sidebar';
const desktop = window.matchMedia('(min-width: 992px)');

// Layar lebar: sidebar mengecil menjadi ikon dan pilihannya diingat.
// Layar kecil: sidebar muncul di atas halaman.
export default function initSidebar() {
  const root = document.documentElement;
  const button = document.querySelector('[data-sidebar-toggle]');
  const sidebar = document.getElementById('sidebar');

  if (!button) return;

  const isOpen = () => (desktop.matches ? !root.classList.contains('sidebar-collapsed') : root.classList.contains('sidebar-open'));
  const sync = () => {
    button.setAttribute('aria-expanded', String(isOpen()));
    sidebar.inert = !desktop.matches && !isOpen();
  };
  const close = () => {
    root.classList.remove('sidebar-open');
    sync();
  };

  button.addEventListener('click', () => {
    if (desktop.matches) {
      const collapsed = root.classList.toggle('sidebar-collapsed');
      localStorage.setItem(STORAGE_KEY, collapsed ? 'collapsed' : 'open');
    } else {
      root.classList.toggle('sidebar-open');
    }
    sync();
  });

  document.querySelector('[data-sidebar-close]').addEventListener('click', close);
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && root.classList.contains('sidebar-open')) {
      close();
      button.focus();
    }
  });
  desktop.addEventListener('change', close);
  sync();
}
