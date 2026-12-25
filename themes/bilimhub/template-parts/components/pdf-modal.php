<?php
defined( 'ABSPATH' ) || exit;

$download_lbl = (string) bilimhub_get_option( 'catalog_download_btn' );
$open_lbl     = (string) bilimhub_get_option( 'catalog_open_tab_btn' );
$close_lbl    = (string) bilimhub_get_option( 'catalog_close_btn' );
?>
<div class="pdf-modal" aria-hidden="true" data-js-pdf-modal>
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

		<div class="pdf-modal__body">
			<div class="pdf-modal__loader" aria-hidden="true" data-js-pdf-loader></div>
			<iframe class="pdf-modal__frame" src="about:blank" title="" loading="lazy" data-js-pdf-frame></iframe>
		</div>
	</div>
</div>
