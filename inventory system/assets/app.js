function confirmDelete(message){
  return window.confirm(message || 'Delete this record?');
}

function normalizeHexColor(value){
  if (typeof value !== 'string') return null;
  const v = value.trim().toLowerCase();
  if (!/^#[0-9a-f]{6}$/.test(v)) return null;
  return v;
}

function hexToRgbString(hex){
  const safeHex = normalizeHexColor(hex);
  if (!safeHex) return null;
  const r = parseInt(safeHex.slice(1, 3), 16);
  const g = parseInt(safeHex.slice(3, 5), 16);
  const b = parseInt(safeHex.slice(5, 7), 16);
  return `${r},${g},${b}`;
}

function defaultAccentForTheme(theme){
  return theme === 'light' ? '#2563eb' : '#6ea8fe';
}

function applyAccent(color){
  const hex = normalizeHexColor(color);
  if (!hex) return;
  const rgb = hexToRgbString(hex);
  if (!rgb) return;
  document.documentElement.style.setProperty('--accent', hex);
  document.documentElement.style.setProperty('--accent-rgb', rgb);
  const picker = document.querySelector('[data-theme-color-picker]');
  if (picker) picker.value = hex;
}

function loadAndApplyAccent(theme){
  let accent = null;
  try { accent = normalizeHexColor(localStorage.getItem('accent')); } catch(e) {}
  applyAccent(accent || defaultAccentForTheme(theme));
}

function applyTheme(theme){
  const t = (theme === 'light' || theme === 'dark') ? theme : 'dark';
  document.documentElement.setAttribute('data-theme', t);
  try { localStorage.setItem('theme', t); } catch(e) {}
  loadAndApplyAccent(t);
  const btn = document.querySelector('[data-theme-toggle]');
  if (btn) {
    const sun = '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 18a6 6 0 1 0 0-12 6 6 0 0 0 0 12Z" stroke="currentColor" stroke-width="2"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>';
    const moon = '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M21 14.5A8.5 8.5 0 0 1 9.5 3a7 7 0 1 0 11.5 11.5Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>';
    btn.innerHTML = t === 'dark' ? sun : moon;
  }
}

function setSidebarOpen(open){
  const layout = document.querySelector('.layout');
  const backdrop = document.querySelector('[data-sidebar-backdrop]');
  const toggle = document.querySelector('[data-sidebar-toggle]');
  if (!layout || !toggle) return;
  layout.classList.toggle('sidebar-open', open);
  document.body.classList.toggle('sidebar-scroll-lock', open);
  toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
  toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
  if (backdrop) {
    backdrop.setAttribute('aria-hidden', open ? 'false' : 'true');
  }
}

function initSidebarToggle(){
  const layout = document.querySelector('.layout');
  const toggle = document.querySelector('[data-sidebar-toggle]');
  const backdrop = document.querySelector('[data-sidebar-backdrop]');
  if (!layout || !toggle) return;

  function isMobileNav(){
    return window.matchMedia('(max-width: 900px)').matches;
  }

  function closeIfDesktop(){
    if (!isMobileNav()) setSidebarOpen(false);
  }

  toggle.addEventListener('click', () => {
    const open = !layout.classList.contains('sidebar-open');
    setSidebarOpen(open);
  });

  if (backdrop) {
    backdrop.addEventListener('click', () => setSidebarOpen(false));
  }

  layout.querySelectorAll('.sidebar .nav a').forEach((link) => {
    link.addEventListener('click', () => {
      if (isMobileNav()) setSidebarOpen(false);
    });
  });

  window.addEventListener('resize', closeIfDesktop);
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && layout.classList.contains('sidebar-open')) {
      setSidebarOpen(false);
    }
  });
}

document.addEventListener('DOMContentLoaded', () => {
  let theme = 'dark';
  try { theme = localStorage.getItem('theme') || 'dark'; } catch(e) {}
  applyTheme(theme);

  initSidebarToggle();

  const btn = document.querySelector('[data-theme-toggle]');
  if (btn) {
    btn.addEventListener('click', () => {
      const current = document.documentElement.getAttribute('data-theme') || 'dark';
      applyTheme(current === 'dark' ? 'light' : 'dark');
    });
  }

  const colorPicker = document.querySelector('[data-theme-color-picker]');
  if (colorPicker) {
    colorPicker.addEventListener('input', () => {
      const color = normalizeHexColor(colorPicker.value);
      if (!color) return;
      applyAccent(color);
      try { localStorage.setItem('accent', color); } catch(e) {}
    });
  }

  const resetBtn = document.querySelector('[data-theme-color-reset]');
  if (resetBtn) {
    resetBtn.addEventListener('click', () => {
      try { localStorage.removeItem('accent'); } catch(e) {}
      const currentTheme = document.documentElement.getAttribute('data-theme') || 'dark';
      applyAccent(defaultAccentForTheme(currentTheme));
    });
  }

  const carousels = document.querySelectorAll('[data-lab-carousel]');
  carousels.forEach((root) => {
    const slides = Array.from(root.querySelectorAll('.lab-slide'));
    const dots = Array.from(root.querySelectorAll('.lab-dot'));
    if (!slides.length) return;
    let index = 0;
    let timer = null;

    function goTo(i){
      index = (i + slides.length) % slides.length;
      slides.forEach((s, idx) => s.classList.toggle('is-active', idx === index));
      dots.forEach((d, idx) => d.classList.toggle('is-active', idx === index));
    }

    function schedule(){
      if (timer) clearTimeout(timer);
      timer = setTimeout(() => {
        goTo(index + 1);
        schedule();
      }, 5000);
    }

    dots.forEach((dot) => {
      dot.addEventListener('click', () => {
        const i = Number(dot.getAttribute('data-index') || '0');
        goTo(i);
        schedule();
      });
    });

    schedule();
  });
});

