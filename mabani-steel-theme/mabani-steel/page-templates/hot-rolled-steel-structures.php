<?php
/**
 * Template Name: Mabani — Hot-Rolled Steel Structures
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;
get_header();

echo mb_hero( // phpcs:ignore
	array(
		'label'   => 'Hot-Rolled Steel Structures',
		'title'   => 'Structural Steel for Demanding Applications.',
		'text'    => 'Fabrication and project support for structures with complex geometry, equipment loads and operational requirements.',
		'img'     => 'hamriyah-2',
		'alt'     => 'Hot-rolled steel structure under construction',
		'buttons' => mb_btn( 'Discuss Your Structural Steel Project', 'quote', 'primary' ),
	)
);

echo mabani_split( // phpcs:ignore
	array(
		'label' => 'Introduction',
		'title' => 'Built Around the Structural Brief.',
		'paras' => array(
			'Hot-rolled steel structures support applications such as industrial plants, pipe racks, platforms and equipment-supporting frameworks.',
			'Mabani works with project specifications and consultant designs, providing engineering input, detailing, fabrication and delivery within the agreed scope. Erection services can also be included.',
		),
		'img'   => 'hrss-0305',
		'alt'   => 'Fabrication of hot-rolled steel members',
	)
);
?>

<section class="mb-section mb-section--dark">
	<div class="mb-container">
		<?php echo mb_head( 'Technical Development', 'From Design Information to Fabrication Detail.', '', true ); // phpcs:ignore ?>
		<?php
		echo mb_numbered( // phpcs:ignore
			array(
				array( 'Connection development', 'Engineering of connections within the assigned design scope.' ),
				array( '3D modelling', 'Visual coordination of steel members and interfaces.' ),
				array( 'Shop and erection drawings', 'Information supporting component fabrication and assembly.' ),
				array( 'Material schedules', 'Component and quantity information supporting production planning.' ),
			)
		);
		?>
		<div class="mb-btns" data-anim="fade"><?php echo mb_btn( 'Explore Engineering', 'engineering', 'white' ); // phpcs:ignore ?></div>
	</div>
</section>

<?php
echo mabani_split( // phpcs:ignore
	array(
		'label'   => 'Fabrication & Surface Treatment',
		'title'   => 'Processed, Prepared and Ready for Delivery.',
		'paras'   => array( 'Specialised machinery supports component processing and fabrication. Automatic blasting and painting machinery forms part of Mabani’s surface-treatment capability, preparing and coating steel to the specified project requirements.' ),
		'img'     => 'services2-painting',
		'alt'     => 'Coated steel components ready for delivery',
		'buttons' => mb_btn( 'Explore Technology & Automation', 'technology', 'primary' ),
		'reverse' => true,
		'bg'      => 'surface',
	)
);
?>

<section class="mb-section">
	<div class="mb-container">
		<?php echo mb_head( 'Applications', 'Structures That Support Operations.' ); // phpcs:ignore ?>
		<div class="mb-tiles mb-tiles--3" data-stagger>
			<?php
			$apps = array( 'Industrial Plants' => 'steelplant-1', 'Equipment Supports' => 'pj-woodchip', 'Pipe Racks' => 'hrss-0488', 'Platforms' => 'hrss-0322', 'Power Projects' => 'hamriyah-1', 'Commercial Structures' => 'pj-cityland' );
			$n    = 0;
			foreach ( $apps as $t => $img ) {
				echo mb_tile( $t, $img, sprintf( '%02d', ++$n ) ); // phpcs:ignore
			}
			?>
		</div>
	</div>
</section>

<?php
echo mabani_split( // phpcs:ignore
	array(
		'label'   => 'Installation Support',
		'title'   => 'Coordination Beyond Fabrication.',
		'paras'   => array( 'Where included in the contract, our erection team works with project stakeholders to coordinate deliveries and installation around the approved drawings and agreed site programme.' ),
		'img'     => 'jeddah-2',
		'alt'     => 'Steel structure erection on site',
		'buttons' => mb_btn( 'Explore Project Delivery & Erection', 'erection', 'primary' ),
		'bg'      => 'surface',
	)
);
?>

<section class="mb-section">
	<div class="mb-container">
		<div class="mb-head mb-head--split">
			<div class="mb-head__main"><?php echo mb_eyebrow( 'Related Projects' ) . mb_h( 'Structural Steel in Application.' ); // phpcs:ignore ?></div>
			<div class="mb-head__side"><p data-anim="fade">Discover projects demonstrating the use of Mabani’s hot-rolled steel solutions.</p><?php echo mb_btn( 'View Projects', 'projects', 'outline' ); // phpcs:ignore ?></div>
		</div>
		<?php /* Only projects tagged Hot-Rolled Steel Structures are listed (verified scope per Designer note). */ ?>
		<div class="mb-grid mb-grid--3" data-stagger>
			<?php
			foreach ( mb_projects( array(), 3, 'Hot-Rolled Steel Structures' ) as $pid ) {
				echo mb_project_card( $pid ); // phpcs:ignore
			}
			?>
		</div>
	</div>
</section>

<?php
echo mb_enquiry( 'Share the Structure You Need to Deliver.', 'Send your drawings, specifications and scope of work so we can review the fabrication and installation requirements.', mb_btn( 'Request a Quote', 'quote', 'primary' ) ); // phpcs:ignore
get_footer();
