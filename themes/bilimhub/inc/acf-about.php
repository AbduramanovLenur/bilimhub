<?php
defined( 'ABSPATH' ) || exit;

function bilimhub_register_about_fields(): void {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'            => 'group_bilimhub_about',
			'title'          => 'Контент страницы «О проекте»',
			'fields'         => array(
				array(
					'key'   => 'field_bh_about_page_tab_hero',
					'label' => 'Hero и миссия',
					'type'  => 'tab',
				),
				array(
					'key'         => 'field_bh_about_page_badge',
					'label'       => 'Бейдж над заголовком',
					'name'        => 'about_page_badge',
					'type'        => 'text',
					'placeholder' => 'Образовательная платформа',
				),
				array(
					'key'      => 'field_bh_about_page_title',
					'label'    => 'Заголовок (первая часть)',
					'name'     => 'about_page_title',
					'type'     => 'text',
					'required' => 1,
					'wrapper'  => array( 'width' => '55' ),
				),
				array(
					'key'     => 'field_bh_about_page_title_accent',
					'label'   => 'Заголовок (акцентная часть)',
					'name'    => 'about_page_title_accent',
					'type'    => 'text',
					'wrapper' => array( 'width' => '45' ),
				),
				array(
					'key'      => 'field_bh_about_page_lead',
					'label'    => 'Вводный абзац',
					'name'     => 'about_page_lead',
					'type'     => 'textarea',
					'rows'     => 3,
					'required' => 1,
				),
				array(
					'key'   => 'field_bh_about_page_mission_text',
					'label' => 'Дополнительный текст о миссии',
					'name'  => 'about_page_mission_text',
					'type'  => 'textarea',
					'rows'  => 3,
				),
				array(
					'key'     => 'field_bh_about_stat_subjects_label',
					'label'   => 'Подпись счётчика «предметов»',
					'name'    => 'about_stat_subjects_label',
					'type'    => 'text',
					'wrapper' => array( 'width' => '33' ),
				),
				array(
					'key'     => 'field_bh_about_stat_tests_label',
					'label'   => 'Подпись счётчика «PDF-тестов»',
					'name'    => 'about_stat_tests_label',
					'type'    => 'text',
					'wrapper' => array( 'width' => '33' ),
				),
				array(
					'key'     => 'field_bh_about_stat_collections_label',
					'label'   => 'Подпись счётчика «сборников»',
					'name'    => 'about_stat_collections_label',
					'type'    => 'text',
					'wrapper' => array( 'width' => '34' ),
				),

				array(
					'key'   => 'field_bh_about_page_tab_features',
					'label' => 'Что внутри',
					'type'  => 'tab',
				),
				array(
					'key'      => 'field_bh_about_features_title',
					'label'    => 'Заголовок секции',
					'name'     => 'about_features_title',
					'type'     => 'text',
					'required' => 1,
				),
				array(
					'key'   => 'field_bh_about_features_subtitle',
					'label' => 'Подзаголовок секции',
					'name'  => 'about_features_subtitle',
					'type'  => 'textarea',
					'rows'  => 2,
				),
				array(
					'key'          => 'field_bh_about_features_items',
					'label'        => 'Карточки возможностей',
					'name'         => 'about_features_items',
					'type'         => 'repeater',
					'min'          => 1,
					'max'          => 6,
					'layout'       => 'block',
					'button_label' => 'Добавить карточку',
					'sub_fields'   => array(
						array(
							'key'           => 'field_bh_about_feat_icon',
							'label'         => 'Иконка',
							'name'          => 'icon',
							'type'          => 'image',
							'return_format' => 'id',
							'preview_size'  => 'thumbnail',
							'wrapper'       => array( 'width' => '25' ),
						),
						array(
							'key'      => 'field_bh_about_feat_title',
							'label'    => 'Заголовок',
							'name'     => 'title',
							'type'     => 'text',
							'required' => 1,
							'wrapper'  => array( 'width' => '75' ),
						),
						array(
							'key'      => 'field_bh_about_feat_text',
							'label'    => 'Описание',
							'name'     => 'text',
							'type'     => 'textarea',
							'rows'     => 3,
							'required' => 1,
						),
					),
				),

				array(
					'key'   => 'field_bh_about_page_tab_guide',
					'label' => 'Как готовиться',
					'type'  => 'tab',
				),
				array(
					'key'      => 'field_bh_about_guide_title',
					'label'    => 'Заголовок секции',
					'name'     => 'about_guide_title',
					'type'     => 'text',
					'required' => 1,
				),
				array(
					'key'   => 'field_bh_about_guide_subtitle',
					'label' => 'Подзаголовок секции',
					'name'  => 'about_guide_subtitle',
					'type'  => 'textarea',
					'rows'  => 2,
				),
				array(
					'key'          => 'field_bh_about_guide_steps',
					'label'        => 'Шаги подготовки',
					'name'         => 'about_guide_steps',
					'type'         => 'repeater',
					'min'          => 1,
					'max'          => 6,
					'layout'       => 'block',
					'button_label' => 'Добавить шаг',
					'sub_fields'   => array(
						array(
							'key'         => 'field_bh_about_step_num',
							'label'       => 'Номер',
							'name'        => 'num',
							'type'        => 'text',
							'placeholder' => '01',
							'wrapper'     => array( 'width' => '20' ),
						),
						array(
							'key'      => 'field_bh_about_step_title',
							'label'    => 'Заголовок шага',
							'name'     => 'title',
							'type'     => 'text',
							'required' => 1,
							'wrapper'  => array( 'width' => '80' ),
						),
						array(
							'key'      => 'field_bh_about_step_text',
							'label'    => 'Описание шага',
							'name'     => 'text',
							'type'     => 'textarea',
							'rows'     => 3,
							'required' => 1,
						),
					),
				),

				array(
					'key'   => 'field_bh_about_page_tab_contact',
					'label' => 'Контакты и правообладателям',
					'type'  => 'tab',
				),
				array(
					'key'      => 'field_bh_about_contact_title',
					'label'    => 'Заголовок блока',
					'name'     => 'about_contact_title',
					'type'     => 'text',
					'required' => 1,
				),
				array(
					'key'      => 'field_bh_about_contact_text',
					'label'    => 'Текст (образовательная миссия и правообладателям)',
					'name'     => 'about_contact_text',
					'type'     => 'textarea',
					'rows'     => 4,
					'required' => 1,
				),
				array(
					'key'     => 'field_bh_about_contact_email_label',
					'label'   => 'Подпись перед email',
					'name'    => 'about_contact_email_label',
					'type'    => 'text',
					'wrapper' => array( 'width' => '50' ),
				),
				array(
					'key'     => 'field_bh_about_contact_email',
					'label'   => 'Контактный email',
					'name'    => 'about_contact_email',
					'type'    => 'email',
					'wrapper' => array( 'width' => '50' ),
				),
				array(
					'key'     => 'field_bh_about_primary_btn_label',
					'label'   => 'Основная кнопка — текст',
					'name'    => 'about_primary_btn_label',
					'type'    => 'text',
					'wrapper' => array( 'width' => '50' ),
				),
				array(
					'key'     => 'field_bh_about_primary_btn_url',
					'label'   => 'Основная кнопка — ссылка',
					'name'    => 'about_primary_btn_url',
					'type'    => 'text',
					'wrapper' => array( 'width' => '50' ),
				),
			),
			'location'       => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'template-about.php',
					),
				),
			),
			'hide_on_screen' => array(
				'the_content',
			),
			'active'         => true,
		)
	);
}
add_action( 'acf/init', 'bilimhub_register_about_fields' );
