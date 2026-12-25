<?php
defined( 'ABSPATH' ) || exit;

function bilimhub_register_materials(): void {
	register_post_type(
		'bh_test',
		array(
			'labels'              => array(
				'name'               => 'Тесты (PDF)',
				'singular_name'      => 'Тест',
				'menu_name'          => 'Тесты (PDF)',
				'add_new'            => 'Добавить тест',
				'add_new_item'       => 'Добавить новый тест',
				'new_item'           => 'Новый тест',
				'edit_item'          => 'Редактировать тест',
				'view_item'          => 'Просмотреть тест',
				'all_items'          => 'Все тесты',
				'search_items'       => 'Искать тесты',
				'not_found'          => 'Тесты не найдены',
				'not_found_in_trash' => 'В корзине тестов нет',
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => true,
			'has_archive'         => false,
			'rewrite'             => false,
			'menu_position'       => 20,
			'menu_icon'           => 'dashicons-media-document',
			'supports'            => array( 'title', 'page-attributes' ),
		)
	);

	register_post_type(
		'bh_collection',
		array(
			'labels'              => array(
				'name'               => 'Сборники (PDF)',
				'singular_name'      => 'Сборник',
				'menu_name'          => 'Сборники (PDF)',
				'add_new'            => 'Добавить сборник',
				'add_new_item'       => 'Добавить новый сборник',
				'new_item'           => 'Новый сборник',
				'edit_item'          => 'Редактировать сборник',
				'view_item'          => 'Просмотреть сборник',
				'all_items'          => 'Все сборники',
				'search_items'       => 'Искать сборники',
				'not_found'          => 'Сборники не найдены',
				'not_found_in_trash' => 'В корзине сборников нет',
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => true,
			'has_archive'         => false,
			'rewrite'             => false,
			'menu_position'       => 21,
			'menu_icon'           => 'dashicons-book-alt',
			'supports'            => array( 'title', 'page-attributes' ),
		)
	);

	register_taxonomy(
		'bh_subject',
		array( 'bh_test', 'bh_collection' ),
		array(
			'labels'             => array(
				'name'              => 'Предметы',
				'singular_name'     => 'Предмет',
				'search_items'      => 'Искать предметы',
				'all_items'         => 'Все предметы',
				'edit_item'         => 'Редактировать предмет',
				'update_item'       => 'Обновить предмет',
				'add_new_item'      => 'Добавить предмет',
				'new_item_name'     => 'Название нового предмета',
				'menu_name'         => 'Предметы',
			),
			'hierarchical'       => true,
			'public'             => false,
			'publicly_queryable' => false,
			'show_ui'            => true,
			'show_admin_column'  => true,
			'show_in_nav_menus'  => false,
			'show_in_rest'       => true,
			'rewrite'            => false,
			'query_var'          => false,
		)
	);

	register_taxonomy(
		'bh_test_category',
		array( 'bh_test' ),
		array(
			'labels'             => array(
				'name'              => 'Категории тестов',
				'singular_name'     => 'Категория теста',
				'search_items'      => 'Искать категории',
				'all_items'         => 'Все категории тестов',
				'edit_item'         => 'Редактировать категорию',
				'update_item'       => 'Обновить категорию',
				'add_new_item'      => 'Добавить категорию',
				'new_item_name'     => 'Название новой категории',
				'menu_name'         => 'Категории тестов',
			),
			'hierarchical'       => true,
			'public'             => false,
			'publicly_queryable' => false,
			'show_ui'            => true,
			'show_admin_column'  => true,
			'show_in_nav_menus'  => false,
			'show_in_rest'       => true,
			'rewrite'            => false,
			'query_var'          => false,
		)
	);

	register_taxonomy(
		'bh_collection_category',
		array( 'bh_collection' ),
		array(
			'labels'             => array(
				'name'              => 'Категории сборников',
				'singular_name'     => 'Категория сборника',
				'search_items'      => 'Искать категории',
				'all_items'         => 'Все категории сборников',
				'edit_item'         => 'Редактировать категорию',
				'update_item'       => 'Обновить категорию',
				'add_new_item'      => 'Добавить категорию',
				'new_item_name'     => 'Название новой категории',
				'menu_name'         => 'Категории сборников',
			),
			'hierarchical'       => true,
			'public'             => false,
			'publicly_queryable' => false,
			'show_ui'            => true,
			'show_admin_column'  => true,
			'show_in_nav_menus'  => false,
			'show_in_rest'       => true,
			'rewrite'            => false,
			'query_var'          => false,
		)
	);
}
add_action( 'init', 'bilimhub_register_materials' );

function bilimhub_pll_taxonomies( array $taxonomies, bool $is_settings ): array {
	$taxonomies['bh_subject']             = 'bh_subject';
	$taxonomies['bh_test_category']       = 'bh_test_category';
	$taxonomies['bh_collection_category'] = 'bh_collection_category';
	return $taxonomies;
}
add_filter( 'pll_get_taxonomies', 'bilimhub_pll_taxonomies', 10, 2 );

function bilimhub_get_all_term_translation_ids( int $term_id ): array {
	if ( function_exists( 'pll_get_term_translations' ) ) {
		$translations = pll_get_term_translations( $term_id );
		if ( is_array( $translations ) && ! empty( $translations ) ) {
			return array_values( array_unique( array_map( 'intval', $translations ) ) );
		}
	}

	return array( $term_id );
}

function bilimhub_pll_sync_admin_lang(): void {
	if ( ! is_admin() || ! function_exists( 'PLL' ) ) {
		return;
	}

	$pll = PLL();
	if ( ! is_object( $pll ) || ! method_exists( $pll, 'set_current_language' ) ) {
		return;
	}

	$pagenow   = $GLOBALS['pagenow'] ?? '';
	$post_type = isset( $_GET['post_type'] ) ? sanitize_key( wp_unslash( $_GET['post_type'] ) ) : '';
	$taxonomy  = isset( $_GET['taxonomy'] ) ? sanitize_key( wp_unslash( $_GET['taxonomy'] ) ) : '';
	$post_id   = isset( $_GET['post'] ) ? (int) $_GET['post'] : 0;

	$target_cpts = array( 'bh_test', 'bh_collection' );
	$target_taxs = array( 'bh_subject', 'bh_test_category', 'bh_collection_category' );

	$is_target = (
		( 'post-new.php' === $pagenow && in_array( $post_type, $target_cpts, true ) ) ||
		( 'post.php' === $pagenow && $post_id > 0 && in_array( get_post_type( $post_id ), $target_cpts, true ) ) ||
		( in_array( $pagenow, array( 'edit-tags.php', 'term.php' ), true ) && in_array( $taxonomy, $target_taxs, true ) )
	);

	if ( $is_target ) {
		if ( isset( $pll->model->cache ) && method_exists( $pll->model->cache, 'clean' ) ) {
			$pll->model->cache->clean( 'post_types' );
			$pll->model->cache->clean( 'taxonomies' );
		}
		$pll->set_current_language();
	}
}
add_action( 'init', 'bilimhub_pll_sync_admin_lang', 20 );

function bilimhub_register_material_fields(): void {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_bh_subject_fields',
			'title'    => 'Настройки предмета',
			'fields'   => array(
				array(
					'key'           => 'field_bh_subject_icon',
					'label'         => 'Иконка предмета (SVG)',
					'name'          => 'subject_icon',
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'thumbnail',
					'library'       => 'all',
				),
				array(
					'key'           => 'field_bh_subject_order',
					'label'         => 'Порядок сортировки',
					'name'          => 'subject_order',
					'type'          => 'number',
					'default_value' => 10,
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'taxonomy',
						'operator' => '==',
						'value'    => 'bh_subject',
					),
				),
			),
		)
	);

	acf_add_local_field_group(
		array(
			'key'      => 'group_bh_test_category_fields',
			'title'    => 'Настройки категории тестов',
			'fields'   => array(
				array(
					'key'           => 'field_bh_category_icon',
					'label'         => 'Иконка категории (SVG)',
					'name'          => 'category_icon',
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'thumbnail',
					'library'       => 'all',
				),
				array(
					'key'         => 'field_bh_category_desc',
					'label'       => 'Краткое описание',
					'name'        => 'category_desc',
					'type'        => 'textarea',
					'rows'        => 2,
					'placeholder' => 'Все блоки экзамена в одном файле (обязательные + профильные)',
				),
				array(
					'key'           => 'field_bh_category_order',
					'label'         => 'Порядок сортировки',
					'name'          => 'category_order',
					'type'          => 'number',
					'default_value' => 10,
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'taxonomy',
						'operator' => '==',
						'value'    => 'bh_test_category',
					),
				),
				array(
					array(
						'param'    => 'taxonomy',
						'operator' => '==',
						'value'    => 'bh_collection_category',
					),
				),
			),
		)
	);

	acf_add_local_field_group(
		array(
			'key'      => 'group_bh_test_fields',
			'title'    => 'Данные и PDF-файл теста',
			'fields'   => array(
				array(
					'key'         => 'field_bh_test_title_uz',
					'label'       => 'Заголовок (UZ)',
					'name'        => 'title_uz',
					'type'        => 'text',
					'placeholder' => 'Например: DTM varianti — Matematika va Fizika (RU)',
					'instructions' => 'Отображается на узбекской версии сайта (/uz/). Основной заголовок выше используется для RU.',
				),
				array(
					'key'           => 'field_bh_test_pdf',
					'label'         => 'PDF-файл',
					'name'          => 'test_pdf',
					'type'          => 'file',
					'required'      => 1,
					'return_format' => 'id',
					'mime_types'    => 'pdf',
					'instructions'  => 'Загрузите PDF-файл теста. Размер файла отобразится на сайте автоматически.',
					'wrapper'       => array( 'width' => '65' ),
				),
				array(
					'key'          => 'field_bh_test_code',
					'label'        => 'Код / бейдж варианта',
					'name'         => 'test_code',
					'type'         => 'text',
					'placeholder'  => 'Например: #7f3a9c (необязательно)',
					'instructions' => 'Если оставить пустым, сгенерируется автоматически.',
					'wrapper'      => array( 'width' => '35' ),
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'bh_test',
					),
				),
			),
			'position' => 'acf_after_title',
		)
	);

	acf_add_local_field_group(
		array(
			'key'      => 'group_bh_collection_fields',
			'title'    => 'Данные и PDF-файл сборника',
			'fields'   => array(
				array(
					'key'         => 'field_bh_collection_title_uz',
					'label'       => 'Заголовок (UZ)',
					'name'        => 'title_uz',
					'type'        => 'text',
					'placeholder' => 'Например: DTM savollari — Matematika (UZ)',
					'instructions' => 'Отображается на узбекской версии сайта (/uz/). Основной заголовок выше используется для RU.',
				),
				array(
					'key'           => 'field_bh_collection_pdf',
					'label'         => 'PDF-файл',
					'name'          => 'collection_pdf',
					'type'          => 'file',
					'required'      => 1,
					'return_format' => 'id',
					'mime_types'    => 'pdf',
					'instructions'  => 'Загрузите PDF-файл сборника. Размер файла отобразится на сайте автоматически.',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'bh_collection',
					),
				),
			),
			'position' => 'acf_after_title',
		)
	);
}
add_action( 'acf/init', 'bilimhub_register_material_fields' );

