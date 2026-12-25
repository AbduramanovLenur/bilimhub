import { initMobileMenu } from './modules/mobile-menu.js';
import { initSmoothScroll } from './modules/smooth-scroll.js';
import { initLangSwitcher } from './modules/lang-switcher.js';
import { initScrollReveal } from './modules/scroll-reveal.js';

document.addEventListener('DOMContentLoaded', () => {
	initMobileMenu();
	initSmoothScroll();
	initLangSwitcher();
	initScrollReveal();
});
