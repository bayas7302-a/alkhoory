<?php
/**
 * Template Name: Mabani — Project Portfolio
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;
get_header();

echo mb_hero( // phpcs:ignore
	array(
		'label' => 'Our Projects',
		'title' => 'Steel Solutions|in Application.',
		'text'  => 'Explore projects across different industries and markets, from industrial and energy facilities to aviation and commercial buildings.',
		'img'   => 'jeddah-1',
		'alt'   => 'Jeddah Airport Aircraft Maintenance Hangars',
	)
);

$ids = get_posts( array( 'post_type' => 'mb_project', 'posts_per_page' => -1, 'post_status' => 'publish', 'orderby' => 'menu_order date', 'order' => 'ASC', 'fields' => 'ids' ) );

/** Filter values as used on the project records (same order as the records). */
$vals    = function ( $key ) use ( $ids ) {
	$v = array();
	foreach ( $ids as $id ) {
		$x = get_post_meta( $id, $key, true );
		if ( $x ) {
			$v[ $x ] = 1;
		}
	}
	return array_keys( $v );
};
$filters = array(
	'region'  => array( 'Location', $vals( '_mb_region' ) ),
	'product' => array( 'Product Type', $vals( '_mb_product' ) ),
);
?>
<section class="mb-section mb-portfolio-section" id="portfolio">
	<div class="mb-container">
		<?php echo mb_head( 'Portfolio', 'Find a Project Relevant to Your Brief.' ); // phpcs:ignore ?>

		<form class="mb-filters" data-filters role="search" aria-label="Filter projects" onsubmit="return false">
			<div class="mb-filters__fields">
			<button type="button" class="mb-filters__all is-active" data-filter-all>All Projects</button>
			<?php foreach ( $filters as $key => $f ) : ?>
				<label class="mb-select mb-select--sm">
					<span class="screen-reader-text"><?php echo esc_html( $f[0] ); ?></span>
					<select data-filter="<?php echo esc_attr( $key ); ?>">
						<option value=""><?php echo esc_html( $f[0] ); ?></option>
						<?php foreach ( $f[1] as $v ) : ?>
							<option><?php echo esc_html( $v ); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
			<?php endforeach; ?>
			<label class="mb-filters__search">
				<span class="screen-reader-text">Search</span>
				<input type="search" placeholder="Search by project name, location or client." data-filter-search>
			</label>
			</div>
			<button type="button" class="mb-btn mb-btn--link" data-filter-clear><span class="mb-btn__label">Clear Filters</span><?php echo mb_arrow(); // phpcs:ignore ?></button>
		</form>

		<p class="mb-filters__count screen-reader-text" aria-live="polite" data-filter-count></p>

		<div class="mb-grid mb-grid--3 mb-portfolio" data-portfolio>
			<?php
			foreach ( $ids as $pid ) {
				echo mb_project_card( $pid ); // phpcs:ignore
			}
			?>
		</div>
		<p class="mb-empty" data-empty hidden>No projects match your selection. Try another filter or clear your search.</p>
		<nav class="mb-pager" aria-label="Project pages" data-pager></nav>
	</div>
</section>
<?php
echo mb_enquiry( 'Have a Similar|Project in Mind?', 'Tell us about the structure, location and scope you are planning.', mb_btn( 'Discuss Your Project', 'quote', 'primary' ), 'poster3', 'Get in Touch' ); // phpcs:ignore
get_footer();
