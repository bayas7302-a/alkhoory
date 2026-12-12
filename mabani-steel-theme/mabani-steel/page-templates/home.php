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
	array( 'peb', 'Pre-Engineered Buildings', 'Integrated steel building systems configured around the space, function, and performance your project requires.', 'Explore Pre-Engineered Buildings', 'landing2' ),
	array( 'hrss', 'Hot-Rolled Steel Structures', 'Fabricated structural steel for complex configurations and demanding operational requirements.', 'Explore Hot-Rolled Steel Structures', 'hamriyah-1' ),
	array( 'accessories', 'Building Accessories', 'Supporting components that complete the building and meet its functional requirements.', 'Explore Building Accessories', 'acc-0479' ),
	array( 'erection', 'Project Delivery & Erection', 'Coordinated supply and on-site installation, bringing fabricated steel components together as a completed structure.', 'Explore Project Delivery & Erection', 'mageco-2' ),
);
$cap_on = 1; // Figma shows "Pre-Engineered Buildings" (02 / 05) as the featured capability.
?>

<section class="mb-hero mb-hero--home" data-hero>
	<div class="mb-hero__media" data-parallax>
		<?php echo mb_img( 'landing1', 'Steel hangar structure supplied by Mabani Steel', array( 'class' => 'mb-hero__img', 'lazy' => false, 'w' => 1920, 'h' => 1080 ) ); // phpcs:ignore ?>
		<?php if ( $video ) : ?>
			<video class="mb-hero__video" autoplay muted loop playsinline preload="none" poster="<?php echo esc_url( mb_img_url( 'landing1' ) ); ?>" data-hero-video><source src="<?php echo esc_url( $video ); ?>" type="video/mp4"></video>
		<?php endif; ?>
	</div>
	<div class="mb-hero__shade" aria-hidden="true"></div>
	<div class="mb-container mb-hero__inner">
		<?php echo mb_eyebrow( 'Engineered Steel Building Solutions', true ); // phpcs:ignore ?>
		<h1 class="mb-h1 mb-h1--home" data-split="hero">Framing Your <br>Ambition <br><em>With Steel</em></h1>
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
		<?php echo mb_head( 'Mabani at a Glance', 'The Scale Behind|Every Structure' ); // phpcs:ignore ?>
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

<!-- Company Introduction · About Mabani -->
<section class="mb-section mb-about">
	<div class="mb-container mb-about__grid">
		<div class="mb-about__text">
			<?php echo mb_eyebrow( 'Company Introduction · About Mabani' ); // phpcs:ignore ?>
			<?php echo mb_h( 'Your Ambition.|Our Steel Expertise.', 'h2', 'mb-h2 mb-about__title' ); // phpcs:ignore ?>
			<p class="mb-about__lead" data-anim="fade">Mabani Steel is a UAE-based engineering and manufacturing company providing steel building solutions for industrial, commercial, and infrastructure projects.</p>
			<p class="mb-about__body" data-anim="fade">We bring together design expertise, specialist production capabilities, and site experience to help clients turn their requirements into structures built for their purpose.</p>
			<div class="mb-btns" data-anim="fade"><?php echo mb_btn( 'Discover Mabani', 'overview', 'primary' ); // phpcs:ignore ?></div>
		</div>
		<div class="mb-about__visual">
			<span class="mb-about__block" aria-hidden="true"></span>
			<div class="mb-about__media" data-reveal="image"><?php echo mb_img( 'dsc0371', 'Mabani Steel technician measuring a fabricated steel member', array( 'class' => 'mb-about__img', 'w' => 1120, 'h' => 1120 ) ); // phpcs:ignore ?></div>
		</div>
	</div>
</section>