/* Admin columns & filters for convenient publishing */
function bilimhub_test_admin_columns( array $columns ): array {
	$new = array();
	foreach ( $columns as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'title' === $key ) {
			$new['bh_pdf']  = 'PDF-файл';
			$new['bh_code'] = 'Код';
		}
	}
	return $new;
}
add_filter( 'manage_bh_test_posts_columns', 'bilimhub_test_admin_columns' );

function bilimhub_collection_admin_columns( array $columns ): array {
	$new = array();
	foreach ( $columns as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'title' === $key ) {
			$new['bh_pdf'] = 'PDF-файл';
		}
	}
	return $new;
}
add_filter( 'manage_bh_collection_posts_columns', 'bilimhub_collection_admin_columns' );

function bilimhub_material_admin_column_content( string $column, int $post_id ): void {
	$post_type = get_post_type( $post_id );

	if ( 'bh_pdf' === $column ) {
		$field_name = ( 'bh_test' === $post_type ) ? 'test_pdf' : 'collection_pdf';
		$pdf_id     = function_exists( 'get_field' ) ? (int) get_field( $field_name, $post_id ) : 0;
		if ( $pdf_id ) {
			$url  = wp_get_attachment_url( $pdf_id );
			$path = get_attached_file( $pdf_id );
			$size = ( $path && file_exists( $path ) ) ? bilimhub_format_file_size( (int) filesize( $path ), 'ru' ) : '';
			printf(
				'<a href="%s" target="_blank" rel="noopener">PDF</a>%s',
				esc_url( (string) $url ),
				$size ? ' · ' . esc_html( $size ) : ''
			);
		} else {
			echo '—';
		}
	} elseif ( 'bh_code' === $column ) {
		echo esc_html( bilimhub_get_test_code( $post_id ) );
	}
}
add_action( 'manage_bh_test_posts_custom_column', 'bilimhub_material_admin_column_content', 10, 2 );
add_action( 'manage_bh_collection_posts_custom_column', 'bilimhub_material_admin_column_content', 10, 2 );

