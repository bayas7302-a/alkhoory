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
	$loc     = get_post_meta( $pid, '_mb_location', true );
	$scope   = array_filter( array_map( 'trim', explode( "\n", (string) get_post_meta( $pid, '_mb_scope', true ) ) ) );
	$year    = get_post_meta( $pid, '_mb_year', true );
	$caption = get_post_meta( $pid, '_mb_caption', true );
	$gallery = array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( $pid, '_mb_gallery', true ) ) ) );
	$ind     = wp_get_post_terms( $pid, 'mb_industry', array( 'fields' => 'names' ) );
	$sol     = wp_get_post_terms( $pid, 'mb_solution', array( 'fields' => 'names' ) );
	$thumb   = get_post_thumbnail_id();
	?>
	<section class="mb-hero mb-hero--project" data-hero>
		<div class="mb-hero__media" data-parallax>
			<?php
			if ( $thumb ) {
				echo wp_get_attachment_image( $thumb, 'mb-hero', false, array( 'class' => 'mb-hero__img', 'alt' => get_the_title(), 'fetchpriority' => 'high', 'loading' => 'eager' ) );
			} else {
				echo mb_img( get_post_meta( $pid, '_mb_theme_img', true ) ? get_post_meta( $pid, '_mb_theme_img', true ) : 'poster1', get_the_title(), array( 'class' => 'mb-hero__img', 'lazy' => false ) ); // phpcs:ignore
			}
			?>
		</div>
		<div class="mb-hero__shade" aria-hidden="true"></div>
		<div class="mb-container mb-hero__inner">
			<?php echo mb_eyebrow( 'Project', true ); // phpcs:ignore ?>
			<h1 class="mb-h1" data-split="hero"><?php the_title(); ?></h1>
			<?php if ( $loc ) : ?><p class="mb-lead mb-hero__text" data-anim="fade"><?php echo esc_html( $loc ); ?></p><?php endif; ?>
		</div>
		<span class="mb-hero__line" aria-hidden="true"></span>
	</section>

	<section class="mb-facts">
		<div class="mb-container">
			<dl class="mb-facts__list" data-stagger>
				<div data-item><dt>Industry</dt><dd><?php echo $ind ? esc_html( implode( ', ', $ind ) ) : mb_todo( 'Industry' ); // phpcs:ignore ?></dd></div>
				<div data-item><dt>Solution Type</dt><dd><?php echo $sol ? esc_html( implode( ', ', $sol ) ) : mb_todo( 'Solution type' ); // phpcs:ignore ?></dd></div>
				<div data-item><dt>Mabani Scope</dt><dd><?php echo $scope ? esc_html( implode( ', ', $scope ) ) : 'To be confirmed' . mb_todo( 'Confirmed scope' ); // phpcs:ignore ?></dd></div>
				<?php if ( $year ) : ?>
					<div data-item><dt>Completion Year</dt><dd><?php echo esc_html( $year ); ?></dd></div>
				<?php endif; ?>
			</dl>
		</div>
	</section>

	<section class="mb-section">
		<div class="mb-container mb-overview">
			<div>
				<?php echo mb_eyebrow( 'Overview' ) . mb_h( 'Project Overview.', 'h2', 'mb-h3' ); // phpcs:ignore ?>
			</div>
			<div class="mb-overview__body" data-anim="fade">
				<?php
				if ( trim( get_the_content() ) ) {
					the_content();
				} else {
					echo mb_todo( 'Short description of the development and the purpose of its steel structure — from approved project records.' ); // phpcs:ignore
				}
				?>
			</div>
			<div>
				<?php echo mb_eyebrow( 'Mabani Scope' ) . mb_h( 'Our Contribution.', 'h2', 'mb-h3' ); // phpcs:ignore ?>
			</div>
			<div class="mb-overview__body">
				<?php if ( $scope ) : ?>
					<ul class="mb-scope" data-stagger>
						<?php foreach ( $scope as $s ) : ?>
							<li data-item><?php echo esc_html( $s ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php else : ?>
					<p class="mb-body">Please contact our team for details of Mabani’s scope on this project.</p>
					<?php echo mb_todo( 'List only the engineering, fabrication, surface-treatment, supply and/or erection services actually undertaken by Mabani.' ); // phpcs:ignore ?>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<?php if ( $gallery ) : ?>
		<section class="mb-section mb-section--surface">
			<div class="mb-container">
				<?php echo mb_head( 'Gallery', 'The Project in View.' ); // phpcs:ignore ?>
				<div class="mb-gallery" data-stagger>
					<?php foreach ( $gallery as $aid ) : ?>
						<a class="mb-gallery__item" href="<?php echo esc_url( wp_get_attachment_image_url( $aid, 'full' ) ); ?>" data-item data-lightbox data-cursor="Zoom">
							<?php echo wp_get_attachment_image( $aid, 'large', false, array( 'loading' => 'lazy' ) ); ?>
						</a>
					<?php endforeach; ?>
				</div>
				<?php if ( $caption ) : ?>
					<p class="mb-caption"><?php echo esc_html( $caption ); ?></p>
				<?php else : ?>
					<?php echo mb_todo( 'Factual gallery caption — identify in-progress images.' ); // phpcs:ignore ?>
				<?php endif; ?>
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
				<a class="mb-next__link" href="<?php echo esc_url( get_permalink( $next ) ); ?>"><span>Next</span><strong><?php echo esc_html( get_the_title( $next ) ); ?></strong><?php echo mb_arrow(); // phpcs:ignore ?></a>
			<?php endif; ?>
			<?php echo mb_btn( 'Explore More Projects', 'projects', 'outline' ); // phpcs:ignore ?>
		</div>
	</section>

	<?php
	echo mb_enquiry( 'Planning a Project with Similar Requirements?', 'Discuss the structural solution and services you need with our team.', mb_btn( 'Discuss Your Project', 'quote', 'primary' ) ); // phpcs:ignore
endwhile;

get_footer();
