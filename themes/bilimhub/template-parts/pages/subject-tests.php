<?php
	defined( 'ABSPATH' ) || exit;

	$ctx     = bilimhub_resolve_catalog_context();
	$lang    = $ctx['lang'];
	$subject = $ctx['subject'];

	$home_url   = bilimhub_home_url( $lang );
	$home_label = (string) bilimhub_get_option( 'catalog_home_label' );
	$suffix     = (string) bilimhub_get_option( 'catalog_tests_suffix' );
	$subtitle   = (string) bilimhub_get_option( 'catalog_tests_subtitle' );
	$empty_text = (string) bilimhub_get_option( 'catalog_empty_text' );

	$page_title = '' !== $suffix ? $subject->name . ' — ' . $suffix : $subject->name;
	$categories = bilimhub_get_terms_sorted( 'bh_test_category', $lang );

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

		<?php if ( ! empty( $categories ) ) : ?>
			<ul class="cards">
				<?php foreach ( $categories as $cat ) : ?>
					<?php
					$count    = bilimhub_count_materials( 'bh_test', $subject->term_id, $cat->term_id, $lang );
					$meta     = bilimhub_pluralize( $count, 'pdf', $lang );
					$icon_url = bilimhub_get_term_icon_url( $cat, 'category_icon', 'folder.svg' );
					$desc     = function_exists( 'get_field' ) ? trim( (string) get_field( 'category_desc', $cat ) ) : '';
					if ( '' === $desc && ! empty( $cat->description ) ) {
						$desc = $cat->description;
					}
					$url = bilimhub_get_tests_list_url( $subject, $cat, 1, $lang );
					?>
					<li>
						<article class="card card--category">
							<a class="card__link" href="<?php echo esc_url( $url ); ?>" aria-label="<?php echo esc_attr( $cat->name . ': ' . $meta ); ?>">
								<span class="card__icon"><img class="card__svg" src="<?php echo esc_url( $icon_url ); ?>" alt="" width="24" height="24" aria-hidden="true"></span>
								<h2 class="card__title"><?php echo esc_html( $cat->name ); ?></h2>
								<?php if ( '' !== $desc ) : ?>
									<p class="card__desc"><?php echo esc_html( $desc ); ?></p>
								<?php endif; ?>
								<p class="card__meta"><?php echo esc_html( $meta ); ?></p>
							</a>
						</article>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php else : ?>
			<p class="section__subtitle"><?php echo esc_html( $empty_text ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
