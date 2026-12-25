<?php
	defined( 'ABSPATH' ) || exit;

	$post_id = get_the_ID();
	$anchor    = sanitize_title( (string) get_field( 'about_anchor_id', $post_id ) ) ?: 'about';
	$title     = (string) get_field( 'about_title', $post_id );
	$items     = get_field( 'about_items', $post_id );
	$btn_label = (string) get_field( 'about_btn_label', $post_id );
	$btn_url   = (string) get_field( 'about_btn_url', $post_id );

	if ( ! is_array( $items ) || empty( $items ) ) {
		return;
	}

	$fallback_icons = array( 'free.svg', 'fresh.svg', 'device.svg' );
?>
<section class="section section--soft" id="<?php echo esc_attr( $anchor ); ?>" aria-labelledby="about-title">
	<div class="container">
		<div class="section__head">
			<h2 class="section__title" id="about-title"><?php echo esc_html( $title ); ?></h2>
		</div>
		<ul class="advantages__list">
			<?php foreach ( $items as $index => $item ) : ?>
				<?php
				$icon_id  = (int) ( $item['icon'] ?? 0 );
				$icon_url = $icon_id
					? (string) wp_get_attachment_image_url( $icon_id, 'full' )
					: BILIMHUB_ICONS . ( $fallback_icons[ $index % 3 ] );
				$item_title = (string) ( $item['title'] ?? '' );
				$item_text  = (string) ( $item['text'] ?? '' );
				?>
				<li>
					<article class="card card--static">
						<div class="card__body">
							<span class="card__icon"><img class="card__svg" src="<?php echo esc_url( $icon_url ); ?>" alt="" width="24" height="24" aria-hidden="true"></span>
							<h3 class="card__title"><?php echo esc_html( $item_title ); ?></h3>
							<p class="card__text"><?php echo esc_html( $item_text ); ?></p>
						</div>
					</article>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php if ( '' !== $btn_label && '' !== $btn_url ) : ?>
			<div class="advantages__action">
				<a class="button button--outline button--lg" href="<?php echo esc_url( $btn_url ); ?>"><?php echo esc_html( $btn_label ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</section>
