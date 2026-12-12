<?php
/**
 * Template Name: Mabani — Pre-Engineered Buildings
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;
get_header();

echo mb_hero( // phpcs:ignore
	array(
		'label'   => 'Pre-Engineered Buildings',
		'title'   => 'Engineered Around Your Building’s Purpose.',
		'text'    => 'A coordinated steel building system shaped around your required space, structural loads and operational needs.',
		'img'     => 'fire-1',
		'alt'     => 'Pre-engineered building frame',
		'buttons' => mb_btn( 'Discuss Your PEB Project', 'quote', 'primary' ) . mb_btn( 'Explore the Building System', '#system', 'outline-light' ),
	)
);

echo mabani_split( // phpcs:ignore
	array(
		'label'   => 'Introduction',
		'title'   => 'A Building System Designed to Work Together.',
		'paras'   => array(
			'Pre-Engineered Buildings combine primary steel frames, secondary members, roof and wall systems, and supporting components within one coordinated design.',
			'Each element has a defined role. Together, they form a structural system configured to suit the building’s dimensions, intended use and project requirements.',
		),
		'img'     => 'peb',
		'alt'     => 'Pre-engineered building system components drawing',
		'contain' => true,
	)
);
?>

<section class="mb-section mb-section--surface" id="system">
	<div class="mb-container">
		<?php echo mb_head( 'Building System Components', 'Every Component Has a Role.' ); // phpcs:ignore ?>
		<div class="mb-grid mb-grid--3" data-stagger>
			<?php
			$comp = array(
				array( 'Primary Framing', 'Columns and rafters form the main structural frame and carry the building’s principal loads.', 'dsc0296' ),
				array( 'Secondary Members', 'Purlins, girts and eave struts support the roof and wall systems.', 'products3' ),
				array( 'Roof & Wall Systems', 'Roofing and cladding form the building envelope, with insulation specified to suit project requirements.', 'landing3' ),
				array( 'Connections & Bracing', 'Bolts, bracing and connections join and stabilise the structural system.', 'dsc0353' ),
				array( 'Mezzanine Systems', 'Additional floor space can be incorporated where required by the building’s use and structural design.', 'dsc0337' ),
				array( 'Crane-Supporting Structures', 'Structural provisions can be designed around specified crane loads and operating requirements.', 'hrss-0316' ),
			);
			foreach ( $comp as $i => $c ) {
				echo mb_card( $c[0], $c[1], $c[2], '', sprintf( '%02d', $i + 1 ) ); // phpcs:ignore
			}
			?>
		</div>
	</div>
</section>

<section class="mb-section mb-section--dark">
	<div class="mb-container">
		<?php echo mb_head( 'Design Considerations', 'Start with What Your Building Needs to Do.', '', true ); // phpcs:ignore ?>
		<?php
		echo mb_numbered( // phpcs:ignore
			array(
				array( 'Space & Layout', 'Required floor area, building height, internal clearances and column arrangements.' ),
				array( 'Operations & Access', 'Equipment layouts, storage needs, door openings and the movement of people, vehicles and materials.' ),
				array( 'Structural Requirements', 'Site conditions, specified loads and applicable design criteria.' ),
				array( 'Building Envelope', 'Roofing, wall systems, insulation and openings suited to the project brief.' ),
				array( 'Additional Functions', 'Mezzanines, crane requirements and supporting accessories, where specified.' ),
			)
		);
		?>
		<div class="mb-btns" data-anim="fade"><?php echo mb_btn( 'Speak to Our Engineering Team', 'quote', 'white' ); // phpcs:ignore ?></div>
	</div>
</section>

<section class="mb-section">
	<div class="mb-container">
		<?php echo mb_head( 'Applications', 'Configured for the Way You Work.', 'A PEB layout responds to the activity it houses, whether that means access for loading, clearances around machinery or room for storage and maintenance.' ); // phpcs:ignore ?>
		<div class="mb-tiles mb-tiles--5" data-stagger>
			<?php
			$apps = array( 'Manufacturing Facilities' => 'majdouie-2', 'Warehouses & Logistics Centres' => 'borouge-1', 'Workshops & Service Facilities' => 'dsc0366', 'Commercial Buildings' => 'ikea-1', 'Aviation Facilities' => 'hangar-dwc-1' );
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
		'label'   => 'Installation',
		'title'   => 'Planned Components. Coordinated Assembly.',
		'paras'   => array( 'Erection brings the building system together on site. Where installation is included in Mabani’s scope, our team coordinates component delivery and assembly around the approved drawings and site requirements.' ),
		'img'     => 'mageco-2',
		'alt'     => 'Cranes erecting a pre-engineered building frame',
		'buttons' => mb_btn( 'Explore Project Delivery & Erection', 'erection', 'primary' ),
		'reverse' => true,
		'bg'      => 'surface',
	)
);
?>

<section class="mb-section">
	<div class="mb-container">
		<div class="mb-head mb-head--split">
			<div class="mb-head__main"><?php echo mb_eyebrow( 'Related Projects' ) . mb_h( 'See the System in Practice.' ); // phpcs:ignore ?></div>
			<div class="mb-head__side"><p data-anim="fade">Explore selected Mabani projects featuring Pre-Engineered Building solutions.</p><?php echo mb_btn( 'View All Projects', 'projects', 'outline' ); // phpcs:ignore ?></div>
		</div>
		<div class="mb-grid mb-grid--3" data-stagger>
			<?php
			foreach ( mb_projects( array( 'Borouge Permanent Warehouse', 'Emirates SkyCargo', 'Mageco Warehouses' ), 3, 'Pre-Engineered Buildings' ) as $pid ) {
				echo mb_project_card( $pid ); // phpcs:ignore
			}
			?>
		</div>
	</div>
</section>

<section class="mb-section mb-section--surface mb-section--short">
	<div class="mb-container">
		<?php echo mb_head( 'Related Capabilities', 'Explore the Supporting Expertise.' ); // phpcs:ignore ?>
		<div class="mb-grid mb-grid--3" data-stagger>
			<?php
			echo mb_card( 'Engineering', 'Structural design, modelling, and detailing that translate project requirements into practical building solutions.', '', mb_url( 'engineering' ) ); // phpcs:ignore
			echo mb_card( 'Building Accessories', 'Supporting components that complete the building and meet its functional requirements.', '', mb_url( 'accessories' ) ); // phpcs:ignore
			echo mb_card( 'Project Delivery & Erection', 'Coordinated supply and on-site installation, bringing fabricated steel components together as a completed structure.', '', mb_url( 'erection' ) ); // phpcs:ignore
			?>
		</div>
	</div>
</section>

<?php
echo mb_enquiry( 'Tell Us What Your Building Needs.', 'Share your proposed location, building dimensions, intended use and any specific operational requirements. Our team will help you explore a suitable PEB configuration.', mb_btn( 'Request a Quote', 'quote', 'primary' ) . mb_btn( 'Contact Our Team', 'contact', 'outline-light' ) ); // phpcs:ignore
get_footer();
