<?php
	defined( 'ABSPATH' ) || exit;

	$lang     = bilimhub_get_lang();
	$is_home  = is_page_template( 'template-home.php' ) || is_front_page();
	$home_url = bilimhub_home_url( $lang );

	$logo_id  = (int) bilimhub_get_option( 'header_logo', false );
	$logo_url = $logo_id ? (string) wp_get_attachment_image_url( $logo_id, 'full' ) : BILIMHUB_IMAGES . 'logo.webp';

	$resolve_url = static function ( string $url ) use ( $is_home, $home_url ): string {
		$url = trim( $url );
		if ( ! $is_home && str_starts_with( $url, '#' ) ) {
			return rtrim( $home_url, '/' ) . '/' . $url;
		}
		return $url;
	};

	$acf_nav   = bilimhub_get_option( 'header_nav', false );
	$nav_items = array();
	if ( is_array( $acf_nav ) ) {
		foreach ( $acf_nav as $row ) {
			$label = (string) ( $row[ 'label_' . $lang ] ?? '' );
			$url   = (string) ( $row[ 'url_' . $lang ] ?? '' );
			if ( '' === $label ) {
				continue;
			}
			$nav_items[] = array(
				'label' => $label,
				'url'   => $resolve_url( $url ),
			);
		}
	}

	$languages    = bilimhub_get_language_links();
	$current_code = strtoupper( $lang );

	$site_name   = (string) get_bloginfo( 'name' );
	$search_lbl  = (string) bilimhub_get_option( 'header_search_label' );
	$aria_search = (string) bilimhub_get_option( 'search_page_title' ) ?: $search_lbl;
	$search_url  = bilimhub_get_search_url( '', 'all', 1, $lang );
?>
<header class="header" data-js-header>
	<div class="container header__inner">
		<a class="logo" href="<?php echo esc_url( $is_home ? '#top' : $home_url ); ?>" aria-label="<?php echo esc_attr( $site_name ); ?>">
			<img class="logo__img" src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $site_name ); ?>" width="244" height="64" loading="eager" fetchpriority="high" decoding="async">
		</a>

		<a class="header__search header__search--mobile" href="<?php echo esc_url( $search_url ); ?>" aria-label="<?php echo esc_attr( $aria_search ); ?>">
			<img class="header__search-icon" src="<?php echo esc_url( BILIMHUB_ICONS . 'search.svg' ); ?>" alt="" width="20" height="20" aria-hidden="true">
		</a>

		<?php if ( ! empty( $languages ) ) : ?>
			<div class="lang lang--mobile" data-js-lang>
				<button class="lang__toggle" type="button" aria-expanded="false" aria-controls="lang-menu-mobile" aria-label="Language" data-js-lang-toggle>
					<img class="lang__icon" src="<?php echo esc_url( BILIMHUB_ICONS . 'english.svg' ); ?>" alt="" width="24" height="24" aria-hidden="true">
					<span class="lang__current"><?php echo esc_html( $current_code ); ?></span>
					<img class="lang__chevron" src="<?php echo esc_url( BILIMHUB_ICONS . 'chevron-down.svg' ); ?>" alt="" width="24" height="24" aria-hidden="true">
				</button>
				<ul class="lang__menu" id="lang-menu-mobile" hidden data-js-lang-menu>
					<?php foreach ( $languages as $item ) : ?>
						<li>
							<a
								class="lang__link<?php echo $item['current'] ? ' lang__link--active' : ''; ?>"
								href="<?php echo esc_url( $item['url'] ); ?>"
								lang="<?php echo esc_attr( $item['slug'] ); ?>"
								hreflang="<?php echo esc_attr( $item['slug'] ); ?>"
								<?php echo $item['current'] ? 'aria-current="true"' : ''; ?>
							><span class="lang__code"><?php echo esc_html( $item['code'] ); ?></span><?php echo esc_html( $item['name'] ); ?></a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>

		<button
			class="header__burger"
			type="button"
			aria-label="Menu"
			data-label-open="Open menu"
			data-label-close="Close menu"
			aria-expanded="false"
			aria-controls="site-nav"
			data-js-burger
		>
			<span class="header__burger-line"></span>
			<span class="header__burger-line"></span>
			<span class="header__burger-line"></span>
		</button>

		<nav class="header__nav" id="site-nav" aria-label="Primary" data-js-nav>
			<ul class="header__list">
				<?php foreach ( $nav_items as $item ) : ?>
					<li><a class="header__link" href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['label'] ); ?></a></li>
				<?php endforeach; ?>

				<li class="header__item--search">
					<a class="header__search<?php echo is_search() ? ' header__search--active' : ''; ?>" href="<?php echo esc_url( $search_url ); ?>" aria-label="<?php echo esc_attr( $aria_search ); ?>">
						<img class="header__search-icon" src="<?php echo esc_url( BILIMHUB_ICONS . 'search.svg' ); ?>" alt="" width="18" height="18" aria-hidden="true">
						<span><?php echo esc_html( $search_lbl ); ?></span>
					</a>
				</li>

				<?php if ( ! empty( $languages ) ) : ?>
					<li class="header__item--lang">
						<div class="lang" data-js-lang>
							<button class="lang__toggle" type="button" aria-expanded="false" aria-controls="lang-menu" aria-label="Language" data-js-lang-toggle>
								<img class="lang__icon" src="<?php echo esc_url( BILIMHUB_ICONS . 'english.svg' ); ?>" alt="" width="24" height="24" aria-hidden="true">
								<span class="lang__current"><?php echo esc_html( $current_code ); ?></span>
								<img class="lang__chevron" src="<?php echo esc_url( BILIMHUB_ICONS . 'chevron-down.svg' ); ?>" alt="" width="24" height="24" aria-hidden="true">
							</button>
							<ul class="lang__menu" id="lang-menu" hidden data-js-lang-menu>
								<?php foreach ( $languages as $item ) : ?>
									<li>
										<a
											class="lang__link<?php echo $item['current'] ? ' lang__link--active' : ''; ?>"
											href="<?php echo esc_url( $item['url'] ); ?>"
											lang="<?php echo esc_attr( $item['slug'] ); ?>"
											hreflang="<?php echo esc_attr( $item['slug'] ); ?>"
											<?php echo $item['current'] ? 'aria-current="true"' : ''; ?>
										><span class="lang__code"><?php echo esc_html( $item['code'] ); ?></span><?php echo esc_html( $item['name'] ); ?></a>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					</li>
				<?php endif; ?>
			</ul>
		</nav>
	</div>
</header>
