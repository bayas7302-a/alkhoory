<?php
/**
 * Template Name: Mabani — Company Overview
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;
get_header();

echo mb_hero( // phpcs:ignore
	array(
		'label'   => 'About Mabani Steel',
		'title'   => 'Steel Expertise with Your Project in Mind.',
		'text'    => 'We design, manufacture, supply and erect steel building structures, connecting technical expertise with the practical requirements of construction.',
		'img'     => 'about-company',
		'alt'     => 'Welding at Mabani Steel',
		'buttons' => mb_btn( 'Explore Our Capabilities', 'engineering', 'primary' ),
	)
);

echo mabani_split( // phpcs:ignore
	array(
		'label' => 'Who We Are',
		'title' => 'A Manufacturing Partner from Design to Installation.',
		'paras' => array(
			'Based in the UAE, Mabani Steel provides Pre-Engineered Buildings, Hot-Rolled Steel Structures and building accessories for a range of industries.',
			'Our work brings engineering, production and project delivery into a coordinated service. We engage with clients to understand what a structure needs to achieve and how it will be manufactured, delivered and assembled.',
		),
		'img'   => 'dsc0371',
		'alt'   => 'Mabani Steel team member inspecting a steel member',
	)
);
?>

<section class="mb-section mb-section--surface">
	<div class="mb-container">
		<?php echo mb_head( 'Mabani at a Glance', 'The Scale Behind Every Structure' ); // phpcs:ignore ?>
		<div class="mb-stats" data-stagger>
			<?php
			echo mb_stat( 4000, '+', 'Projects supplied' ); // phpcs:ignore
			echo mb_stat( 70, '+', 'Countries served' ); // phpcs:ignore
			echo mb_stat( 120000, 'MT', 'Combined annual production capacity (up to)' ); // phpcs:ignore
			echo mb_stat( 2, '', 'UAE manufacturing facilities' ); // phpcs:ignore
			?>
		</div>
	</div>
</section>

<section class="mb-section mb-section--dark">
	<div class="mb-container">
		<?php echo mb_head( 'How We Work', 'Understanding the Brief. Connecting the Teams.', '', true ); // phpcs:ignore ?>
		<?php
		echo mb_numbered( // phpcs:ignore
			array(
				array( 'Start with the requirement', 'We consider the building’s purpose, project specifications and construction context before developing the solution.' ),
				array( 'Bring design closer to production', 'Design teams in Dubai and India support engineering, modelling and detailing, working with manufacturing and delivery teams.' ),
				array( 'Carry the detail through to site', 'Coordination continues through component preparation, delivery and erection where included in the project scope.' ),
			)
		);
		?>
	</div>
</section>

<section class="mb-section mb-section--surface">
	<div class="mb-container">
		<?php echo mb_head( 'What Sets Mabani Apart', 'The Capability Behind the Commitment.' ); // phpcs:ignore ?>
		<div class="mb-grid mb-grid--4" data-stagger>
			<?php
			echo mb_card( 'Dedicated design expertise', 'Teams supporting structural development and project documentation.', 'peb' ); // phpcs:ignore
			echo mb_card( 'Specialist manufacturing', 'UAE production facilities equipped for steel fabrication and processing.', 'dsc0301' ); // phpcs:ignore
			echo mb_card( 'Automatic blasting and painting', 'A distinctive manufacturing capability that connects surface preparation and coating with the production workflow.', 'services2-painting' ); // phpcs:ignore
			echo mb_card( 'Erection experience', 'Site engineers and installation teams supporting the assembly of steel structures.', 'mageco-2' ); // phpcs:ignore
			?>
		</div>
	</div>
</section>

<section class="mb-section">
	<div class="mb-container">
		<?php echo mb_head( 'Our Journey', 'Building Our Experience, Project by Project.', 'Mabani’s experience has grown through the structures we supply, the industries we serve and the relationships we build with our clients.' ); // phpcs:ignore ?>
		<?php
		/*
		 * TODO: Milestones 02–05 dates and wording must be supplied and approved by Mabani.
		 * Only "2 April 2006 — Date of Establishment & RAK Facility" is confirmed.
		 * Unconfirmed milestones are shown to logged-in editors only.
		 */
		$milestones = array(
			array( '2006', 'Date of Establishment & RAK Facility', 'Mabani Steel is established on 2 April 2006 and production begins at the Ras Al Khaimah campus.', true ),
			array( 'Milestone 02', 'International Growth', 'Projects supplied beyond the UAE across the GCC, Africa, South Asia and the Far East.', false ),
			array( 'Milestone 03', 'HRSS Expansion', 'Hot-Rolled Steel Structures capability expanded for complex industrial and infrastructure projects.', false ),
			array( 'Milestone 04', 'DXB Facility Established', 'A second manufacturing facility opens in Dubai, extending the UAE production footprint.', false ),
			array( 'Milestone 05', 'RAK Painting Facility Expansion', 'Automatic blasting and painting capacity expanded at the Ras Al Khaimah campus.', false ),
		);
		$show_all   = current_user_can( 'edit_pages' );
		?>
		<div class="mb-timeline" data-timeline>
			<div class="mb-timeline__track" aria-hidden="true"><span data-track></span></div>
			<ol class="mb-timeline__list">
				<?php foreach ( $milestones as $m ) : ?>
					<?php
					if ( ! $m[3] && ! $show_all ) {
						continue;
					}
					?>
					<li class="mb-timeline__item<?php echo $m[3] ? '' : ' is-unconfirmed'; ?>" data-step>
						<span class="mb-timeline__dot" aria-hidden="true"></span>
						<p class="mb-timeline__year"><?php echo esc_html( $m[0] ); ?></p>
						<h3 class="mb-timeline__title"><?php echo esc_html( $m[1] ); ?></h3>
						<p class="mb-timeline__text"><?php echo esc_html( $m[2] ); ?></p>
						<?php echo $m[3] ? '' : mb_todo( 'Date and wording to be confirmed by Mabani — hidden from public visitors.' ); // phpcs:ignore ?>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</div>
</section>

<section class="mb-section mb-section--surface">
	<div class="mb-container">
		<?php echo mb_head( 'Explore Further', 'Continue Exploring Mabani' ); // phpcs:ignore ?>
		<div class="mb-grid mb-grid--3" data-stagger>
			<?php
			echo mb_card( 'Facilities & Global Presence', 'Discover our manufacturing footprint and project reach.', 'office-rak', mb_url( 'facilities' ) ); // phpcs:ignore
			echo mb_card( 'Technology & Automation', 'See the machinery and digital capabilities behind production.', 'products2', mb_url( 'technology' ) ); // phpcs:ignore
			echo mb_card( 'Project Portfolio', 'Explore the application of our steel solutions.', 'jeddah-1', mb_url( 'projects' ) ); // phpcs:ignore
			?>
		</div>
		<div class="mb-btns" data-anim="fade">
			<?php echo mb_btn( 'Explore Our Facilities', 'facilities', 'primary' ) . mb_btn( 'Explore Technology', 'technology', 'outline' ) . mb_btn( 'View Projects', 'projects', 'outline' ); // phpcs:ignore ?>
		</div>
	</div>
</section>

<?php
echo mb_enquiry( 'Bring Us into the Conversation Early.', 'Discuss your project at concept, tender or construction-planning stage so we can understand the support you need.', mb_btn( 'Discuss Your Project', 'quote', 'primary' ) ); // phpcs:ignore
get_footer();
