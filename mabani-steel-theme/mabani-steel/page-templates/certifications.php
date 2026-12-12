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
		'title' => 'Documentation Behind the Capability.',
		'text'  => 'Explore the certification documents available to support your assessment of Mabani Steel.',
		'img'   => 'erection2',
		'alt'   => 'Steel erection on site',
	)
);

$certs = get_posts( array( 'post_type' => 'mb_certificate', 'posts_per_page' => -1, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
?>
<section class="mb-section mb-section--surface">
	<div class="mb-container">
		<?php echo mb_head( 'Certification Library', 'Review the Relevant Documents.', 'Use the documents below to review the applicable organisation, certified scope and validity information. For tender or project-specific submissions, contact our team with your requirements.' ); // phpcs:ignore ?>
		<?php if ( $certs ) : ?>
			<div class="mb-grid mb-grid--3" data-stagger>
				<?php foreach ( $certs as $c ) : ?>
					<?php
					$f     = array(
						'Issuing body'   => get_post_meta( $c->ID, '_mb_issuer', true ),
						'Covered entity' => get_post_meta( $c->ID, '_mb_entity', true ),
						'Scope'          => get_post_meta( $c->ID, '_mb_scope', true ),
						'Validity'       => get_post_meta( $c->ID, '_mb_validity', true ),
					);
					$file  = get_post_meta( $c->ID, '_mb_file', true );
					$badge = get_post_meta( $c->ID, '_mb_badge', true );
					?>
					<article class="mb-cert" data-item>
						<div class="mb-cert__badge">
							<?php
							if ( has_post_thumbnail( $c ) ) {
								echo get_the_post_thumbnail( $c, 'medium', array( 'loading' => 'lazy' ) );
							} elseif ( $badge ) {
								echo mb_img( $badge, $c->post_title . ' badge', array( 'w' => 400, 'h' => 375 ) ); // phpcs:ignore
							}
							?>
						</div>
						<h3 class="mb-cert__title"><?php echo esc_html( $c->post_title ); ?></h3>
						<dl class="mb-cert__meta">
							<?php foreach ( $f as $k => $v ) : ?>
								<dt><?php echo esc_html( $k ); ?></dt>
								<dd><?php echo $v ? esc_html( $v ) : 'To be confirmed' . mb_todo( $c->post_title . ' — ' . $k ); // phpcs:ignore ?></dd>
							<?php endforeach; ?>
						</dl>
						<div class="mb-cert__actions">
							<?php if ( $file ) : ?>
								<?php echo mb_btn( 'View Certificate', $file, 'link', 'target="_blank" rel="noopener"' ); // phpcs:ignore ?>
								<?php echo mb_btn( 'Download Certificate', $file, 'link', 'download' ); // phpcs:ignore ?>
							<?php else : ?>
								<?php echo mb_btn( 'Request Certificate', 'contact', 'link' ); // phpcs:ignore ?>
								<?php echo mb_todo( 'Upload current certificate PDF (Certificates → ' . $c->post_title . ').' ); // phpcs:ignore ?>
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
echo mb_enquiry( 'Need Documentation for a Tender?', 'Share the required certifications, approvals and supporting information so our team can review the submission requirements.', mb_btn( 'Request Supporting Documents', mb_url( 'contact' ) . '?subject=Certificates%20%26%20Documentation#enquiry', 'primary' ), 'poster1', 'Project Requirements' ); // phpcs:ignore
get_footer();
