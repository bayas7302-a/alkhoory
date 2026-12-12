<?php
/**
 * Template Name: Mabani — Home
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;
get_header();
$video = mb_opt( 'hero_video' );
$caps  = array(
	array( 'engineering', 'Engineering', 'Structural design, modelling, and detailing that translate project requirements into practical building solutions.', 'Explore Engineering', 'peb' ),
	array( 'peb', 'Pre-Engineered Buildings', 'Integrated steel building systems configured around the space, function, and performance your project requires.', 'Explore Pre-Engineered Buildings', 'erection3' ),
	array( 'hrss', 'Hot-Rolled Steel Structures', 'Fabricated structural steel for complex configurations and demanding operational requirements.', 'Explore Hot-Rolled Steel Structures', 'hamriyah-1' ),
	array( 'accessories', 'Building Accessories', 'Supporting components that complete the building and meet its functional requirements.', 'Explore Building Accessories', 'acc-0479' ),
	array( 'erection', 'Project Delivery & Erection', 'Coordinated supply and on-site installation, bringing fabricated steel components together as a completed structure.', 'Explore Project Delivery & Erection', 'mageco-2' ),
);
?>

<section class="mb-hero mb-hero--home" data-hero>
	<div class="mb-hero__media" data-parallax>
		<?php echo mb_img( 'landing1', 'Steel hangar structure supplied by Mabani Steel', array( 'class' => 'mb-hero__img', 'lazy' => false, 'w' => 1920, 'h' => 1080 ) ); // phpcs:ignore ?>
		<?php if ( $video ) : ?>
			<video class="mb-hero__video" autoplay muted loop playsinline preload="none" poster="<?php echo esc_url( mb_img_url( 'landing1' ) ); ?>" data-hero-video><source src="<?php echo esc_url( $video ); ?>" type="video/mp4"></video>
		<?php endif; ?>
	</div>
	<div class="mb-hero__shade" aria-hidden="true"></div>
	<div class="mb-hero__grid" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
	<div class="mb-container mb-hero__inner">
		<?php echo mb_eyebrow( 'Engineered Steel Building Solutions', true ); // phpcs:ignore ?>
		<h1 class="mb-h1 mb-h1--home" data-split="hero">Framing Your Ambition <em>with Steel</em></h1>
		<p class="mb-lead mb-hero__text" data-anim="fade">Engineering, manufacturing and delivering steel building solutions — from your first requirements to installation on site.</p>
		<div class="mb-btns" data-anim="fade">
			<?php echo mb_btn( 'Explore Our Capabilities', '#capabilities', 'primary' ); // phpcs:ignore ?>
			<?php echo mb_btn( 'Discuss Your Project', 'quote', 'outline-light' ); // phpcs:ignore ?>
		</div>
	</div>
	<a class="mb-scroll" href="#glance" aria-label="Scroll to content"><span class="mb-scroll__line"></span>Scroll</a>
	<span class="mb-hero__line" aria-hidden="true"></span>
</section>

<!-- Mabani at a Glance -->
<section class="mb-section mb-section--surface" id="glance">
	<div class="mb-container">
		<?php echo mb_head( 'Mabani at a Glance', 'The Scale Behind Every Structure' ); // phpcs:ignore ?>
		<div class="mb-stats" data-stagger>
			<?php
			echo mb_stat( 4000, '+', 'Projects supplied' ); // phpcs:ignore
			echo mb_stat( 70, '+', 'Countries served' ); // phpcs:ignore
			echo mb_stat( 120000, 'MT', 'Combined annual production capacity', 'Up to ' ); // phpcs:ignore
			echo mb_stat( 2, '', 'UAE manufacturing facilities' ); // phpcs:ignore
			?>
		</div>
		<?php echo mb_todo( 'Data check — copy says 4,000+ projects; old site said 3,000+. Confirm with Mabani.' ); // phpcs:ignore ?>
	</div>
</section>

<!-- Company Introduction -->
<?php
echo mabani_split( // phpcs:ignore
	array(
		'label'   => 'About Mabani',
		'title'   => 'Your Ambition. Our Steel Expertise.',
		'paras'   => array(
			'Mabani Steel is a UAE-based engineering and manufacturing company providing steel building solutions for industrial, commercial and infrastructure projects.',
			'We bring together design expertise, specialist production capabilities, and site experience to help clients turn their requirements into structures built for their purpose.',
		),
		'img'     => 'dsc0371',
		'alt'     => 'Mabani Steel technician measuring a fabricated steel member',
		'buttons' => mb_btn( 'Discover Mabani', 'overview', 'primary' ),
		'reverse' => true,
	)
);
?>

<!-- Capabilities -->
<section class="mb-section mb-section--dark" id="capabilities">
	<div class="mb-container">
		<?php echo mb_head( 'Capabilities', 'The Expertise to Bring It Together.', 'Five connected capabilities support the design, manufacture, and installation of your steel project.', true ); // phpcs:ignore ?>
		<div class="mb-caps" data-caps>
			<ol class="mb-caps__list" role="tablist" aria-label="Capabilities">
				<?php foreach ( $caps as $i => $c ) : ?>
					<li class="mb-caps__item<?php echo 0 === $i ? ' is-active' : ''; ?>" data-item>
						<button class="mb-caps__tab" role="tab" id="cap-tab-<?php echo (int) $i; ?>" aria-controls="cap-panel" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>" data-cap="<?php echo (int) $i; ?>">
							<span class="mb-caps__n"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
							<span class="mb-caps__name"><?php echo esc_html( $c[1] ); ?></span>
							<span class="mb-caps__timer" aria-hidden="true"><i></i></span>
						</button>
						<div class="mb-caps__desc">
							<p><?php echo esc_html( $c[2] ); ?></p>
							<?php echo mb_btn( $c[3], $c[0], 'link-light' ); // phpcs:ignore ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
			<div class="mb-caps__stage" id="cap-panel" role="tabpanel" data-reveal="image">
				<?php foreach ( $caps as $i => $c ) : ?>
					<figure class="mb-caps__fig<?php echo 0 === $i ? ' is-active' : ''; ?>" data-cap-fig="<?php echo (int) $i; ?>">
						<?php echo mb_img( $c[4], $c[1], array( 'class' => 'mb-caps__img' ) ); // phpcs:ignore ?>
						<figcaption><?php echo esc_html( $c[1] ); ?></figcaption>
					</figure>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="mb-right" data-anim="fade"><?php echo mb_btn( 'Explore All Capabilities', 'engineering', 'link-light' ); // phpcs:ignore ?></div>
	</div>
</section>

<!-- Design & Delivery -->
<section class="mb-section">
	<div class="mb-container">
		<?php echo mb_head( 'Design & Delivery', 'One Project. A Connected Journey.', 'Dedicated design teams in our Dubai and India offices support structural design, modelling and detailing. Their work connects the project brief with manufacturing requirements and the planned erection sequence.' ); // phpcs:ignore ?>
		<div class="mb-journey" data-journey>
			<div class="mb-journey__track" aria-hidden="true"><span data-track></span></div>
			<ol class="mb-journey__steps">
				<?php
				$steps = array(
					array( 'Understand', 'Establish the building’s purpose, site conditions and project scope.', 'peb' ),
					array( 'Design', 'Develop the structural solution, models and drawings through our dedicated design teams.', 'dsc0349' ),
					array( 'Manufacture', 'Fabricate, blast and paint the specified steel components.', 'services2-painting' ),
					array( 'Deliver', 'Coordinate supply with the planned sequence of work.', 'services1-erection' ),
					array( 'Install', 'Assemble the structure through coordinated erection and site activities.', 'erection2' ),
				);
				foreach ( $steps as $i => $s ) :
					?>
					<li class="mb-journey__step" data-step>
						<span class="mb-journey__dot" aria-hidden="true"></span>
						<div class="mb-journey__media"><span class="mb-journey__n"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span><?php echo mb_img( $s[2], $s[0], array( 'class' => 'mb-journey__img' ) ); // phpcs:ignore ?></div>
						<h3 class="mb-journey__title"><?php echo esc_html( $s[0] ); ?></h3>
						<p class="mb-journey__text"><?php echo esc_html( $s[1] ); ?></p>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
		<div class="mb-btns" data-anim="fade">
			<?php echo mb_btn( 'Explore Engineering', 'engineering', 'primary' ); // phpcs:ignore ?>
			<?php echo mb_btn( 'Explore Delivery & Erection', 'erection', 'outline' ); // phpcs:ignore ?>
		</div>
	</div>
</section>

<!-- Manufacturing Facilities -->
<section class="mb-section mb-section--surface">
	<div class="mb-container">
		<?php echo mb_head( 'Manufacturing Facilities', 'Two Facilities. One Mabani Standard.', 'Our facilities in Ras Al Khaimah and Dubai provide the manufacturing footprint to support projects across regional and international markets.' ); // phpcs:ignore ?>
		<div class="mb-fac" data-stagger>
			<a class="mb-fac__card" href="<?php echo esc_url( mb_url( 'facilities' ) ); ?>" data-item data-cursor="Explore">
				<?php echo mb_img( 'office-rak', 'Ras Al Khaimah manufacturing campus', array( 'class' => 'mb-fac__img' ) ); // phpcs:ignore ?>
				<span class="mb-fac__tag">Ras Al Khaimah</span>
				<span class="mb-fac__meta"><strong><span data-count="144600">144,600</span> m²</strong><em>Manufacturing campus</em></span>
				<span class="mb-fac__go"><?php echo mb_arrow(); // phpcs:ignore ?></span>
			</a>
			<a class="mb-fac__card" href="<?php echo esc_url( mb_url( 'facilities' ) ); ?>" data-item data-cursor="Explore">
				<?php echo mb_img( 'office-dubai', 'Dubai manufacturing facility', array( 'class' => 'mb-fac__img' ) ); // phpcs:ignore ?>
				<span class="mb-fac__tag">Dubai</span>
				<span class="mb-fac__meta"><strong><span data-count="72535">72,535</span> m²</strong><em>Manufacturing facility</em></span>
				<span class="mb-fac__go"><?php echo mb_arrow(); // phpcs:ignore ?></span>
			</a>
		</div>
		<div class="mb-capbar" data-anim="fade">
			<p class="mb-capbar__num"><span data-count="120000">120,000</span><span class="mb-stat__suffix">MT</span></p>
			<p class="mb-capbar__text">Combined annual production capacity of up to 120,000 metric tonnes.</p>
			<span class="mb-capbar__fill" aria-hidden="true"></span>
			<?php echo mb_btn( 'Explore Our Facilities', 'facilities', 'white' ); // phpcs:ignore ?>
		</div>
	</div>
</section>

<!-- Technology & Automation -->
<section class="mb-section mb-section--petrol mb-tech">
	<div class="mb-tech__media" data-parallax><?php echo mb_img( 'services2-painting', 'Steel members after automatic blasting and painting', array( 'class' => 'mb-tech__img' ) ); // phpcs:ignore ?></div>
	<div class="mb-container mb-tech__inner">
		<div class="mb-tech__text">
			<?php echo mb_eyebrow( 'Technology & Automation', true ); // phpcs:ignore ?>
			<?php echo mb_h( 'Precision Behind the Production.' ); // phpcs:ignore ?>
			<p class="mb-lead" data-anim="fade">Specialised machinery, CNC equipment and digital modelling connect engineering decisions with the factory floor.</p>
			<p class="mb-body" data-anim="fade">A major highlight of Mabani’s manufacturing capability is automatic blasting and painting machinery, supporting controlled surface preparation and coating application as part of the production process.</p>
			<div class="mb-pillars" data-stagger>
				<div class="mb-pillar" data-item><h3>Modelling &amp; Detailing</h3><p>Develop the information needed for fabrication and assembly.</p></div>
				<div class="mb-pillar" data-item><h3>CNC &amp; Specialised Machinery</h3><p>Support accurate cutting, drilling and component processing.</p></div>
				<div class="mb-pillar mb-pillar--accent" data-item><h3>Automatic Blasting &amp; Painting</h3><p>Prepare and coat steel through controlled production stages.</p></div>
			</div>
			<div class="mb-btns" data-anim="fade"><?php echo mb_btn( 'Explore Technology & Automation', 'technology', 'primary' ); // phpcs:ignore ?></div>
		</div>
	</div>
</section>

<!-- Quality & HSE -->
<section class="mb-section">
	<div class="mb-container mb-split">
		<div class="mb-split__media" data-reveal="image"><?php echo mb_img( 'dsc0364', 'Fabrication work at a Mabani Steel facility', array( 'class' => 'mb-split__img' ) ); // phpcs:ignore ?></div>
		<div class="mb-split__text">
			<?php echo mb_eyebrow( 'Quality & HSE' ); // phpcs:ignore ?>
			<?php echo mb_h( 'Attention to Every Detail. Care at Every Stage.' ); // phpcs:ignore ?>
			<p class="mb-body" data-anim="fade">Our approach to quality, health, safety and the environment supports the way we manufacture and work on site — with attention to materials, workmanship and the people involved.</p>
			<div class="mb-btns" data-anim="fade">
				<?php echo mb_btn( 'Explore Quality & HSE', 'quality', 'primary' ); // phpcs:ignore ?>
				<?php echo mb_btn( 'View Certifications', 'certifications', 'outline' ); // phpcs:ignore ?>
			</div>
		</div>
	</div>
</section>

<!-- Industries Served -->
<section class="mb-section mb-section--dark">
	<div class="mb-container">
		<?php echo mb_head( 'Industries Served', 'Supporting the Spaces Industries Depend On.', 'From manufacturing and storage to transport, commerce and energy, our steel solutions support a broad range of building requirements.', true ); // phpcs:ignore ?>
		<div class="mb-tiles mb-tiles--5" data-stagger>
			<?php
			$ind = array( 'Industrial & Manufacturing' => 'steelplant-1', 'Warehousing & Logistics' => 'borouge-1', 'Aviation' => 'hangar-dwc-1', 'Commercial & Retail' => 'ikea-1', 'Energy & Utilities' => 'noor-1' );
			$n   = 0;
			foreach ( $ind as $t => $img ) {
				echo mb_tile( $t, $img, sprintf( '%02d', ++$n ), mb_url( 'projects' ) . '?industry=' . rawurlencode( $t ) ); // phpcs:ignore
			}
			?>
		</div>
		<div class="mb-right" data-anim="fade"><?php echo mb_btn( 'Explore Our Projects', 'projects', 'link-light' ); // phpcs:ignore ?></div>
	</div>
</section>

<!-- Featured Projects -->
<section class="mb-section">
	<div class="mb-container">
		<div class="mb-head mb-head--split">
			<div class="mb-head__main"><?php echo mb_eyebrow( 'Featured Projects' ) . mb_h( 'Ambition, Built in Steel.' ); // phpcs:ignore ?></div>
			<div class="mb-head__side"><p data-anim="fade">A selection of projects demonstrating the reach and application of Mabani’s steel solutions.</p><?php echo mb_btn( 'View All Projects', 'projects', 'outline' ); // phpcs:ignore ?></div>
		</div>
		<div class="mb-grid mb-grid--3" data-stagger>
			<?php
			foreach ( mb_projects( array( 'Jeddah Airport Aircraft Maintenance Hangars', 'Hamriyah Independent Power Project', 'Avenues Mall, Dubai Silicon Oasis' ), 3 ) as $pid ) {
				echo mb_project_card( $pid ); // phpcs:ignore
			}
			?>
		</div>
	</div>
</section>

<!-- Global Presence -->
<section class="mb-section mb-section--dark">
	<div class="mb-container mb-gp">
		<div class="mb-gp__text">
			<?php echo mb_eyebrow( 'Global Presence', true ) . mb_h( 'From the UAE to Projects Around the World.' ); // phpcs:ignore ?>
			<p class="mb-body" data-anim="fade">Our manufacturing base and regional presence connect clients with Mabani’s expertise across international markets. Explore where we work and find the team closest to your project.</p>
			<div class="mb-ministats" data-stagger>
				<div data-item><strong><span data-count="4000">4,000</span>+</strong><span>Projects supplied</span></div>
				<div data-item><strong><span data-count="70">70</span>+</strong><span>Countries served</span></div>
				<div data-item><strong><span data-count="2">2</span></strong><span>UAE facilities</span></div>
			</div>
			<div class="mb-btns" data-anim="fade"><?php echo mb_btn( 'Explore Our Global Presence', 'facilities', 'white' ); // phpcs:ignore ?></div>
		</div>
		<?php get_template_part( 'template-parts/regions' ); ?>
	</div>
</section>

<!-- Sustainability -->
<?php
echo mabani_split( // phpcs:ignore
	array(
		'label'   => 'Sustainability',
		'title'   => 'Making Better Use of What We Build With.',
		'paras'   => array( 'Our focus on minimising wastage starts with design and continues through production. Digital modelling, CNC processing and automatic blasting and painting support more controlled operations and help address avoidable errors, rework and material use.' ),
		'img'     => 'acc-0428',
		'alt'     => 'Coil processing machinery at Mabani Steel',
		'buttons' => mb_btn( 'Explore Sustainability', 'sustainability', 'primary' ),
		'bg'      => 'surface',
	)
);

echo mb_enquiry( // phpcs:ignore
	'What Are You Planning to Build?',
	'Share your project requirements with our team. Let’s explore the steel solution to bring them together.',
	mb_btn( 'Request a Quote', 'quote', 'primary' ) . mb_btn( 'Contact Our Team', 'contact', 'outline-light' ),
	'poster1',
	'Final Enquiry · Start Your Project'
);

get_footer();
