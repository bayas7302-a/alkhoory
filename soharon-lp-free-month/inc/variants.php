<?php
/**
 * Page variants: one template, three Google Ads ad-group pages.
 *
 *   /lp/ae/digital-marketing-free-month/        → digital (Page 1, default)
 *   /lp/ae/social-media-marketing-free-month/   → social  (Page 2)
 *   /lp/ae/google-ads-management-free-month/    → google  (Page 3)
 *
 * The variant is picked from the page slug. Only the texts listed in
 * "Soharon-Free-Month-Landing-Pages-Text-Changes" (v3) differ; everything
 * else (form, buttons, tracking, layout, animations) is shared.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Slug → variant key. */
function soharon_lp_variant_slugs() {
	return apply_filters(
		'soharon_lp_variant_slugs',
		array(
			'digital-marketing-free-month'      => 'digital',
			'social-media-marketing-free-month' => 'social',
			'google-ads-management-free-month'  => 'google',
		)
	);
}

/** Current variant key ('digital' | 'social' | 'google'). */
function soharon_lp_variant_key() {
	static $key = null;
	if ( null !== $key ) {
		return $key;
	}
	$key  = 'digital';
	$slug = '';
	if ( defined( 'SOHARON_LP_PREVIEW' ) ) {
		$slug = isset( $_GET['variant'] ) ? (string) $_GET['variant'] : ''; // phpcs:ignore
		if ( in_array( $slug, array( 'digital', 'social', 'google' ), true ) ) {
			$key = $slug;
			return $key;
		}
	} elseif ( function_exists( 'get_queried_object' ) ) {
		$obj = get_queried_object();
		if ( $obj && isset( $obj->post_name ) ) {
			$slug = $obj->post_name;
		}
	}
	$map = soharon_lp_variant_slugs();
	if ( isset( $map[ $slug ] ) ) {
		$key = $map[ $slug ];
	}
	return $key;
}

/** One field of the current variant (falls back to the digital page). */
function soharon_lp_v( $field ) {
	$all = soharon_lp_variants();
	$v   = $all[ soharon_lp_variant_key() ];
	return array_key_exists( $field, $v ) ? $v[ $field ] : ( $all['digital'][ $field ] ?? null );
}