function bilimhub_admin_taxonomy_filters( string $post_type ): void {
	if ( ! in_array( $post_type, array( 'bh_test', 'bh_collection' ), true ) ) {
		return;
	}

	$taxonomies = ( 'bh_test' === $post_type )
		? array( 'bh_subject' => 'Все предметы', 'bh_test_category' => 'Все категории' )
		: array( 'bh_subject' => 'Все предметы', 'bh_collection_category' => 'Все категории' );

	foreach ( $taxonomies as $tax => $all_label ) {
		$selected = isset( $_GET[ $tax ] ) ? sanitize_text_field( wp_unslash( $_GET[ $tax ] ) ) : '';
		wp_dropdown_categories(
			array(
				'show_option_all' => $all_label,
				'taxonomy'        => $tax,
				'name'            => $tax,
				'orderby'         => 'name',
				'selected'        => $selected,
				'value_field'     => 'slug',
				'show_count'      => true,
				'hide_empty'      => false,
			)
		);
	}
}
add_action( 'restrict_manage_posts', 'bilimhub_admin_taxonomy_filters' );

/* Helpers for querying subjects, categories, counts, and PDF info */
function bilimhub_get_material_title( int $post_id, ?string $lang = null ): string {
	$lang = $lang ?: bilimhub_get_lang();

	if ( 'uz' === $lang && function_exists( 'get_field' ) ) {
		$uz = trim( (string) get_field( 'title_uz', $post_id ) );
		if ( '' !== $uz ) {
			return $uz;
		}
	}

	return (string) get_the_title( $post_id );
}

