<?php
/**
 * Template Name: Privacy Policy
 */

defined( 'ABSPATH' ) || exit;

$lang       = bilimhub_get_lang();
$home_url   = bilimhub_home_url( $lang );
$home_label = (string) bilimhub_get_option( 'catalog_home_label' );

get_header();
?>
<section class="section section--page" aria-labelledby="page-title">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<nav class="breadcrumbs" aria-label="Breadcrumb">
					<ol class="breadcrumbs__list">
						<li class="breadcrumbs__item"><a class="breadcrumbs__link" href="<?php echo esc_url( $home_url ); ?>"><?php echo esc_html( $home_label ); ?></a></li>
						<li class="breadcrumbs__item"><span class="breadcrumbs__current" aria-current="page"><?php the_title(); ?></span></li>
					</ol>
				</nav>

				<div class="section__head section__head--left">
					<h1 class="section__title" id="page-title"><?php the_title(); ?></h1>
				</div>

				<article class="entry-content">
					<?php the_content(); ?>
				</article>
			<?php endwhile; ?>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
