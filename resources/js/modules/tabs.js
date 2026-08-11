/**
 * Simple tab switcher (e.g. CRM profile page).
 * Markup contract:
 *   <nav data-tabs>
 *     <a data-tab-link data-target="#panel-1" class="is-active">...</a>
 *   <div data-tab-panel id="panel-1">
 */
export function initTabs() {
  document.querySelectorAll('[data-tabs]').forEach((group) => {
    const links  = group.querySelectorAll('[data-tab-link]');
    const panels = document.querySelectorAll('[data-tab-panel]');

    links.forEach((link) => link.addEventListener('click', (e) => {
      e.preventDefault();
      const targetId = link.getAttribute('data-target');

      links.forEach((l) => l.classList.remove('is-active'));
      link.classList.add('is-active');

      panels.forEach((p) => p.hidden = ('#' + p.id) !== targetId);
    }));
  });
}