function bilimhub_get_test_code( int $post_id ): string {
	$code = function_exists( 'get_field' ) ? trim( (string) get_field( 'test_code', $post_id ) ) : '';
	if ( ! empty( $code ) ) {
		return ( '#' === $code[0] ) ? $code : '#' . $code;
	}

	return '#' . substr( md5( 'bh_test_' . $post_id ), 0, 6 );
}

function bilimhub_get_pdf_data( int $post_id, string $field_name, ?string $lang = null ): array {
	$pdf_id = function_exists( 'get_field' ) ? (int) get_field( $field_name, $post_id ) : 0;
	if ( ! $pdf_id ) {
		return array(
			'url'  => '',
			'size' => '',
			'meta' => 'PDF',
		);
	}

	$url  = (string) wp_get_attachment_url( $pdf_id );
	$path = get_attached_file( $pdf_id );
	$size = '';
	if ( $path && file_exists( $path ) ) {
		$size = bilimhub_format_file_size( (int) filesize( $path ), $lang );
		$url  = add_query_arg( 'v', (string) filemtime( $path ), $url );
	}
	$meta = $size ? 'PDF · ' . $size : 'PDF';

	return array(
		'url'  => $url,
		'size' => $size,
		'meta' => $meta,
	);
}

function bilimhub_get_terms_sorted( string $taxonomy, ?string $lang = null ): array {
	$lang = $lang ?: bilimhub_get_lang();

	$args = array(
		'taxonomy'   => $taxonomy,
		'hide_empty' => false,
		'orderby'    => 'name',
		'order'      => 'ASC',
	);

	if ( function_exists( 'pll_current_language' ) ) {
		$args['lang'] = $lang;
	}

	$terms = get_terms( $args );
	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return array();
	}

	if ( function_exists( 'pll_get_term_language' ) ) {
		$terms = array_values(
			array_filter(
				$terms,
				static function ( WP_Term $term ) use ( $lang ): bool {
					return pll_get_term_language( $term->term_id ) === $lang;
				}
			)
		);
	}

	$order_field = ( 'bh_subject' === $taxonomy ) ? 'subject_order' : 'category_order';

	usort(
		$terms,
		static function ( WP_Term $a, WP_Term $b ) use ( $order_field ): int {
			$oa = function_exists( 'get_field' ) ? (int) get_field( $order_field, $a ) : 10;
			$ob = function_exists( 'get_field' ) ? (int) get_field( $order_field, $b ) : 10;
			if ( 0 === $oa ) {
				$oa = 10;
			}
			if ( 0 === $ob ) {
				$ob = 10;
			}
			if ( $oa !== $ob ) {
				return $oa <=> $ob;
			}
			return strcmp( $a->name, $b->name );
		}
	);

	return $terms;
}

