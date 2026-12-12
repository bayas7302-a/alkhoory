<?php
/**
 * Template Name: Mabani — Building Accessories
 *
 * Layout follows Figma frame 112:38 (Capabilities / Building Accessories).
 * Page styles: assets/css/pages/accessories.css.
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;
get_header();

echo mb_hero( // phpcs:ignore
	array(
		'label'   => 'Building Accessories',
		'title'   => 'The Details That|Complete the Building.',
		'text'    => 'Accessories selected to suit access, ventilation, insulation and everyday building use.',
		'img'     => 'acc-hero-panels',
		'alt'     => 'Formed accessory panels stacked in the Mabani Steel factory',
		'buttons' => mb_btn( 'Discuss Your Accessory Requirements', 'quote', 'primary' ),
	)
);

echo mabani_split( // phpcs:ignore
	array(
		'label' => 'Introduction',
		'title' => 'Specified as Part of|the Whole.',
		'paras' => array(
			'Doors, openings, insulation and ventilation components need to work with the building around them. Mabani coordinates accessories with the structural and envelope requirements of the project.',
			'Our offering combines selected in-house components and specialist sourced products, depending on the required specification.',
		),
		'img'   => 'acc-0436',
		'alt'   => 'Accessory components being formed at Mabani Steel',
	)
);
?>

<section class="mb-section mb-section--surface pg-categories">
	<div class="mb-container">
		<?php echo mb_head( 'Accessory Categories', 'Functional Components for Your Building.', '', false, 'pg-head' ); // phpcs:ignore ?>
		<div class="pg-tiles" data-stagger>
			<?php
			$cats = array(
				array( 'Doors & Access', 'Sliding, roll-up and personnel doors selected around opening sizes and access requirements.', 'acc-0479' ),
				array( 'Insulation', 'Insulation options considered alongside the roof and wall specification.', 'acc-0481' ),
				array( 'Ventilation', 'Louvres and ridge ventilators suited to the building’s ventilation requirements.', 'acc-ventilation' ),
				array( 'Windows & Openings', 'Components coordinated with their location and the surrounding wall system.', 'acc-0485' ),
			);
			foreach ( $cats as $i => $c ) :
				?>
				<article class="pg-tile" data-item>
					<?php echo mb_img( $c[2], $c[0], array( 'class' => 'pg-tile__img' ) ); // phpcs:ignore ?>
					<span class="pg-tile__index"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
					<div class="pg-tile__body">
						<h3 class="pg-tile__title"><?php echo esc_html( $c[0] ); ?></h3>
						<p class="pg-tile__text"><?php echo esc_html( $c[1] ); ?></p>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="mb-section mb-section--dark pg-considerations">
	<div class="mb-container">
		<?php echo mb_head( 'Selection Considerations', 'Choose the Detail Around the Use.', '', true, 'pg-head pg-head--48' ); // phpcs:ignore ?>
		<?php
		echo mb_numbered( // phpcs:ignore
			array(
				array( 'Access', 'Who or what needs to move through the opening?' ),
				array( 'Operation', 'How often will the component be used and in what environment?' ),
				array( 'Compatibility', 'How does it connect with the framing, cladding and adjacent building elements?' ),
				array( 'Specification', 'What material, finish and performance requirements apply?' ),
			)
		);
		?>
	</div>
</section>

<?php
echo mabani_split( // phpcs:ignore
	array(
		'label'   => 'Coordination',
		'title'   => 'Resolve the Interfaces|Early.',
		'paras'   => array( 'Accessory dimensions and locations can affect framing, openings and installation. Agreeing these details during design helps coordinate the building package and avoid changes later in the project.' ),
		'img'     => 'peb',
		'alt'     => 'Building system drawing showing accessory interfaces',
		'buttons' => mb_btn( 'Explore Engineering', 'engineering', 'primary' ),
		'reverse' => true,
		'contain' => true,
	)
);

echo mb_enquiry( 'Let’s Complete Your|Building Package.', 'Share the accessory type, quantities, opening dimensions and required specifications for review.', mb_btn( 'Request a Quote', 'quote', 'primary' ) . mb_btn( 'Explore Pre-Engineered Buildings', 'peb', 'outline-light' ), 'poster3' ); // phpcs:ignore
get_footer();
