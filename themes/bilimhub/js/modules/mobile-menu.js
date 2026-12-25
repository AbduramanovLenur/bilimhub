export function initMobileMenu() {
	const burger = document.querySelector('[data-js-burger]');
	const nav = document.querySelector('[data-js-nav]');
	if (!burger || !nav) return;

	const openLabel = burger.dataset.labelOpen || 'Открыть меню';
	const closeLabel = burger.dataset.labelClose || 'Закрыть меню';

	const setOpen = (open) => {
		burger.setAttribute('aria-expanded', String(open));
		burger.setAttribute('aria-label', open ? closeLabel : openLabel);
		nav.classList.toggle('header__nav--open', open);
	};

	burger.addEventListener('click', () => {
		setOpen(burger.getAttribute('aria-expanded') !== 'true');
	});

	nav.addEventListener('click', (event) => {
		if (event.target.closest('a')) setOpen(false);
	});

	document.addEventListener('keydown', (event) => {
		if (event.key === 'Escape') {
			setOpen(false);
			burger.focus();
		}
	});

	window.matchMedia('(min-width: 64rem)').addEventListener('change', (e) => {
		if (e.matches) setOpen(false);
	});
}
