<?php
defined( 'ABSPATH' ) || exit;

$post_id  = get_the_ID();
$title    = (string) get_field( 'about_features_title', $post_id );
$subtitle = (string) get_field( 'about_features_subtitle', $post_id );
$items    = get_field( 'about_features_items', $post_id );

if ( ! is_array( $items ) || empty( $items ) ) {
	return;
}
?>
<section class="section section--soft" aria-labelledby="about-features-title">
	<div class="container">
		<div class="section__head">
			<h2 class="section__title" id="about-features-title"><?php echo esc_html( $title ); ?></h2>
			<?php if ( '' !== $subtitle ) : ?>
				<p class="section__subtitle"><?php echo esc_html( $subtitle ); ?></p>
			<?php endif; ?>
		</div>

		<ul class="about-features">
			<?php foreach ( $items as $item ) : ?>
				<?php
				$icon_id    = (int) ( $item['icon'] ?? 0 );
				$icon_url   = $icon_id ? (string) wp_get_attachment_image_url( $icon_id, 'full' ) : '';
				$item_title = (string) ( $item['title'] ?? '' );
				$item_text  = (string) ( $item['text'] ?? '' );
				?>
				<li>
					<article class="card card--static">
						<div class="card__body">
							<?php if ( '' !== $icon_url ) : ?>
								<span class="card__icon">
									<img class="card__svg" src="<?php echo esc_url( $icon_url ); ?>" alt="" width="24" height="24" aria-hidden="true">
								</span>
							<?php endif; ?>
							<h3 class="card__title"><?php echo esc_html( $item_title ); ?></h3>
							<p class="card__text"><?php echo esc_html( $item_text ); ?></p>
						</div>
					</article>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
