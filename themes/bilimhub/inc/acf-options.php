<?php
defined( 'ABSPATH' ) || exit;

function bilimhub_get_lang(): string {
	$qv_lang = get_query_var( 'bh_lang' );
	if ( in_array( $qv_lang, array( 'ru', 'uz' ), true ) ) {
		return $qv_lang;
	}

	if ( function_exists( 'pll_current_language' ) ) {
		$lang = pll_current_language( 'slug' );
		if ( in_array( $lang, array( 'ru', 'uz' ), true ) ) {
			return $lang;
		}
	}

	return 'ru';
}

function bilimhub_get_option( string $field, bool $localized = true ) {
	if ( ! function_exists( 'get_field' ) ) {
		return null;
	}

	$key = $localized ? $field . '_' . bilimhub_get_lang() : $field;

	return get_field( $key, 'option' );
}

function bilimhub_home_url( ?string $lang = null ): string {
	$lang = $lang ?: bilimhub_get_lang();

	if ( function_exists( 'pll_home_url' ) ) {
		return trailingslashit( (string) pll_home_url( $lang ) );
	}

	$base = untrailingslashit( (string) get_option( 'home' ) );
	return ( 'uz' === $lang ) ? $base . '/uz/' : $base . '/';
}

function bilimhub_pluralize( int $count, string $type, ?string $lang = null ): string {
	$lang = $lang ?: bilimhub_get_lang();

	if ( 'uz' === $lang ) {
		$map = array(
			'test'       => 'ta test',
			'collection' => 'ta to‘plam',
			'subject'    => 'ta fan',
			'pdf'        => 'PDF',
		);
		$suffix = $map[ $type ] ?? '';
		return trim( $count . ' ' . $suffix );
	}

	if ( 'pdf' === $type ) {
		return $count . ' PDF';
	}

	$forms = array(
		'test'       => array( 'тест', 'теста', 'тестов' ),
		'collection' => array( 'сборник', 'сборника', 'сборников' ),
		'subject'    => array( 'предмет', 'предмета', 'предметов' ),
	);

	if ( ! isset( $forms[ $type ] ) ) {
		return (string) $count;
	}

	$n   = abs( $count ) % 100;
	$n1  = $n % 10;
	$set = $forms[ $type ];

	if ( $n > 10 && $n < 20 ) {
		$word = $set[2];
	} elseif ( $n1 > 1 && $n1 < 5 ) {
		$word = $set[1];
	} elseif ( 1 === $n1 ) {
		$word = $set[0];
	} else {
		$word = $set[2];
	}

	return $count . ' ' . $word;
}

function bilimhub_format_file_size( int $bytes, ?string $lang = null ): string {
	if ( $bytes <= 0 ) {
		return '';
	}

	$lang = $lang ?: bilimhub_get_lang();

	if ( $bytes >= 1048576 ) {
		$val  = number_format( $bytes / 1048576, 1, ',', '' );
		$unit = ( 'uz' === $lang ) ? 'MB' : 'МБ';
		return $val . ' ' . $unit;
	}

	$val  = (string) max( 1, (int) round( $bytes / 1024 ) );
	$unit = ( 'uz' === $lang ) ? 'KB' : 'КБ';
	return $val . ' ' . $unit;
}

function bilimhub_register_options_page(): void {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}

	acf_add_options_page(
		array(
			'page_title' => 'Настройки сайта',
			'menu_title' => 'Настройки сайта',
			'menu_slug'  => 'site-settings',
			'capability' => 'edit_posts',
			'icon_url'   => 'dashicons-admin-generic',
			'position'   => 2,
			'post_id'    => 'option',
			'redirect'   => false,
		)
	);
}
add_action( 'acf/init', 'bilimhub_register_options_page' );

