<?php
/**
 * 13 · Client reviews (Figma 96:120) – featured review + 2-column vertical review wall
 * (column 1 scrolls up, column 2 scrolls down). Mobile: one horizontal marquee.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
// Avatars live in the media library (uploaded with the old page).
$soharon_lp_av_base = defined( 'SOHARON_LP_PREVIEW' ) ? 'https://soharon.com/wp-content/uploads/2024/12/' : home_url( '/wp-content/uploads/2024/12/' );

$soharon_lp_reviews = array(
	'a' => array(
		array(
			'name'   => 'Silvia Castro',
			'avatar' => 'unnamed-2.png',
			'text'   => array(
				'We are very thankful for Jameer Abdul Kadar’s assistance with the development of our dual language (Spanish / English) wedding website.',
				'His professionalism, prompt communication and willingness to go the extra mile exceeded our expectations and achieved a beautiful result!',
				'All of our guests have remarked how amazing, user-friendly and well structured our website is!',
			),
		),
		array(
			'name'   => 'Carl Shaw',
			'avatar' => 'unnamed.png',
			'text'   => array( 'The team at Soharon Infotech are are great to work with. Fairly priced for the work, quick and responsive to requests. They will even go above and beyond to add more value to your project. I will definitely work with them again.' ),
		),
		array(
			'name'   => 'AR Recruit AR',
			'avatar' => 'Group-1384053.png',
			'text'   => array( 'Great Work Done Soharon you prepared the website very well as per requirements.. keep the good work going.. god bless you:-)' ),
		),
	),
	'b' => array(
		array(
			'name'   => 'RSGSERVICES DUBAI',
			'avatar' => 'rsg.png',
			'text'   => array( 'Best services ever .. I had ask Abdul to create website and explained to him everything and he did a commendable job which was not expected … I suggest and recommend everyone if you need cheap and quality website please go for it … job well done 🙏' ),
		),
		array(
			'name'   => 'Imova Sarl',
			'avatar' => 'imova2.png',
			'text'   => array( 'Very professional and always ready to improve and adapt the customer’s ideas. Very pleasant communication. I recommend their service!' ),
		),
		array(
			'name'   => 'Sana Ahmad',
			'avatar' => 'unnamed-3.png',
			'text'   => array(
				'It was a pleasure working with Soharon for our logo/letterhead/Company Profile and Social media Content. They carefully evaluated our needs in a very organized and professional manner.',
				'After 1-2 zoom meeting they delivered exactly what we wanted. They got talented graphic designers and we plan on using their services again.',
			),
		),
	),
);

if ( ! function_exists( 'soharon_lp_review_stars' ) ) {
	/** Five yellow stars. */
	function soharon_lp_review_stars( $class = '' ) {
		$out = '<span class="s-rev__stars' . ( $class ? ' ' . esc_attr( $class ) : '' ) . '" role="img" aria-label="5 out of 5 stars">';
		for ( $i = 0; $i < 5; $i++ ) {
			$out .= soharon_lp_icon( 'reviews-star', array( 'use' => true ) );
		}
		return $out . '</span>';
	}
}

