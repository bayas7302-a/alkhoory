<?php
/**
 * Generic page (Privacy, and any page built with Elementor).
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;
get_header();

$is_elementor = class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->documents->get( get_the_ID() ) && \Elementor\Plugin::$instance->documents->get( get_the_ID() )->is_built_with_elementor();

while ( have_posts() ) :
	the_post();
	if ( $is_elementor ) {
		the_content();
		continue;
	}
	?>
	<section class="mb-pagehead">
		<div class="mb-container">
			<?php echo mb_eyebrow( 'Mabani Steel' ); // phpcs:ignore ?>
			<h1 class="mb-h2"><?php the_title(); ?></h1>
		</div>
	</section>
	<section class="mb-section mb-section--short">
		<div class="mb-container mb-prose"><?php the_content(); ?></div>
	</section>
	<?php
endwhile;

get_footer();
