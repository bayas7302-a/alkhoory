<?php
/**
 * Template Name: Mabani — Engineering
 *
 * Matches Figma frame 111:20 "Capabilities / Engineering".
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;
get_header();

echo mb_hero( // phpcs:ignore
	array(
		'label'   => 'Engineering',
		'title'   => 'Turning Requirements Into|Buildable Steel Solutions.',
		'text'    => 'Structural design, modelling and detailing developed with manufacturing and installation in mind.',
		'img'     => 'peb',
		'alt'     => 'Pre-engineered building system model',
		'buttons' => mb_btn( 'Speak to Our Engineering Team', 'quote', 'primary' ),
	)
);

echo mabani_split( // phpcs:ignore
	array(
		'label'   => 'Design & Delivery',
		'title'   => 'Dedicated Teams in Dubai and India.',
		'paras'   => array(
			'Our design teams in the Dubai and India offices support the technical development of Mabani’s steel projects. They work through structural requirements, modelling and detailed documentation, coordinating with production and project teams.',
			'The objective is to carry the design intent clearly from the project brief to the components manufactured and assembled on site.',
		),
		'img'     => 'dsc0371',
		'alt'     => 'Mabani Steel team member checking a steel member',
		'id'      => 'design-delivery',
	)
);
?>

<section class="mb-section mb-section--dark mb-en-scope">
	<div class="mb-container">
		<?php echo mb_head( 'Engineering Scope', 'Detail That Serves the Project.' ); // phpcs:ignore ?>
		<?php
		echo mb_numbered( // phpcs:ignore
			array(
				array( 'Requirements review', 'Understand the intended use, dimensions, loads and project specifications.' ),
				array( 'Structural design', 'Develop or support the structural solution within the agreed design responsibility.' ),
				array( 'Connection design', 'Resolve connections in line with the project’s engineering scope and interfaces.' ),
				array( 'Modelling and detailing', 'Develop component and assembly information for fabrication and erection.' ),
				array( 'Project documentation', 'Prepare relevant drawings, material information and technical submissions for review.' ),
			)
		);
		?>
	</div>
</section>

<?php
echo mabani_split( // phpcs:ignore
	array(
		'label'   => 'Digital Modelling',
		'title'   => 'See the Connections Before Fabrication.',
		'paras'   => array(
			'Digital models help teams examine geometry, component relationships and assembly details. Coordinated information makes it easier to identify queries and resolve changes before work progresses into production.',
			'Models and drawings provide a shared reference for the people designing, manufacturing and installing the structure.',
		),
		'img'     => 'peb',
		'alt'     => 'Building system model showing frames and secondary members',
		'buttons' => mb_btn( 'Explore Technology & Automation', 'technology', 'primary' ),
		'bg'      => 'surface',
		'contain' => true,
		'reverse' => true,
		'id'      => 'digital-modelling',
	)
);
?>

<section class="mb-section mb-en-coord">
	<div class="mb-container">
		<div class="mb-grid mb-grid--2 mb-en-features" data-stagger>
			<article class="mb-feature" data-item>
				<div class="mb-feature__media"><?php echo mb_img( 'dsc0366', 'Steel processing on the factory floor', array( 'class' => 'mb-feature__img' ) ); // phpcs:ignore ?></div>
				<div class="mb-feature__body">
					<?php echo mb_eyebrow( 'Manufacturing Coordination' ); // phpcs:ignore ?>
					<h2 class="mb-h3">Design That Understands the Factory Floor.</h2>
					<p class="mb-body">Engineering decisions affect component sizes, connections, processing and handling. Coordination with manufacturing helps translate the design into fabrication information suited to the project and the available production processes.</p>
				</div>
			</article>
			<article class="mb-feature" data-item>
				<div class="mb-feature__media"><?php echo mb_img( 'mageco-2', 'Steel structure under erection', array( 'class' => 'mb-feature__img' ) ); // phpcs:ignore ?></div>
				<div class="mb-feature__body">
					<?php echo mb_eyebrow( 'Installation Coordination' ); // phpcs:ignore ?>
					<h2 class="mb-h3">Considering How the Structure Comes Together.</h2>
					<p class="mb-body">Where erection is included in our scope, engineering information supports the planned assembly sequence, connection details and site coordination. Questions raised during installation are directed back to the relevant technical team.</p>
					<?php echo mb_btn( 'Explore Project Delivery & Erection', 'erection', 'link' ); // phpcs:ignore ?>
				</div>
			</article>
		</div>
	</div>
</section>

<?php
echo mb_enquiry( 'Let’s Work Through the|Technical Requirements.', 'Share your design brief, drawings or tender information so our team can review the engineering support your project needs.', mb_btn( 'Discuss Your Requirements', 'quote', 'primary' ), 'poster3' ); // phpcs:ignore
get_footer();
