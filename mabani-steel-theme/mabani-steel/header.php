<?php
/**
 * Site header.
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;
$current = mb_current_key();
$blurbs  = mb_nav_blurbs();
$pages   = mb_pages();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="mb-skip" href="#main">Skip to content</a>

<div class="mb-transition" aria-hidden="true"><span></span><span></span></div>
<div class="mb-progress" aria-hidden="true"><span data-progress></span></div>
<div class="mb-cursor" aria-hidden="true"><span class="mb-cursor__dot"></span><span class="mb-cursor__ring"><em data-cursor-label></em></span></div>

<header class="mb-header" data-header>
	<div class="mb-container mb-header__inner">
		<a class="mb-header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Mabani Steel — Home"><?php echo mb_logo(); // phpcs:ignore ?></a>

		<nav class="mb-nav" aria-label="Primary">
			<ul class="mb-nav__list">
				<?php foreach ( mb_nav() as $i => $item ) : ?>
					<?php
					list( $label, $key, $children ) = $item;
					$active = ( $key === $current || in_array( $current, $children, true ) ) ? ' is-active' : '';
					?>
					<li class="mb-nav__item<?php echo $children ? ' has-sub' : ''; ?><?php echo esc_attr( $active ); ?>">
						<?php if ( $children ) : ?>
							<button class="mb-nav__link" type="button" aria-expanded="false" aria-controls="mb-sub-<?php echo (int) $i; ?>">
								<?php echo esc_html( $label ); ?>
								<svg width="10" height="6" viewBox="0 0 10 6" aria-hidden="true"><path d="M1 1l4 4 4-4" stroke="currentColor" stroke-width="1.5" fill="none"/></svg>
							</button>
							<div class="mb-sub" id="mb-sub-<?php echo (int) $i; ?>">
								<div class="mb-sub__inner">
									<p class="mb-sub__label"><?php echo esc_html( $label ); ?></p>
									<ul>
										<?php foreach ( $children as $c ) : ?>
											<li>
												<a href="<?php echo esc_url( mb_url( $c ) ); ?>"<?php echo $c === $current ? ' aria-current="page"' : ''; ?>>
													<strong><?php echo esc_html( $pages[ $c ][1] ); ?></strong>
													<?php if ( isset( $blurbs[ $c ] ) ) : ?><span><?php echo esc_html( $blurbs[ $c ] ); ?></span><?php endif; ?>
													<?php echo mb_arrow(); // phpcs:ignore ?>
												</a>
											</li>
										<?php endforeach; ?>
									</ul>
								</div>
							</div>
						<?php else : ?>
							<a class="mb-nav__link" href="<?php echo esc_url( mb_url( $key ) ); ?>"<?php echo $key === $current ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $label ); ?></a>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</nav>

		<div class="mb-header__cta">
			<?php echo mb_btn( 'Request a Quote', 'quote', 'primary' ); // phpcs:ignore ?>
		</div>

		<button class="mb-burger" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="mb-mobile" data-burger>
			<span></span><span></span><span></span>
		</button>
	</div>
</header>

<div class="mb-mobile" id="mb-mobile" data-mobile hidden>
	<div class="mb-mobile__inner">
		<ul class="mb-mobile__list">
			<li data-mitem><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
			<?php foreach ( mb_nav() as $i => $item ) : ?>
				<?php list( $label, $key, $children ) = $item; ?>
				<li data-mitem>
					<?php if ( $children ) : ?>
						<button type="button" class="mb-mobile__toggle" aria-expanded="false"><?php echo esc_html( $label ); ?><span aria-hidden="true">+</span></button>
						<ul class="mb-mobile__sub">
							<?php foreach ( $children as $c ) : ?>
								<li><a href="<?php echo esc_url( mb_url( $c ) ); ?>"><?php echo esc_html( $pages[ $c ][1] ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					<?php else : ?>
						<a href="<?php echo esc_url( mb_url( $key ) ); ?>"><?php echo esc_html( $label ); ?></a>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="mb-mobile__foot" data-mitem>
			<?php echo mb_btn( 'Request a Quote', 'quote', 'primary' ); // phpcs:ignore ?>
			<p><a href="<?php echo esc_url( mb_url( 'mailto' ) ); ?>"><?php echo esc_html( mb_contact()['email'] ); ?></a><br><a href="<?php echo esc_url( mb_url( 'tel' ) ); ?>"><?php echo esc_html( mb_contact()['phone'] ); ?></a></p>
		</div>
	</div>
</div>

<main id="main" class="mb-main" data-main>
