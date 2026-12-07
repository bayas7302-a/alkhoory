<?php
/**
 * Page not found.
 *
 * @package AlAseel
 */

defined( 'ABSPATH' ) || exit;

get_header();

$aa_links = array(
	__( 'Bird Control', 'al-aseel' )          => '/birds/',
	__( 'Pigeon Net for Balcony', 'al-aseel' ) => '/pigeon-net-for-balcony-in-dubai-uae/',
	__( 'Bird Spikes', 'al-aseel' )           => '/bird-spikes-installation/',
	__( 'Pest Control', 'al-aseel' )          => '/pest-control/',
	__( 'Anti Termite', 'al-aseel' )          => '/anti-termite-control-dubai/',
	__( 'Contact Us', 'al-aseel' )            => '/contact-us/',
);
?>
<main id="content" class="aa-404">
	<div class="aa-wrap aa-404__inner">
		<p class="aa-404__code aa-float-yes"><span>404</span></p>
		<h1 class="aa-404__title"><?php esc_html_e( 'Sorry, this page has flown away', 'al-aseel' ); ?></h1>
		<p class="aa-404__text"><?php esc_html_e( 'The page you are looking for may have moved. Try one of these instead, or contact us on WhatsApp.', 'al-aseel' ); ?></p>
		<div class="aa-404__buttons">
			<a class="aa-btn aa-btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'al-aseel' ); ?> <span aria-hidden="true">→</span></a>
			<a class="aa-btn aa-btn--ghost" href="https://wa.me/<?php echo esc_attr( aa_contact( 'whatsapp_raw' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'WhatsApp us', 'al-aseel' ); ?></a>
		</div>
		<nav class="aa-404__links" aria-label="<?php esc_attr_e( 'Popular pages', 'al-aseel' ); ?>">
			<?php foreach ( $aa_links as $aa_label => $aa_path ) : ?>
				<a href="<?php echo esc_url( home_url( $aa_path ) ); ?>"><?php echo esc_html( $aa_label ); ?></a>
			<?php endforeach; ?>
		</nav>
	</div>
</main>
<?php
get_footer();
