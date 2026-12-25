<?php
defined( 'ABSPATH' ) || exit;

/* ==========================================================================
   1. Performance Optimizations (clean WP head & remove unused frontend CSS/JS)
   ========================================================================== */

function bilimhub_disable_wp_bloat(): void {
	if ( is_admin() ) {
		return;
	}

	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	add_filter( 'emoji_svg_url', '__return_false' );

	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head', 10 );
	remove_action( 'wp_head', 'rest_output_link_wp_head', 10 );
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links', 10 );
	remove_action( 'wp_head', 'feed_links_extra', 3 );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
	remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
	remove_action( 'wp_body_open', 'wp_global_styles_render_svg_filters' );
}
add_action( 'init', 'bilimhub_disable_wp_bloat' );

function bilimhub_dequeue_unused_assets(): void {
	if ( is_admin() ) {
		return;
	}

	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_style( 'global-styles' );
	wp_deregister_script( 'wp-embed' );
}
add_action( 'wp_enqueue_scripts', 'bilimhub_dequeue_unused_assets', 100 );

/* ==========================================================================
   2. SEO Metadata Helper for Catalog Routes (/tests/..., /collections/...)
   ========================================================================== */

/* Register Yoast SEO catalog templates in Polylang -> String Translations */
function bilimhub_register_yoast_pll_strings(): void {
	if ( ! function_exists( 'pll_register_string' ) ) {
		return;
	}

	$titles = get_option( 'bilimhub_yoast_catalog_seo', array() );
	if ( ! is_array( $titles ) ) {
		return;
	}

	$map = array(
		'bh_seo_page_suffix'         => array( 'Пагинация в Title ({page})', false ),
		'bh_seo_subject_tests_title' => array( 'Предмет (тесты) — Title', false ),
		'bh_seo_subject_tests_desc'  => array( 'Предмет (тесты) — Description', true ),
		'bh_seo_tests_list_title'    => array( 'Категория тестов — Title', false ),
		'bh_seo_tests_list_desc'     => array( 'Категория тестов — Description', true ),
		'bh_seo_collections_title'   => array( 'Сборники — Title', false ),
		'bh_seo_collections_desc'    => array( 'Сборники — Description', true ),
	);

	foreach ( $map as $opt_key => $meta ) {
		$val = (string) ( $titles[ $opt_key ] ?? '' );
		if ( '' !== $val ) {
			pll_register_string( $meta[0], $val, 'Yoast SEO', $meta[1] );
		}
	}
}
add_action( 'init', 'bilimhub_register_yoast_pll_strings', 25 );

function bilimhub_get_yoast_tpl( string $opt_key, string $lang ): string {
	$titles = get_option( 'bilimhub_yoast_catalog_seo', array() );
	$raw    = is_array( $titles ) ? (string) ( $titles[ $opt_key ] ?? '' ) : '';
	if ( '' === $raw ) {
		return '';
	}

	if ( function_exists( 'pll_translate_string' ) ) {
		return (string) pll_translate_string( $raw, $lang );
	}

	return $raw;
}

function bilimhub_get_yoast_term_meta( WP_Term $term, string $field ): string {
	$all = get_option( 'wpseo_taxonomy_meta', array() );
	if ( ! is_array( $all ) || empty( $all[ $term->taxonomy ][ $term->term_id ][ $field ] ) ) {
		return '';
	}
	return trim( (string) $all[ $term->taxonomy ][ $term->term_id ][ $field ] );
}

