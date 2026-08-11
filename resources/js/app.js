import { initSidebar } from './modules/sidebar';
import { initDropdowns } from './modules/dropdown';
import { initTabs } from './modules/tabs';
import { initImageUpload } from './modules/image-upload';
import { initFilterPanel } from './modules/filter-panel';

document.addEventListener('DOMContentLoaded', () => {
  initSidebar();
  initDropdowns();
  initTabs();
  initImageUpload();
  initFilterPanel();
});
