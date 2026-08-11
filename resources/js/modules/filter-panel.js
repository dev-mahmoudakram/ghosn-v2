/**
 * Toggles a filter popover/panel open and closes it on outside click.
 * Markup contract:
 *   <div data-filter>
 *     <button data-filter-toggle>
 *     <div data-filter-panel>
 */
export function initFilterPanel() {
  document.querySelectorAll('[data-filter]').forEach((root) => {
    const toggle = root.querySelector('[data-filter-toggle]');
    const panel  = root.querySelector('[data-filter-panel]');
    if (!toggle || !panel) return;

    toggle.addEventListener('click', () => panel.classList.toggle('is-open'));

    document.addEventListener('click', (e) => {
      if (!root.contains(e.target)) panel.classList.remove('is-open');
    });
  });
}