if ( ! function_exists( 'soharon_lp_review_card' ) ) {
	/** One review card for the wall. $hidden = decorative duplicate for the loop. */
	function soharon_lp_review_card( $r, $base, $hidden = false ) {
		$tag  = $hidden ? 'div' : 'figure';
		$out  = '<' . $tag . ' class="s-rev__card">';
		$out .= '<div class="s-rev__head">';
		$out .= '<img class="s-rev__av" src="' . esc_url( $base . $r['avatar'] ) . '" width="40" height="40" alt="" loading="lazy" decoding="async">';
		$out .= '<div class="s-rev__who"><' . ( $hidden ? 'p' : 'figcaption' ) . ' class="s-rev__name">' . esc_html( $r['name'] ) . '</' . ( $hidden ? 'p' : 'figcaption' ) . '>' . soharon_lp_review_stars() . '</div>';
		$out .= soharon_lp_icon( 'reviews-google', array( 'use' => true, 'class' => 's-rev__g', 'label' => $hidden ? '' : 'Google review' ) );
		$out .= '</div><blockquote class="s-rev__text">';
		foreach ( $r['text'] as $p ) {
			$out .= '<p>' . esc_html( $p ) . '</p>';
		}
		$out .= '</blockquote></' . $tag . '>';
		return $out;
	}
}
?>
<section class="lp-sec lp-sec--light s-rev" id="reviews" data-nav="reviews" aria-labelledby="reviews-title">
	<div class="s-rev__in">
		<div class="s-rev__intro">
			<p class="lp-eyebrow lp-eyebrow--sparkle s-rev__label" data-reveal><?php echo soharon_lp_icon( 'ui-label-star' ); // phpcs:ignore ?><span>Client reviews</span></p>
			<h2 class="s-rev__title" id="reviews-title" data-mask>
				<?php
				echo soharon_lp_mask_lines( // phpcs:ignore
					array(
						'Last but not ' . soharon_lp_accent( 'least', 0 ) . ', our',
						'happy customer',
						'review',
					)
				);
				?>
			</h2>
			<p class="s-rev__rating" data-reveal data-delay="0.1">
				<span class="s-rev__gchip"><?php echo soharon_lp_icon( 'reviews-google' ); // phpcs:ignore ?></span>
				<?php echo soharon_lp_review_stars( 's-rev__stars--lg' ); // phpcs:ignore ?>
				<span>Rated by our clients on Google</span>
			</p>

			<figure class="s-rev__feat" data-reveal data-delay="0.15" data-rev-feat>
				<span class="s-rev__feat-ribbon" aria-hidden="true"><?php echo soharon_lp_img( 'hero-ribbon', 1536, 1024, array( 'class' => 's-rev__feat-img' ) ); // phpcs:ignore ?></span>
				<span class="s-rev__feat-veil" aria-hidden="true"></span>
				<svg class="s-rev__quote" viewBox="0 0 80 90" width="80" height="90" aria-hidden="true" focusable="false"><text x="0" y="106">&#8220;</text></svg>
				<span class="s-rev__chip"><?php echo soharon_lp_icon( 'reviews-trend' ); // phpcs:ignore ?>From 0% profit to daily leads</span>
				<blockquote class="s-rev__feat-text"><p>It’s great to work with Jameer and his team for more than 6 month to bring my new translation from 0% profit to the successful business with generating leads for translation and interpretation on daily basis. From the beginning I gave them full freedom to do whatever they want with a budget of 5K AED spending.</p></blockquote>
				<figcaption class="s-rev__feat-foot">
					<img class="s-rev__feat-av" src="<?php echo esc_url( $soharon_lp_av_base . 'lucas.png' ); ?>" width="42" height="42" alt="" loading="lazy" decoding="async">
					<span class="s-rev__feat-who"><span class="s-rev__feat-name">Lucas Lingo</span><span class="s-rev__feat-src">Lingo Translations · Google review</span></span>
					<?php echo soharon_lp_review_stars( 's-rev__stars--feat' ); // phpcs:ignore ?>
				</figcaption>
			</figure>
		</div>

		<div class="s-rev__wall" aria-label="More Google reviews" role="region">
			<?php foreach ( array( 'a', 'b' ) as $soharon_lp_col ) : ?>
			<div class="s-rev__col s-rev__col--<?php echo esc_attr( $soharon_lp_col ); ?>">
				<div class="s-rev__track">
					<div class="s-rev__set">
						<?php
						foreach ( $soharon_lp_reviews[ $soharon_lp_col ] as $soharon_lp_r ) {
							echo soharon_lp_review_card( $soharon_lp_r, $soharon_lp_av_base ); // phpcs:ignore
						}
						?>
					</div>
					<div class="s-rev__set" aria-hidden="true">
						<?php
						foreach ( $soharon_lp_reviews[ $soharon_lp_col ] as $soharon_lp_r ) {
							echo soharon_lp_review_card( $soharon_lp_r, $soharon_lp_av_base, true ); // phpcs:ignore
						}
						?>
					</div>
				</div>
			</div>
			<?php endforeach; ?>
		</div>

		<div class="s-rev__row" aria-label="More Google reviews" role="region">
			<div class="s-rev__track">
				<?php foreach ( array( false, true ) as $soharon_lp_dup ) : ?>
				<div class="s-rev__set"<?php echo $soharon_lp_dup ? ' aria-hidden="true"' : ''; ?>>
					<?php
					foreach ( array_merge( $soharon_lp_reviews['a'], $soharon_lp_reviews['b'] ) as $soharon_lp_r ) {
						echo soharon_lp_review_card( $soharon_lp_r, $soharon_lp_av_base, $soharon_lp_dup ); // phpcs:ignore
					}
					?>
				</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
