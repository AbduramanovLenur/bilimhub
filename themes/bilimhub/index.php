<?php
defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="section section--page">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<div class="section__head section__head--left">
					<h1 class="section__title"><?php the_title(); ?></h1>
				</div>
				<div class="entry-content">
					<?php the_content(); ?>
				</div>
			<?php endwhile; ?>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
