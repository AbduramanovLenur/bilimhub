export function initScrollReveal() {
	const items = document.querySelectorAll(
		'.section__head, .cards > li, .advantages__list > li, .hero__visual'
	);
	if (!('IntersectionObserver' in window)) return;
	document.documentElement.classList.add('js');

	const observer = new IntersectionObserver(
		(entries) => {
			entries.forEach((entry) => {
				if (!entry.isIntersecting) return;
				entry.target.classList.add('reveal--visible');
				observer.unobserve(entry.target);
			});
		},
		{ threshold: 0.12 }
	);

	items.forEach((item, i) => {
		item.classList.add('reveal');
		item.style.setProperty('--reveal-index', String(i % 4));
		observer.observe(item);
	});
}
