<?php
	defined( 'ABSPATH' ) || exit;

	$download_lbl = (string) bilimhub_get_option( 'catalog_download_btn' );
	$open_lbl     = (string) bilimhub_get_option( 'catalog_open_tab_btn' );
	$close_lbl    = (string) bilimhub_get_option( 'catalog_close_btn' );
	$prev_lbl     = (string) bilimhub_get_option( 'catalog_prev_label' );
	$next_lbl     = (string) bilimhub_get_option( 'catalog_next_label' );
	$pdfjs_base   = trailingslashit( get_template_directory_uri() ) . 'vendor/pdfjs/';
?>
<div
	class="pdf-modal"
	aria-hidden="true"
	data-js-pdf-modal
	data-pdfjs-base="<?php echo esc_url( $pdfjs_base ); ?>"
>
	<div class="pdf-modal__backdrop" data-js-pdf-close></div>

	<div class="pdf-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="pdf-modal-title">
		<div class="pdf-modal__head">
			<div class="pdf-modal__info">
				<span class="pdf-modal__icon">
					<img src="<?php echo esc_url( BILIMHUB_ICONS . 'pdf.svg' ); ?>" alt="" width="20" height="20" aria-hidden="true">
				</span>
				<div class="pdf-modal__titles">
					<h2 class="pdf-modal__title" id="pdf-modal-title" data-js-pdf-title></h2>
					<p class="pdf-modal__meta" data-js-pdf-meta></p>
				</div>
			</div>

			<div class="pdf-modal__controls">
				<a class="button button--outline pdf-modal__btn" href="#" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $open_lbl ); ?>" data-js-pdf-open>
					<img class="button__icon" src="<?php echo esc_url( BILIMHUB_ICONS . 'external-link.svg' ); ?>" alt="" width="18" height="18" aria-hidden="true">
					<span class="pdf-modal__btn-label"><?php echo esc_html( $open_lbl ); ?></span>
				</a>
				<a class="button button--primary pdf-modal__btn" href="#" download aria-label="<?php echo esc_attr( $download_lbl ); ?>" data-js-pdf-download>
					<img class="button__icon" src="<?php echo esc_url( BILIMHUB_ICONS . 'download.svg' ); ?>" alt="" width="18" height="18" aria-hidden="true">
					<span class="pdf-modal__btn-label"><?php echo esc_html( $download_lbl ); ?></span>
				</a>
				<button class="pdf-modal__close" type="button" aria-label="<?php echo esc_attr( $close_lbl ); ?>" data-js-pdf-close>
					<img src="<?php echo esc_url( BILIMHUB_ICONS . 'close.svg' ); ?>" alt="" width="18" height="18" aria-hidden="true">
				</button>
			</div>
		</div>

		<div class="pdf-modal__body" data-js-pdf-body>
			<div class="pdf-modal__loader" aria-hidden="true" data-js-pdf-loader></div>
			<div class="pdf-modal__stage" data-js-pdf-stage>
				<canvas class="pdf-modal__canvas" data-js-pdf-canvas></canvas>
			</div>
			<div class="pdf-modal__error" hidden data-js-pdf-error>
				<a class="button button--primary" href="#" target="_blank" rel="noopener noreferrer" data-js-pdf-error-link>
					<img class="button__icon" src="<?php echo esc_url( BILIMHUB_ICONS . 'external-link.svg' ); ?>" alt="" width="18" height="18" aria-hidden="true">
					<?php echo esc_html( $open_lbl ); ?>
				</a>
			</div>
		</div>

		<div class="pdf-modal__toolbar" data-js-pdf-toolbar>
			<div class="pdf-modal__nav">
				<button class="pdf-modal__tool-btn" type="button" aria-label="<?php echo esc_attr( $prev_lbl ); ?>" data-js-pdf-prev disabled>
					<img src="<?php echo esc_url( BILIMHUB_ICONS . 'chevron-left.svg' ); ?>" alt="" width="18" height="18" aria-hidden="true">
				</button>
				<span class="pdf-modal__counter">
					<span data-js-pdf-page>1</span> / <span data-js-pdf-pages>1</span>
				</span>
				<button class="pdf-modal__tool-btn" type="button" aria-label="<?php echo esc_attr( $next_lbl ); ?>" data-js-pdf-next disabled>
					<img src="<?php echo esc_url( BILIMHUB_ICONS . 'chevron-right.svg' ); ?>" alt="" width="18" height="18" aria-hidden="true">
				</button>
			</div>

			<div class="pdf-modal__zoom">
				<button class="pdf-modal__tool-btn" type="button" aria-label="Zoom out" data-js-pdf-zoom-out>−</button>
				<span class="pdf-modal__zoom-val" data-js-pdf-zoom-val>100%</span>
				<button class="pdf-modal__tool-btn" type="button" aria-label="Zoom in" data-js-pdf-zoom-in>+</button>
			</div>
		</div>
	</div>
</div>