<!-- Capabilities -->
<section class="mb-section mb-section--dark mb-capsec" id="capabilities">
	<div class="mb-container">
		<?php echo mb_head( 'Capabilities', 'The Expertise To|Bring It Together.', 'Five connected capabilities support the design, manufacture, and installation of your steel project.', false, 'mb-head--w400' ); // phpcs:ignore ?>
		<div class="mb-caps" data-caps>
			<ol class="mb-caps__list" role="tablist" aria-label="Capabilities">
				<?php foreach ( $caps as $i => $c ) : ?>
					<li class="mb-caps__item<?php echo $cap_on === $i ? ' is-active' : ''; ?>" data-item>
						<button class="mb-caps__tab" role="tab" id="cap-tab-<?php echo (int) $i; ?>" aria-controls="cap-panel" aria-selected="<?php echo $cap_on === $i ? 'true' : 'false'; ?>" data-cap="<?php echo (int) $i; ?>">
							<span class="mb-caps__n"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
							<span class="mb-caps__name"><?php echo esc_html( $c[1] ); ?></span>
							<span class="mb-caps__timer" aria-hidden="true"><i></i></span>
							<span class="mb-caps__go"><?php echo mb_arrow(); // phpcs:ignore ?></span>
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
					<figure class="mb-caps__fig<?php echo $cap_on === $i ? ' is-active' : ''; ?>" data-cap-fig="<?php echo (int) $i; ?>">
						<?php echo mb_img( $c[4], $c[1], array( 'class' => 'mb-caps__img', 'w' => 1472, 'h' => 1120 ) ); // phpcs:ignore ?>
						<figcaption><span class="mb-caps__count"><?php echo esc_html( sprintf( '%02d / %02d', $i + 1, count( $caps ) ) ); ?></span><?php echo esc_html( $c[1] ); ?></figcaption>
					</figure>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="mb-capsec__foot" data-anim="fade"><?php echo mb_btn( 'Explore All Capabilities', 'engineering', 'link-light' ); // phpcs:ignore ?></div>
	</div>
</section>

<!-- Design & Delivery -->
<section class="mb-section mb-dd">
	<div class="mb-container">
		<?php echo mb_head( 'Design & Delivery', 'One Project.|A Connected Journey.', 'Dedicated design teams in our Dubai and India offices support structural design, modelling and detailing. Their work connects the project brief with manufacturing requirements and the planned erection sequence.', false, 'mb-head--w460' ); // phpcs:ignore ?>
		<div class="mb-journey" data-journey>
			<div class="mb-journey__track" aria-hidden="true"><span data-track></span></div>
			<ol class="mb-journey__steps">
				<?php
				$steps = array(
					array( 'Understand', 'Establish the building’s purpose, site conditions and project scope.', 'peb' ),
					array( 'Design', 'Develop the structural solution, models and drawings through our dedicated design teams.', 'dsc0371' ),
					array( 'Manufacture', 'Fabricate, blast and paint the specified steel components.', 'products2' ),
					array( 'Deliver', 'Coordinate supply with the planned sequence of work.', 'peb-primary-framing' ),
					array( 'Install', 'Assemble the structure through coordinated erection and site activities.', 'mageco-2' ),
				);
				foreach ( $steps as $i => $s ) :
					?>
					<li class="mb-journey__step" data-step>
						<span class="mb-journey__dot" aria-hidden="true"></span>
						<div class="mb-journey__media"><span class="mb-journey__n"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span><?php echo mb_img( $s[2], $s[0], array( 'class' => 'mb-journey__img', 'w' => 472, 'h' => 320 ) ); // phpcs:ignore ?></div>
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
<section class="mb-section mb-section--surface mb-facsec">
	<div class="mb-container">
		<?php echo mb_head( 'Manufacturing Facilities', 'Two Facilities.|One Mabani Standard.', 'Our facilities in Ras Al Khaimah and Dubai provide the manufacturing footprint to support projects across regional and international markets.', false, 'mb-head--w420' ); // phpcs:ignore ?>
		<div class="mb-fac" data-stagger>
			<a class="mb-fac__card" href="<?php echo esc_url( mb_url( 'facilities' ) ); ?>" data-item data-cursor="Explore">
				<?php echo mb_img( 'office-rak', 'Ras Al Khaimah manufacturing campus', array( 'class' => 'mb-fac__img', 'w' => 1560, 'h' => 880 ) ); // phpcs:ignore ?>
				<span class="mb-fac__tag">Ras Al Khaimah</span>
				<span class="mb-fac__meta"><strong><span data-count="144600">144,600</span> m²</strong><em>Manufacturing campus</em></span>
				<span class="mb-fac__go"><?php echo mb_arrow(); // phpcs:ignore ?></span>
			</a>
			<a class="mb-fac__card" href="<?php echo esc_url( mb_url( 'facilities' ) ); ?>" data-item data-cursor="Explore">
				<?php echo mb_img( 'office-dubai', 'Dubai manufacturing facility', array( 'class' => 'mb-fac__img', 'w' => 952, 'h' => 880 ) ); // phpcs:ignore ?>
				<span class="mb-fac__tag">Dubai</span>
				<span class="mb-fac__meta"><strong><span data-count="72535">72,535</span> m²</strong><em>Manufacturing facility</em></span>
				<span class="mb-fac__go"><?php echo mb_arrow(); // phpcs:ignore ?></span>
			</a>
		</div>
		<div class="mb-capbar" data-anim="fade">
			<p class="mb-capbar__num"><span data-count="120000">120,000</span><span class="mb-capbar__unit">MT</span></p>
			<p class="mb-capbar__text">Combined annual production capacity <br>across both UAE facilities</p>
			<span class="mb-capbar__fill" aria-hidden="true"></span>
			<?php echo mb_btn( 'Explore Our Facilities', 'facilities', 'white' ); // phpcs:ignore ?>
		</div>
	</div>
