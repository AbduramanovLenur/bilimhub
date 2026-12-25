export function initPdfPreview() {
	const modal = document.querySelector('[data-js-pdf-modal]');
	if (!modal) return;

	const pdfjsBase = modal.dataset.pdfjsBase || '';
	const bodyEl = modal.querySelector('[data-js-pdf-body]');
	const stageEl = modal.querySelector('[data-js-pdf-stage]');
	const canvas = modal.querySelector('[data-js-pdf-canvas]');
	const loader = modal.querySelector('[data-js-pdf-loader]');
	const errorBox = modal.querySelector('[data-js-pdf-error]');
	const errorLink = modal.querySelector('[data-js-pdf-error-link]');
	const titleEl = modal.querySelector('[data-js-pdf-title]');
	const metaEl = modal.querySelector('[data-js-pdf-meta]');
	const openLink = modal.querySelector('[data-js-pdf-open]');
	const downloadLink = modal.querySelector('[data-js-pdf-download]');
	const prevBtn = modal.querySelector('[data-js-pdf-prev]');
	const nextBtn = modal.querySelector('[data-js-pdf-next]');
	const pageEl = modal.querySelector('[data-js-pdf-page]');
	const pagesEl = modal.querySelector('[data-js-pdf-pages]');
	const zoomOutBtn = modal.querySelector('[data-js-pdf-zoom-out]');
	const zoomInBtn = modal.querySelector('[data-js-pdf-zoom-in]');
	const zoomValEl = modal.querySelector('[data-js-pdf-zoom-val]');

	if (!canvas || !bodyEl || !pdfjsBase) return;

	const ctx = canvas.getContext('2d');
	const MIN_ZOOM = 0.75;
	const MAX_ZOOM = 2.5;
	const ZOOM_STEP = 0.25;
	const getDefaultZoom = () => (window.innerWidth < 640 ? 1.25 : 1);

	let pdfjsLibPromise = null;
	let loadingTask = null;
	let pdfDoc = null;
	let renderTask = null;
	let loadToken = 0;
	let currentPage = 1;
	let totalPages = 1;
	let zoom = 1;
	let lastTrigger = null;

	function loadPdfJs() {
		if (!pdfjsLibPromise) {
			const moduleUrl = `${pdfjsBase}pdf.mjs`;
			pdfjsLibPromise = import(moduleUrl)
				.then((lib) => {
					lib.GlobalWorkerOptions.workerSrc = `${pdfjsBase}pdf.worker.mjs`;
					return lib;
				})
				.catch((err) => {
					pdfjsLibPromise = null;
					throw err;
				});
		}
		return pdfjsLibPromise;
	}

	function setLoading(isLoading) {
		if (!loader) return;
		loader.classList.toggle('pdf-modal__loader--hidden', !isLoading);
	}

	function setError(hasError, url = '#') {
		if (errorBox) errorBox.hidden = !hasError;
		if (stageEl) stageEl.hidden = hasError;
		if (errorLink) errorLink.href = url;
	}

	function updateControls() {
		if (pageEl) pageEl.textContent = String(currentPage);
		if (pagesEl) pagesEl.textContent = String(totalPages);
		if (prevBtn) prevBtn.disabled = currentPage <= 1 || !pdfDoc;
		if (nextBtn) nextBtn.disabled = currentPage >= totalPages || !pdfDoc;
		if (zoomValEl) zoomValEl.textContent = `${Math.round(zoom * 100)}%`;
		if (zoomOutBtn) zoomOutBtn.disabled = zoom <= MIN_ZOOM || !pdfDoc;
		if (zoomInBtn) zoomInBtn.disabled = zoom >= MAX_ZOOM || !pdfDoc;
	}

	async function renderPage(pageNum, token) {
		if (!pdfDoc || token !== loadToken) return;

		if (renderTask) {
			try {
				renderTask.cancel();
			} catch (_) {
				// Ignore cancel race
			}
			renderTask = null;
		}

		setLoading(true);
		updateControls();

		try {
			const page = await pdfDoc.getPage(pageNum);
			if (token !== loadToken) return;

			const baseViewport = page.getViewport({ scale: 1 });
			const availableWidth = Math.max(240, bodyEl.clientWidth - 24);
			const fitScale = availableWidth / baseViewport.width;
			const cssScale = Math.max(0.4, fitScale * zoom);
			const dpr = Math.min(window.devicePixelRatio || 1, 2);

			const cssViewport = page.getViewport({ scale: cssScale });
			const renderViewport = page.getViewport({ scale: cssScale * dpr });

			canvas.width = Math.floor(renderViewport.width);
			canvas.height = Math.floor(renderViewport.height);
			canvas.style.width = `${Math.floor(cssViewport.width)}px`;
			canvas.style.height = `${Math.floor(cssViewport.height)}px`;

			ctx.setTransform(1, 0, 0, 1, 0, 0);
			ctx.clearRect(0, 0, canvas.width, canvas.height);

			renderTask = page.render({
				canvasContext: ctx,
				viewport: renderViewport,
			});

			await renderTask.promise;
			renderTask = null;

			if (token === loadToken) {
				bodyEl.scrollTop = 0;
				setLoading(false);
				updateControls();
			}
		} catch (err) {
			if (err && err.name === 'RenderingCancelledException') return;
			if (token === loadToken) {
				setLoading(false);
				setError(true, openLink ? openLink.href : '#');
			}
		}
	}

	function safeDestroyDoc(doc) {
		if (!doc || typeof doc.destroy !== 'function') return;
		try {
			Promise.resolve(doc.destroy()).catch(() => {});
		} catch (_) {
			// Ignore teardown errors
		}
	}

	async function openModal(trigger) {
		const url = trigger.dataset.pdfUrl || '';
		if (!url) return;

		const title = trigger.dataset.pdfTitle || '';
		const meta = trigger.dataset.pdfMeta || '';

		lastTrigger = trigger;
		loadToken += 1;
		const token = loadToken;

		if (loadingTask) {
			safeDestroyDoc(loadingTask);
			loadingTask = null;
		}

		if (pdfDoc) {
			safeDestroyDoc(pdfDoc);
			pdfDoc = null;
		}

		currentPage = 1;
		totalPages = 1;
		zoom = getDefaultZoom();

		if (titleEl) titleEl.textContent = title;
		if (metaEl) {
			metaEl.textContent = meta;
			metaEl.hidden = !meta;
		}
		if (openLink) openLink.href = url;
		if (downloadLink) downloadLink.href = url;

		setError(false, url);
		setLoading(true);
		updateControls();

		modal.classList.add('pdf-modal--open');
		modal.setAttribute('aria-hidden', 'false');
		document.body.classList.add('is-modal-open');

		const closeBtn = modal.querySelector('.pdf-modal__close');
		if (closeBtn) closeBtn.focus();

		try {
			const pdfjsLib = await loadPdfJs();
			if (token !== loadToken) return;

			const task = pdfjsLib.getDocument({
				url,
				cMapUrl: `${pdfjsBase}cmaps/`,
				cMapPacked: true,
				standardFontDataUrl: `${pdfjsBase}standard_fonts/`,
				wasmUrl: `${pdfjsBase}wasm/`,
				iccUrl: `${pdfjsBase}iccs/`,
			});
			loadingTask = task;

			const doc = await task.promise;
			if (loadingTask === task) loadingTask = null;
			if (token !== loadToken) {
				safeDestroyDoc(doc);
				return;
			}

			pdfDoc = doc;
			totalPages = doc.numPages || 1;
			currentPage = 1;
			updateControls();
			await renderPage(currentPage, token);
		} catch (_) {
			if (token === loadToken) {
				setLoading(false);
				setError(true, url);
			}
		}
	}

	function closeModal() {
		if (!modal.classList.contains('pdf-modal--open')) return;

		loadToken += 1;

		modal.classList.remove('pdf-modal--open');
		modal.setAttribute('aria-hidden', 'true');
		document.body.classList.remove('is-modal-open');

		if (renderTask) {
			try {
				renderTask.cancel();
			} catch (_) {
				// Ignore
			}
			renderTask = null;
		}

		if (loadingTask) {
			const taskToDestroy = loadingTask;
			loadingTask = null;
			safeDestroyDoc(taskToDestroy);
		}

		if (pdfDoc) {
			const docToDestroy = pdfDoc;
			pdfDoc = null;
			safeDestroyDoc(docToDestroy);
		}

		try {
			ctx.clearRect(0, 0, canvas.width, canvas.height);
			canvas.width = 0;
			canvas.height = 0;
		} catch (_) {
			// Ignore
		}

		if (lastTrigger && typeof lastTrigger.focus === 'function') {
			lastTrigger.focus();
		}
		lastTrigger = null;
	}

	document.addEventListener('click', (event) => {
		const closeEl = event.target.closest('[data-js-pdf-close]');
		if (closeEl && modal.contains(closeEl)) {
			event.preventDefault();
			closeModal();
			return;
		}

		const trigger = event.target.closest('[data-js-pdf-preview]');
		if (!trigger) return;
		event.preventDefault();
		openModal(trigger);
	});

	if (prevBtn) {
		prevBtn.addEventListener('click', () => {
			if (!pdfDoc || currentPage <= 1) return;
			currentPage -= 1;
			renderPage(currentPage, loadToken);
		});
	}

	if (nextBtn) {
		nextBtn.addEventListener('click', () => {
			if (!pdfDoc || currentPage >= totalPages) return;
			currentPage += 1;
			renderPage(currentPage, loadToken);
		});
	}

	if (zoomOutBtn) {
		zoomOutBtn.addEventListener('click', () => {
			if (!pdfDoc || zoom <= MIN_ZOOM) return;
			zoom = Math.max(MIN_ZOOM, +(zoom - ZOOM_STEP).toFixed(2));
			renderPage(currentPage, loadToken);
		});
	}

	if (zoomInBtn) {
		zoomInBtn.addEventListener('click', () => {
			if (!pdfDoc || zoom >= MAX_ZOOM) return;
			zoom = Math.min(MAX_ZOOM, +(zoom + ZOOM_STEP).toFixed(2));
			renderPage(currentPage, loadToken);
		});
	}

	document.addEventListener('keydown', (event) => {
		if (!modal.classList.contains('pdf-modal--open')) return;
		if (event.key === 'Escape') {
			closeModal();
		} else if (event.key === 'ArrowLeft' && pdfDoc && currentPage > 1) {
			currentPage -= 1;
			renderPage(currentPage, loadToken);
		} else if (event.key === 'ArrowRight' && pdfDoc && currentPage < totalPages) {
			currentPage += 1;
			renderPage(currentPage, loadToken);
		}
	});

	let resizeTimer = 0;
	window.addEventListener('resize', () => {
		if (!modal.classList.contains('pdf-modal--open') || !pdfDoc) return;
		window.clearTimeout(resizeTimer);
		resizeTimer = window.setTimeout(() => {
			renderPage(currentPage, loadToken);
		}, 180);
	});
}
