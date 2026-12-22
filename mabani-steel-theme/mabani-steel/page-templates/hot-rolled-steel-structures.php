<?php
/**
 * Template Name: Mabani — Hot-Rolled Steel Structures
 *
 * Matches Figma frame 111:204 "Capabilities / Hot-Rolled Steel Structures".
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;
get_header();

echo mb_hero( // phpcs:ignore
	array(
		'label'   => 'Hot-Rolled Steel Structures',
		'title'   => 'Structural Steel for|Demanding Applications.',
		'text'    => 'Fabrication and project support for structures with complex geometry, equipment loads and operational requirements.',
		'img'     => 'hrss-hero',
		'alt'     => 'Hot-rolled steel frames in the Mabani fabrication hall',
		'buttons' => mb_btn( 'Discuss Your Structural Steel Project', 'quote', 'primary' ),
	)
);

echo mabani_split( // phpcs:ignore
	array(
		'label' => 'Introduction',
		'title' => 'Built Around the Structural Brief.',
		'paras' => array(
			'Hot-rolled steel structures support applications such as industrial plants, pipe racks, platforms and equipment-supporting frameworks.',
			'Mabani works with project specifications and consultant designs, providing engineering input, detailing, fabrication and delivery within the agreed scope. Erection services can also be included.',
		),
		'img'   => 'hrss-0322',
		'alt'   => 'Fabrication of hot-rolled steel members',
		'id'    => 'introduction',
	)
);
?>

<section class="mb-section mb-section--dark mb-hr-tech">
	<div class="mb-container">
		<?php echo mb_head( 'Technical Development', 'From Design Information to Fabrication Detail.' ); // phpcs:ignore ?>
		<?php
		echo mb_numbered( // phpcs:ignore
			array(
				array( 'Connection development', 'Engineering of connections within the assigned design scope.' ),
				array( '3D modelling', 'Visual coordination of steel members and interfaces.' ),
				array( 'Shop and erection drawings', 'Information supporting component fabrication and assembly.' ),
				array( 'Material schedules', 'Component and quantity information supporting production planning.' ),
			)
		);
		?>
		<div class="mb-btns" data-anim="fade"><?php echo mb_btn( 'Explore Engineering', 'engineering', 'white' ); // phpcs:ignore ?></div>
	</div>
</section>

<?php
echo mabani_split( // phpcs:ignore
	array(
		'label'   => 'Fabrication & Surface Treatment',
		'title'   => 'Processed, Prepared and Ready for Delivery.',
		'paras'   => array( 'Specialised machinery supports component processing and fabrication. Automatic blasting and painting machinery forms part of Mabani’s surface-treatment capability, preparing and coating steel to the specified project requirements.' ),
		'img'     => 'services2-painting',
		'alt'     => 'Coated steel components ready for delivery',
		'buttons' => mb_btn( 'Explore Technology & Automation', 'technology', 'primary' ),
		'reverse' => true,
		'bg'      => 'surface',
		'id'      => 'fabrication',
	)
);
?>

<section class="mb-section mb-hr-apps">
	<div class="mb-container">
		<?php echo mb_head( 'Applications', 'Structures That Support Operations.' ); // phpcs:ignore ?>
		<div class="mb-tiles mb-tiles--6" data-stagger>
			<?php
			$apps = array(
				'Industrial Plants'     => 'majdouie-2',
				'Equipment Supports'    => 'hrss-equipment-supports',
				'Pipe Racks'            => 'hrss-pipe-racks',
				'Platforms'             => 'hamriyah-2',
				'Power Projects'        => 'hamriyah-1',
				'Commercial Structures' => 'pj-cityland',
			);
			$n    = 0;
			foreach ( $apps as $t => $img ) {
				echo mb_tile( $t, $img, sprintf( '%02d', ++$n ) ); // phpcs:ignore
			}
			?>
		</div>
	</div>
</section>

<?php
echo mabani_split( // phpcs:ignore
	array(
		'label'   => 'Installation Support',
		'title'   => 'Coordination Beyond Fabrication.',
		'paras'   => array( 'Where included in the contract, our erection team works with project stakeholders to coordinate deliveries and installation around the approved drawings and agreed site programme.' ),
		'img'     => 'mageco-2',
		'alt'     => 'Steel structure erection on site',
		'buttons' => mb_btn( 'Explore Project Delivery & Erection', 'erection', 'primary' ),
		'bg'      => 'surface',
		'id'      => 'installation',
	)
);
?>

<section class="mb-section mb-hr-projects">
	<div class="mb-container">
		<div class="mb-head mb-head--split">
			<div class="mb-head__main"><?php echo mb_eyebrow( 'Related Projects' ) . mb_h( 'Structural Steel in Application.' ); // phpcs:ignore ?></div>
			<div class="mb-head__side"><p data-anim="fade">Discover projects demonstrating the use of Mabani’s hot-rolled steel solutions.</p><?php echo mb_btn( 'View Projects', 'projects', 'outline' ); // phpcs:ignore ?></div>
		</div>
		<div class="mb-grid mb-grid--3 mb-hr-pcards" data-stagger>
			<?php
			$related = array(
				'Jeddah Airport Aircraft Maintenance Hangars' => 'jeddah-1',
				'Hamriyah Independent Power Project'          => 'hamriyah-1',
				'King Abdullah Petroleum Studies & Research Center' => 'pj-kapsarc',
			);
			// Titles are matched as WordPress renders them (texturized, e.g. & as &#038;).
			$ids     = mb_projects( array_map( 'wptexturize', array_keys( $related ) ), 3 );
			foreach ( $ids as $pid ) :
				$name = get_the_title( $pid );
				$raw  = html_entity_decode( $name, ENT_QUOTES, 'UTF-8' );
				$img  = isset( $related[ $raw ] ) ? $related[ $raw ] : '';
				?>
				<article class="mb-pcard mb-hr-pcard<?php echo mb_projects_clickable() ? ' mb-pcard--link' : ''; ?>" data-item>
					<div class="mb-pcard__media">
						<?php echo $img ? mb_img( $img, $raw, array( 'class' => 'mb-pcard__img' ) ) : mb_post_img( $pid, $raw, array( 'class' => 'mb-pcard__img' ) ); // phpcs:ignore ?>
					</div>
					<div class="mb-pcard__body">
						<p class="mb-pcard__ind">Hot-Rolled Steel Structures</p>
						<h3 class="mb-pcard__title"><?php echo mb_pcard_name( $pid, $raw ); // phpcs:ignore ?></h3>
						<p class="mb-pcard__loc"><?php echo esc_html( get_post_meta( $pid, '_mb_location', true ) ); ?></p>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
echo mb_enquiry( 'Share the Structure|You Need to Deliver.', 'Send your drawings, specifications and scope of work so we can review the fabrication and installation requirements.', mb_btn( 'Request a Quote', 'quote', 'primary' ), 'poster3' ); // phpcs:ignore
get_footer();
