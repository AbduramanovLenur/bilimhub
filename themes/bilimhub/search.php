<?php
defined( 'ABSPATH' ) || exit;

global $wp_query;

$lang       = bilimhub_get_lang();
$home_url   = bilimhub_home_url( $lang );
$query_str  = trim( (string) get_search_query( false ) );
$type       = bilimhub_get_search_type();
$paged      = max( 1, (int) get_query_var( 'paged', 1 ) );
$found      = ( '' !== $query_str ) ? (int) $wp_query->found_posts : 0;

$home_label   = (string) bilimhub_get_option( 'catalog_home_label' );
$download_lbl = (string) bilimhub_get_option( 'catalog_download_btn' );
$preview_lbl  = (string) bilimhub_get_option( 'catalog_preview_btn' );

$page_title  = (string) bilimhub_get_option( 'search_page_title' );
$subtitle    = (string) bilimhub_get_option( 'search_subtitle' );
$placeholder = (string) bilimhub_get_option( 'search_placeholder' );
$btn_text    = (string) bilimhub_get_option( 'search_btn_text' );
$chips_label = (string) bilimhub_get_option( 'search_chips_label' );

$filter_labels = array(
	'all'        => (string) bilimhub_get_option( 'search_filter_all' ),
	'test'       => (string) bilimhub_get_option( 'search_filter_test' ),
	'collection' => (string) bilimhub_get_option( 'search_filter_collection' ),
);

$chips_raw   = trim( (string) bilimhub_get_option( 'search_quick_chips' ) );
$quick_chips = '' !== $chips_raw
	? array_values( array_filter( array_map( 'trim', explode( ',', $chips_raw ) ) ) )
	: array();

$type_badge_test = (string) bilimhub_get_option( 'search_badge_test' );
$type_badge_col  = (string) bilimhub_get_option( 'search_badge_collection' );

$empty_title = (string) bilimhub_get_option( 'search_empty_title' );
$empty_desc  = (string) bilimhub_get_option( 'search_empty_desc' );
$empty_btn   = (string) bilimhub_get_option( 'search_empty_btn' );
$summary_tpl = (string) bilimhub_get_option( 'search_summary_tpl' );

get_header();
?>
<section class="section section--page" aria-labelledby="page-title">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb">
			<ol class="breadcrumbs__list">
				<li class="breadcrumbs__item"><a class="breadcrumbs__link" href="<?php echo esc_url( $home_url ); ?>"><?php echo esc_html( $home_label ); ?></a></li>
				<li class="breadcrumbs__item"><span class="breadcrumbs__current" aria-current="page"><?php echo esc_html( $page_title ); ?></span></li>
			</ol>
		</nav>

		<div class="section__head section__head--left">
			<h1 class="section__title" id="page-title"><?php echo esc_html( $page_title ); ?></h1>
			<?php if ( '' !== $subtitle ) : ?>
				<p class="section__subtitle"><?php echo esc_html( $subtitle ); ?></p>
			<?php endif; ?>
		</div>

		<form class="search-bar" role="search" method="get" action="<?php echo esc_url( $home_url ); ?>">
			<div class="search-bar__field">
				<img class="search-bar__icon" src="<?php echo esc_url( BILIMHUB_ICONS . 'search.svg' ); ?>" alt="" width="20" height="20" aria-hidden="true">
				<input
					class="search-bar__input"
					type="search"
					name="s"
					value="<?php echo esc_attr( $query_str ); ?>"
					placeholder="<?php echo esc_attr( $placeholder ); ?>"
					aria-label="<?php echo esc_attr( $page_title ); ?>"
					autocomplete="off"
					autofocus
				>
			</div>
			<?php if ( 'all' !== $type ) : ?>
				<input type="hidden" name="type" value="<?php echo esc_attr( $type ); ?>">
			<?php endif; ?>
			<button class="button button--primary search-bar__btn" type="submit"><?php echo esc_html( $btn_text ); ?></button>
		</form>

		<?php if ( '' !== $query_str ) : ?>
			<div class="search-filters" role="navigation">
				<?php foreach ( $filter_labels as $key => $label ) : ?>
					<?php if ( '' === $label ) : continue; endif; ?>
					<a
						class="search-filters__item<?php echo ( $type === $key ) ? ' search-filters__item--active' : ''; ?>"
						href="<?php echo esc_url( bilimhub_get_search_url( $query_str, $key, 1, $lang ) ); ?>"
					><?php echo esc_html( $label ); ?></a>
				<?php endforeach; ?>
			</div>

			<?php if ( '' !== $summary_tpl ) : ?>
				<p class="search-summary">
					<?php
					echo wp_kses(
						str_replace(
							array( '{query}', '{count}' ),
							array(
								'<strong>' . esc_html( $query_str ) . '</strong>',
								'<strong>' . esc_html( (string) $found ) . '</strong>',
							),
							esc_html( $summary_tpl )
						),
						array( 'strong' => array() )
					);
					?>
				</p>
			<?php endif; ?>

			<?php if ( have_posts() ) : ?>
				<ul class="cards">
					<?php
					while ( have_posts() ) :
						the_post();
						$item_id   = get_the_ID();
						$post_type = get_post_type( $item_id );
						$is_test   = ( 'bh_test' === $post_type );
						$title     = bilimhub_get_material_title( $item_id, $lang );
						$code      = $is_test ? bilimhub_get_test_code( $item_id ) : '';
						$pdf       = bilimhub_get_pdf_data( $item_id, $is_test ? 'test_pdf' : 'collection_pdf', $lang );
						$type_lbl  = $is_test ? $type_badge_test : $type_badge_col;
						?>
						<li>
							<article class="card card--file">
								<div class="card__body">
									<div class="card__top">
										<span class="card__icon"><img class="card__svg" src="<?php echo esc_url( BILIMHUB_ICONS . 'pdf.svg' ); ?>" alt="" width="24" height="24" aria-hidden="true"></span>
										<span class="card__type"><?php echo esc_html( $type_lbl ); ?></span>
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
				</ul>

				<?php
				get_template_part(
					'template-parts/components/pagination',
					null,
					array(
						'current'     => $paged,
						'total'       => (int) $wp_query->max_num_pages,
						'url_builder' => static function ( int $p ) use ( $query_str, $type, $lang ): string {
							return bilimhub_get_search_url( $query_str, $type, $p, $lang );
						},
					)
				);
				?>
			<?php else : ?>
				<div class="search-empty">
					<h2 class="search-empty__title"><?php echo esc_html( $empty_title ); ?></h2>
					<p class="search-empty__text"><?php echo esc_html( $empty_desc ); ?></p>
					<a class="button button--primary" href="<?php echo esc_url( $home_url ); ?>"><?php echo esc_html( $empty_btn ); ?></a>
				</div>
			<?php endif; ?>
		<?php elseif ( ! empty( $quick_chips ) ) : ?>
			<div class="search-chips">
				<?php if ( '' !== $chips_label ) : ?>
					<span class="search-chips__label"><?php echo esc_html( $chips_label ); ?></span>
				<?php endif; ?>
				<?php foreach ( $quick_chips as $chip ) : ?>
					<a class="search-chips__link" href="<?php echo esc_url( bilimhub_get_search_url( $chip, 'all', 1, $lang ) ); ?>"><?php echo esc_html( $chip ); ?></a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_template_part( 'template-parts/components/pdf-modal' );
get_footer();
