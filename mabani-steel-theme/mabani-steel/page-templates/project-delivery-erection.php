<?php
/**
 * Template Name: Mabani — Project Delivery & Erection
 *
 * Layout follows Figma frame 112:237 (Capabilities / Project Delivery & Erection).
 * Page styles: assets/css/pages/erection.css.
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;
get_header();

echo mb_hero( // phpcs:ignore
	array(
		'label'   => 'Project Delivery & Erection',
		'title'   => 'From Prepared Components|to an Installed Structure.',
		'text'    => 'Coordinating steel supply, site activities and erection — the on-site installation and assembly of the building structure.',
		'img'     => 'mageco-2',
		'alt'     => 'Cranes erecting steel frames on site',
		'buttons' => mb_btn( 'Discuss Delivery & Installation', 'quote', 'primary' ),
	)
);

echo mabani_split( // phpcs:ignore
	array(
		'label' => 'Project Coordination',
		'title' => 'A Clear Plan for What|Happens on Site.',
		'paras' => array(
			'The transition from factory to site calls for coordination between engineering, production, logistics and erection teams.',
			'Mabani’s project team works through the agreed scope, approved information and construction programme so that delivery and installation activities are planned together.',
		),
		'img'   => 'erection3',
		'alt'   => 'Steel structure being erected on site',
	)
);

echo mabani_split( // phpcs:ignore
	array(
		'label'   => 'Design & Delivery Connection',
		'title'   => 'Technical Support|Behind the Site Work.',
		'paras'   => array( 'Dedicated design teams in Dubai and India provide engineering, modelling and detailing support. Coordination with those teams helps the people on site clarify drawings, connections and technical interfaces during delivery and erection.' ),
		'img'     => 'dsc0371',
		'alt'     => 'Engineer checking a fabricated steel member',
		'reverse' => true,
		'bg'      => 'surface',
	)
);
?>

<section class="mb-section mb-section--dark pg-considerations">
	<div class="mb-container">
		<?php echo mb_head( 'Delivery Planning', 'Supply Aligned With the Work Sequence.', '', true, 'pg-head pg-head--48' ); // phpcs:ignore ?>
		<?php
		echo mb_numbered( // phpcs:ignore
			array(
				array( 'Component coordination', 'Review the components needed for each stage of erection.' ),
				array( 'Delivery sequence', 'Plan dispatch around the agreed programme and site arrangements.' ),
				array( 'Site readiness', 'Coordinate access, unloading and storage requirements with the project team.' ),
				array( 'Progress communication', 'Keep relevant teams informed of programme changes and dependencies.' ),
			)
		);
		?>
	</div>
</section>

<?php
echo mabani_split( // phpcs:ignore
	array(
		'label' => 'Erection & Installation',
		'title' => 'Bringing the|Structure Together.',
		'paras' => array(
			'Our erection capability supports the assembly of steel members and associated building elements within the contracted scope.',
			'Site engineers and safety personnel coordinate the work with the approved drawings, installation requirements and project-specific site arrangements. Interfaces with other contractors are addressed through the project coordination process.',
		),
		'img'   => 'services1-erection',
		'alt'   => 'Erected steel frame viewed from inside the structure',
	)
);
?>

<section class="mb-section mb-section--surface pg-scope">
	<div class="mb-container">
		<?php echo mb_head( 'Scope of Site Services', 'Defined Around the Project.', '', false, 'pg-head' ); // phpcs:ignore ?>
		<div class="mb-grid mb-grid--4 pg-cards" data-stagger>
			<?php
			echo mb_card( 'Structural assembly', 'Erection of primary and secondary steel members.', 'erection2' ); // phpcs:ignore
			echo mb_card( 'Connections', 'Assembly and connection work in accordance with approved project information.', 'hamriyah-2' ); // phpcs:ignore
			echo mb_card( 'Building envelope', 'Installation of roof and wall elements where included in the scope.', 'erection4' ); // phpcs:ignore
			echo mb_card( 'Completion', 'Inspection coordination and resolution of outstanding installation items within the agreed works.', 'mageco-2' ); // phpcs:ignore
			?>
		</div>
	</div>
</section>

<?php
echo mabani_split( // phpcs:ignore
	array(
		'label'   => 'Safety & Quality on Site',
		'title'   => 'Installation With|Attention to People|and Workmanship.',
		'paras'   => array( 'Site planning considers work activities, access, lifting and the people involved. Quality checks support the installation requirements, while coordination helps teams address issues as the structure progresses.' ),
		'img'     => 'dsc0364',
		'alt'     => 'Steel worker grinding a fabricated member',
		'buttons' => mb_btn( 'Explore Quality & HSE', 'quality', 'primary' ),
		'reverse' => true,
	)
);

echo mb_enquiry( 'Planning the Next Stage|of Construction?', 'Share your scope, location, drawings and proposed programme so our team can review the delivery and erection requirements.', mb_btn( 'Request a Quote', 'quote', 'primary' ), 'poster3' ); // phpcs:ignore
get_footer();
