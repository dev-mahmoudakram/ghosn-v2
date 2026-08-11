/**
 * Generic delegated dropdown handler — covers the user menu and every
 * per-row "..." action menu without binding one listener per instance.
 * Markup contract:
 *   <div data-dropdown>
 *     <button data-dropdown-trigger>...</button>
 *     <div data-dropdown-menu>...</div>
 *   </div>
 */
export function initDropdowns() {
  document.addEventListener('click', (e) => {
    const trigger = e.target.closest('[data-dropdown-trigger]');
    const openMenu = document.querySelector('[data-dropdown-menu].is-open');

    if (trigger) {
      const menu = trigger.closest('[data-dropdown]').querySelector('[data-dropdown-menu]');
      const alreadyOpen = menu.classList.contains('is-open');
      closeAll();
      if (!alreadyOpen) menu.classList.add('is-open');
      return;
    }

    if (openMenu && !e.target.closest('[data-dropdown-menu]')) {
      closeAll();
    }
  });

  function closeAll() {
    document.querySelectorAll('[data-dropdown-menu].is-open')
      .forEach((m) => m.classList.remove('is-open'));
  }
}
