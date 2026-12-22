<?php
/**
 * 07 · Case studies (Figma 67:120) – tabs, card grid, load more, "Trusted by" band.
 * The first 6 cards of EVERY tab are server-rendered (SEO / no-JS); "Load more"
 * and the popup use the REST endpoint soharon/v1/case-studies.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'soharon_lp_case_split_value' ) ) {
	/** "80+" → ['80', '+'];  "2K+" → ['2K', '+'];  "373297" → ['373297', '']. */
	function soharon_lp_case_split_value( $val ) {
		$val = trim( (string) $val );
		if ( '' !== $val && '+' === substr( $val, -1 ) ) {
			return array( rtrim( substr( $val, 0, -1 ) ), '+' );
		}
		return array( $val, '' );
	}
}

if ( ! function_exists( 'soharon_lp_case_card' ) ) {
	/**
	 * One case card. Markup is mirrored by buildCard() in assets/js/src/07-case-studies.js.
	 * $i = position in the tab (0-based). The card turns dark (with the arrow knob) on hover only.
	 */
	function soharon_lp_case_card( $item, $i, $dark = false ) {
		$hl    = soharon_lp_case_split_value( $item['headline']['value'] );
		$index = str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT );
		ob_start();
		?>
		<article class="case" data-case="<?php echo esc_attr( $item['slug'] ); ?>" data-index="<?php echo (int) $i; ?>">
			<div class="case__card">
				<div class="case__media">
					<?php if ( ! empty( $item['image'] ) ) : ?>
						<img class="case__photo" src="<?php echo esc_url( $item['image'] ); ?>"<?php echo empty( $item['image_srcset'] ) ? '' : ' srcset="' . esc_attr( $item['image_srcset'] ) . '" sizes="(max-width:767px) 92vw, (max-width:1199px) 46vw, 400px"'; ?> width="1024" height="574" alt="" loading="lazy" decoding="async">
					<?php endif; ?>
					<span class="case__overlay" aria-hidden="true"></span>
					<span class="case__glow" aria-hidden="true"></span>
					<?php if ( '' !== $item['category'] ) : ?>
						<span class="case__chip"><?php echo esc_html( $item['category'] ); ?></span>
					<?php endif; ?>
					<span class="case__num" aria-hidden="true"><?php echo esc_html( $index ); ?></span>
					<?php if ( ! empty( $item['logo'] ) ) : ?>
						<img class="case__logo" src="<?php echo esc_url( $item['logo'] ); ?>" width="170" height="54" alt="<?php echo esc_attr( $item['title'] . ' logo' ); ?>" loading="lazy" decoding="async">
					<?php endif; ?>
				</div>
				<div class="case__body">
					<h3 class="case__title"><?php echo esc_html( $item['title'] ); ?></h3>
					<div class="case__result">
						<div class="case__hl">
							<p class="case__hl-num"><span class="case__hl-val" data-count-auto><?php echo esc_html( $hl[0] ); ?></span><?php echo '' !== $hl[1] ? '<span class="accent case__hl-sfx">+</span>' : ''; ?></p>
							<p class="case__hl-label"><span class="case__dash" aria-hidden="true"></span><?php echo esc_html( $item['headline']['label'] ); ?></p>
						</div>
						<?php echo soharon_lp_knob( array( 'size' => 52, 'theme' => 'dark', 'class' => 'case__knob' ) ); // phpcs:ignore ?>
					</div>
					<?php if ( ! empty( $item['metrics'] ) ) : ?>
						<dl class="case__metrics">
							<?php foreach ( $item['metrics'] as $m ) : ?>
								<div class="case__metric">
									<dt><?php echo esc_html( $m['label'] ); ?></dt>
									<dd data-count-auto><?php echo esc_html( $m['value'] ); ?></dd>
								</div>
							<?php endforeach; ?>
						</dl>
					<?php endif; ?>
				</div>
				<a class="case__link" href="<?php echo esc_url( $item['link'] ); ?>" data-case-open><span class="lp-sr"><?php echo esc_html( 'View the ' . $item['title'] . ' case study' ); ?></span></a>
			</div>
		</article>
		<?php
		return ob_get_clean();
	}
}

