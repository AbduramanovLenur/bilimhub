<?php
defined( 'ABSPATH' ) || exit;

function bilimhub_get_search_url( string $query = '', string $type = 'all', int $paged = 1, ?string $lang = null ): string {
	$base = trailingslashit( bilimhub_home_url( $lang ) );
	$args = array( 's' => $query );

	if ( in_array( $type, array( 'test', 'collection' ), true ) ) {
		$args['type'] = $type;
	}
	if ( $paged > 1 ) {
		$args['paged'] = $paged;
	}

	return add_query_arg( $args, $base );
}

function bilimhub_get_search_type(): string {
	$raw = isset( $_GET['type'] ) ? sanitize_key( wp_unslash( $_GET['type'] ) ) : 'all';
	return in_array( $raw, array( 'all', 'test', 'collection' ), true ) ? $raw : 'all';
}

function bilimhub_is_material_search( WP_Query $query ): bool {
	return ! is_admin() && $query->is_main_query() && $query->is_search();
}

function bilimhub_search_pre_get_posts( WP_Query $query ): void {
	if ( ! bilimhub_is_material_search( $query ) ) {
		return;
	}

	$type = bilimhub_get_search_type();
	if ( 'test' === $type ) {
		$post_types = array( 'bh_test' );
	} elseif ( 'collection' === $type ) {
		$post_types = array( 'bh_collection' );
	} else {
		$post_types = array( 'bh_test', 'bh_collection' );
	}

	$per_page = max( 1, (int) bilimhub_get_option( 'catalog_per_page', false ) ?: 12 );

	$query->set( 'post_type', $post_types );
	$query->set( 'post_status', 'publish' );
	$query->set( 'posts_per_page', $per_page );
	$query->set( 'lang', '' );
	$query->set( 'tax_query', array() );
	if ( isset( $query->tax_query ) && is_object( $query->tax_query ) ) {
		$query->tax_query = new WP_Tax_Query( array() );
	}
	$query->set(
		'orderby',
		array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		)
	);
}
add_action( 'pre_get_posts', 'bilimhub_search_pre_get_posts', 99 );

function bilimhub_search_posts_join( string $join, WP_Query $query ): string {
	if ( ! bilimhub_is_material_search( $query ) ) {
		return $join;
	}

	$search = trim( (string) $query->get( 's' ) );
	if ( '' === $search ) {
		return $join;
	}

	global $wpdb;

	$join .= " LEFT JOIN {$wpdb->postmeta} AS bh_pm ON ({$wpdb->posts}.ID = bh_pm.post_id AND bh_pm.meta_key IN ('title_uz', 'test_code'))";
	$join .= " LEFT JOIN {$wpdb->term_relationships} AS bh_tr ON ({$wpdb->posts}.ID = bh_tr.object_id)";
	$join .= " LEFT JOIN {$wpdb->term_taxonomy} AS bh_tt ON (bh_tr.term_taxonomy_id = bh_tt.term_taxonomy_id AND bh_tt.taxonomy IN ('bh_subject', 'bh_test_category', 'bh_collection_category'))";
	$join .= " LEFT JOIN {$wpdb->terms} AS bh_t ON (bh_tt.term_id = bh_t.term_id)";

	return $join;
}
add_filter( 'posts_join', 'bilimhub_search_posts_join', 10, 2 );

function bilimhub_search_posts_where( string $search_sql, WP_Query $query ): string {
	if ( ! bilimhub_is_material_search( $query ) ) {
		return $search_sql;
	}

	$raw = trim( (string) $query->get( 's' ) );
	if ( '' === $raw ) {
		// Empty search page: show no posts until user enters a query
		return ' AND 1=0 ';
	}

	global $wpdb;

	$terms = preg_split( '/\s+/u', $raw, -1, PREG_SPLIT_NO_EMPTY );
	if ( empty( $terms ) ) {
		return ' AND 1=0 ';
	}

	$clauses = array();
	foreach ( array_slice( $terms, 0, 8 ) as $term ) {
		$clean = ltrim( $term, '#' );
		$like  = '%' . $wpdb->esc_like( $clean ) . '%';
		$clauses[] = $wpdb->prepare(
			"({$wpdb->posts}.post_title LIKE %s OR bh_pm.meta_value LIKE %s OR bh_t.name LIKE %s)",
			$like,
			$like,
			$like
		);
	}

	return ' AND (' . implode( ' AND ', $clauses ) . ') ';
}
add_filter( 'posts_search', 'bilimhub_search_posts_where', 10, 2 );

function bilimhub_search_posts_distinct( string $distinct, WP_Query $query ): string {
	if ( ! bilimhub_is_material_search( $query ) ) {
		return $distinct;
	}

	return 'DISTINCT';
}
add_filter( 'posts_distinct', 'bilimhub_search_posts_distinct', 10, 2 );

/* SEO title & robots for search page */
add_filter(
	'pre_get_document_title',
	static function ( string $title ): string {
		if ( ! is_search() ) {
			return $title;
		}
		$lang      = bilimhub_get_lang();
		$q         = trim( (string) get_search_query( false ) );
		$site_name = get_bloginfo( 'name' );

		if ( 'uz' === $lang ) {
			return ( '' !== $q )
				? "Qidiruv: «{$q}» | {$site_name}"
				: "Test va to‘plamlarni qidirish | {$site_name}";
		}

		return ( '' !== $q )
			? "Поиск: «{$q}» | {$site_name}"
			: "Поиск тестов и сборников | {$site_name}";
	},
	25
);

add_filter(
	'wpseo_robots',
	static function ( string $robots ): string {
		if ( is_search() ) {
			return 'noindex, follow';
		}
		return $robots;
	},
	20
);
