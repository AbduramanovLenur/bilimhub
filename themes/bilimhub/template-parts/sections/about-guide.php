<?php
defined( 'ABSPATH' ) || exit;

$post_id  = get_the_ID();
$title    = (string) get_field( 'about_guide_title', $post_id );
$subtitle = (string) get_field( 'about_guide_subtitle', $post_id );
$steps    = get_field( 'about_guide_steps', $post_id );

if ( ! is_array( $steps ) || empty( $steps ) ) {
	return;
}
?>
<section class="section" aria-labelledby="about-guide-title">
	<div class="container">
		<div class="section__head">
			<h2 class="section__title" id="about-guide-title"><?php echo esc_html( $title ); ?></h2>
			<?php if ( '' !== $subtitle ) : ?>
				<p class="section__subtitle"><?php echo esc_html( $subtitle ); ?></p>
			<?php endif; ?>
		</div>

		<ol class="about-steps">
			<?php foreach ( $steps as $index => $step ) : ?>
				<?php
				$num        = trim( (string) ( $step['num'] ?? '' ) ) ?: sprintf( '%02d', $index + 1 );
				$step_title = (string) ( $step['title'] ?? '' );
				$step_text  = (string) ( $step['text'] ?? '' );
				?>
				<li class="about-steps__item">
					<span class="about-steps__num"><?php echo esc_html( $num ); ?></span>
					<h3 class="about-steps__title"><?php echo esc_html( $step_title ); ?></h3>
					<p class="about-steps__text"><?php echo esc_html( $step_text ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
