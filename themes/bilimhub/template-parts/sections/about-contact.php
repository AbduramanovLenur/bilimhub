<?php
defined( 'ABSPATH' ) || exit;

$post_id     = get_the_ID();
$is_soft     = isset( $args['soft'] ) ? (bool) $args['soft'] : true;
$title       = (string) get_field( 'about_contact_title', $post_id );
$text        = (string) get_field( 'about_contact_text', $post_id );
$email_label = (string) get_field( 'about_contact_email_label', $post_id );
$email       = sanitize_email( (string) get_field( 'about_contact_email', $post_id ) );
$btn_1_lbl   = (string) get_field( 'about_primary_btn_label', $post_id );
$btn_1_url   = (string) get_field( 'about_primary_btn_url', $post_id );

if ( '' === $title && '' === $text ) {
	return;
}
?>
<section class="section<?php echo $is_soft ? ' section--soft' : ''; ?>" aria-labelledby="about-contact-title">
	<div class="container">
		<div class="about-cta">
			<div class="about-cta__body">
				<h2 class="about-cta__title" id="about-contact-title"><?php echo esc_html( $title ); ?></h2>
				<?php if ( '' !== $text ) : ?>
					<p class="about-cta__text"><?php echo esc_html( $text ); ?></p>
				<?php endif; ?>
				<?php if ( '' !== $email ) : ?>
					<p class="about-cta__email">
						<?php if ( '' !== $email_label ) : ?>
							<span><?php echo esc_html( $email_label ); ?></span>
						<?php endif; ?>
						<a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
					</p>
				<?php endif; ?>
			</div>

			<?php if ( '' !== $btn_1_lbl && '' !== $btn_1_url ) : ?>
				<div class="about-cta__actions">
					<a class="button button--primary button--lg" href="<?php echo esc_url( $btn_1_url ); ?>"><?php echo esc_html( $btn_1_lbl ); ?></a>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