</section>

<!-- Technology & Automation -->
<section class="mb-section mb-section--petrol mb-tech">
	<div class="mb-tech__media" data-parallax><?php echo mb_img( 'services2-painting', 'Steel members after automatic blasting and painting', array( 'class' => 'mb-tech__img', 'w' => 1520, 'h' => 1600 ) ); // phpcs:ignore ?></div>
	<div class="mb-container mb-tech__inner">
		<div class="mb-tech__text">
			<?php echo mb_eyebrow( 'Technology & Automation' ); // phpcs:ignore ?>
			<?php echo mb_h( 'Precision Behind|the Production.' ); // phpcs:ignore ?>
			<p class="mb-lead" data-anim="fade">Specialised machinery, CNC equipment and digital modelling connect engineering decisions with the factory floor.</p>
			<p class="mb-body" data-anim="fade">A major highlight of Mabani’s manufacturing capability is automatic blasting and painting machinery, supporting controlled surface preparation and coating application as part of the production process.</p>
			<div class="mb-pillars" data-stagger>
				<div class="mb-pillar" data-item><h3>Modelling &amp; Detailing</h3><p>Develop the information needed for fabrication and assembly.</p></div>
				<div class="mb-pillar" data-item><h3>CNC &amp; Specialised Machinery</h3><p>Support accurate cutting, drilling and component processing.</p></div>
				<div class="mb-pillar" data-item><h3>Automatic Blasting &amp; Painting</h3><p>Prepare and coat steel through controlled production stages.</p></div>
			</div>
			<div class="mb-btns" data-anim="fade"><?php echo mb_btn( 'Explore Technology & Automation', 'technology', 'primary' ); // phpcs:ignore ?></div>
		</div>
	</div>
</section>

<!-- Quality & HSE -->
<section class="mb-section mb-qhse">
	<div class="mb-container mb-qhse__grid">
		<div class="mb-qhse__media" data-reveal="image"><?php echo mb_img( 'dsc0364', 'Fabrication work at a Mabani Steel facility', array( 'class' => 'mb-qhse__img', 'w' => 1120, 'h' => 1240 ) ); // phpcs:ignore ?></div>
		<div class="mb-qhse__text">
			<?php echo mb_eyebrow( 'Quality & HSE' ); // phpcs:ignore ?>
			<?php echo mb_h( 'Attention to Every Detail.|Care at Every Stage.', 'h2', 'mb-h2 mb-qhse__title' ); // phpcs:ignore ?>
			<p class="mb-qhse__lead" data-anim="fade">Our approach to quality, health, safety, and the environment supports the way we manufacture and work on site - with attention to materials, workmanship, and the people involved.</p>
			<ul class="mb-qlist" data-stagger>
				<li class="mb-qlist__row" data-item><span class="mb-qlist__dot" aria-hidden="true"></span><strong>Quality control systems</strong><span>Testing and inspection at every production stage</span></li>
				<li class="mb-qlist__row" data-item><span class="mb-qlist__dot" aria-hidden="true"></span><strong>Health &amp; safety</strong><span>People-safe operations in the factory and on site</span></li>
				<li class="mb-qlist__row" data-item><span class="mb-qlist__dot" aria-hidden="true"></span><strong>Environmental practices</strong><span>Responsible materials, workmanship and waste handling</span></li>
			</ul>
			<div class="mb-btns" data-anim="fade">
				<?php echo mb_btn( 'Explore Quality & HSE', 'quality', 'primary' ); // phpcs:ignore ?>
				<?php echo mb_btn( 'View Certifications', 'certifications', 'outline' ); // phpcs:ignore ?>
			</div>
		</div>
	</div>
</section>

