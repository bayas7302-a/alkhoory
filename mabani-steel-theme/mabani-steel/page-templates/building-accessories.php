<?php
/**
 * Template Name: Mabani — Building Accessories
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;
get_header();

echo mb_hero( // phpcs:ignore
	array(
		'label'   => 'Building Accessories',
		'title'   => 'The Details That Complete the Building.',
		'text'    => 'Accessories selected to suit access, ventilation, insulation and everyday building use.',
		'img'     => 'acc-0436',
		'alt'     => 'Accessory components being formed at Mabani Steel',
		'buttons' => mb_btn( 'Discuss Your Accessory Requirements', 'quote', 'primary' ),
	)
);

echo mabani_split( // phpcs:ignore
	array(
		'label' => 'Introduction',
		'title' => 'Specified as Part of the Whole.',
		'paras' => array(
			'Doors, openings, insulation and ventilation components need to work with the building around them. Mabani coordinates accessories with the structural and envelope requirements of the project.',
			'Our offering combines selected in-house components and specialist sourced products, depending on the required specification.',
		),
		'img'   => 'acc-0479',
		'alt'   => 'Building accessory components in production',
	)
);
?>

<section class="mb-section mb-section--surface">
	<div class="mb-container">
		<?php echo mb_head( 'Accessory Categories', 'Functional Components for Your Building.' ); // phpcs:ignore ?>
		<div class="mb-grid mb-grid--4" data-stagger>
			<?php
			echo mb_card( 'Doors & Access', 'Sliding, roll-up and personnel doors selected around opening sizes and access requirements.', 'pj-damen', '', '01' ); // phpcs:ignore
			echo mb_card( 'Insulation', 'Insulation options considered alongside the roof and wall specification.', 'acc-0485', '', '02' ); // phpcs:ignore
			echo mb_card( 'Ventilation', 'Louvres and ridge ventilators suited to the building’s ventilation requirements.', 'acc-0481', '', '03' ); // phpcs:ignore
			echo mb_card( 'Windows & Openings', 'Components coordinated with their location and the surrounding wall system.', 'pj-dano', '', '04' ); // phpcs:ignore
			?>
		</div>
	</div>
</section>

<section class="mb-section mb-section--dark">
	<div class="mb-container">
		<?php echo mb_head( 'Selection Considerations', 'Choose the Detail Around the Use.', '', true ); // phpcs:ignore ?>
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
		'title'   => 'Resolve the Interfaces Early.',
		'paras'   => array( 'Accessory dimensions and locations can affect framing, openings and installation. Agreeing these details during design helps coordinate the building package and avoid changes later in the project.' ),
		'img'     => 'acc-0445',
		'alt'     => 'Accessory fabrication',
		'buttons' => mb_btn( 'Explore Engineering', 'engineering', 'primary' ),
		'reverse' => true,
	)
);

echo mb_enquiry( 'Let’s Complete Your Building Package.', 'Share the accessory type, quantities, opening dimensions and required specifications for review.', mb_btn( 'Request a Quote', 'quote', 'primary' ) . mb_btn( 'Explore Pre-Engineered Buildings', 'peb', 'outline-light' ) ); // phpcs:ignore
get_footer();
