<?php
/**
 * Template Name: Mabani — Certifications
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;
get_header();

echo mb_hero( // phpcs:ignore
	array(
		'label' => 'Certifications',
		'title' => 'Documentation Behind|the Capability.',
		'text'  => 'Explore the certification documents available to support your assessment of Mabani Steel.',
		'img'   => 'mageco-2',
		'alt'   => 'Cranes erecting a steel building frame',
	)
);

$certs   = get_posts( array( 'post_type' => 'mb_certificate', 'posts_per_page' => -1, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
$request = mb_url( 'contact' ) . '?subject=Certificates%20%26%20Documentation#enquiry';
/* Figma badge artwork (full seal) for the seeded badge keys. */
$badges  = array(
	'cert-iso9001'  => 'cert-badge-iso9001',
	'cert-iso14001' => 'cert-badge-iso14001',
	'cert-ohsas'    => 'cert-badge-ohsas',
);
?>
<section class="mb-section mb-section--surface mb-certlib">
	<div class="mb-container">
		<?php echo mb_head( 'Certification Library', 'Review the Relevant Documents.', 'Use the documents below to review the applicable organisation, certified scope and validity information. For tender or project-specific submissions, contact our team with your requirements.' ); // phpcs:ignore ?>
		<?php if ( $certs ) : ?>
			<div class="mb-grid mb-grid--3" data-stagger>
				<?php foreach ( $certs as $c ) : ?>
					<?php
					$f     = array(
						'Issuing Body'   => get_post_meta( $c->ID, '_mb_issuer', true ),
						'Covered Entity' => get_post_meta( $c->ID, '_mb_entity', true ),
						'Scope'          => get_post_meta( $c->ID, '_mb_scope', true ),
						'Validity'       => get_post_meta( $c->ID, '_mb_validity', true ),
					);
					$f     = array_filter( array_map( 'trim', $f ) );
					$file  = get_post_meta( $c->ID, '_mb_file', true );
					$badge = get_post_meta( $c->ID, '_mb_badge', true );
					if ( isset( $badges[ $badge ] ) && file_exists( MB_DIR . '/assets/img/' . $badges[ $badge ] . '.jpg' ) ) {
						$badge = $badges[ $badge ];
					}
					?>
					<article class="mb-cert" data-item>
						<div class="mb-cert__badge">
							<?php
							if ( has_post_thumbnail( $c ) ) {
								echo get_the_post_thumbnail( $c, 'medium', array( 'loading' => 'lazy' ) );
							} elseif ( $badge ) {
								echo mb_img( $badge, $c->post_title . ' badge', array( 'w' => 170, 'h' => 170 ) ); // phpcs:ignore
							}
							?>
						</div>
						<h3 class="mb-cert__title"><?php echo esc_html( $c->post_title ); ?></h3>
						<?php if ( $f ) : ?>
							<dl class="mb-cert__meta">
								<?php foreach ( $f as $k => $v ) : ?>
									<div class="mb-cert__row"><dt><?php echo esc_html( $k ); ?></dt><dd><?php echo esc_html( $v ); ?></dd></div>
								<?php endforeach; ?>
							</dl>
						<?php endif; ?>
						<div class="mb-cert__actions">
							<?php if ( $file ) : ?>
								<?php echo mb_btn( 'View Certificate', $file, 'link', 'target="_blank" rel="noopener"' ); // phpcs:ignore ?>
								<?php echo mb_btn( 'Download Certificate', $file, 'link', 'download' ); // phpcs:ignore ?>
							<?php else : ?>
								<?php echo mb_btn( 'View Certificate', $request, 'link' ); // phpcs:ignore ?>
								<?php echo mb_btn( 'Download Certificate', $request, 'link' ); // phpcs:ignore ?>
							<?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<p class="mb-empty">Please contact our team for current certification documents.</p>
		<?php endif; ?>
	</div>
</section>
<?php
echo mb_enquiry( 'Need Documentation|for a Tender?', 'Share the required certifications, approvals and supporting information so our team can review the submission requirements.', mb_btn( 'Request Supporting Documents', $request, 'primary' ), 'poster3', 'Get in Touch' ); // phpcs:ignore
get_footer();