function bilimhub_register_options_fields(): void {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_bilimhub_site_settings',
			'title'    => 'Глобальные настройки BilimHub',
			'fields'   => array(
				array(
					'key'   => 'field_bh_tab_header',
					'label' => 'Header',
					'type'  => 'tab',
				),
				array(
					'key'           => 'field_bh_header_logo',
					'label'         => 'Логотип (общий для всех языков)',
					'name'          => 'header_logo',
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
					'library'       => 'all',
				),
				array(
					'key'          => 'field_bh_header_nav',
					'label'        => 'Пункты меню',
					'name'         => 'header_nav',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => 'Добавить пункт меню',
					'sub_fields'   => array(
						array(
							'key'      => 'field_bh_header_nav_label_ru',
							'label'    => 'Название (RU)',
							'name'     => 'label_ru',
							'type'     => 'text',
							'required' => 1,
							'wrapper'  => array( 'width' => '50' ),
						),
						array(
							'key'      => 'field_bh_header_nav_label_uz',
							'label'    => 'Название (UZ)',
							'name'     => 'label_uz',
							'type'     => 'text',
							'required' => 1,
							'wrapper'  => array( 'width' => '50' ),
						),
						array(
							'key'         => 'field_bh_header_nav_url_ru',
							'label'       => 'Ссылка (RU)',
							'name'        => 'url_ru',
							'type'        => 'text',
							'required'    => 1,
							'placeholder' => '#tests или /#tests',
							'wrapper'     => array( 'width' => '50' ),
						),
						array(
							'key'         => 'field_bh_header_nav_url_uz',
							'label'       => 'Ссылка (UZ)',
							'name'        => 'url_uz',
							'type'        => 'text',
							'required'    => 1,
							'placeholder' => '#tests или /uz/#tests',
							'wrapper'     => array( 'width' => '50' ),
						),
					),
				),
				array(
					'key'         => 'field_bh_header_search_label_ru',
					'label'       => 'Кнопка «Поиск» в шапке (RU)',
					'name'        => 'header_search_label_ru',
					'type'        => 'text',
					'placeholder' => 'Поиск',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_header_search_label_uz',
					'label'       => 'Кнопка «Поиск» в шапке (UZ)',
					'name'        => 'header_search_label_uz',
					'type'        => 'text',
					'placeholder' => 'Qidiruv',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'   => 'field_bh_tab_footer',
					'label' => 'Footer',
					'type'  => 'tab',
				),
				array(
					'key'     => 'field_bh_footer_desc_ru',
					'label'   => 'Описание в подвале (RU)',
					'name'    => 'footer_desc_ru',
					'type'    => 'textarea',
					'rows'    => 3,
					'wrapper' => array( 'width' => '50' ),
				),
				array(
					'key'     => 'field_bh_footer_desc_uz',
					'label'   => 'Описание в подвале (UZ)',
					'name'    => 'footer_desc_uz',
					'type'    => 'textarea',
					'rows'    => 3,
					'wrapper' => array( 'width' => '50' ),
				),
				array(
					'key'          => 'field_bh_footer_links',
					'label'        => 'Ссылки в подвале',
					'name'         => 'footer_links',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => 'Добавить ссылку',
					'sub_fields'   => array(
						array(
							'key'      => 'field_bh_footer_link_label_ru',
							'label'    => 'Текст (RU)',
							'name'     => 'label_ru',
							'type'     => 'text',
							'required' => 1,
							'wrapper'  => array( 'width' => '50' ),
						),
						array(
							'key'      => 'field_bh_footer_link_label_uz',
							'label'    => 'Текст (UZ)',
							'name'     => 'label_uz',
							'type'     => 'text',
							'required' => 1,
							'wrapper'  => array( 'width' => '50' ),
						),
						array(
							'key'      => 'field_bh_footer_link_url_ru',
							'label'    => 'Ссылка (RU)',
							'name'     => 'url_ru',
							'type'     => 'text',
							'required' => 1,
							'wrapper'  => array( 'width' => '50' ),
						),
						array(
							'key'      => 'field_bh_footer_link_url_uz',
							'label'    => 'Ссылка (UZ)',
							'name'     => 'url_uz',
							'type'     => 'text',
							'required' => 1,
							'wrapper'  => array( 'width' => '50' ),
						),
					),
				),
				array(
					'key'         => 'field_bh_site_copyright_ru',
					'label'       => 'Копирайт (RU)',
					'name'        => 'site_copyright_ru',
					'type'        => 'text',
					'placeholder' => '© 2026 BilimHub',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_site_copyright_uz',
					'label'       => 'Копирайт (UZ)',
					'name'        => 'site_copyright_uz',
					'type'        => 'text',
					'placeholder' => '© 2026 BilimHub',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_footer_privacy_label_ru',
					'label'       => 'Политика конфиденциальности: текст (RU)',
					'name'        => 'footer_privacy_label_ru',
					'type'        => 'text',
					'placeholder' => 'Политика конфиденциальности',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_footer_privacy_label_uz',
					'label'       => 'Политика конфиденциальности: текст (UZ)',
					'name'        => 'footer_privacy_label_uz',
					'type'        => 'text',
					'placeholder' => 'Maxfiylik siyosati',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_footer_privacy_url_ru',
					'label'       => 'Политика конфиденциальности: ссылка (RU)',
					'name'        => 'footer_privacy_url_ru',
					'type'        => 'text',
					'placeholder' => '/privacy-policy/',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_footer_privacy_url_uz',
					'label'       => 'Политика конфиденциальности: ссылка (UZ)',
					'name'        => 'footer_privacy_url_uz',
					'type'        => 'text',
					'placeholder' => '/uz/privacy-policy/',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'   => 'field_bh_tab_catalog',
					'label' => 'Каталог (Тесты и Сборники)',
					'type'  => 'tab',
				),
				array(
					'key'         => 'field_bh_catalog_home_label_ru',
					'label'       => 'Хлебные крошки: «Главная» (RU)',
					'name'        => 'catalog_home_label_ru',
					'type'        => 'text',
					'placeholder' => 'Главная',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_catalog_home_label_uz',
					'label'       => 'Хлебные крошки: «Главная» (UZ)',
					'name'        => 'catalog_home_label_uz',
					'type'        => 'text',
					'placeholder' => 'Bosh sahifa',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_catalog_tests_suffix_ru',
					'label'       => 'Суффикс «тесты» в заголовке предмета (RU)',
					'name'        => 'catalog_tests_suffix_ru',
					'type'        => 'text',
					'placeholder' => 'тесты',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_catalog_tests_suffix_uz',
					'label'       => 'Суффикс «тесты» в заголовке предмета (UZ)',
					'name'        => 'catalog_tests_suffix_uz',
					'type'        => 'text',
					'placeholder' => 'testlar',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_catalog_collections_suffix_ru',
					'label'       => 'Суффикс «сборники» в заголовке предмета (RU)',
					'name'        => 'catalog_collections_suffix_ru',
					'type'        => 'text',
					'placeholder' => 'сборники',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_catalog_collections_suffix_uz',
					'label'       => 'Суффикс «сборники» в заголовке предмета (UZ)',
					'name'        => 'catalog_collections_suffix_uz',
					'type'        => 'text',
					'placeholder' => 'to‘plamlar',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_catalog_tests_subtitle_ru',
					'label'       => 'Подзаголовок страницы категорий тестов (RU)',
					'name'        => 'catalog_tests_subtitle_ru',
					'type'        => 'text',
					'placeholder' => 'Выберите нужную категорию тестов в формате PDF.',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_catalog_tests_subtitle_uz',
					'label'       => 'Подзаголовок страницы категорий тестов (UZ)',
					'name'        => 'catalog_tests_subtitle_uz',
					'type'        => 'text',
					'placeholder' => 'PDF formatidagi kerakli test toifasini tanlang.',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_catalog_collections_subtitle_ru',
					'label'       => 'Подзаголовок страницы сборников (RU)',
					'name'        => 'catalog_collections_subtitle_ru',
					'type'        => 'text',
					'placeholder' => 'Выберите сборник и скачайте PDF бесплатно и без регистрации.',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_catalog_collections_subtitle_uz',
					'label'       => 'Подзаголовок страницы сборников (UZ)',
					'name'        => 'catalog_collections_subtitle_uz',
					'type'        => 'text',
					'placeholder' => 'To‘plamni tanlang va PDF-ni bepul yuklab oling.',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_catalog_download_btn_ru',
					'label'       => 'Кнопка «Скачать» (RU)',
					'name'        => 'catalog_download_btn_ru',
					'type'        => 'text',
					'placeholder' => 'Скачать',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_catalog_download_btn_uz',
					'label'       => 'Кнопка «Скачать» (UZ)',
					'name'        => 'catalog_download_btn_uz',
					'type'        => 'text',
					'placeholder' => 'Yuklab olish',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_catalog_preview_btn_ru',
					'label'       => 'Кнопка «Предпросмотр» (RU)',
					'name'        => 'catalog_preview_btn_ru',
					'type'        => 'text',
					'placeholder' => 'Предпросмотр',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_catalog_preview_btn_uz',
					'label'       => 'Кнопка «Предпросмотр» (UZ)',
					'name'        => 'catalog_preview_btn_uz',
					'type'        => 'text',
					'placeholder' => 'Ko‘rib chiqish',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_catalog_open_tab_btn_ru',
					'label'       => 'Модалка PDF: «Открыть PDF» (RU)',
					'name'        => 'catalog_open_tab_btn_ru',
					'type'        => 'text',
					'placeholder' => 'Открыть PDF',
					'wrapper'     => array( 'width' => '25' ),
				),
				array(
					'key'         => 'field_bh_catalog_open_tab_btn_uz',
					'label'       => 'Модалка PDF: «Открыть PDF» (UZ)',
					'name'        => 'catalog_open_tab_btn_uz',
					'type'        => 'text',
					'placeholder' => 'PDF-ni ochish',
					'wrapper'     => array( 'width' => '25' ),
				),
				array(
					'key'         => 'field_bh_catalog_close_btn_ru',
					'label'       => 'Модалка PDF: «Закрыть» (RU)',
					'name'        => 'catalog_close_btn_ru',
					'type'        => 'text',
					'placeholder' => 'Закрыть',
					'wrapper'     => array( 'width' => '25' ),
				),
				array(
					'key'         => 'field_bh_catalog_close_btn_uz',
					'label'       => 'Модалка PDF: «Закрыть» (UZ)',
					'name'        => 'catalog_close_btn_uz',
					'type'        => 'text',
					'placeholder' => 'Yopish',
					'wrapper'     => array( 'width' => '25' ),
				),
				array(
					'key'         => 'field_bh_catalog_prev_label_ru',
					'label'       => 'Пагинация «Назад» (RU)',
					'name'        => 'catalog_prev_label_ru',
					'type'        => 'text',
					'placeholder' => 'Назад',
					'wrapper'     => array( 'width' => '25' ),
				),
				array(
					'key'         => 'field_bh_catalog_prev_label_uz',
					'label'       => 'Пагинация «Назад» (UZ)',
					'name'        => 'catalog_prev_label_uz',
					'type'        => 'text',
					'placeholder' => 'Orqaga',
					'wrapper'     => array( 'width' => '25' ),
				),
				array(
					'key'         => 'field_bh_catalog_next_label_ru',
					'label'       => 'Пагинация «Вперёд» (RU)',
					'name'        => 'catalog_next_label_ru',
					'type'        => 'text',
					'placeholder' => 'Вперёд',
					'wrapper'     => array( 'width' => '25' ),
				),
				array(
					'key'         => 'field_bh_catalog_next_label_uz',
					'label'       => 'Пагинация «Вперёд» (UZ)',
					'name'        => 'catalog_next_label_uz',
					'type'        => 'text',
					'placeholder' => 'Oldinga',
					'wrapper'     => array( 'width' => '25' ),
				),
				array(
					'key'         => 'field_bh_catalog_empty_text_ru',
					'label'       => 'Текст при пустом списке (RU)',
					'name'        => 'catalog_empty_text_ru',
					'type'        => 'text',
					'placeholder' => 'Материалы скоро появятся.',
					'wrapper'     => array( 'width' => '40' ),
				),
				array(
					'key'         => 'field_bh_catalog_empty_text_uz',
					'label'       => 'Текст при пустом списке (UZ)',
					'name'        => 'catalog_empty_text_uz',
					'type'        => 'text',
					'placeholder' => 'Materiallar tez orada qo‘shiladi.',
					'wrapper'     => array( 'width' => '40' ),
				),
				array(
					'key'           => 'field_bh_catalog_per_page',
					'label'         => 'PDF на странице',
					'name'          => 'catalog_per_page',
					'type'          => 'number',
					'default_value' => 12,
					'min'           => 4,
					'max'           => 60,
					'wrapper'       => array( 'width' => '20' ),
				),
				array(
					'key'   => 'field_bh_tab_search',
					'label' => 'Поиск',
					'type'  => 'tab',
				),
				array(
					'key'         => 'field_bh_search_page_title_ru',
					'label'       => 'Заголовок страницы поиска (RU)',
					'name'        => 'search_page_title_ru',
					'type'        => 'text',
					'placeholder' => 'Поиск тестов и сборников',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_search_page_title_uz',
					'label'       => 'Заголовок страницы поиска (UZ)',
					'name'        => 'search_page_title_uz',
					'type'        => 'text',
					'placeholder' => 'Test va to‘plamlarni qidirish',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_search_subtitle_ru',
					'label'       => 'Подзаголовок (RU)',
					'name'        => 'search_subtitle_ru',
					'type'        => 'text',
					'placeholder' => 'Ищите по предмету, номеру теста (например, 2049388) или названию сборника.',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_search_subtitle_uz',
					'label'       => 'Подзаголовок (UZ)',
					'name'        => 'search_subtitle_uz',
					'type'        => 'text',
					'placeholder' => 'Fan nomi, test raqami (masalan, 2049388) yoki kategoriya bo‘yicha qidiring.',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_search_placeholder_ru',
					'label'       => 'Плейсхолдер поля поиска (RU)',
					'name'        => 'search_placeholder_ru',
					'type'        => 'text',
					'placeholder' => 'Например: Математика, 2049388, Физика...',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_search_placeholder_uz',
					'label'       => 'Плейсхолдер поля поиска (UZ)',
					'name'        => 'search_placeholder_uz',
					'type'        => 'text',
					'placeholder' => 'Masalan: Matematika, 2049388, Fizika...',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_search_btn_text_ru',
					'label'       => 'Кнопка «Найти» (RU)',
					'name'        => 'search_btn_text_ru',
					'type'        => 'text',
					'placeholder' => 'Найти',
					'wrapper'     => array( 'width' => '25' ),
				),
				array(
					'key'         => 'field_bh_search_btn_text_uz',
					'label'       => 'Кнопка «Найти» (UZ)',
					'name'        => 'search_btn_text_uz',
					'type'        => 'text',
					'placeholder' => 'Qidirish',
					'wrapper'     => array( 'width' => '25' ),
				),
				array(
					'key'         => 'field_bh_search_chips_label_ru',
					'label'       => 'Подпись «Популярные запросы:» (RU)',
					'name'        => 'search_chips_label_ru',
					'type'        => 'text',
					'placeholder' => 'Популярные запросы:',
					'wrapper'     => array( 'width' => '25' ),
				),
				array(
					'key'         => 'field_bh_search_chips_label_uz',
					'label'       => 'Подпись «Популярные запросы:» (UZ)',
					'name'        => 'search_chips_label_uz',
					'type'        => 'text',
					'placeholder' => 'Tez qidiruv:',
					'wrapper'     => array( 'width' => '25' ),
				),
				array(
					'key'          => 'field_bh_search_quick_chips_ru',
					'label'        => 'Популярные запросы (RU)',
					'name'         => 'search_quick_chips_ru',
					'type'         => 'text',
					'instructions' => 'Укажите через запятую.',
					'placeholder'  => 'Математика, Физика, Английский язык, Русский язык, История, Биология, Химия',
					'wrapper'      => array( 'width' => '50' ),
				),
				array(
					'key'          => 'field_bh_search_quick_chips_uz',
					'label'        => 'Популярные запросы (UZ)',
					'name'         => 'search_quick_chips_uz',
					'type'         => 'text',
					'instructions' => 'Vergul bilan ajratib yozing.',
					'placeholder'  => 'Matematika, Fizika, Ingliz tili, Rus tili, Tarix, Biologiya, Kimyo',
					'wrapper'      => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_search_filter_all_ru',
					'label'       => 'Фильтр «Все» (RU)',
					'name'        => 'search_filter_all_ru',
					'type'        => 'text',
					'placeholder' => 'Все',
					'wrapper'     => array( 'width' => '16' ),
				),
				array(
					'key'         => 'field_bh_search_filter_all_uz',
					'label'       => 'Фильтр «Все» (UZ)',
					'name'        => 'search_filter_all_uz',
					'type'        => 'text',
					'placeholder' => 'Barchasi',
					'wrapper'     => array( 'width' => '16' ),
				),
				array(
					'key'         => 'field_bh_search_filter_test_ru',
					'label'       => 'Фильтр «Тесты» (RU)',
					'name'        => 'search_filter_test_ru',
					'type'        => 'text',
					'placeholder' => 'Тесты',
					'wrapper'     => array( 'width' => '17' ),
				),
				array(
					'key'         => 'field_bh_search_filter_test_uz',
					'label'       => 'Фильтр «Тесты» (UZ)',
					'name'        => 'search_filter_test_uz',
					'type'        => 'text',
					'placeholder' => 'Testlar',
					'wrapper'     => array( 'width' => '17' ),
				),
				array(
					'key'         => 'field_bh_search_filter_collection_ru',
					'label'       => 'Фильтр «Сборники» (RU)',
					'name'        => 'search_filter_collection_ru',
					'type'        => 'text',
					'placeholder' => 'Сборники',
					'wrapper'     => array( 'width' => '17' ),
				),
				array(
					'key'         => 'field_bh_search_filter_collection_uz',
					'label'       => 'Фильтр «Сборники» (UZ)',
					'name'        => 'search_filter_collection_uz',
					'type'        => 'text',
					'placeholder' => 'To‘plamlar',
					'wrapper'     => array( 'width' => '17' ),
				),
				array(
					'key'         => 'field_bh_search_badge_test_ru',
					'label'       => 'Бейдж карточки «Тест» (RU)',
					'name'        => 'search_badge_test_ru',
					'type'        => 'text',
					'placeholder' => 'Тест',
					'wrapper'     => array( 'width' => '25' ),
				),
				array(
					'key'         => 'field_bh_search_badge_test_uz',
					'label'       => 'Бейдж карточки «Тест» (UZ)',
					'name'        => 'search_badge_test_uz',
					'type'        => 'text',
					'placeholder' => 'Test',
					'wrapper'     => array( 'width' => '25' ),
				),
				array(
					'key'         => 'field_bh_search_badge_collection_ru',
					'label'       => 'Бейдж карточки «Сборник» (RU)',
					'name'        => 'search_badge_collection_ru',
					'type'        => 'text',
					'placeholder' => 'Сборник',
					'wrapper'     => array( 'width' => '25' ),
				),
				array(
					'key'         => 'field_bh_search_badge_collection_uz',
					'label'       => 'Бейдж карточки «Сборник» (UZ)',
					'name'        => 'search_badge_collection_uz',
					'type'        => 'text',
					'placeholder' => 'To‘plam',
					'wrapper'     => array( 'width' => '25' ),
				),
				array(
					'key'         => 'field_bh_search_empty_title_ru',
					'label'       => 'Пустой результат: заголовок (RU)',
					'name'        => 'search_empty_title_ru',
					'type'        => 'text',
					'placeholder' => 'Ничего не найдено',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_search_empty_title_uz',
					'label'       => 'Пустой результат: заголовок (UZ)',
					'name'        => 'search_empty_title_uz',
					'type'        => 'text',
					'placeholder' => 'Hech narsa topilmadi',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_search_empty_desc_ru',
					'label'       => 'Пустой результат: описание (RU)',
					'name'        => 'search_empty_desc_ru',
					'type'        => 'textarea',
					'rows'        => 2,
					'placeholder' => 'По вашему запросу подходящих PDF не найдено. Попробуйте изменить запрос или выбрать предмет на главной.',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_search_empty_desc_uz',
					'label'       => 'Пустой результат: описание (UZ)',
					'name'        => 'search_empty_desc_uz',
					'type'        => 'textarea',
					'rows'        => 2,
					'placeholder' => 'So‘rovingiz bo‘yicha mos PDF topilmadi. Boshqa so‘z yoki test raqamini kiritib ko‘ring.',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_search_empty_btn_ru',
					'label'       => 'Пустой результат: кнопка (RU)',
					'name'        => 'search_empty_btn_ru',
					'type'        => 'text',
					'placeholder' => 'Перейти на главную',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_search_empty_btn_uz',
					'label'       => 'Пустой результат: кнопка (UZ)',
					'name'        => 'search_empty_btn_uz',
					'type'        => 'text',
					'placeholder' => 'Bosh sahifaga o‘tish',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'          => 'field_bh_search_summary_tpl_ru',
					'label'        => 'Шаблон строки «Найдено» (RU)',
					'name'         => 'search_summary_tpl_ru',
					'type'         => 'text',
					'instructions' => 'Используйте {query} и {count}.',
					'placeholder'  => 'Найдено по запросу «{query}»: {count}',
					'wrapper'      => array( 'width' => '50' ),
				),
				array(
					'key'          => 'field_bh_search_summary_tpl_uz',
					'label'        => 'Шаблон строки «Найдено» (UZ)',
					'name'         => 'search_summary_tpl_uz',
					'type'         => 'text',
					'instructions' => '{query} va {count} dan foydalaning.',
					'placeholder'  => '«{query}» bo‘yicha topildi: {count}',
					'wrapper'      => array( 'width' => '50' ),
				),
				array(
					'key'   => 'field_bh_tab_404',
					'label' => 'Страница 404',
					'type'  => 'tab',
				),
				array(
					'key'         => 'field_bh_notfound_title_ru',
					'label'       => 'Заголовок 404 (RU)',
					'name'        => 'notfound_title_ru',
					'type'        => 'text',
					'placeholder' => 'Страница не найдена',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_notfound_title_uz',
					'label'       => 'Заголовок 404 (UZ)',
					'name'        => 'notfound_title_uz',
					'type'        => 'text',
					'placeholder' => 'Sahifa topilmadi',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_notfound_subtitle_ru',
					'label'       => 'Подзаголовок 404 (RU)',
					'name'        => 'notfound_subtitle_ru',
					'type'        => 'text',
					'placeholder' => 'Запрошенная страница не существует или была перемещена.',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_notfound_subtitle_uz',
					'label'       => 'Подзаголовок 404 (UZ)',
					'name'        => 'notfound_subtitle_uz',
					'type'        => 'text',
					'placeholder' => 'So‘ralgan sahifa mavjud emas yoki ko‘chirilgan.',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_notfound_btn_label_ru',
					'label'       => 'Кнопка 404 (RU)',
					'name'        => 'notfound_btn_label_ru',
					'type'        => 'text',
					'placeholder' => 'Вернуться на главную',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'         => 'field_bh_notfound_btn_label_uz',
					'label'       => 'Кнопка 404 (UZ)',
					'name'        => 'notfound_btn_label_uz',
					'type'        => 'text',
					'placeholder' => 'Bosh sahifaga qaytish',
					'wrapper'     => array( 'width' => '50' ),
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'options_page',
						'operator' => '==',
						'value'    => 'site-settings',
					),
				),
			),
		)
	);
}
add_action( 'acf/init', 'bilimhub_register_options_fields' );
