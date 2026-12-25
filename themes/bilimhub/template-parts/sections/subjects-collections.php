<?php
	defined( 'ABSPATH' ) || exit;

	$post_id  = get_the_ID();
	$lang     = bilimhub_get_lang();
	$anchor   = sanitize_title( (string) get_field( 'collections_anchor_id', $post_id ) ) ?: 'collections';
	$title    = (string) get_field( 'collections_title', $post_id );
	$subtitle = (string) get_field( 'collections_subtitle', $post_id );
	$subjects = bilimhub_get_terms_sorted( 'bh_subject', $lang );

	if ( empty( $subjects ) ) {
		return;
	}
?>
<section class="section section--soft" id="<?php echo esc_attr( $anchor ); ?>" aria-labelledby="collections-title">
	<div class="container">
		<div class="section__head">
			<h2 class="section__title" id="collections-title"><?php echo esc_html( $title ); ?></h2>
			<?php if ( '' !== $subtitle ) : ?>
				<p class="section__subtitle"><?php echo esc_html( $subtitle ); ?></p>
			<?php endif; ?>
		</div>
		<ul class="cards">
			<?php foreach ( $subjects as $subject ) : ?>
				<?php
				$count    = bilimhub_count_materials( 'bh_collection', $subject->term_id, null, $lang );
				$meta     = bilimhub_pluralize( $count, 'collection', $lang );
				$icon_url = bilimhub_get_term_icon_url( $subject, 'subject_icon', 'math.svg' );
				$url      = bilimhub_get_subject_collections_url( $subject, 1, $lang );
				?>
				<li>
					<article class="card">
						<a class="card__link" href="<?php echo esc_url( $url ); ?>" aria-label="<?php echo esc_attr( $subject->name . ': ' . $meta ); ?>">
							<span class="card__icon"><img class="card__svg" src="<?php echo esc_url( $icon_url ); ?>" alt="" width="24" height="24" aria-hidden="true"></span>
							<h3 class="card__title"><?php echo esc_html( $subject->name ); ?></h3>
							<p class="card__meta"><?php echo esc_html( $meta ); ?></p>
						</a>
					</article>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