function bilimhub_get_catalog_seo(): ?array {
	static $seo = false;
	if ( false !== $seo ) {
		return $seo;
	}

	$ctx = bilimhub_resolve_catalog_context();
	if ( null === $ctx || ! empty( $ctx['not_found'] ) ) {
		$seo = null;
		return null;
	}

	$lang      = $ctx['lang'];
	$subject   = $ctx['subject'];
	$category  = $ctx['category'];
	$paged     = $ctx['paged'];
	$site_name = get_bloginfo( 'name' );
	$home_url  = bilimhub_home_url( $lang );

	$home_label = (string) bilimhub_get_option( 'catalog_home_label' );
	$t_suffix   = (string) bilimhub_get_option( 'catalog_tests_suffix' );
	$c_suffix   = (string) bilimhub_get_option( 'catalog_collections_suffix' );

	$per_page    = max( 1, (int) bilimhub_get_option( 'catalog_per_page', false ) ?: 12 );
	$page_tpl    = bilimhub_get_yoast_tpl( 'bh_seo_page_suffix', $lang );
	$page_suffix = ( $paged > 1 && '' !== $page_tpl )
		? str_replace( '{page}', (string) $paged, $page_tpl )
		: '';
	$total_items = 0;
	$total_pages = 1;
	$prev_url    = '';
	$next_url    = '';

	$render_tpl = static function ( string $tpl, array $vars ): string {
		return trim( str_replace( array_keys( $vars ), array_values( $vars ), $tpl ) );
	};

	if ( 'subject-tests' === $ctx['view'] ) {
		$total_items = bilimhub_count_materials( 'bh_test', $subject->term_id, null, $lang );
		$url         = bilimhub_get_subject_tests_url( $subject, $lang );
		$h1          = '' !== $t_suffix ? "{$subject->name} — {$t_suffix}" : $subject->name;
		$vars        = array(
			'{subject}' => $subject->name,
			'{site}'    => $site_name,
		);
		$term_title  = bilimhub_get_yoast_term_meta( $subject, 'wpseo_title' );
		$term_desc   = bilimhub_get_yoast_term_meta( $subject, 'wpseo_desc' );
		$title       = '' !== $term_title ? $term_title : $render_tpl( bilimhub_get_yoast_tpl( 'bh_seo_subject_tests_title', $lang ), $vars );
		$desc        = '' !== $term_desc ? $term_desc : $render_tpl( bilimhub_get_yoast_tpl( 'bh_seo_subject_tests_desc', $lang ), $vars );
		$crumbs      = array(
			array( 'name' => $home_label, 'url' => $home_url ),
			array( 'name' => $h1, 'url' => $url ),
		);
	} elseif ( 'tests-list' === $ctx['view'] && $category instanceof WP_Term ) {
		$total_items = bilimhub_count_materials( 'bh_test', $subject->term_id, $category->term_id, $lang );
		$total_pages = max( 1, (int) ceil( $total_items / $per_page ) );
		$url         = bilimhub_get_tests_list_url( $subject, $category, $paged, $lang );
		if ( $paged > 1 ) {
			$prev_url = bilimhub_get_tests_list_url( $subject, $category, $paged - 1, $lang );
		}
		if ( $paged < $total_pages ) {
			$next_url = bilimhub_get_tests_list_url( $subject, $category, $paged + 1, $lang );
		}
		$h1       = "{$category->name} — {$subject->name}";
		$cat_desc = function_exists( 'get_field' ) ? trim( (string) get_field( 'category_desc', $category ) ) : '';
		$vars     = array(
			'{category}' => $category->name,
			'{subject}'  => $subject->name,
			'{page}'     => $page_suffix,
			'{site}'     => $site_name,
			'{desc}'     => $cat_desc ? " — {$cat_desc}." : '.',
		);
		$title    = $render_tpl( bilimhub_get_yoast_tpl( 'bh_seo_tests_list_title', $lang ), $vars );
		$desc     = $render_tpl( bilimhub_get_yoast_tpl( 'bh_seo_tests_list_desc', $lang ), $vars );
		$crumbs   = array(
			array( 'name' => $home_label, 'url' => $home_url ),
			array( 'name' => '' !== $t_suffix ? "{$subject->name} — {$t_suffix}" : $subject->name, 'url' => bilimhub_get_subject_tests_url( $subject, $lang ) ),
			array( 'name' => $category->name, 'url' => $url ),
		);
	} else {
		$total_items = bilimhub_count_materials( 'bh_collection', $subject->term_id, null, $lang );
		$total_pages = max( 1, (int) ceil( $total_items / $per_page ) );
		$url         = bilimhub_get_subject_collections_url( $subject, $paged, $lang );
		if ( $paged > 1 ) {
			$prev_url = bilimhub_get_subject_collections_url( $subject, $paged - 1, $lang );
		}
		if ( $paged < $total_pages ) {
			$next_url = bilimhub_get_subject_collections_url( $subject, $paged + 1, $lang );
		}
		$h1     = '' !== $c_suffix ? "{$subject->name} — {$c_suffix}" : $subject->name;
		$vars   = array(
			'{subject}' => $subject->name,
			'{page}'    => $page_suffix,
			'{site}'    => $site_name,
		);
		$title  = $render_tpl( bilimhub_get_yoast_tpl( 'bh_seo_collections_title', $lang ), $vars );
		$desc   = $render_tpl( bilimhub_get_yoast_tpl( 'bh_seo_collections_desc', $lang ), $vars );
		$crumbs = array(
			array( 'name' => $home_label, 'url' => $home_url ),
			array( 'name' => $h1, 'url' => $url ),
		);
	}

	$seo = array(
		'lang'        => $lang,
		'locale'      => ( 'uz' === $lang ) ? 'uz_UZ' : 'ru_RU',
		'url'         => $url,
		'h1'          => $h1,
		'title'       => $title,
		'desc'        => $desc,
		'crumbs'      => $crumbs,
		'total_items' => $total_items,
		'prev_url'    => $prev_url,
		'next_url'    => $next_url,
	);

	return $seo;
}

