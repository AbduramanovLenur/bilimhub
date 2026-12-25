<?php
	defined( 'ABSPATH' ) || exit;

	$lang     = bilimhub_get_lang();
	$is_home  = is_page_template( 'template-home.php' ) || is_front_page();
	$home_url = bilimhub_home_url( $lang );

	$logo_id   = (int) bilimhub_get_option( 'header_logo', false );
	$logo_url  = $logo_id ? (string) wp_get_attachment_image_url( $logo_id, 'full' ) : BILIMHUB_IMAGES . 'logo.webp';
	$desc          = (string) bilimhub_get_option( 'footer_desc' );
	$copyright     = (string) bilimhub_get_option( 'site_copyright' );
	$privacy_label = (string) bilimhub_get_option( 'footer_privacy_label' );
	$privacy_url   = (string) bilimhub_get_option( 'footer_privacy_url' );

	$resolve_url = static function ( string $url ) use ( $is_home, $home_url ): string {
		$url = trim( $url );
		if ( ! $is_home && str_starts_with( $url, '#' ) ) {
			return rtrim( $home_url, '/' ) . '/' . $url;
		}
		return $url;
	};

	$acf_links = bilimhub_get_option( 'footer_links', false );
	$links     = array();
	if ( is_array( $acf_links ) ) {
		foreach ( $acf_links as $row ) {
			$label = (string) ( $row[ 'label_' . $lang ] ?? '' );
			$url   = (string) ( $row[ 'url_' . $lang ] ?? '' );
			if ( '' === $label ) {
				continue;
			}
			$links[] = array(
				'label' => $label,
				'url'   => $resolve_url( $url ),
			);
		}
	}

	$site_name = (string) get_bloginfo( 'name' );
?>
<footer class="footer">
	<div class="container">
		<div class="footer__inner">
			<div class="footer__about">
				<a class="logo" href="<?php echo esc_url( $is_home ? '#top' : $home_url ); ?>" aria-label="<?php echo esc_attr( $site_name ); ?>">
					<img class="logo__img" src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $site_name ); ?>" width="244" height="64" loading="lazy" decoding="async">
				</a>
				<?php if ( '' !== $desc ) : ?>
					<p class="footer__text"><?php echo esc_html( $desc ); ?></p>
				<?php endif; ?>
			</div>

			<?php if ( ! empty( $links ) ) : ?>
				<nav class="footer__nav" aria-label="Footer">
					<ul class="footer__list">
						<?php foreach ( $links as $item ) : ?>
							<li><a class="footer__link" href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['label'] ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</nav>
			<?php endif; ?>
		</div>
		<?php if ( '' !== $copyright || ( '' !== $privacy_label && '' !== $privacy_url ) ) : ?>
			<div class="footer__bottom">
				<?php if ( '' !== $copyright ) : ?>
					<p><?php echo esc_html( $copyright ); ?></p>
				<?php endif; ?>
				<?php if ( '' !== $privacy_label && '' !== $privacy_url ) : ?>
					<a class="footer__legal" href="<?php echo esc_url( $privacy_url ); ?>"><?php echo esc_html( $privacy_label ); ?></a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</footer>
