/**
 * Preview + remove tiles for the product/entry image-upload grid.
 * Markup contract:
 *   <div data-image-upload>
 *     <input type="file" multiple hidden data-image-input>
 *     <div data-image-add-tile>              -- click opens the file picker
 *     <template data-image-tile-template>    -- clone for each preview
 */
export function initImageUpload() {
  document.querySelectorAll('[data-image-upload]').forEach((root) => {
    const input   = root.querySelector('[data-image-input]');
    const addTile = root.querySelector('[data-image-add-tile]');
    const template = root.querySelector('[data-image-tile-template]');

    if (!input || !addTile || !template) return;

    addTile.addEventListener('click', () => input.click());

    input.addEventListener('change', () => {
      [...input.files].forEach((file) => {
        const reader = new FileReader();
        reader.onload = (e) => {
          const tile = template.content.firstElementChild.cloneNode(true);
          tile.querySelector('img').src = e.target.result;
          tile.querySelector('.remove-btn').addEventListener('click', () => tile.remove());
          addTile.insertAdjacentElement('beforebegin', tile);
        };
        reader.readAsDataURL(file);
      });
      input.value = '';
    });
  });
}
