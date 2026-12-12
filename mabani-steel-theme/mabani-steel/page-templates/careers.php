<?php
/**
 * Template Name: Mabani — Current Vacancies
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;
get_header();

echo mb_hero( // phpcs:ignore
	array(
		'label' => 'Careers at Mabani',
		'title' => 'Bring Your Expertise | to the Team.',
		'text'  => 'Explore opportunities across engineering, manufacturing, project delivery and supporting functions.',
		'img'   => 'dsc0371',
		'alt'   => 'Mabani Steel team member at work',
	)
);

echo mabani_split( // phpcs:ignore
	array(
		'label'   => 'Working With Us',
		'title'   => 'Work That Takes Shape | in the Real World.',
		'paras'   => array( 'Steel projects bring together different skills, from developing a model to operating machinery and assembling a structure. We welcome interest from people who can contribute technical knowledge, careful workmanship and effective teamwork.' ),
		'img'     => 'acc-0436',
		'alt'     => 'Mabani Steel team operating a press brake',
	)
);

$jobs  = get_posts( array( 'post_type' => 'mb_vacancy', 'posts_per_page' => -1, 'post_status' => 'publish' ) );
$depts = array();
$locs  = array();
foreach ( $jobs as $j ) {
	foreach ( wp_get_post_terms( $j->ID, 'mb_department', array( 'fields' => 'names' ) ) as $d ) {
		$depts[ $d ] = $d;
	}
	$l = get_post_meta( $j->ID, '_mb_location', true );
	if ( $l ) {
		$locs[ $l ] = $l;
	}
}
?>
<section class="mb-section mb-section--surface" id="vacancies">
	<div class="mb-container">
		<div class="mb-head mb-head--split">
			<div class="mb-head__main"><?php echo mb_eyebrow( 'Vacancies' ) . mb_h( 'Current Opportunities.' ); // phpcs:ignore ?></div>
			<?php if ( $jobs ) : ?>
				<div class="mb-head__side mb-vfilters" data-vfilters>
					<label class="mb-select mb-select--sm mb-vfilter"><span class="screen-reader-text">Department</span><select data-vfilter="dept"><option value="">Department</option><?php foreach ( $depts as $d ) : ?><option><?php echo esc_html( $d ); ?></option><?php endforeach; ?></select></label>
					<label class="mb-select mb-select--sm mb-vfilter"><span class="screen-reader-text">Location</span><select data-vfilter="loc"><option value="">Location</option><?php foreach ( $locs as $l ) : ?><option><?php echo esc_html( $l ); ?></option><?php endforeach; ?></select></label>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( $jobs ) : ?>
			<ul class="mb-vacancies" data-stagger>
				<?php foreach ( $jobs as $j ) : ?>
					<?php
					$d = wp_get_post_terms( $j->ID, 'mb_department', array( 'fields' => 'names' ) );
					$l = get_post_meta( $j->ID, '_mb_location', true );
					$t = get_post_meta( $j->ID, '_mb_type', true );
					?>
					<li class="mb-vacancy" data-item data-dept="<?php echo esc_attr( implode( '|', $d ) ); ?>" data-loc="<?php echo esc_attr( $l ); ?>">
						<div>
							<h3 class="mb-vacancy__title"><?php echo esc_html( $j->post_title ); ?></h3>
							<p class="mb-vacancy__meta"><?php echo esc_html( implode( ' · ', array_filter( array( implode( ', ', $d ), $l, $t ) ) ) ); ?></p>
						</div>
						<?php echo mb_btn( 'View Role', get_permalink( $j ), 'outline' ); // phpcs:ignore ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php else : ?>
			<div class="mb-novacancy" data-anim="fade">
				<p>There are no vacancies listed at the moment. Please check this page again for future opportunities.</p>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
