import Alpine from 'alpinejs';
import { initIcons } from './icons.js';
import { initLenis } from './animations/lenis.js';
import { initGsapAnimations } from './animations/gsap.js';
import { initMotionCards } from './animations/motion.js';
import { initCatalogFilters } from './components/filters.js';
import { registerFormComponents } from './components/registration.js';

window.Alpine = Alpine;

// Register Alpine components before Alpine.start().
registerFormComponents(Alpine);
initCatalogFilters(Alpine);

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
  initIcons();
  const lenis = initLenis();
  initGsapAnimations(lenis);
  initMotionCards();
});
