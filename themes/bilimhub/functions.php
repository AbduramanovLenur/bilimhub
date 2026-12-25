<?php
defined( 'ABSPATH' ) || exit;

define( 'BILIMHUB_ASSETS', get_template_directory_uri() . '/dist/assets/' );
define( 'BILIMHUB_ICONS', BILIMHUB_ASSETS . 'icons/' );
define( 'BILIMHUB_IMAGES', BILIMHUB_ASSETS . 'images/' );
define( 'BILIMHUB_FONTS', BILIMHUB_ASSETS . 'fonts/' );

require_once get_template_directory() . '/inc/acf-options.php';
require_once get_template_directory() . '/inc/cpt-materials.php';
require_once get_template_directory() . '/inc/acf-home.php';
require_once get_template_directory() . '/inc/acf-about.php';
require_once get_template_directory() . '/inc/search.php';
require_once get_template_directory() . '/inc/seo-and-performance.php';

function bilimhub_get_dist_asset( string $type, string $name ): ?array {
	$candidates = array(
		"/dist/{$type}/{$name}.min.{$type}",
		"/dist/{$type}/{$name}.{$type}",
	);

	foreach ( $candidates as $rel_path ) {
		$abs_path = get_template_directory() . $rel_path;
		if ( file_exists( $abs_path ) ) {
			return array(
				'uri'     => get_template_directory_uri() . $rel_path,
				'version' => filemtime( $abs_path ),
			);
		}
	}

	return null;
}

function bilimhub_preload_fonts(): void {
	$lang   = bilimhub_get_lang();
	$subset = ( 'uz' === $lang ) ? 'latin' : 'cyrillic';

	$fonts = array(
		"Inter-400-{$subset}.woff2",
		"Inter-500-{$subset}.woff2",
		"Inter-600-{$subset}.woff2",
		'PlusJakartaSans-700-latin.woff2',
	);

	foreach ( $fonts as $font ) {
		if ( file_exists( get_template_directory() . '/dist/assets/fonts/' . $font ) ) {
			printf(
				'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin="anonymous">' . "\n",
				esc_url( BILIMHUB_FONTS . $font )
			);
		}
	}
}
add_action( 'wp_head', 'bilimhub_preload_fonts', 1 );

function bilimhub_head_meta(): void {
	echo '<meta name="theme-color" content="#2563EB">' . "\n";
	if ( file_exists( get_template_directory() . '/dist/assets/icons/favicon.svg' ) ) {
		printf(
			'<link rel="icon" type="image/svg+xml" href="%s">' . "\n",
			esc_url( BILIMHUB_ICONS . 'favicon.svg' )
		);
	}
}
add_action( 'wp_head', 'bilimhub_head_meta', 2 );

function bilimhub_scripts(): void {
	if ( is_page_template( 'template-home.php' ) || is_front_page() ) {
		$index_css = bilimhub_get_dist_asset( 'css', 'index' );
		if ( $index_css ) {
			wp_enqueue_style(
				'bilimhub-index',
				$index_css['uri'],
				array(),
				$index_css['version'],
				'all'
			);
		}

		$index_js = bilimhub_get_dist_asset( 'js', 'index' );
		if ( $index_js ) {
			wp_enqueue_script(
				'bilimhub-index',
				$index_js['uri'],
				array(),
				$index_js['version'],
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);
		}
	} elseif ( is_page_template( 'template-about.php' ) ) {
		$about_css = bilimhub_get_dist_asset( 'css', 'about' );
		if ( $about_css ) {
			wp_enqueue_style(
				'bilimhub-about',
				$about_css['uri'],
				array(),
				$about_css['version'],
				'all'
			);
		}

		$index_js = bilimhub_get_dist_asset( 'js', 'index' );
		if ( $index_js ) {
			wp_enqueue_script(
				'bilimhub-index',
				$index_js['uri'],
				array(),
				$index_js['version'],
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);
		}
	} elseif ( is_page_template( 'template-privacy.php' ) ) {
		$privacy_css = bilimhub_get_dist_asset( 'css', 'privacy' );
		if ( $privacy_css ) {
			wp_enqueue_style(
				'bilimhub-privacy',
				$privacy_css['uri'],
				array(),
				$privacy_css['version'],
				'all'
			);
		}

		$index_js = bilimhub_get_dist_asset( 'js', 'index' );
		if ( $index_js ) {
			wp_enqueue_script(
				'bilimhub-index',
				$index_js['uri'],
				array(),
				$index_js['version'],
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);
		}
	} elseif ( is_search() ) {
		$search_css = bilimhub_get_dist_asset( 'css', 'search' );
		if ( $search_css ) {
			wp_enqueue_style(
				'bilimhub-search',
				$search_css['uri'],
				array(),
				$search_css['version'],
				'all'
			);
		}

		$category_js = bilimhub_get_dist_asset( 'js', 'category' );
		if ( $category_js ) {
			wp_enqueue_script(
				'bilimhub-category',
				$category_js['uri'],
				array(),
				$category_js['version'],
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);
		}
	} else {
		$category_css = bilimhub_get_dist_asset( 'css', 'category' );
		if ( $category_css ) {
			wp_enqueue_style(
				'bilimhub-category',
				$category_css['uri'],
				array(),
				$category_css['version'],
				'all'
			);
		}

		$category_js = bilimhub_get_dist_asset( 'js', 'category' );
		if ( $category_js ) {
			wp_enqueue_script(
				'bilimhub-category',
				$category_js['uri'],
				array(),
				$category_js['version'],
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);
		}
	}
}
add_action( 'wp_enqueue_scripts', 'bilimhub_scripts' );

function bilimhub_setup(): void {
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);
}
add_action( 'after_setup_theme', 'bilimhub_setup' );

function bilimhub_allow_svg_and_pdf( array $mimes ): array {
	$mimes['svg'] = 'image/svg+xml';
	$mimes['pdf'] = 'application/pdf';
	return $mimes;
}
add_filter( 'upload_mimes', 'bilimhub_allow_svg_and_pdf' );
