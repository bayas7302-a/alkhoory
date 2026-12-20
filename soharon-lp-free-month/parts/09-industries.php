<?php
/**
 * 09 · Industries (Figma 82:120) – heading, 13+ stat, two marquee rows of industry pills.
 * Icons: Icon set → Industries (118:123), saved as assets/icons/ind-*.svg.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$soharon_lp_rows = array(
	array(
		'dir'   => 'left',
		'items' => array(
			'food-beverage'       => 'Food Beverage',
			'fashion-beauty'      => 'Fashion Beauty',
			'event-management'    => 'Event Management',
			'entertainment'       => 'Entertainment',
			'e-commerce'          => 'E commerce',
			'blogging-media'      => 'Blogging Media',
			'technology-software' => 'Technology Software',
		),
	),
	array(
		'dir'   => 'right',
		'items' => array(
			'real-estate'               => 'Real Estate',
			'nonprofits-charities'      => 'Nonprofits Charities',
			'marketing-advertising'     => 'Marketing Advertising',
			'law-accounting-consulting' => 'Law & Accounting Consulting',
			'hospitality-tourism'       => 'Hospitality Tourism',
			'healthcare'                => 'HealthCare',
			'food-beverage'             => 'Food Beverage',
			'fashion-beauty'            => 'Fashion Beauty',
			'event-management'          => 'Event Management',
		),
	),
);

if ( ! function_exists( 'soharon_lp_industry_group' ) ) {
	/** One copy of a marquee row. The second copy is aria-hidden (visual loop only). */
	function soharon_lp_industry_group( $items, $hidden = false ) {
		$out = '<ul class="s-ind__group"' . ( $hidden ? ' aria-hidden="true"' : '' ) . '>';
		foreach ( $items as $icon => $label ) {
			$out .= '<li class="s-ind__pill"><span class="s-ind__chip">' . soharon_lp_icon( 'ind-' . $icon, array( 'current' => true ) ) . '</span><span class="s-ind__label">' . esc_html( $label ) . '</span></li>';
		}
		return $out . '</ul>';
	}
}
?>
<section class="lp-sec lp-sec--light s-ind" id="industries" data-nav="portfolio" aria-labelledby="industries-title">
	<span id="portfolio" class="lp-anchor" aria-hidden="true"></span>
	<div class="lp-in s-ind__in">
		<header class="s-ind__head">
			<div class="s-ind__titlewrap">
				<p class="lp-eyebrow lp-eyebrow--sparkle" data-reveal><?php echo soharon_lp_icon( 'sparkle' ); // phpcs:ignore ?><span>Industries</span></p>
				<h2 class="lp-h2 s-ind__title" id="industries-title" data-mask>
					<?php echo soharon_lp_mask_lines( array( 'The ' . soharon_lp_accent( 'industry', 0 ) . ' we worked with' ) ); // phpcs:ignore ?>
				</h2>
			</div>
			<div class="s-ind__stat" data-reveal data-delay="0.15">
				<p class="s-ind__num"><?php echo soharon_lp_count( 13, '+', array( 'accent_suffix' => true ) ); // phpcs:ignore ?></p>
				<p class="s-ind__cap"><strong>Industries</strong><span>we have run campaigns for</span></p>
			</div>
		</header>

	<div class="s-ind__marquee" data-reveal="fade" data-delay="0.1">
		<?php foreach ( $soharon_lp_rows as $soharon_lp_r => $soharon_lp_row ) : ?>
			<div class="s-ind__row s-ind__row--<?php echo esc_attr( $soharon_lp_row['dir'] ); ?>">
				<div class="s-ind__track">
					<?php
					// First copy is the real list; the duplicate only closes the loop.
					echo soharon_lp_industry_group( $soharon_lp_row['items'] ); // phpcs:ignore
					echo soharon_lp_industry_group( $soharon_lp_row['items'], true ); // phpcs:ignore
					?>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
	</div>
</section>
