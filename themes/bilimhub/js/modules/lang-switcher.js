export function initLangSwitcher() {
	document.querySelectorAll('[data-js-lang]').forEach((root) => {
		const toggle = root.querySelector('[data-js-lang-toggle]');
		const menu = root.querySelector('[data-js-lang-menu]');
		if (!toggle || !menu) return;

		const setOpen = (open) => {
			toggle.setAttribute('aria-expanded', String(open));
			menu.hidden = !open;
		};

		toggle.addEventListener('click', () => {
			setOpen(toggle.getAttribute('aria-expanded') !== 'true');
		});

		document.addEventListener('click', (event) => {
			if (!root.contains(event.target)) setOpen(false);
		});

		document.addEventListener('keydown', (event) => {
			if (event.key === 'Escape' && !menu.hidden) {
				setOpen(false);
				toggle.focus();
			}
		});

		root.addEventListener('focusout', (event) => {
			if (!root.contains(event.relatedTarget)) setOpen(false);
		});
	});
}