function soharon_lp_variants() {
	static $v = null;
	if ( null !== $v ) {
		return $v;
	}
	$rest = ' Our case studies will explain our campaign conversion rates, ROI achieved, and the remarkable growth we have delivered to our clients.';

	$v = array(
		/* ---------------- PAGE 1 · Digital marketing ---------------- */
		'digital' => array(
			'title'     => 'Digital Marketing Agency Dubai – 1 Month Free | Soharon',
			'meta'      => 'Digital marketing agency in Dubai, Abu Dhabi & Sharjah. Google Ads and Facebook & Instagram ads managed free for your first month. Plans from AED 999/month after.',
			'noindex'   => false, // Page 1: robots unchanged.
			'eyebrow'   => 'Digital Marketing Agency Dubai',
			'h1'        => array( 'Free Digital Marketing Agency', 'Services ', 'for 30 Days', 14.1 ), // 4th = widest line in em (fits the column).
			'services'  => array( 'Google Ads', 'Social Media Ads', 'AI Ads' ),
			'short'     => 'Your first month of digital marketing services is free, for businesses in Dubai, Abu Dhabi and Sharjah.',
			'scope'     => 'We are an online marketing agency in Dubai: Google Ads, Facebook & Instagram ads and AI ads. We do not do events, exhibitions, printing, billboards, influencer campaigns or photo/video shoots.',
			'why'       => 'As a digital marketing agency in Dubai, our strategies are focused on results rather than fancy presentations.',
			'manage_first' => 'google',
			'case_tabs' => null, // all portfolios
			'cases'     => 'As a digital marketing company based in Dubai, we run Google Ads and social media ad campaigns for businesses across the UAE to bring real enquiries.' . $rest,
			'cta'       => array( 'Ready to try our ', 'digital marketing agency', 'free for 30 days?' ),
			'plans'     => null, // Keep the current plans.
			'plan_note' => '',
			'faqs'      => array(
				array( 'Do you offer event marketing, printing or photo/video shoots?', 'No. We are an online digital marketing agency. We manage Google Ads, Facebook & Instagram ads and AI ads that bring enquiries to your business. We do not do events, exhibitions, printing, billboards or photo/video shoots.' ),
				array( 'Which areas do you cover?', 'We are a digital marketing agency for businesses across the UAE, mainly in Dubai, Abu Dhabi and Sharjah. If you are looking for a digital marketing agency in Abu Dhabi or a digital marketing agency in Sharjah, meetings can be online or at our Dubai office.' ),
			),
		),

		/* ---------------- PAGE 2 · Social media marketing ---------------- */
		'social'  => array(
			'title'     => 'Social Media Marketing Agency Dubai – 1 Month Free | Soharon',
			'meta'      => 'Social media marketing agency in Dubai. Facebook & Instagram ad campaigns managed free for your first month, for your existing business page. Plans from AED 999/month after.',
			'noindex'   => true,
			'eyebrow'   => 'Social Media Marketing Agency Dubai',
			'h1'        => array( 'Free Social Media Marketing', '', 'for 30 Days', 13.3 ),
			'services'  => array( 'Facebook Ads', 'Instagram Ads', 'WhatsApp Lead Campaigns' ),
			'short'     => 'Your first month of social media marketing is free, for businesses in Dubai, Abu Dhabi and Sharjah with an active Facebook or Instagram page.',
			'scope'     => 'We run social media marketing campaigns that bring leads. We do not do influencer campaigns, events, printing or photo/video shoots.',
			'why'       => 'As a social media marketing agency in Dubai, our Facebook ads and Instagram marketing campaigns are focused on leads rather than likes.',
			'manage_first' => 'meta',
			'case_tabs' => array( 'social' ),
			'cases'     => 'As a social media marketing company based in Dubai, we run Facebook and Instagram ad campaigns that bring enquiries for businesses across the UAE.' . $rest,
			'cta'       => array( 'Ready to try our ', 'social media marketing', 'free for 30 days?' ),
			'plans'     => array(
				'starter' => array(
					'1 platform (for example Facebook or Instagram)',
					'Ad budget up to AED 5,000/month',
					'Campaign setup, pixel and conversion tracking',
					'Audience research and targeting',
					'Weekly optimisation',
					'Monthly performance report',
					'Ad budget paid directly to Meta',
				),
				'growth'  => array(
					'Up to 2 platforms',
					'Ad budget up to AED 10,000/month',
					'Everything in Starter Plan',
					'Custom audiences and remarketing',
					'A/B testing of ads',
					'Monthly report and review call',
					'Ad budget paid directly to Meta',
				),
				'pro'     => array(
					'Up to 3 platforms',
					'Larger ad budgets',
					'Everything in Growth Plan',
					'Ad creatives (posters and short videos)',
					'Lookalike audiences',
					'Ad budget paid directly to Meta',
				),
			),
			'plan_note' => 'The free month covers marketing campaigns for your existing, active Facebook or Instagram business page. New page creation and content posting are not included in the free month.',
			'faqs'      => array(
				array( 'What is included in social media marketing?', 'We set up and manage your social media marketing campaigns: audience research and targeting, lead form or WhatsApp campaigns, pixel and conversion tracking, weekly optimisation and a monthly report. Ad creatives (posters and short videos) are included in the Pro plan.' ),
				array( 'Do you offer influencer marketing, events or photo/video shoots?', 'No. We run social media marketing campaigns that bring enquiries. We do not do influencer campaigns, events, printing or photo/video shoots.' ),
				array( 'Do you offer social media management outside Dubai?', 'Yes. As a social media agency, we offer social media management for businesses in Dubai, Abu Dhabi and Sharjah. If you are looking for a social media agency in Abu Dhabi, meetings can be online or at our Dubai office.' ),
				array( 'Do you create a new page or post content during the free month?', 'No. The free month covers marketing campaigns for your existing, active Facebook or Instagram business page. Creating a new page and posting content are not included in the free month.' ),
			),
		),

		/* ---------------- PAGE 3 · Google Ads / PPC ---------------- */
		'google'  => array(
			'title'     => 'Google Ads Agency Dubai – 1 Month Free Management | Soharon',
			'meta'      => 'Google Ads agency in Dubai. Search, Display and Shopping campaigns managed free for your first month, with conversion tracking. Plans from AED 999/month after.',
			'noindex'   => true,
			'eyebrow'   => 'Google Ads Agency Dubai',
			'h1'        => array( 'Free Google Ads Management', '', 'for 30 Days', 14.6 ),
			'services'  => array( 'Search Ads', 'Display Ads', 'Shopping Ads' ),
			'short'     => 'Your first month of Google Ads (PPC) management is free, for businesses in Dubai, Abu Dhabi and Sharjah.',
			'scope'     => 'We manage Google Ads campaigns that bring enquiries. We do not do events, printing, billboards or photo/video shoots.',
			'why'       => 'As a Google Ads and PPC agency in Dubai, our campaigns are focused on leads rather than clicks.',
			'manage_first' => 'google',
			'case_tabs' => array( 'google-ads' ),
			'cases'     => 'As a Google Ads company based in Dubai, we run Search, Display and Shopping campaigns that bring enquiries for businesses across the UAE.' . $rest,
			'cta'       => array( 'Ready to try our ', 'Google Ads management', 'free for 30 days?' ),
			'plans'     => array(
				'starter' => array(
					'Search ads (including call ads)',
					'Ad budget up to AED 5,000/month',
					'Keyword research, ad copy and negative keywords',
					'Campaign setup and conversion tracking',
					'Weekly optimisation',
					'Monthly performance report',
					'Ad budget paid directly to Google',
				),
				'growth'  => array(
					'Search + Display ads',
					'Ad budget up to AED 10,000/month',
					'Everything in Starter Plan',
					'Display remarketing campaigns',
					'Landing page and lead tracking review',
					'Monthly report and review call',
					'Ad budget paid directly to Google',
				),
				'pro'     => array(
					'Search + Display + Shopping ads',
					'Larger ad budgets',
					'Everything in Growth Plan',
					'Shopping campaigns with Google Merchant Center setup',
					'Display ad creatives (banners)',
					'Ad budget paid directly to Google',
				),
			),
			'plan_note' => '',
			'faqs'      => array(
				array( 'What does Google Ads and PPC management include?', 'Our PPC services include keyword research, ad copy, conversion tracking for forms, calls and WhatsApp, negative keywords, weekly optimisation and a monthly report. Starter covers Search ads, Growth adds Display ads, and Pro adds Shopping ads.' ),
				array( 'Do you offer event marketing, printing or photo/video shoots?', 'No. We manage Google Ads and other online ad campaigns that bring enquiries. We do not do events, printing, billboards or photo/video shoots.' ),
			),
		),
	);
	return $v;
}