function bilimhub_count_materials( string $post_type, ?int $subject_term_id = null, ?int $category_term_id = null, ?string $lang = null ): int {
	$tax_query = array();
	if ( $subject_term_id ) {
		$tax_query[] = array(
			'taxonomy' => 'bh_subject',
			'field'    => 'term_id',
			'terms'    => bilimhub_get_all_term_translation_ids( $subject_term_id ),
		);
	}
	if ( $category_term_id ) {
		$tax_query[] = array(
			'taxonomy' => 'bh_test_category',
			'field'    => 'term_id',
			'terms'    => bilimhub_get_all_term_translation_ids( $category_term_id ),
		);
	}

	$args = array(
		'post_type'              => $post_type,
		'post_status'            => 'publish',
		'posts_per_page'         => 1,
		'fields'                 => 'ids',
		'lang'                   => '',
		'no_found_rows'          => false,
		'update_post_meta_cache' => false,
		'update_post_term_cache' => false,
	);

	if ( ! empty( $tax_query ) ) {
		$args['tax_query'] = $tax_query;
	}

	$query = new WP_Query( $args );
	return (int) $query->found_posts;
}

function bilimhub_get_term_icon_url( WP_Term $term, string $field_name, string $fallback_icon = 'folder.svg' ): string {
	$icon_id = function_exists( 'get_field' ) ? (int) get_field( $field_name, $term ) : 0;
	if ( $icon_id ) {
		$url = wp_get_attachment_image_url( $icon_id, 'full' );
		if ( $url ) {
			return (string) $url;
		}
	}

	return BILIMHUB_ICONS . $fallback_icon;
}

/* URL builders */
function bilimhub_get_subject_tests_url( WP_Term $subject, ?string $lang = null ): string {
	$base = trailingslashit( bilimhub_home_url( $lang ) );
	return $base . 'tests/' . rawurlencode( $subject->slug ) . '/';
}

function bilimhub_get_tests_list_url( WP_Term $subject, WP_Term $category, int $paged = 1, ?string $lang = null ): string {
	$base = trailingslashit( bilimhub_home_url( $lang ) );
	$url  = $base . 'tests/' . rawurlencode( $subject->slug ) . '/' . rawurlencode( $category->slug ) . '/';
	if ( $paged > 1 ) {
		$url .= 'page/' . $paged . '/';
	}
	return $url;
}

function bilimhub_get_subject_collections_url( WP_Term $subject, int $paged = 1, ?string $lang = null ): string {
	$base = trailingslashit( bilimhub_home_url( $lang ) );
	$url  = $base . 'collections/' . rawurlencode( $subject->slug ) . '/';
	if ( $paged > 1 ) {
		$url .= 'page/' . $paged . '/';
	}
	return $url;
}

/* Custom Rewrite Rules & Routing */
function bilimhub_add_rewrite_rules(): void {
	add_rewrite_rule(
		'^(?:(ru|uz)/)?tests/([^/]+)/([^/]+)/page/([0-9]+)/?$',
		'index.php?bh_view=tests-list&bh_lang=$matches[1]&bh_subject_slug=$matches[2]&bh_cat_slug=$matches[3]&bh_paged=$matches[4]',
		'top'
	);
	add_rewrite_rule(
		'^(?:(ru|uz)/)?tests/([^/]+)/([^/]+)/?$',
		'index.php?bh_view=tests-list&bh_lang=$matches[1]&bh_subject_slug=$matches[2]&bh_cat_slug=$matches[3]&bh_paged=1',
		'top'
	);
	add_rewrite_rule(
		'^(?:(ru|uz)/)?tests/([^/]+)/?$',
		'index.php?bh_view=subject-tests&bh_lang=$matches[1]&bh_subject_slug=$matches[2]',
		'top'
	);
	add_rewrite_rule(
		'^(?:(ru|uz)/)?collections/([^/]+)/page/([0-9]+)/?$',
		'index.php?bh_view=subject-collections&bh_lang=$matches[1]&bh_subject_slug=$matches[2]&bh_paged=$matches[3]',
		'top'
	);
	add_rewrite_rule(
		'^(?:(ru|uz)/)?collections/([^/]+)/?$',
		'index.php?bh_view=subject-collections&bh_lang=$matches[1]&bh_subject_slug=$matches[2]&bh_paged=1',
		'top'
	);
}
add_action( 'init', 'bilimhub_add_rewrite_rules', 20 );