$soharon_lp_tabs  = soharon_lp_case_tabs();
// Page variants: Google Ads page = Google Ads portfolio only, social page = social only, digital = all.
$soharon_lp_only = soharon_lp_v( 'case_tabs' );
if ( $soharon_lp_only ) {
	$soharon_lp_tabs = array_intersect_key( $soharon_lp_tabs, array_flip( $soharon_lp_only ) );
}
$soharon_lp_icons = array(
	'google-ads' => 'cases-tab-google-ads',
	'seo'        => 'cases-tab-seo',
	'social'     => 'cases-tab-social',
);
$soharon_lp_data  = array();
foreach ( array_keys( $soharon_lp_tabs ) as $soharon_lp_key ) {
	$soharon_lp_data[ $soharon_lp_key ] = soharon_lp_get_case_studies( $soharon_lp_key, 1, 6 );
}
$soharon_lp_first = (string) key( $soharon_lp_tabs );
$soharon_lp_json  = array();
foreach ( $soharon_lp_data as $soharon_lp_key => $soharon_lp_res ) {
	$soharon_lp_json[ $soharon_lp_key ] = array(
		'total' => (int) $soharon_lp_res['total'],
		'items' => $soharon_lp_res['items'],
	);
}
$soharon_lp_json_flags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE;
$soharon_lp_clients    = array(
	array( 'cases-client-design-street', 'Design Street' ),
	array( 'cases-client-network-media', 'Network Media' ),
	array( 'cases-client-heriot-watt', 'Heriot-Watt University' ),
	array( 'cases-client-quplast', 'Quplast' ),
	array( 'cases-client-savvy', 'Savvy' ),
	array( 'cases-client-imova', 'Imova' ),
);
?>
<section class="lp-sec lp-sec--light s-cases" id="case-studies" data-nav="case-studies" aria-labelledby="cases-title">
	<span id="portfolio" class="lp-anchor" aria-hidden="true"></span>
	<div class="s-cases__in">
		<header class="s-cases__head">
			<div class="s-cases__titlewrap">
				<p class="s-cases__label" data-reveal><?php echo soharon_lp_icon( 'cases-star' ); // phpcs:ignore ?><span>Case studies</span></p>
				<h2 class="s-cases__title" id="cases-title" data-mask>
					<?php
					echo soharon_lp_mask_lines( // phpcs:ignore
						array(
							'Our Digital Marketing',
							soharon_lp_accent( 'Case Studies', 0 ),
						)
					);
					?>
				</h2>
			</div>
			<p class="s-cases__lead" data-reveal data-delay="0.15"><?php echo esc_html( soharon_lp_v( 'cases' ) ); ?></p>
		</header>

		<div class="s-cases__tabs" role="tablist" aria-label="Case study type" data-reveal<?php echo count( $soharon_lp_tabs ) < 2 ? ' hidden' : ''; ?>>
			<span class="s-cases__pill" aria-hidden="true"></span>
			<?php foreach ( $soharon_lp_tabs as $soharon_lp_key => $soharon_lp_tab ) : ?>
				<?php $soharon_lp_on = $soharon_lp_key === $soharon_lp_first; ?>
				<button type="button" class="s-cases__tab<?php echo $soharon_lp_on ? ' is-active' : ''; ?>" role="tab" id="cases-tab-<?php echo esc_attr( $soharon_lp_key ); ?>" aria-controls="cases-panel-<?php echo esc_attr( $soharon_lp_key ); ?>" aria-selected="<?php echo $soharon_lp_on ? 'true' : 'false'; ?>" tabindex="<?php echo $soharon_lp_on ? '0' : '-1'; ?>" data-tab="<?php echo esc_attr( $soharon_lp_key ); ?>">
					<span class="s-cases__tab-ico"><?php echo soharon_lp_icon( $soharon_lp_icons[ $soharon_lp_key ], array( 'current' => true ) ); // phpcs:ignore ?></span>
					<span class="s-cases__tab-txt"><?php echo esc_html( $soharon_lp_tab['label'] ); ?></span>
				</button>
			<?php endforeach; ?>
		</div>

		<?php foreach ( $soharon_lp_data as $soharon_lp_key => $soharon_lp_res ) : ?>
			<?php
			$soharon_lp_on    = $soharon_lp_key === $soharon_lp_first;
			$soharon_lp_shown = count( $soharon_lp_res['items'] );
			$soharon_lp_total = (int) $soharon_lp_res['total'];
			?>
			<div class="s-cases__panel" role="tabpanel" id="cases-panel-<?php echo esc_attr( $soharon_lp_key ); ?>" aria-labelledby="cases-tab-<?php echo esc_attr( $soharon_lp_key ); ?>" data-panel="<?php echo esc_attr( $soharon_lp_key ); ?>" data-total="<?php echo (int) $soharon_lp_total; ?>" tabindex="0"<?php echo $soharon_lp_on ? '' : ' hidden'; ?>>
				<div class="s-cases__grid"<?php echo $soharon_lp_on ? ' data-reveal-stagger="0.08"' : ''; ?>>
					<?php
					foreach ( $soharon_lp_res['items'] as $soharon_lp_i => $soharon_lp_item ) {
						echo soharon_lp_case_card( $soharon_lp_item, $soharon_lp_i, 0 === $soharon_lp_i ); // phpcs:ignore
					}
					?>
				</div>
				<?php if ( $soharon_lp_total > $soharon_lp_shown ) : ?>
					<div class="s-cases__more">
						<?php
						echo soharon_lp_knob_button( // phpcs:ignore
							'Load more case studies',
							array(
								'tag'   => 'button',
								'theme' => 'light',
								'icon'  => 'down',
								'class' => 's-cases__more-btn',
								'attrs' => array(
									'data-load-more' => '',
									'aria-controls'  => 'cases-panel-' . $soharon_lp_key,
								),
							)
						);
						?>
						<div class="s-cases__progress">
							<span class="s-cases__bar" aria-hidden="true"><span class="s-cases__bar-fill" style="width:<?php echo esc_attr( round( $soharon_lp_shown / max( 1, $soharon_lp_total ) * 100, 2 ) ); ?>%"></span></span>
							<p class="s-cases__count" aria-live="polite">Showing <span data-shown><?php echo (int) $soharon_lp_shown; ?></span> of <?php echo (int) $soharon_lp_total; ?></p>
						</div>
					</div>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>

		<div class="s-cases__trusted" data-reveal>
			<span class="s-cases__tglow s-cases__tglow--l" aria-hidden="true"></span>
			<span class="s-cases__tglow s-cases__tglow--r" aria-hidden="true"></span>
			<div class="s-cases__stat">
				<p class="s-cases__tlabel"><?php echo soharon_lp_icon( 'cases-star' ); // phpcs:ignore ?><span>Trusted by</span></p>
				<div class="s-cases__tnum">
					<p class="s-cases__big"><?php echo soharon_lp_count( 300, '+', array( 'accent_suffix' => true ) ); // phpcs:ignore ?></p>
					<p class="s-cases__cap"><strong>Clients</strong><span>Around UAE</span></p>
				</div>
			</div>
			<div class="s-cases__rating">
				<p class="s-cases__stars" role="img" aria-label="5 out of 5 stars">
					<?php
					for ( $soharon_lp_s = 0; $soharon_lp_s < 5; $soharon_lp_s++ ) {
						echo soharon_lp_icon( 'cases-rating-star' ); // phpcs:ignore
					}
					?>
				</p>
				<p class="s-cases__score"><strong><?php echo soharon_lp_count( 96, '%' ); // phpcs:ignore ?></strong><span>satisfaction score</span></p>
			</div>
			<span class="s-cases__vr" aria-hidden="true"></span>
			<div class="s-cases__marquee">
				<ul class="s-cases__track" aria-label="Clients">
					<?php for ( $soharon_lp_r = 0; $soharon_lp_r < 2; $soharon_lp_r++ ) : ?>
						<?php foreach ( $soharon_lp_clients as $soharon_lp_c ) : ?>
							<li<?php echo $soharon_lp_r ? ' aria-hidden="true"' : ''; ?>><?php echo soharon_lp_img( $soharon_lp_c[0], 128, 40, array( 'alt' => $soharon_lp_r ? '' : $soharon_lp_c[1] ) ); // phpcs:ignore ?></li>
						<?php endforeach; ?>
					<?php endfor; ?>
				</ul>
			</div>
		</div>
	</div>
	<template id="lp-case-knob"><?php echo soharon_lp_knob( array( 'size' => 52, 'theme' => 'dark', 'class' => 'case__knob' ) ); // phpcs:ignore ?></template>
	<script type="application/json" id="lp-cases-data"><?php echo function_exists( 'wp_json_encode' ) ? wp_json_encode( $soharon_lp_json, $soharon_lp_json_flags ) : json_encode( $soharon_lp_json, $soharon_lp_json_flags ); // phpcs:ignore ?></script>
</section>
