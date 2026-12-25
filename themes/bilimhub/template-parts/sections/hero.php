<?php
	defined( 'ABSPATH' ) || exit;

	$post_id = get_the_ID();
	$lang    = bilimhub_get_lang();

	$badge           = (string) get_field( 'hero_badge', $post_id );
	$title           = (string) get_field( 'hero_title', $post_id );
	$title_accent    = (string) get_field( 'hero_title_accent', $post_id );
	$subtitle        = (string) get_field( 'hero_subtitle', $post_id );
	$primary_label   = (string) get_field( 'hero_primary_label', $post_id );
	$primary_url     = (string) get_field( 'hero_primary_url', $post_id ) ?: '#tests';
	$secondary_label = (string) get_field( 'hero_secondary_label', $post_id );
	$secondary_url   = (string) get_field( 'hero_secondary_url', $post_id ) ?: '#collections';

	$subjects_count    = count( bilimhub_get_terms_sorted( 'bh_subject', $lang ) );
	$tests_count       = bilimhub_count_materials( 'bh_test', null, null, $lang );
	$collections_count = bilimhub_count_materials( 'bh_collection', null, null, $lang );

	$stat_subjects_label    = (string) get_field( 'hero_stat_subjects_label', $post_id );
	$stat_tests_label       = (string) get_field( 'hero_stat_tests_label', $post_id );
	$stat_collections_label = (string) get_field( 'hero_stat_collections_label', $post_id );

	$doc_title = (string) get_field( 'hero_doc_title', $post_id );
	$doc_btn   = (string) get_field( 'hero_doc_btn', $post_id );
	$chip_1    = (string) get_field( 'hero_chip_1', $post_id );
	$chip_2    = (string) get_field( 'hero_chip_2', $post_id );
?>
<section class="hero" id="top" aria-labelledby="hero-title">
	<span class="hero__blob hero__blob--one" aria-hidden="true"></span>
	<span class="hero__blob hero__blob--two" aria-hidden="true"></span>
	<div class="container hero__inner">
		<div class="hero__content">
			<?php if ( '' !== $badge ) : ?>
				<p class="hero__badge"><span class="hero__badge-dot" aria-hidden="true"></span><?php echo esc_html( $badge ); ?></p>
			<?php endif; ?>

			<h1 class="hero__title" id="hero-title">
				<?php echo esc_html( $title ); ?>
				<?php if ( '' !== $title_accent ) : ?>
					<span class="hero__accent"><?php echo esc_html( $title_accent ); ?></span>
				<?php endif; ?>
			</h1>

			<?php if ( '' !== $subtitle ) : ?>
				<p class="hero__subtitle"><?php echo esc_html( $subtitle ); ?></p>
			<?php endif; ?>

			<div class="hero__actions">
				<?php if ( '' !== $primary_label ) : ?>
					<a class="button button--primary button--lg" href="<?php echo esc_url( $primary_url ); ?>"><?php echo esc_html( $primary_label ); ?></a>
				<?php endif; ?>
				<?php if ( '' !== $secondary_label ) : ?>
					<a class="button button--outline button--lg" href="<?php echo esc_url( $secondary_url ); ?>"><?php echo esc_html( $secondary_label ); ?></a>
				<?php endif; ?>
			</div>

			<dl class="hero__stats">
				<div class="hero__stat"><dt><?php echo esc_html( $stat_subjects_label ); ?></dt><dd><?php echo esc_html( (string) $subjects_count ); ?></dd></div>
				<div class="hero__stat"><dt><?php echo esc_html( $stat_tests_label ); ?></dt><dd><?php echo esc_html( (string) $tests_count ); ?></dd></div>
				<div class="hero__stat"><dt><?php echo esc_html( $stat_collections_label ); ?></dt><dd><?php echo esc_html( (string) $collections_count ); ?></dd></div>
			</dl>
		</div>

		<div class="hero__visual" aria-hidden="true">
			<div class="doc doc--back">
				<div class="doc__head">
					<span class="doc__tag">PDF</span>
					<span class="doc__code">#8001190</span>
				</div>
				<div class="doc__mini-sheet">
					<span class="doc__line"></span>
					<span class="doc__line doc__line--short"></span>
					<div class="doc__mini-opts">
						<span>A</span><span>B</span><span>C</span><span>D</span>
					</div>
				</div>
				<div class="doc__mini-sheet">
					<span class="doc__line"></span>
					<span class="doc__line doc__line--short"></span>
				</div>
			</div>

			<div class="doc doc--main">
				<div class="doc__head">
					<div class="doc__head-left">
						<span class="doc__tag">PDF</span>
						<span class="doc__code">#2049388</span>
					</div>
					<span class="doc__size">214 KB</span>
				</div>

				<strong class="doc__title"><?php echo esc_html( $doc_title ); ?></strong>

				<div class="doc__preview">
					<div class="doc__q">
						<div class="doc__q-head">
							<span class="doc__q-num">01</span>
							<span class="doc__q-expr">2x² − 8 = 0</span>
						</div>
						<div class="doc__opts">
							<span class="doc__opt doc__opt--selected">A) ±2</span>
							<span class="doc__opt">B) 4</span>
							<span class="doc__opt">C) 2</span>
							<span class="doc__opt">D) 0</span>
						</div>
					</div>

					<div class="doc__q">
						<div class="doc__q-head">
							<span class="doc__q-num">02</span>
							<span class="doc__q-expr">log₂(x + 3) = 4</span>
						</div>
						<div class="doc__opts">
							<span class="doc__opt">A) 11</span>
							<span class="doc__opt doc__opt--selected">B) 13</span>
							<span class="doc__opt">C) 15</span>
							<span class="doc__opt">D) 16</span>
						</div>
					</div>
				</div>

				<div class="doc__footer">
					<span class="doc__btn">
						<img class="doc__btn-icon" src="<?php echo esc_url( BILIMHUB_ICONS . 'download.svg' ); ?>" alt="" width="16" height="16">
						<?php echo esc_html( $doc_btn ); ?>
					</span>
					<span class="doc__pages">1 / 4</span>
				</div>
			</div>

			<div class="doc doc--chip doc--chip-one"><span class="doc__check"></span><?php echo esc_html( $chip_1 ); ?></div>
			<div class="doc doc--chip doc--chip-two"><span class="doc__check"></span><?php echo esc_html( $chip_2 ); ?></div>
		</div>
	</div>
</section>
