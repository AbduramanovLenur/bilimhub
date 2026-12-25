import { initMobileMenu } from './modules/mobile-menu.js';
import { initLangSwitcher } from './modules/lang-switcher.js';
import { initScrollReveal } from './modules/scroll-reveal.js';
import { initPdfPreview } from './modules/pdf-preview.js';

document.addEventListener('DOMContentLoaded', () => {
	initMobileMenu();
	initLangSwitcher();
	initScrollReveal();
	initPdfPreview();
});