/* Hook into Yoast SEO filters on catalog routes so there are zero duplicate tags */
add_filter(
	'wpseo_title',
	static function ( string $title ): string {
		$seo = bilimhub_get_catalog_seo();
		return $seo ? $seo['title'] : $title;
	},
	20
);

add_filter(
	'wpseo_metadesc',
	static function ( string $desc ): string {
		$seo = bilimhub_get_catalog_seo();
		return $seo ? $seo['desc'] : $desc;
	},
	20
);

add_filter(
	'wpseo_canonical',
	static function ( $canonical ) {
		$seo = bilimhub_get_catalog_seo();
		return $seo ? $seo['url'] : $canonical;
	},
	20
);

add_filter(
	'wpseo_opengraph_title',
	static function ( string $title ): string {
		$seo = bilimhub_get_catalog_seo();
		return $seo ? $seo['title'] : $title;
	},
	20
);

add_filter(
	'wpseo_opengraph_desc',
	static function ( string $desc ): string {
		$seo = bilimhub_get_catalog_seo();
		return $seo ? $seo['desc'] : $desc;
	},
	20
);

add_filter(
	'wpseo_opengraph_url',
	static function ( string $url ): string {
		$seo = bilimhub_get_catalog_seo();
		return $seo ? $seo['url'] : $url;
	},
	20
);

/* Output meta description, canonical, OG, hreflang, pagination, and JSON-LD on catalog routes */
function bilimhub_output_catalog_seo_head(): void {
	$seo = bilimhub_get_catalog_seo();
	if ( ! $seo ) {
		return;
	}

	$social   = get_option( 'wpseo_social', array() );
	$og_image = ( is_array( $social ) && ! empty( $social['og_default_image'] ) )
		? (string) $social['og_default_image']
		: home_url( '/wp-content/uploads/2026/12/og-image.png' );

	// Prevent thin-content indexing on empty categories (0 PDFs)
	if ( empty( $seo['total_items'] ) ) {
		echo '<meta name="robots" content="noindex, follow">' . "\n";
	} else {
		echo '<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">' . "\n";
	}

	echo '<meta name="description" content="' . esc_attr( $seo['desc'] ) . '">' . "\n";
	echo '<link rel="canonical" href="' . esc_url( $seo['url'] ) . '">' . "\n";

	if ( ! empty( $seo['prev_url'] ) ) {
		echo '<link rel="prev" href="' . esc_url( $seo['prev_url'] ) . '">' . "\n";
	}
	if ( ! empty( $seo['next_url'] ) ) {
		echo '<link rel="next" href="' . esc_url( $seo['next_url'] ) . '">' . "\n";
	}

	// Hreflang alternates (RU + UZ + x-default)
	$langs = bilimhub_get_language_links();
	foreach ( $langs as $item ) {
		printf(
			'<link rel="alternate" hreflang="%s" href="%s">' . "\n",
			esc_attr( $item['slug'] ),
			esc_url( $item['url'] )
		);
		if ( 'ru' === $item['slug'] ) {
			printf(
				'<link rel="alternate" hreflang="x-default" href="%s">' . "\n",
				esc_url( $item['url'] )
			);
		}
	}

	// Open Graph + Twitter (PNG 1200x630 for Google, Yandex, Telegram, Facebook)
	echo '<meta property="og:type" content="website">' . "\n";
	echo '<meta property="og:locale" content="' . esc_attr( $seo['locale'] ) . '">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $seo['title'] ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $seo['desc'] ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $seo['url'] ) . '">' . "\n";
	echo '<meta property="og:image" content="' . esc_url( $og_image ) . '">' . "\n";
	echo '<meta property="og:image:width" content="1200">' . "\n";
	echo '<meta property="og:image:height" content="630">' . "\n";
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $seo['title'] ) . '">' . "\n";
	echo '<meta name="twitter:description" content="' . esc_attr( $seo['desc'] ) . '">' . "\n";
	echo '<meta name="twitter:image" content="' . esc_url( $og_image ) . '">' . "\n";

	// JSON-LD: CollectionPage + BreadcrumbList
	$crumb_items = array();
	foreach ( $seo['crumbs'] as $i => $c ) {
		$crumb_items[] = array(
			'@type'    => 'ListItem',
			'position' => $i + 1,
			'name'     => $c['name'],
			'item'     => $c['url'],
		);
	}

	$schema = array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			array(
				'@type'       => 'CollectionPage',
				'@id'         => $seo['url'] . '#page',
				'url'         => $seo['url'],
				'name'        => $seo['h1'],
				'description' => $seo['desc'],
				'inLanguage'  => $seo['lang'],
				'isPartOf'    => array( '@id' => home_url( '/' ) . '#website' ),
				'breadcrumb'  => array( '@id' => $seo['url'] . '#breadcrumb' ),
			),
			array(
				'@type'           => 'BreadcrumbList',
				'@id'             => $seo['url'] . '#breadcrumb',
				'itemListElement' => $crumb_items,
			),
		),
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
}
add_action( 'wp_head', 'bilimhub_output_catalog_seo_head', 5 );

