<?php
/**
 * 404.
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="mb-hero mb-hero--404" data-hero>
	<div class="mb-hero__media" data-parallax><?php echo mb_img( 'poster3', '', array( 'class' => 'mb-hero__img', 'lazy' => false ) ); // phpcs:ignore ?></div>
	<div class="mb-hero__shade" aria-hidden="true"></div>
	<div class="mb-container mb-hero__inner">
		<?php echo mb_eyebrow( 'Error 404', true ); // phpcs:ignore ?>
		<h1 class="mb-h1" data-split="hero">Page Not Found.</h1>
		<p class="mb-lead mb-hero__text">The page you are looking for may have moved.</p>
		<div class="mb-btns"><?php echo mb_btn( 'Back to Home', 'home', 'primary' ) . mb_btn( 'Contact Our Team', 'contact', 'outline-light' ); // phpcs:ignore ?></div>
	</div>
	<span class="mb-hero__line" aria-hidden="true"></span>
</section>
<?php
get_footer();