<!-- Industries Served -->
<section class="mb-section mb-section--dark mb-indsec">
	<div class="mb-container">
		<?php echo mb_head( 'Industries Served', 'Supporting the Spaces|Industries Depend On.', 'From manufacturing and storage to transport, commerce, and energy, our steel solutions support a broad range of building requirements.', false, 'mb-head--w420' ); // phpcs:ignore ?>
		<div class="mb-tiles mb-tiles--5" data-stagger>
			<?php
			$ind = array( 'Industrial & Manufacturing' => 'majdouie-2', 'Warehousing & Logistics' => 'skycargo-1', 'Aviation' => 'hangar-dwc-1', 'Commercial & Retail' => 'ikea-1', 'Energy & Utilities' => 'noor-1' );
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
<section class="mb-section mb-fp">
	<div class="mb-container">
		<div class="mb-head mb-head--split mb-head--w420">
			<div class="mb-head__main"><?php echo mb_eyebrow( 'Featured Projects' ) . mb_h( 'Ambition, Built in Steel.' ); // phpcs:ignore ?></div>
			<div class="mb-head__side"><p data-anim="fade">A selection of projects demonstrating the reach and application of Mabani’s steel solutions.</p><?php echo mb_btn( 'View All Projects', 'projects', 'outline' ); // phpcs:ignore ?></div>
		</div>
		<div class="mb-fp__grid" data-stagger>
			<?php
			$featured = array(
				array( 'Jeddah Airport Aircraft Maintenance Hangars', 'Jeddah, Saudi Arabia', 'Aviation · Hot-Rolled Steel', 'jeddah-1' ),
				array( 'Hamriyah Independent Power Project', 'Sharjah, United Arab Emirates', 'Energy & Utilities · HRSS', 'hamriyah-1' ),
				array( 'Avenues Mall, Dubai Silicon Oasis', 'Dubai, United Arab Emirates', 'Commercial & Retail · PEB', 'avenues-1' ),
			);
			foreach ( $featured as $i => $f ) :
				?>
				<article class="mb-fp__card<?php echo 0 === $i ? ' mb-fp__card--lg' : ''; ?>" data-item>
					<div class="mb-fp__media">
						<?php echo mb_img( $f[3], $f[0], array( 'class' => 'mb-fp__img', 'w' => 0 === $i ? 1256 : 604, 'h' => 920 ) ); // phpcs:ignore ?>
						<span class="mb-fp__tag"><?php echo esc_html( $f[2] ); ?></span>
					</div>
					<h3 class="mb-fp__title"><?php echo esc_html( $f[0] ); ?></h3>
					<p class="mb-fp__loc"><?php echo esc_html( $f[1] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- Global Presence -->
<section class="mb-section mb-section--dark mb-gpsec">
	<div class="mb-container mb-gp">
		<div class="mb-gp__text">
			<?php echo mb_eyebrow( 'Global Presence' ) . mb_h( 'From the UAE to|Projects Around|the World.' ); // phpcs:ignore ?>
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
<section class="mb-section mb-section--surface mb-sus">
	<div class="mb-container mb-sus__grid">
		<div class="mb-sus__media" data-reveal="image"><?php echo mb_img( 'acc-0428', 'Coil processing machinery at Mabani Steel', array( 'class' => 'mb-sus__img', 'w' => 1120, 'h' => 880 ) ); // phpcs:ignore ?></div>
		<div class="mb-sus__text">
			<?php echo mb_eyebrow( 'Sustainability' ); // phpcs:ignore ?>
			<?php echo mb_h( 'Making Better Use of|What We Build With.', 'h2', 'mb-h2 mb-sus__title' ); // phpcs:ignore ?>
			<p class="mb-sus__body" data-anim="fade">Our focus on minimising wastage starts with design and continues through production. Digital modelling, CNC processing and automatic blasting and painting support more controlled operations and help address avoidable errors, rework and material use.</p>
			<div class="mb-btns" data-anim="fade"><?php echo mb_btn( 'Explore Sustainability', 'sustainability', 'primary' ); // phpcs:ignore ?></div>
		</div>
	</div>
</section>

<?php
echo mb_enquiry( // phpcs:ignore
	'What Are You|Planning to Build?',
	'Share your project requirements with our team. Let’s explore the steel solution to bring them together.',
	mb_btn( 'Request a Quote', 'quote', 'primary' ) . mb_btn( 'Contact Our Team', 'contact', 'outline-light' ),
	'poster3',
	'Final Enquiry · Start Your Project'
);

get_footer();
