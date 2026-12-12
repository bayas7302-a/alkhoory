<?php
/**
 * Template Name: Mabani — Quality & HSE
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;
get_header();

echo mb_hero( // phpcs:ignore
	array(
		'label'   => 'Quality & HSE',
		'title'   => 'Defined Requirements. Careful Execution.',
		'text'    => 'Quality, health, safety and environmental considerations across manufacturing and installation.',
		'img'     => 'dsc0357',
		'alt'     => 'Fabricated steel members on the factory floor',
		'buttons' => mb_btn( 'View Certifications', 'certifications', 'primary' ),
	)
);

echo mabani_split( // phpcs:ignore
	array(
		'label' => 'Quality Approach',
		'title' => 'Check the Work Against the Requirement.',
		'paras' => array(
			'Mabani’s approach to quality connects project specifications with the way components are prepared, fabricated, coated and installed.',
			'Clear information, inspection and coordination help teams identify issues and address them at the relevant stage of work.',
		),
		'img'   => 'dsc0349',
		'alt'   => 'Quality checks on fabricated steel',
	)
);
?>

<section class="mb-section mb-section--dark">
	<div class="mb-container">
		<?php echo mb_head( 'Quality & HSE', 'Quality Focus Areas', '', true ); // phpcs:ignore ?>
		<?php
		echo mb_numbered( // phpcs:ignore
			array(
				array( 'Materials & Components', 'Review material and component requirements against the project specification.' ),
				array( 'Fabrication', 'Check dimensions, connections and workmanship against the approved information.' ),
				array( 'Surface Preparation & Coating', 'Review preparation and coating requirements alongside the production process, including automatic blasting and painting where appropriate.' ),
				array( 'Site Installation', 'Coordinate checks associated with erection and the agreed scope of works.' ),
			)
		);
		?>
	</div>
</section>

<?php
echo mabani_split( // phpcs:ignore
	array(
		'label'   => 'Health & Safety',
		'title'   => 'Consider the People Behind Every Activity.',
		'paras'   => array(
			'Factory and site work involve different equipment, tasks and working conditions. Planning, supervision and clear communication help teams understand the hazards and controls relevant to their work.',
			'Our site engineering and safety personnel support coordination of erection activities with the project’s safety requirements.',
		),
		'img'     => 'erection3',
		'alt'     => 'Site erection activities',
		'reverse' => true,
	)
);

echo mabani_split( // phpcs:ignore
	array(
		'label'   => 'Environmental Considerations',
		'title'   => 'Responsibility in How the Work Is Carried Out.',
		'paras'   => array( 'Our environmental focus includes minimising unnecessary material use and avoiding preventable rework. The Sustainability page explains how modelling, machinery and production control support that approach.' ),
		'img'     => 'acc-0428',
		'alt'     => 'Coil processing machinery',
		'buttons' => mb_btn( 'Explore Sustainability', 'sustainability', 'primary' ),
		'bg'      => 'surface',
	)
);

echo mb_enquiry( 'Information to Support Your Review.', 'Discuss the quality submissions, inspection requirements and supporting documentation needed for your project during the scope review.', mb_btn( 'View Certifications', 'certifications', 'primary' ) . mb_btn( 'Contact Our Team', 'contact', 'outline-light' ), 'poster1', 'Project Documentation' ); // phpcs:ignore
get_footer();
