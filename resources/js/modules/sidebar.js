/**
 * Mobile sidebar drawer: toggled by the hamburger button in the topbar.
 * Markup contract:
 *   <button data-sidebar-toggle>
 *   <aside data-sidebar>
 *   <div data-sidebar-backdrop>
 */
export function initSidebar() {
  const sidebar  = document.querySelector('[data-sidebar]');
  const backdrop = document.querySelector('[data-sidebar-backdrop]');
  const toggles  = document.querySelectorAll('[data-sidebar-toggle]');

  if (!sidebar || !backdrop) return;

  const open  = () => { sidebar.classList.add('is-open'); backdrop.classList.add('is-visible'); };
  const close = () => { sidebar.classList.remove('is-open'); backdrop.classList.remove('is-visible'); };

  toggles.forEach((btn) => btn.addEventListener('click', () => {
    sidebar.classList.contains('is-open') ? close() : open();
  }));

  backdrop.addEventListener('click', close);
  window.addEventListener('resize', () => { if (window.innerWidth >= 768) close(); });
}
