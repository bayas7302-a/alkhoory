<?php
/**
 * Template Name: Mabani — Privacy Policy
 *
 * Content comes from the page editor (seeded with the default policy on install).
 * Each H2 becomes an entry in the sticky contents list.
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();

	$html = apply_filters( 'the_content', get_the_content() ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
	$toc  = array();
	$html = preg_replace_callback(
		'#<h2([^>]*)>(.*?)</h2>#is',
		function ( $m ) use ( &$toc ) {
			$text  = trim( wp_strip_all_tags( $m[2] ) );
			$id    = sanitize_title( $text );
			$toc[] = array( $id, $text );
			$attrs = preg_replace( '#\sid="[^"]*"#', '', $m[1] );
			return '<h2' . $attrs . ' id="' . esc_attr( $id ) . '">' . $m[2] . '</h2>';
		},
		$html
	);
	?>
	<section class="mb-pagehead mb-legal-head">
		<div class="mb-container">
			<?php echo mb_eyebrow( 'Legal' ); // phpcs:ignore ?>
			<h1 class="mb-h1" data-split="hero"><?php the_title(); ?></h1>
			<p class="mb-legal-head__meta" data-anim="fade"><?php echo esc_html( mb_t( 'Last updated' ) . ' ' . mb_date( get_the_modified_date( 'U' ) ) ); ?></p>
		</div>
	</section>

	<section class="mb-section mb-legal">
		<div class="mb-container mb-legal__grid">
			<?php if ( $toc ) : ?>
				<nav class="mb-legal__toc" aria-label="On this page">
					<p class="mb-legal__toc-label">On this page</p>
					<ol>
						<?php foreach ( $toc as $n => $t ) : ?>
							<li><a href="#<?php echo esc_attr( $t[0] ); ?>"><span><?php echo esc_html( str_pad( (string) ( $n + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span><?php echo esc_html( $t[1] ); ?></a></li>
						<?php endforeach; ?>
					</ol>
				</nav>
			<?php endif; ?>
			<div class="mb-prose mb-legal__body" data-anim="fade">
				<?php echo $html; // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>
		</div>
	</section>
	<?php
endwhile;

echo mb_enquiry( // phpcs:ignore
	'Questions About|Your Information?',
	'Contact our team and we will respond to your request.',
	mb_btn( 'Email Us', 'mailto:sales@mabanisteel.com', 'primary' ) . mb_btn( 'Office Locations', mb_url( 'contact' ), 'outline-light' )
);

get_footer();
