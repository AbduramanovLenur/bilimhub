<?php
defined( 'ABSPATH' ) || exit;

$post_id    = get_the_ID();
$lang       = bilimhub_get_lang();
$home_url   = bilimhub_home_url( $lang );
$home_label = (string) bilimhub_get_option( 'catalog_home_label' );

$badge        = (string) get_field( 'about_page_badge', $post_id );
$title        = (string) get_field( 'about_page_title', $post_id );
$title_accent = (string) get_field( 'about_page_title_accent', $post_id );
$lead         = (string) get_field( 'about_page_lead', $post_id );
$mission_text = (string) get_field( 'about_page_mission_text', $post_id );

$subjects_count    = count( bilimhub_get_terms_sorted( 'bh_subject', $lang ) );
$tests_count       = bilimhub_count_materials( 'bh_test', null, null, $lang );
$collections_count = bilimhub_count_materials( 'bh_collection', null, null, $lang );

$stat_subjects_lbl    = (string) get_field( 'about_stat_subjects_label', $post_id );
$stat_tests_lbl       = (string) get_field( 'about_stat_tests_label', $post_id );
$stat_collections_lbl = (string) get_field( 'about_stat_collections_label', $post_id );
?>
<section class="about-hero" aria-labelledby="about-page-title">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb">
			<ol class="breadcrumbs__list">
				<li class="breadcrumbs__item"><a class="breadcrumbs__link" href="<?php echo esc_url( $home_url ); ?>"><?php echo esc_html( $home_label ); ?></a></li>
				<li class="breadcrumbs__item"><span class="breadcrumbs__current" aria-current="page"><?php the_title(); ?></span></li>
			</ol>
		</nav>

		<div class="about-hero__grid">
			<div class="about-hero__content">
				<?php if ( '' !== $badge ) : ?>
					<p class="about-hero__badge">
						<span class="about-hero__badge-dot" aria-hidden="true"></span>
						<?php echo esc_html( $badge ); ?>
					</p>
				<?php endif; ?>

				<h1 class="about-hero__title" id="about-page-title">
					<?php echo esc_html( $title ); ?>
					<?php if ( '' !== $title_accent ) : ?>
						<span class="about-hero__accent"><?php echo esc_html( $title_accent ); ?></span>
					<?php endif; ?>
				</h1>

				<?php if ( '' !== $lead ) : ?>
					<p class="about-hero__lead"><?php echo esc_html( $lead ); ?></p>
				<?php endif; ?>

				<?php if ( '' !== $mission_text ) : ?>
					<p class="about-hero__text"><?php echo esc_html( $mission_text ); ?></p>
				<?php endif; ?>
			</div>

			<dl class="about-hero__stats">
				<div class="about-hero__stat">
					<dt><?php echo esc_html( $stat_subjects_lbl ); ?></dt>
					<dd><?php echo esc_html( (string) $subjects_count ); ?></dd>
				</div>
				<div class="about-hero__stat">
					<dt><?php echo esc_html( $stat_tests_lbl ); ?></dt>
					<dd><?php echo esc_html( (string) $tests_count ); ?></dd>
				</div>
				<div class="about-hero__stat">
					<dt><?php echo esc_html( $stat_collections_lbl ); ?></dt>
					<dd><?php echo esc_html( (string) $collections_count ); ?></dd>
				</div>
			</dl>
		</div>
	</div>
</section>
