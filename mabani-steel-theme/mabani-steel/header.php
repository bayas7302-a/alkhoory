<?php
/**
 * Site header.
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;
$current = mb_current_key();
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
<!--mb:region:header-->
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
							</button>
							<ul class="mb-sub" id="mb-sub-<?php echo (int) $i; ?>">
								<?php foreach ( array_values( $children ) as $n => $c ) : ?>
									<li style="--i:<?php echo (int) $n; ?>"><a href="<?php echo esc_url( mb_url( $c ) ); ?>"<?php echo $c === $current ? ' aria-current="page"' : ''; ?>><span class="mb-sub__txt"><?php echo esc_html( $pages[ $c ][1] ); ?></span><svg class="mb-sub__arr" width="14" height="10" viewBox="0 0 14 10" aria-hidden="true"><path d="M0 5h12M8 1l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.6"/></svg></a></li>
								<?php endforeach; ?>
							</ul>
						<?php else : ?>
							<a class="mb-nav__link" href="<?php echo esc_url( mb_url( $key ) ); ?>"<?php echo $key === $current ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $label ); ?></a>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</nav>

		<?php echo mb_lang_switcher( 'mb-header__lang' ); // phpcs:ignore ?>
		<div class="mb-header__cta">
			<?php echo mb_btn( 'Request a Quote', 'quote', 'primary' ); // phpcs:ignore ?>
		</div>

		<button class="mb-burger" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="mb-mobile" data-burger>
			<span class="mb-burger__label" aria-hidden="true"><em>Menu</em><em>Close</em></span>
			<span class="mb-burger__icon" aria-hidden="true"><i></i><i></i></span>
		</button>
	</div>
</header>

<div class="mb-mobile" id="mb-mobile" data-mobile data-lenis-prevent hidden>
	<div class="mb-mobile__inner">
		<ul class="mb-mobile__list">
			<?php
			$mb_mitems = array_merge( array( array( 'Home', 'home', array() ) ), mb_nav() );
			foreach ( $mb_mitems as $i => $item ) :
				list( $label, $key, $children ) = $item;
				$num    = str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT );
				$active = ( $key === $current || in_array( $current, $children, true ) ) ? ' is-active' : '';
				?>
				<li class="mb-mobile__item<?php echo esc_attr( $active ); ?>" data-mitem>
					<?php if ( $children ) : ?>
						<button type="button" class="mb-mobile__link mb-mobile__toggle" aria-expanded="false"><span class="mb-mobile__num"><?php echo esc_html( $num ); ?></span><span class="mb-mobile__mask"><span class="mb-mobile__txt"><?php echo esc_html( $label ); ?></span></span><span class="mb-mobile__plus" aria-hidden="true"></span></button>
						<div class="mb-mobile__sub">
							<ul>
								<?php foreach ( $children as $c ) : ?>
									<li><a href="<?php echo esc_url( mb_url( $c ) ); ?>"<?php echo $c === $current ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $pages[ $c ][1] ); ?></a></li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php else : ?>
						<a class="mb-mobile__link" href="<?php echo esc_url( 'home' === $key ? home_url( '/' ) : mb_url( $key ) ); ?>"<?php echo $key === $current ? ' aria-current="page"' : ''; ?>><span class="mb-mobile__num"><?php echo esc_html( $num ); ?></span><span class="mb-mobile__mask"><span class="mb-mobile__txt"><?php echo esc_html( $label ); ?></span></span></a>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="mb-mobile__foot" data-mitem>
			<?php echo mb_btn( 'Request a Quote', 'quote', 'primary' ); // phpcs:ignore ?>
			<div class="mb-mobile__contact">
				<a href="<?php echo esc_url( mb_url( 'mailto' ) ); ?>"><?php echo esc_html( mb_contact()['email'] ); ?></a>
				<a href="<?php echo esc_url( mb_url( 'tel' ) ); ?>"><?php echo esc_html( mb_contact()['phone'] ); ?></a>
			</div>
		</div>
	</div>
</div>

<!--mb:region:page-->
<main id="main" class="mb-main" data-main>