/* Prevent Yoast from printing conflicting canonical/description on custom catalog routes */
add_filter(
	'wpseo_frontend_presenters',
	static function ( array $presenters ): array {
		if ( ! bilimhub_get_catalog_seo() ) {
			return $presenters;
		}
		return array_filter(
			$presenters,
			static function ( $presenter ): bool {
				$class = is_object( $presenter ) ? get_class( $presenter ) : '';
				return ! preg_match( '/(Canonical|Meta_Description|Open_Graph|Twitter|Robots)/i', $class );
			}
		);
	},
	20
);

/* ==========================================================================
   3. Catalog XML Sitemap integrated into Yoast SEO (/catalog-sitemap.xml)
   ========================================================================== */

function bilimhub_add_catalog_sitemap_to_yoast_index( string $sitemap_index ): string {
	$lastmod = gmdate( 'c' );
	$sitemap_index .= "\t<sitemap>\n";
	$sitemap_index .= "\t\t<loc>" . esc_url( home_url( '/catalog-sitemap.xml' ) ) . "</loc>\n";
	$sitemap_index .= "\t\t<lastmod>" . esc_html( $lastmod ) . "</lastmod>\n";
	$sitemap_index .= "\t</sitemap>\n";
	return $sitemap_index;
}
add_filter( 'wpseo_sitemap_index', 'bilimhub_add_catalog_sitemap_to_yoast_index' );

function bilimhub_register_catalog_sitemap(): void {
	if ( isset( $GLOBALS['wpseo_sitemaps'] ) && is_object( $GLOBALS['wpseo_sitemaps'] ) ) {
		$GLOBALS['wpseo_sitemaps']->register_sitemap( 'catalog', 'bilimhub_render_catalog_sitemap' );
	}
}
add_action( 'init', 'bilimhub_register_catalog_sitemap', 30 );

function bilimhub_render_catalog_sitemap(): void {
	$urls = array();
	foreach ( array( 'ru', 'uz' ) as $lang ) {
		$subjects   = bilimhub_get_terms_sorted( 'bh_subject', $lang );
		$categories = bilimhub_get_terms_sorted( 'bh_test_category', $lang );

		foreach ( $subjects as $subject ) {
			if ( bilimhub_count_materials( 'bh_test', $subject->term_id, null, $lang ) > 0 ) {
				$urls[] = bilimhub_get_subject_tests_url( $subject, $lang );
			}
			if ( bilimhub_count_materials( 'bh_collection', $subject->term_id, null, $lang ) > 0 ) {
				$urls[] = bilimhub_get_subject_collections_url( $subject, 1, $lang );
			}
			foreach ( $categories as $cat ) {
				if ( bilimhub_count_materials( 'bh_test', $subject->term_id, $cat->term_id, $lang ) > 0 ) {
					$urls[] = bilimhub_get_tests_list_url( $subject, $cat, 1, $lang );
				}
			}
		}
	}

	$lastmod = gmdate( 'c' );
	$out     = '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
	foreach ( array_unique( $urls ) as $loc ) {
		$out .= "\t<url>\n";
		$out .= "\t\t<loc>" . esc_url( $loc ) . "</loc>\n";
		$out .= "\t\t<lastmod>" . esc_html( $lastmod ) . "</lastmod>\n";
		$out .= "\t\t<changefreq>weekly</changefreq>\n";
		$out .= "\t\t<priority>0.8</priority>\n";
		$out .= "\t</url>\n";
	}
	$out .= '</urlset>';

	if ( isset( $GLOBALS['wpseo_sitemaps'] ) && is_object( $GLOBALS['wpseo_sitemaps'] ) ) {
		$GLOBALS['wpseo_sitemaps']->set_sitemap( $out );
	}
}

/* ==========================================================================
   4. Clean robots.txt for Google & Yandex
   ========================================================================== */

function bilimhub_robots_txt( string $output, bool $public ): string {
	if ( ! $public ) {
		return $output;
	}

	$sitemap = esc_url( home_url( '/sitemap_index.xml' ) );
	return "User-agent: *\n"
		. "Disallow: /wp-admin/\n"
		. "Allow: /wp-admin/admin-ajax.php\n"
		. "Allow: /wp-content/uploads/\n"
		. "Disallow: /*?s=\n"
		. "Disallow: /uz/?s=\n"
		. "Disallow: /?s=\n"
		. "Disallow: /search/\n\n"
		. "Sitemap: {$sitemap}\n";
}
add_filter( 'robots_txt', 'bilimhub_robots_txt', 9999999, 2 );
