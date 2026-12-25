export function initPdfPreview() {
	const modal = document.querySelector('[data-js-pdf-modal]');
	if (!modal) return;

	const frame = modal.querySelector('[data-js-pdf-frame]');
	const titleEl = modal.querySelector('[data-js-pdf-title]');
	const metaEl = modal.querySelector('[data-js-pdf-meta]');
	const openLink = modal.querySelector('[data-js-pdf-open]');
	const downloadLink = modal.querySelector('[data-js-pdf-download]');
	const loader = modal.querySelector('[data-js-pdf-loader]');
	const closeTriggers = modal.querySelectorAll('[data-js-pdf-close]');

	if (!frame) return;

	let lastTrigger = null;

	function openModal(trigger) {
		const url = trigger.dataset.pdfUrl || '';
		if (!url) return;

		const title = trigger.dataset.pdfTitle || '';
		const meta = trigger.dataset.pdfMeta || '';

		lastTrigger = trigger;

		if (titleEl) titleEl.textContent = title;
		if (metaEl) {
			metaEl.textContent = meta;
			metaEl.hidden = !meta;
		}
		if (openLink) openLink.href = url;
		if (downloadLink) downloadLink.href = url;

		if (loader) loader.classList.remove('pdf-modal__loader--hidden');

		frame.title = title;
		frame.src = `${url}#toolbar=1&navpanes=0&view=FitH`;

		modal.classList.add('pdf-modal--open');
		modal.setAttribute('aria-hidden', 'false');
		document.body.classList.add('is-modal-open');

		const closeBtn = modal.querySelector('.pdf-modal__close');
		if (closeBtn) closeBtn.focus();
	}

	function closeModal() {
		if (!modal.classList.contains('pdf-modal--open')) return;

		modal.classList.remove('pdf-modal--open');
		modal.setAttribute('aria-hidden', 'true');
		document.body.classList.remove('is-modal-open');

		frame.src = 'about:blank';

		if (lastTrigger && typeof lastTrigger.focus === 'function') {
			lastTrigger.focus();
		}
		lastTrigger = null;
	}

	frame.addEventListener('load', () => {
		if (frame.src && frame.src !== 'about:blank' && loader) {
			loader.classList.add('pdf-modal__loader--hidden');
		}
	});

	document.addEventListener('click', (event) => {
		const trigger = event.target.closest('[data-js-pdf-preview]');
		if (!trigger) return;
		event.preventDefault();
		openModal(trigger);
	});

	closeTriggers.forEach((el) => {
		el.addEventListener('click', closeModal);
	});

	document.addEventListener('keydown', (event) => {
		if (event.key === 'Escape') {
			closeModal();
		}
	});
}
