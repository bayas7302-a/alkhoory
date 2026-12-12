<?php
/**
 * Template Name: Mabani — Sustainability
 *
 * Designer note honoured: no quantified carbon savings, recycling rates, "zero waste",
 * renewable-energy or certified green-building claims.
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;
get_header();

echo mb_hero( // phpcs:ignore
	array(
		'label'   => 'Sustainability',
		'title'   => 'Making Better Use of Materials and Processes.',
		'text'    => 'Our approach focuses on minimising wastage through considered design, controlled manufacturing and attention to how work is carried out.',
		'img'     => 'poster2',
		'alt'     => 'Organised steel components in the Mabani yard',
		'buttons' => mb_btn( 'Explore Our Approach', '#approach', 'primary' ),
	)
);

echo mabani_split( // phpcs:ignore
	array(
		'id'      => 'approach',
		'label'   => 'Design Decisions',
		'title'   => 'Reducing Avoidable Waste Starts Before Production.',
		'paras'   => array(
			'Modelling and detailing help teams work through component geometry, connections and interfaces before steel is processed. Resolving design queries early can help avoid unnecessary cutting, replacement components and repeat work.',
			'Our design teams in Dubai and India support this coordination between the project requirements and manufacturing information.',
		),
		'img'     => 'peb',
		'alt'     => 'Building system model',
		'contain' => true,
	)
);
?>

<section class="mb-section mb-section--surface">
	<div class="mb-container">
		<?php echo mb_head( 'Machinery Supporting Efficient Production', 'Technology with a Practical Role.' ); // phpcs:ignore ?>
		<div class="mb-grid mb-grid--3" data-stagger>
			<?php
			echo mb_card( 'CNC Processing', 'Programmed cutting and drilling support repeatable operations and help limit errors that can lead to rejected or reworked components.', 'dsc0301', '', '01' ); // phpcs:ignore
			echo mb_card( 'Specialised Fabrication Machinery', 'Controlled processing helps prepare components to the required information, supporting consistency as work moves through production.', 'products2', '', '02' ); // phpcs:ignore
			echo mb_card( 'Automatic Blasting & Painting', 'Controlled surface preparation and coating application can help limit repeat treatment and unnecessary use of coating materials when equipment is appropriately set up and operated.', 'services2-painting', '', '03' ); // phpcs:ignore
			?>
		</div>
		<div class="mb-btns" data-anim="fade"><?php echo mb_btn( 'Explore Technology & Automation', 'technology', 'primary' ); // phpcs:ignore ?></div>
		<?php echo mb_todo( 'Check machinery-specific sustainability statements against Mabani’s actual operating setup before publication.' ); // phpcs:ignore ?>
	</div>
</section>

<section class="mb-section mb-section--dark">
	<div class="mb-container">
		<?php echo mb_head( 'Minimising Wastage', 'Focus on What Can Be Avoided.', '', true ); // phpcs:ignore ?>
		<?php
		echo mb_numbered( // phpcs:ignore
			array(
				array( 'Material planning', 'Consider quantities and component requirements before processing begins.' ),
				array( 'Production accuracy', 'Use clear information and controlled operations to limit avoidable errors.' ),
				array( 'Preventing rework', 'Address queries and quality issues at the relevant stage rather than carrying them forward.' ),
				array( 'Handling and delivery', 'Plan component movement and protection to help avoid damage and replacement work.' ),
			)
		);
		?>
	</div>
</section>

<?php
echo mabani_split( // phpcs:ignore
	array(
		'label'   => 'Protection & Service Life',
		'title'   => 'Prepare Steel for the Conditions It Will Face.',
		'paras'   => array( 'Surface preparation and specified coating systems play a role in protecting steel in service. Appropriate application and inspection support that purpose, while maintenance requirements depend on the building and exposure conditions.' ),
		'img'     => 'fire-3',
		'alt'     => 'Coated steel frame',
		'reverse' => true,
	)
);

echo mabani_split( // phpcs:ignore
	array(
		'label'   => 'Continuing Improvement',
		'title'   => 'A Practical Focus on Better Ways of Working.',
		'paras'   => array( 'Minimising wastage is an ongoing task across engineering, manufacturing and delivery. We focus on the choices and processes that can make material use more controlled and help avoid unnecessary work.' ),
		'img'     => 'acc-0428',
		'alt'     => 'Coil processing machinery',
		'buttons' => mb_btn( 'Explore Our Manufacturing Capability', 'technology', 'primary' ) . mb_btn( 'Discuss Your Project', 'quote', 'outline' ),
		'bg'      => 'surface',
	)
);

get_footer();
