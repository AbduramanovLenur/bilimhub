<?php
defined( 'ABSPATH' ) || exit;

$lang      = bilimhub_get_lang();
$home_url  = bilimhub_home_url( $lang );
$title     = (string) bilimhub_get_option( 'notfound_title' );
$subtitle  = (string) bilimhub_get_option( 'notfound_subtitle' );
$btn_label = (string) bilimhub_get_option( 'notfound_btn_label' );

get_header();
?>
<section class="section section--page" aria-labelledby="page-title">
	<div class="container">
		<div class="section__head section__head--left">
			<h1 class="section__title" id="page-title">404<?php echo '' !== $title ? ' — ' . esc_html( $title ) : ''; ?></h1>
			<?php if ( '' !== $subtitle ) : ?>
				<p class="section__subtitle"><?php echo esc_html( $subtitle ); ?></p>
			<?php endif; ?>
		</div>
		<?php if ( '' !== $btn_label ) : ?>
			<a class="button button--primary button--lg" href="<?php echo esc_url( $home_url ); ?>"><?php echo esc_html( $btn_label ); ?></a>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