function bilimhub_query_vars( array $vars ): array {
	$vars[] = 'bh_view';
	$vars[] = 'bh_lang';
	$vars[] = 'bh_subject_slug';
	$vars[] = 'bh_cat_slug';
	$vars[] = 'bh_paged';
	return $vars;
}
add_filter( 'query_vars', 'bilimhub_query_vars' );

function bilimhub_resolve_catalog_context(): ?array {
	static $cached = false;
	if ( false !== $cached ) {
		return $cached;
	}

	$view = (string) get_query_var( 'bh_view' );
	if ( empty( $view ) ) {
		$cached = null;
		return null;
	}

	$lang         = bilimhub_get_lang();
	$subject_slug = sanitize_title( (string) get_query_var( 'bh_subject_slug' ) );
	$cat_slug     = sanitize_title( (string) get_query_var( 'bh_cat_slug' ) );
	$paged        = max( 1, (int) get_query_var( 'bh_paged', 1 ) );

	$subject = null;
	if ( $subject_slug ) {
		$terms = get_terms(
			array(
				'taxonomy'   => 'bh_subject',
				'slug'       => $subject_slug,
				'hide_empty' => false,
				'lang'       => $lang,
				'number'     => 1,
			)
		);
		if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
			$subject = $terms[0];
		}
	}

	if ( ! $subject instanceof WP_Term ) {
		$cached = array( 'not_found' => true );
		return $cached;
	}

	$category = null;
	if ( 'tests-list' === $view ) {
		if ( $cat_slug ) {
			$terms = get_terms(
				array(
					'taxonomy'   => 'bh_test_category',
					'slug'       => $cat_slug,
					'hide_empty' => false,
					'lang'       => $lang,
					'number'     => 1,
				)
			);
			if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
				$category = $terms[0];
			}
		}

		if ( ! $category instanceof WP_Term ) {
			$cached = array( 'not_found' => true );
			return $cached;
		}
	}

	$cached = array(
		'view'     => $view,
		'lang'     => $lang,
		'subject'  => $subject,
		'category' => $category,
		'paged'    => $paged,
	);

	return $cached;
}

function bilimhub_sync_pll_on_catalog_route(): void {
	$qv_lang = get_query_var( 'bh_lang' );
	if ( ! empty( $qv_lang ) && function_exists( 'PLL' ) && isset( PLL()->curlang ) ) {
		$lang_obj = PLL()->model->get_language( $qv_lang );
		if ( $lang_obj ) {
			PLL()->curlang = $lang_obj;
		}
	}
}
add_action( 'wp', 'bilimhub_sync_pll_on_catalog_route', 1 );

function bilimhub_catalog_template_include( string $template ): string {
	$ctx = bilimhub_resolve_catalog_context();
	if ( null === $ctx ) {
		return $template;
	}

	if ( ! empty( $ctx['not_found'] ) ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		$not_found = locate_template( '404.php' );
		return $not_found ?: $template;
	}

	$file = get_template_directory() . '/template-parts/pages/' . $ctx['view'] . '.php';
	if ( file_exists( $file ) ) {
		status_header( 200 );
		return $file;
	}

	return $template;
}
add_filter( 'template_include', 'bilimhub_catalog_template_include', 99 );

function bilimhub_catalog_document_title( string $title ): string {
	if ( function_exists( 'bilimhub_get_catalog_seo' ) ) {
		$seo = bilimhub_get_catalog_seo();
		if ( $seo && '' !== $seo['title'] ) {
			return $seo['title'];
		}
	}

	$ctx = bilimhub_resolve_catalog_context();
	if ( null === $ctx || ! empty( $ctx['not_found'] ) ) {
		return $title;
	}

	$site_name = get_bloginfo( 'name' );
	$subject   = $ctx['subject'];

	if ( 'subject-tests' === $ctx['view'] ) {
		$suffix = (string) bilimhub_get_option( 'catalog_tests_suffix' );
		$label  = '' !== $suffix ? "{$subject->name} — {$suffix}" : $subject->name;
		return "{$label} | {$site_name}";
	}

	if ( 'tests-list' === $ctx['view'] && $ctx['category'] instanceof WP_Term ) {
		return "{$ctx['category']->name} — {$subject->name} | {$site_name}";
	}

	if ( 'subject-collections' === $ctx['view'] ) {
		$suffix = (string) bilimhub_get_option( 'catalog_collections_suffix' );
		$label  = '' !== $suffix ? "{$subject->name} — {$suffix}" : $subject->name;
		return "{$label} | {$site_name}";
	}

	return $title;
}
add_filter( 'pre_get_document_title', 'bilimhub_catalog_document_title', 20 );

