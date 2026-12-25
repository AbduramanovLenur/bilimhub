<?php
	defined( 'ABSPATH' ) || exit;

	$current     = max( 1, (int) ( $args['current'] ?? 1 ) );
	$total       = max( 1, (int) ( $args['total'] ?? 1 ) );
	$url_builder = $args['url_builder'] ?? null;

	if ( $total <= 1 || ! is_callable( $url_builder ) ) {
		return;
	}

	$prev_label = (string) bilimhub_get_option( 'catalog_prev_label' );
	$next_label = (string) bilimhub_get_option( 'catalog_next_label' );

	$pages = array();
	if ( $total <= 5 ) {
		for ( $i = 1; $i <= $total; $i++ ) {
			$pages[] = $i;
		}
	} else {
		$pages[] = 1;
		$start   = max( 2, $current - 1 );
		$end     = min( $total - 1, $current + 1 );
		if ( $start > 2 ) {
			$pages[] = 'dots';
		}
		for ( $i = $start; $i <= $end; $i++ ) {
			$pages[] = $i;
		}
		if ( $end < $total - 1 ) {
			$pages[] = 'dots';
		}
		$pages[] = $total;
	}
?>
<nav class="pagination" aria-label="Pagination">
	<ul class="pagination__list">
		<li class="pagination__item">
			<?php if ( $current > 1 ) : ?>
				<a class="pagination__link pagination__link--arrow" href="<?php echo esc_url( $url_builder( $current - 1 ) ); ?>" aria-label="<?php echo esc_attr( $prev_label ); ?>">
					<img class="pagination__icon" src="<?php echo esc_url( BILIMHUB_ICONS . 'chevron-left.svg' ); ?>" alt="" width="24" height="24" aria-hidden="true">
					<span class="pagination__text"><?php echo esc_html( $prev_label ); ?></span>
				</a>
			<?php else : ?>
				<span class="pagination__link pagination__link--arrow pagination__link--disabled" aria-disabled="true">
					<img class="pagination__icon" src="<?php echo esc_url( BILIMHUB_ICONS . 'chevron-left.svg' ); ?>" alt="" width="24" height="24" aria-hidden="true">
					<span class="pagination__text"><?php echo esc_html( $prev_label ); ?></span>
				</span>
			<?php endif; ?>
		</li>

		<?php foreach ( $pages as $item ) : ?>
			<?php if ( 'dots' === $item ) : ?>
				<li class="pagination__item pagination__item--dots" aria-hidden="true">…</li>
			<?php else : ?>
				<?php
				$is_current  = ( $item === $current );
				$is_optional = ( ! $is_current && 1 !== $item && $total !== $item );
				?>
				<li class="pagination__item<?php echo $is_optional ? ' pagination__item--optional' : ''; ?>">
					<a
						class="pagination__link<?php echo $is_current ? ' pagination__link--active' : ''; ?>"
						href="<?php echo esc_url( $url_builder( $item ) ); ?>"
						<?php echo $is_current ? 'aria-current="page"' : ''; ?>
					><?php echo esc_html( (string) $item ); ?></a>
				</li>
			<?php endif; ?>
		<?php endforeach; ?>

		<li class="pagination__item">
			<?php if ( $current < $total ) : ?>
				<a class="pagination__link pagination__link--arrow" href="<?php echo esc_url( $url_builder( $current + 1 ) ); ?>" aria-label="<?php echo esc_attr( $next_label ); ?>">
					<span class="pagination__text"><?php echo esc_html( $next_label ); ?></span>
					<img class="pagination__icon" src="<?php echo esc_url( BILIMHUB_ICONS . 'chevron-right.svg' ); ?>" alt="" width="24" height="24" aria-hidden="true">
				</a>
			<?php else : ?>
				<span class="pagination__link pagination__link--arrow pagination__link--disabled" aria-disabled="true">
					<span class="pagination__text"><?php echo esc_html( $next_label ); ?></span>
					<img class="pagination__icon" src="<?php echo esc_url( BILIMHUB_ICONS . 'chevron-right.svg' ); ?>" alt="" width="24" height="24" aria-hidden="true">
				</span>
			<?php endif; ?>
		</li>
	</ul>
</nav>
