<?php
/**
 * Template Name: Mabani — Technology & Automation
 *
 * Layout follows Figma frame 112:449 (Technology & Quality / Technology & Automation).
 * Page styles: assets/css/pages/technology.css.
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;
get_header();

echo mb_hero( // phpcs:ignore
	array(
		'label'   => 'Technology & Automation',
		'title'   => 'Machinery and|Modelling|Behind the Detail.',
		'text'    => 'Specialised production equipment, CNC processing and digital engineering supporting the way Mabani prepares steel for construction.',
		'img'     => 'poster4',
		'alt'     => 'Production line at Mabani Steel',
		'buttons' => mb_btn( 'Discuss Your Manufacturing Requirements', 'quote', 'primary' ),
	)
);

echo mabani_split( // phpcs:ignore
	array(
		'label'   => 'Digital Engineering',
		'title'   => 'From the Model to the|Manufactured|Component.',
		'paras'   => array(
			'Design teams in Dubai and India use modelling and detailing to develop the information behind each steel project.',
			'Digital coordination helps examine geometry, connections and component relationships before fabrication. This information supports production planning and the documentation used during assembly.',
		),
		'img'     => 'peb',
		'alt'     => 'Digital building model',
		'buttons' => mb_btn( 'Explore Engineering', 'engineering', 'primary' ),
		'contain' => true,
	)
);
?>

<section class="mb-section mb-section--surface pg-cnc">
	<div class="mb-container">
		<?php echo mb_head( 'CNC & Specialised Machinery', 'Controlled Processing for|Structural Steel.', 'Computer Numerical Control, or CNC, machinery uses programmed instructions to carry out processing operations. Within Mabani’s production capability, CNC and specialised equipment support the preparation of steel plates, sections and building components.', false, 'pg-head pg-head--48' ); // phpcs:ignore ?>
		<div class="mb-grid mb-grid--4 pg-process" data-stagger>
			<?php
			echo mb_card( 'Cutting & Profiling', 'Prepare plate and component shapes to the required geometry.', 'hrss-0316', '', '01' ); // phpcs:ignore
			echo mb_card( 'Drilling & Beam Processing', 'Produce holes and process structural members for their connections and interfaces.', 'tech-drilling', '', '02' ); // phpcs:ignore
			echo mb_card( 'Forming & Fabrication', 'Shape and assemble components for steel building systems.', 'products2', '', '03' ); // phpcs:ignore
			echo mb_card( 'Welding', 'Join fabricated elements in accordance with the applicable project requirements.', 'dsc0364', '', '04' ); // phpcs:ignore
			?>
		</div>
	</div>
</section>

<section class="mb-feature-band pg-blasting" id="blasting-painting" data-band>
	<div class="mb-feature-band__media" data-parallax><?php echo mb_img( 'services2-painting', 'Steel members after automatic blasting and painting', array( 'class' => 'mb-band__img' ) ); // phpcs:ignore ?></div>
	<div class="mb-feature-band__shade" aria-hidden="true"></div>
	<div class="mb-container mb-feature-band__inner">
		<?php echo mb_eyebrow( 'Automatic Blasting & Painting' ); // phpcs:ignore ?>
		<?php echo mb_h( 'A Major Highlight of|Mabani’s|Manufacturing Capability.', 'h2', 'mb-h2 mb-h2--xl' ); // phpcs:ignore ?>
		<p class="mb-lead" data-anim="fade">Automatic blasting and painting machinery brings controlled surface preparation and coating application into the manufacturing workflow.</p>
		<ul class="pg-bullets" data-stagger>
			<li data-item><span class="pg-bullets__sq" aria-hidden="true"></span><span class="pg-bullets__body"><strong>Automatic Blasting</strong><span>Prepares steel surfaces before the specified coating is applied.</span></span></li>
			<li data-item><span class="pg-bullets__sq" aria-hidden="true"></span><span class="pg-bullets__body"><strong>Automatic Painting</strong><span>Supports controlled application of the selected paint system.</span></span></li>
			<li data-item><span class="pg-bullets__sq" aria-hidden="true"></span><span class="pg-bullets__body"><strong>Surface-Treatment Coordination</strong><span>Connects preparation, coating and handling with the wider production sequence.</span></span></li>
		</ul>
		<p class="mb-note" data-anim="fade">Equipment selection and processing depend on the component and project specification. Coating quality also depends on surface condition, application controls and inspection.</p>
	</div>
	<span class="mb-feature-band__tag">Ras Al Khaimah Campus</span>
</section>

<?php
echo mabani_split( // phpcs:ignore
	array(
		'label'   => 'Information and Inspection',
		'title'   => 'Technology Supported|by Technical|Oversight.',
		'paras'   => array( 'Models, drawings and machinery provide the tools; technical review and inspection help confirm that the work meets the project requirements. Teams coordinate changes and queries so that production information remains aligned with the agreed design.' ),
		'img'     => 'dsc0349',
		'alt'     => 'Inspection of fabricated steel',
		'buttons' => mb_btn( 'Explore Quality & HSE', 'quality', 'primary' ),
		'reverse' => true,
	)
);

echo mabani_split( // phpcs:ignore
	array(
		'label'   => 'Resource Use',
		'title'   => 'More Control. Less|Avoidable Work.',
		'paras'   => array( 'Accurate information and controlled processing can help address cutting errors, unnecessary rework and repeated coating operations. These capabilities support Mabani’s focus on minimising wastage.' ),
		'img'     => 'acc-0428',
		'alt'     => 'Coil processing machinery',
		'buttons' => mb_btn( 'Explore Sustainability', 'sustainability', 'primary' ),
		'bg'      => 'surface',
	)
);

echo mb_enquiry( 'Have a Specific|Fabrication|or Coating Requirement?', 'Share your drawings and specifications so we can review suitable manufacturing and surface-treatment options.', mb_btn( 'Contact Our Team', 'contact', 'primary' ), 'poster3' ); // phpcs:ignore
get_footer();