/* ------------------------------------------------------------------
 * SEO title + meta description (Rank Math, Yoast or plain WordPress).
 * ------------------------------------------------------------------ */
if ( function_exists( 'add_filter' ) ) {
	$soharon_lp_title = function ( $title ) {
		return soharon_lp_is_template() ? soharon_lp_v( 'title' ) : $title;
	};
	$soharon_lp_desc  = function ( $desc ) {
		return soharon_lp_is_template() ? soharon_lp_v( 'meta' ) : $desc;
	};
	add_filter( 'pre_get_document_title', $soharon_lp_title, 999 );
	add_filter( 'rank_math/frontend/title', $soharon_lp_title, 999 );
	add_filter( 'wpseo_title', $soharon_lp_title, 999 );
	add_filter( 'rank_math/opengraph/facebook/og_title', $soharon_lp_title, 999 );
	add_filter( 'rank_math/frontend/description', $soharon_lp_desc, 999 );
	add_filter( 'wpseo_metadesc', $soharon_lp_desc, 999 );
	add_filter( 'rank_math/opengraph/facebook/og_description', $soharon_lp_desc, 999 );

	/* No SEO plugin: print the description ourselves. */
	add_action( 'wp_head', function () {
		if ( soharon_lp_is_template() && ! defined( 'RANK_MATH_VERSION' ) && ! defined( 'WPSEO_VERSION' ) ) {
			echo '<meta name="description" content="' . esc_attr( soharon_lp_v( 'meta' ) ) . '">' . "\n";
		}
	}, 1 );
}

/* ------------------------------------------------------------------
 * Create Page 2 + Page 3 once (copies of Page 1, same template and
 * parent, published, noindex follow). Runs in wp-admin after update.
 * ------------------------------------------------------------------ */
if ( function_exists( 'add_action' ) ) {
	add_action( 'admin_init', function () {
		if ( get_option( 'soharon_lp_variant_pages' ) || ! current_user_can( 'publish_pages' ) ) {
			return;
		}
		$base = get_page_by_path( 'lp/ae/digital-marketing-free-month' );
		if ( ! $base ) {
			$q    = get_posts( array( 'post_type' => 'page', 'name' => 'digital-marketing-free-month', 'post_status' => 'publish', 'numberposts' => 1 ) );
			$base = $q ? $q[0] : null;
		}
		if ( ! $base ) {
			return; // Try again on the next admin load.
		}
		$new = array(
			'social-media-marketing-free-month' => 'Social Media Marketing Free Month',
			'google-ads-management-free-month'  => 'Google Ads Management Free Month',
		);
		foreach ( $new as $slug => $title ) {
			$exists = get_posts( array( 'post_type' => 'page', 'name' => $slug, 'post_status' => 'any', 'numberposts' => 1, 'post_parent' => (int) $base->post_parent ) );
			if ( $exists ) {
				continue;
			}
			$id = wp_insert_post(
				array(
					'post_type'   => 'page',
					'post_status' => 'publish',
					'post_title'  => $title,
					'post_name'   => $slug,
					'post_parent' => (int) $base->post_parent,
					'post_author' => (int) $base->post_author,
				)
			);
			if ( $id && ! is_wp_error( $id ) ) {
				update_post_meta( $id, '_wp_page_template', SOHARON_LP_TEMPLATE );
				update_post_meta( $id, 'rank_math_robots', array( 'noindex', 'follow' ) );
			}
		}
		update_option( 'soharon_lp_variant_pages', 1, false );
	} );
}
