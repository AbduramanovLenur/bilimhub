<?php
	defined( 'ABSPATH' ) || exit;

	$ctx      = bilimhub_resolve_catalog_context();
	$lang     = $ctx['lang'];
	$subject  = $ctx['subject'];
	$category = $ctx['category'];
	$paged    = $ctx['paged'];

	$home_url     = bilimhub_home_url( $lang );
	$subject_url  = bilimhub_get_subject_tests_url( $subject, $lang );
	$home_label   = (string) bilimhub_get_option( 'catalog_home_label' );
	$suffix       = (string) bilimhub_get_option( 'catalog_tests_suffix' );
	$download_lbl = (string) bilimhub_get_option( 'catalog_download_btn' );
$preview_lbl  = (string) bilimhub_get_option( 'catalog_preview_btn' );
	$empty_text   = (string) bilimhub_get_option( 'catalog_empty_text' );
	$per_page     = max( 1, (int) bilimhub_get_option( 'catalog_per_page', false ) ?: 12 );

	$subject_crumb = '' !== $suffix ? $subject->name . ' — ' . $suffix : $subject->name;
	$page_title    = $category->name . ' — ' . $subject->name;
	$subtitle      = function_exists( 'get_field' ) ? trim( (string) get_field( 'category_desc', $category ) ) : '';
	if ( '' === $subtitle && ! empty( $category->description ) ) {
		$subtitle = $category->description;
	}

	$query_args = array(
		'post_type'      => 'bh_test',
		'post_status'    => 'publish',
		'posts_per_page' => $per_page,
		'paged'          => $paged,
		'lang'           => '',
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		),
		'tax_query'      => array(
			'relation' => 'AND',
			array(
				'taxonomy' => 'bh_subject',
				'field'    => 'term_id',
				'terms'    => bilimhub_get_all_term_translation_ids( $subject->term_id ),
			),
			array(
				'taxonomy' => 'bh_test_category',
				'field'    => 'term_id',
				'terms'    => bilimhub_get_all_term_translation_ids( $category->term_id ),
			),
		),
	);

	$tests_query = new WP_Query( $query_args );

	get_header();
?>
<section class="section section--page" aria-labelledby="page-title">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb">
			<ol class="breadcrumbs__list">
				<li class="breadcrumbs__item"><a class="breadcrumbs__link" href="<?php echo esc_url( $home_url ); ?>"><?php echo esc_html( $home_label ); ?></a></li>
				<li class="breadcrumbs__item"><a class="breadcrumbs__link" href="<?php echo esc_url( $subject_url ); ?>"><?php echo esc_html( $subject_crumb ); ?></a></li>
				<li class="breadcrumbs__item"><span class="breadcrumbs__current" aria-current="page"><?php echo esc_html( $category->name ); ?></span></li>
			</ol>
		</nav>

		<div class="section__head section__head--left">
			<h1 class="section__title" id="page-title"><?php echo esc_html( $page_title ); ?></h1>
			<?php if ( '' !== $subtitle ) : ?>
				<p class="section__subtitle"><?php echo esc_html( $subtitle ); ?></p>
			<?php endif; ?>
		</div>

		<?php if ( $tests_query->have_posts() ) : ?>
			<ul class="cards">
				<?php
				while ( $tests_query->have_posts() ) :
					$tests_query->the_post();
					$item_id = get_the_ID();
					$title   = bilimhub_get_material_title( $item_id, $lang );
					$code    = bilimhub_get_test_code( $item_id );
					$pdf     = bilimhub_get_pdf_data( $item_id, 'test_pdf', $lang );
					?>
					<li>
						<article class="card card--file">
							<div class="card__body">
								<div class="card__top">
									<span class="card__icon"><img class="card__svg" src="<?php echo esc_url( BILIMHUB_ICONS . 'pdf.svg' ); ?>" alt="" width="24" height="24" aria-hidden="true"></span>
								</div>
								<h2 class="card__title"><?php echo esc_html( $title ); ?></h2>
								<?php if ( '' !== $code ) : ?>
									<span class="card__badge"><?php echo esc_html( $code ); ?></span>
								<?php endif; ?>
								<p class="card__meta"><?php echo esc_html( $pdf['meta'] ); ?></p>
								<?php if ( '' !== $pdf['url'] ) : ?>
									<div class="card__actions">
										<button
											class="button button--outline button--block"
											type="button"
											data-js-pdf-preview
											data-pdf-url="<?php echo esc_url( $pdf['url'] ); ?>"
											data-pdf-title="<?php echo esc_attr( $title ); ?>"
											data-pdf-meta="<?php echo esc_attr( $pdf['meta'] ); ?>"
											aria-label="<?php echo esc_attr( trim( $preview_lbl . ' ' . $title ) ); ?>"
										>
											<img class="button__icon" src="<?php echo esc_url( BILIMHUB_ICONS . 'eye.svg' ); ?>" alt="" width="24" height="24" aria-hidden="true">
											<?php echo esc_html( $preview_lbl ); ?>
										</button>
										<a class="button button--primary button--block" href="<?php echo esc_url( $pdf['url'] ); ?>" download aria-label="<?php echo esc_attr( trim( $download_lbl . ' ' . $title ) ); ?>">
											<img class="button__icon" src="<?php echo esc_url( BILIMHUB_ICONS . 'download.svg' ); ?>" alt="" width="24" height="24" aria-hidden="true">
											<?php echo esc_html( $download_lbl ); ?>
										</a>
									</div>
								<?php endif; ?>
							</div>
						</article>
					</li>
				<?php endwhile; ?>
				<?php wp_reset_postdata(); ?>
			</ul>

			<?php
			get_template_part(
				'template-parts/components/pagination',
				null,
				array(
					'current'     => $paged,
					'total'       => (int) $tests_query->max_num_pages,
					'url_builder' => static function ( int $p ) use ( $subject, $category, $lang ): string {
						return bilimhub_get_tests_list_url( $subject, $category, $p, $lang );
					},
				)
			);
			?>
		<?php else : ?>
			<p class="section__subtitle"><?php echo esc_html( $empty_text ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_template_part( 'template-parts/components/pdf-modal' );
get_footer();
