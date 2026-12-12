<?php
/**
 * Template Name: Mabani — Facilities & Global Presence
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;
get_header();
$c = mb_contact();

echo mb_hero( // phpcs:ignore
	array(
		'label'   => 'Facilities & Global Presence',
		'title'   => 'UAE Manufacturing. International Reach.',
		'text'    => 'A manufacturing footprint in Ras Al Khaimah and Dubai, supporting steel building projects across more than 70 countries.',
		'img'     => 'office-rak',
		'alt'     => 'Aerial view of the Mabani Steel Ras Al Khaimah campus',
		'buttons' => mb_btn( 'Find an Office', 'contact', 'primary' ),
	)
);
?>

<section class="mb-section">
	<div class="mb-container">
		<?php echo mb_head( 'Manufacturing Footprint', 'Space and Capacity to Deliver.', 'Our two UAE facilities support the production of steel building systems and structural components, backed by engineering, processing and project coordination.' ); // phpcs:ignore ?>
		<div class="mb-grid mb-grid--2" data-stagger>
			<article class="mb-site" id="ras-al-khaimah" data-item>
				<div class="mb-site__media"><?php echo mb_img( 'office-rak', 'Ras Al Khaimah campus', array( 'class' => 'mb-site__img' ) ); // phpcs:ignore ?><span class="mb-fac__tag">Ras Al Khaimah</span></div>
				<div class="mb-site__body">
					<p class="mb-site__num"><strong><span data-count="144600">144,600</span> m²</strong><em>Manufacturing campus</em></p>
					<h3 class="mb-h3">Our Ras Al Khaimah Campus.</h3>
					<p class="mb-body">Located in Al Jazeerah Al Hamra, our Ras Al Khaimah campus brings manufacturing and supporting functions together within an established industrial base.</p>
					<?php echo mb_btn( 'View Location', $c['maps'], 'link' ); // phpcs:ignore ?>
				</div>
			</article>
			<article class="mb-site" id="dubai" data-item>
				<div class="mb-site__media"><?php echo mb_img( 'office-dubai', 'Dubai', array( 'class' => 'mb-site__img' ) ); // phpcs:ignore ?><span class="mb-fac__tag">Dubai</span></div>
				<div class="mb-site__body">
					<p class="mb-site__num"><strong><span data-count="72535">72,535</span> m²</strong><em>Manufacturing facility</em></p>
					<h3 class="mb-h3">Our Dubai Manufacturing Facility.</h3>
					<p class="mb-body">Our Dubai facility forms part of Mabani’s UAE manufacturing footprint, supporting the fabrication and preparation of steel components for project delivery.</p>
					<?php echo mb_btn( 'Contact Our Team', 'contact', 'link' ); // phpcs:ignore ?>
				</div>
			</article>
		</div>
		<div class="mb-capbar" data-anim="fade">
			<p class="mb-capbar__num"><span data-count="120000">120,000</span><span class="mb-stat__suffix">MT</span></p>
			<p class="mb-capbar__text">Combined capacity — up to 120,000 metric tonnes per year.</p>
			<span class="mb-capbar__fill" aria-hidden="true"></span>
		</div>
	</div>
</section>

<?php
echo mabani_split( // phpcs:ignore
	array(
		'label'   => 'Production Capability',
		'title'   => 'From Steel Processing to Prepared Components.',
		'paras'   => array( 'Across our manufacturing operations, specialised machinery supports cutting, drilling, forming, welding and surface treatment. Automatic blasting and painting machinery is a key highlight of Mabani’s production capability.' ),
		'img'     => 'services2-painting',
		'alt'     => 'Painted steel members in the Mabani production hall',
		'buttons' => mb_btn( 'Explore Technology & Automation', 'technology', 'primary' ),
		'bg'      => 'surface',
	)
);
// Designer note: equipment shown against the facility where it is installed — TODO confirm site per machine.
echo mabani_split( // phpcs:ignore
	array(
		'label'   => 'Design Support',
		'title'   => 'Connected with Our Design Teams.',
		'paras'   => array( 'Dedicated teams in Dubai and India provide design, modelling and detailing support, connecting project requirements with our UAE manufacturing operations.' ),
		'img'     => 'peb',
		'alt'     => 'Pre-engineered building system drawing',
		'buttons' => mb_btn( 'Explore Engineering', 'engineering', 'primary' ),
		'reverse' => true,
		'contain' => true,
	)
);
?>

<section class="mb-section mb-section--dark">
	<div class="mb-container mb-gp">
		<div class="mb-gp__text">
			<?php echo mb_eyebrow( 'International Presence', true ) . mb_h( 'Experience Across Markets.' ); // phpcs:ignore ?>
			<p class="mb-body" data-anim="fade">Mabani has supplied more than 4,000 projects across over 70 countries. Our project reach spans different industries, building requirements and construction environments.</p>
			<p class="mb-body" data-anim="fade">Explore our portfolio or contact the appropriate office to discuss requirements in your market.</p>
			<div class="mb-ministats" data-stagger>
				<div data-item><strong><span data-count="4000">4,000</span>+</strong><span>Projects supplied</span></div>
				<div data-item><strong><span data-count="70">70</span>+</strong><span>Countries served</span></div>
				<div data-item><strong><span data-count="2">2</span></strong><span>UAE facilities</span></div>
			</div>
			<div class="mb-btns" data-anim="fade"><?php echo mb_btn( 'View Project Portfolio', 'projects', 'primary' ) . mb_btn( 'View Office Locations', 'contact', 'outline-light' ); // phpcs:ignore ?></div>
		</div>
		<?php get_template_part( 'template-parts/regions' ); ?>
	</div>
</section>

<?php
echo mb_enquiry( 'Find the Right Team for Your Project.', 'Contact our head office or select an office to discuss your project requirements.', mb_btn( 'View Office Locations', 'contact', 'primary' ) . mb_btn( 'Request a Quote', 'quote', 'outline-light' ) ); // phpcs:ignore
get_footer();
