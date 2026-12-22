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

/** Only offer filter values that exist on verified project records. */
$terms = function ( $tax ) use ( $ids ) {
	if ( ! $ids ) {
		return array();
	}
	$t = wp_get_object_terms( $ids, $tax, array( 'fields' => 'names', 'orderby' => 'name' ) );
	return array_values( array_unique( (array) $t ) );
};
$filters = array(
	'industry' => array( 'Industry', $terms( 'mb_industry' ) ),
	'country'  => array( 'Country', $terms( 'mb_country' ) ),
	'solution' => array( 'Solution Type', $terms( 'mb_solution' ) ),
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
				<input type="search" placeholder="Search by project name or location." data-filter-search>
			</label>
			</div>
			<button type="button" class="mb-btn mb-btn--link" data-filter-clear><span class="mb-btn__label">Clear Filters</span><?php echo mb_arrow(); // phpcs:ignore ?></button>
		</form>

		<p class="mb-filters__count screen-reader-text" aria-live="polite" data-filter-count></p>

		<div class="mb-grid mb-grid--3 mb-portfolio" data-portfolio>
			<?php
			$abbr = mb_solutions();
			foreach ( $ids as $pid ) :
				$ind  = wp_get_post_terms( $pid, 'mb_industry', array( 'fields' => 'names' ) );
				$sol  = wp_get_post_terms( $pid, 'mb_solution', array( 'fields' => 'names' ) );
				$cty  = wp_get_post_terms( $pid, 'mb_country', array( 'fields' => 'names' ) );
				$loc  = get_post_meta( $pid, '_mb_location', true );
				$tag  = $sol ? ( isset( $abbr[ $sol[0] ] ) ? $abbr[ $sol[0] ] : $sol[0] ) : '';
				$name = get_the_title( $pid );
				?>
				<article class="mb-pcard<?php echo mb_projects_clickable() ? ' mb-pcard--link' : ' mb-pcard--static'; ?>" data-item
					data-industry="<?php echo esc_attr( implode( '|', $ind ) ); ?>"
					data-solution="<?php echo esc_attr( implode( '|', $sol ) ); ?>"
					data-country="<?php echo esc_attr( implode( '|', $cty ) ); ?>"
					data-search="<?php echo esc_attr( strtolower( $name . ' ' . $loc ) ); ?>">
					<div class="mb-pcard__media">
						<?php echo mb_post_img( $pid, $name, array( 'class' => 'mb-pcard__img' ) ); // phpcs:ignore ?>
						<?php if ( $tag ) : ?><span class="mb-pcard__tag"><?php echo esc_html( $tag ); ?></span><?php endif; ?>
					</div>
					<div class="mb-pcard__body">
						<?php if ( $ind ) : ?><p class="mb-pcard__ind"><?php echo esc_html( $ind[0] ); ?></p><?php endif; ?>
						<h3 class="mb-pcard__title"><?php echo mb_pcard_name( $pid, $name ); // phpcs:ignore ?></h3>
						<?php if ( $loc ) : ?><p class="mb-pcard__loc"><?php echo esc_html( $loc ); ?></p><?php endif; ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
		<p class="mb-empty" data-empty hidden>No projects match your selection. Try another filter or clear your search.</p>
		<nav class="mb-pager" aria-label="Project pages" data-pager></nav>
	</div>
</section>
<?php
echo mb_enquiry( 'Have a Similar|Project in Mind?', 'Tell us about the structure, location and scope you are planning.', mb_btn( 'Discuss Your Project', 'quote', 'primary' ), 'poster3', 'Get in Touch' ); // phpcs:ignore
get_footer();