/* Language switcher that also translates custom catalog URLs */
function bilimhub_get_language_links(): array {
	$current = bilimhub_get_lang();
	$ctx     = bilimhub_resolve_catalog_context();

	$labels = array(
		'ru' => array(
			'code' => 'RU',
			'name' => 'Русский',
		),
		'uz' => array(
			'code' => 'UZ',
			'name' => 'O‘zbekcha',
		),
	);

	$result = array();

	if ( is_search() ) {
		$q    = (string) get_search_query( false );
		$type = function_exists( 'bilimhub_get_search_type' ) ? bilimhub_get_search_type() : 'all';
		foreach ( array( 'ru', 'uz' ) as $slug ) {
			$result[] = array(
				'slug'    => $slug,
				'code'    => $labels[ $slug ]['code'],
				'name'    => $labels[ $slug ]['name'],
				'url'     => bilimhub_get_search_url( $q, $type, 1, $slug ),
				'current' => ( $slug === $current ),
			);
		}
		return $result;
	}

	if ( null !== $ctx && empty( $ctx['not_found'] ) ) {
		foreach ( array( 'ru', 'uz' ) as $slug ) {
			$url = bilimhub_home_url( $slug );

			$tr_subject_id = function_exists( 'pll_get_term' ) ? (int) pll_get_term( $ctx['subject']->term_id, $slug ) : 0;
			$tr_subject    = $tr_subject_id ? get_term( $tr_subject_id, 'bh_subject' ) : null;

			if ( $tr_subject instanceof WP_Term ) {
				if ( 'subject-tests' === $ctx['view'] ) {
					$url = bilimhub_get_subject_tests_url( $tr_subject, $slug );
				} elseif ( 'subject-collections' === $ctx['view'] ) {
					$url = bilimhub_get_subject_collections_url( $tr_subject, 1, $slug );
				} elseif ( 'tests-list' === $ctx['view'] && $ctx['category'] instanceof WP_Term ) {
					$tr_cat_id = function_exists( 'pll_get_term' ) ? (int) pll_get_term( $ctx['category']->term_id, $slug ) : 0;
					$tr_cat    = $tr_cat_id ? get_term( $tr_cat_id, 'bh_test_category' ) : null;
					$url       = ( $tr_cat instanceof WP_Term )
						? bilimhub_get_tests_list_url( $tr_subject, $tr_cat, 1, $slug )
						: bilimhub_get_subject_tests_url( $tr_subject, $slug );
				}
			}

			$result[] = array(
				'slug'    => $slug,
				'code'    => $labels[ $slug ]['code'],
				'name'    => $labels[ $slug ]['name'],
				'url'     => $url,
				'current' => ( $slug === $current ),
			);
		}
		return $result;
	}

	if ( function_exists( 'pll_the_languages' ) ) {
		$pll_langs = pll_the_languages( array( 'raw' => 1 ) );
		if ( is_array( $pll_langs ) ) {
			foreach ( $pll_langs as $item ) {
				$slug = strtolower( (string) ( $item['slug'] ?? '' ) );
				if ( ! isset( $labels[ $slug ] ) ) {
					continue;
				}
				$result[] = array(
					'slug'    => $slug,
					'code'    => $labels[ $slug ]['code'],
					'name'    => $labels[ $slug ]['name'],
					'url'     => (string) ( $item['url'] ?? bilimhub_home_url( $slug ) ),
					'current' => ! empty( $item['current_lang'] ),
				);
			}
		}
	}

	if ( empty( $result ) ) {
		foreach ( array( 'ru', 'uz' ) as $slug ) {
			$result[] = array(
				'slug'    => $slug,
				'code'    => $labels[ $slug ]['code'],
				'name'    => $labels[ $slug ]['name'],
				'url'     => bilimhub_home_url( $slug ),
				'current' => ( $slug === $current ),
			);
		}
	}

	return $result;
}
