<?php
/**
 * Project detail template.
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	$pid     = get_the_ID();
	$region  = get_post_meta( $pid, '_mb_region', true );
	$client  = get_post_meta( $pid, '_mb_client', true );
	$product = get_post_meta( $pid, '_mb_product', true );
	$gallery = mb_project_gallery( $pid );
	$thumb   = get_post_thumbnail_id();
	?>
	<section class="mb-hero mb-hero--project" data-hero>
		<div class="mb-hero__media" data-parallax>
			<?php
			if ( $thumb ) {
				echo wp_get_attachment_image( $thumb, 'mb-hero', false, array( 'class' => 'mb-hero__img', 'alt' => mb_project_title( $pid ), 'fetchpriority' => 'high', 'loading' => 'eager' ) );
			} else {
				$hero = get_post_meta( $pid, '_mb_theme_hero', true );
				echo mb_img( $hero ? $hero : 'poster1', mb_project_title( $pid ), array( 'class' => 'mb-hero__img', 'lazy' => false, 'w' => 1600, 'h' => 1200 ) ); // phpcs:ignore
			}
			?>
		</div>
		<div class="mb-hero__shade" aria-hidden="true"></div>
		<div class="mb-container mb-hero__inner">
			<?php echo mb_eyebrow( 'Project', true ); // phpcs:ignore ?>
			<h1 class="mb-h1" data-split="hero"><?php echo esc_html( mb_project_title( $pid ) ); ?></h1>
		</div>
		<span class="mb-hero__line" aria-hidden="true"></span>
	</section>

	<section class="mb-facts">
		<div class="mb-container">
			<dl class="mb-facts__list" data-stagger>
				<?php if ( $region ) : ?><div data-item><dt>Location</dt><dd><?php echo esc_html( $region ); ?></dd></div><?php endif; ?>
				<?php if ( $client ) : ?><div data-item><dt>Client</dt><dd><?php echo esc_html( $client ); ?></dd></div><?php endif; ?>
				<?php if ( $product ) : ?><div data-item><dt>Product Type</dt><dd><?php echo esc_html( $product ); ?></dd></div><?php endif; ?>
			</dl>
		</div>
	</section>

	<?php if ( trim( get_the_content() ) ) : ?>
		<section class="mb-section">
			<div class="mb-container mb-overview">
				<div>
					<?php echo mb_eyebrow( 'Overview' ) . mb_h( 'Project Overview.', 'h2', 'mb-h3' ); // phpcs:ignore ?>
				</div>
				<div class="mb-overview__body" data-anim="fade">
					<?php the_content(); ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $gallery ) : ?>
		<section class="mb-section mb-section--surface">
			<div class="mb-container">
				<?php echo mb_head( 'Gallery', 'The Project in View.' ); // phpcs:ignore ?>
				<div class="mb-gallery" data-stagger>
					<?php foreach ( $gallery as $g ) : ?>
						<a class="mb-gallery__item" href="<?php echo esc_url( $g[0] ); ?>" data-item data-lightbox data-cursor="Zoom"><?php echo $g[1]; // phpcs:ignore ?></a>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php
	$next = get_adjacent_post( false, '', false );
	if ( ! $next ) {
		$first = get_posts( array( 'post_type' => 'mb_project', 'posts_per_page' => 1, 'orderby' => 'menu_order date', 'order' => 'ASC', 'exclude' => array( $pid ) ) );
		$next  = $first ? $first[0] : null;
	}
	?>
	<section class="mb-next">
		<div class="mb-container mb-next__inner">
			<?php if ( $next ) : ?>
				<a class="mb-next__link" href="<?php echo esc_url( get_permalink( $next ) ); ?>"><span>Next</span><strong><?php echo esc_html( mb_project_title( $next ) ); ?></strong><?php echo mb_arrow(); // phpcs:ignore ?></a>
			<?php endif; ?>
			<?php echo mb_btn( 'Explore More Projects', 'projects', 'outline' ); // phpcs:ignore ?>
		</div>
	</section>

	<?php
	echo mb_enquiry( 'Planning a Project with Similar Requirements?', 'Discuss the structural solution and services you need with our team.', mb_btn( 'Discuss Your Project', 'quote', 'primary' ) ); // phpcs:ignore
endwhile;

get_footer();
