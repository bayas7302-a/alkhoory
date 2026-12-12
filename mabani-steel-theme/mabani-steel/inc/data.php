<?php
/**
 * Static site data: page map, navigation, offices, seed projects.
 * Copy source: Mabani_Steel_Complete_Website_Copy.md (verbatim).
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;

/**
 * Page map. key => [ path, title, template, SEO title ].
 * Parent "group" pages (about, capabilities, technology-quality) only exist
 * to give clean URLs; they redirect to their first child.
 */
function mb_pages() {
	return array(
		'home'           => array( '', 'Home', 'home' ),
		'about'          => array( 'about', 'About Mabani', 'group' ),
		'overview'       => array( 'about/company-overview', 'Company Overview', 'company-overview' ),
		'facilities'     => array( 'about/facilities-global-presence', 'Facilities & Global Presence', 'facilities' ),
		'capabilities'   => array( 'capabilities', 'Capabilities', 'group' ),
		'engineering'    => array( 'capabilities/engineering', 'Engineering', 'engineering' ),
		'peb'            => array( 'capabilities/pre-engineered-buildings', 'Pre-Engineered Buildings', 'pre-engineered-buildings' ),
		'hrss'           => array( 'capabilities/hot-rolled-steel-structures', 'Hot-Rolled Steel Structures', 'hot-rolled-steel-structures' ),
		'accessories'    => array( 'capabilities/building-accessories', 'Building Accessories', 'building-accessories' ),
		'erection'       => array( 'capabilities/project-delivery-erection', 'Project Delivery & Erection', 'project-delivery-erection' ),
		'tq'             => array( 'technology-quality', 'Technology & Quality', 'group' ),
		'technology'     => array( 'technology-quality/technology-automation', 'Technology & Automation', 'technology-automation' ),
		'quality'        => array( 'technology-quality/quality-hse', 'Quality & HSE', 'quality-hse' ),
		'certifications' => array( 'technology-quality/certifications', 'Certifications', 'certifications' ),
		'projects'       => array( 'projects', 'Project Portfolio', 'projects' ),
		'sustainability' => array( 'sustainability', 'Sustainability', 'sustainability' ),
		'careers'        => array( 'careers', 'Current Vacancies', 'careers' ),
		'contact'        => array( 'contact', 'Office Locations', 'contact' ),
		'quote'          => array( 'contact/request-a-quote', 'Request a Quote', 'request-a-quote' ),
		'privacy'        => array( 'privacy-policy', 'Privacy Policy', 'privacy-policy' ),
	);
}

/** Primary navigation (copy doc: Navigation header). */
function mb_nav() {
	return array(
		array( 'About Mabani', 'overview', array( 'overview', 'facilities' ) ),
		array( 'Capabilities', 'engineering', array( 'engineering', 'peb', 'hrss', 'accessories', 'erection' ) ),
		array( 'Technology & Quality', 'technology', array( 'technology', 'quality', 'certifications' ) ),
		array( 'Projects', 'projects', array() ),
		array( 'Sustainability', 'sustainability', array() ),
		array( 'Careers', 'careers', array() ),
		array( 'Contact', 'contact', array( 'contact', 'quote' ) ),
	);
}

/** Short descriptions used in the mega dropdown. */
function mb_nav_blurbs() {
	return array(
		'overview'       => 'Steel expertise with your project in mind.',
		'facilities'     => 'UAE manufacturing. International reach.',
		'engineering'    => 'Structural design, modelling and detailing.',
		'peb'            => 'Integrated steel building systems.',
		'hrss'           => 'Fabricated structural steel for complex configurations.',
		'accessories'    => 'Supporting components that complete the building.',
		'erection'       => 'Coordinated supply and on-site installation.',
		'technology'     => 'Machinery and modelling behind the detail.',
		'quality'        => 'Defined requirements. Careful execution.',
		'certifications' => 'Documentation behind the capability.',
		'contact'        => 'Find the right team for your project.',
		'quote'          => 'Tell us what you need to build.',
	);
}

/** Footer link columns (copy doc: Footer links). */
function mb_footer_cols() {
	return array(
		'About Mabani'                 => array( array( 'Company Overview', 'overview' ), array( 'Facilities & Global Presence', 'facilities' ), array( 'Current Vacancies', 'careers' ) ),
		'Capabilities'                 => array( array( 'Engineering', 'engineering' ), array( 'Pre-Engineered Buildings', 'peb' ), array( 'Hot-Rolled Steel Structures', 'hrss' ), array( 'Building Accessories', 'accessories' ), array( 'Project Delivery & Erection', 'erection' ) ),
		'Technology & Responsibility'  => array( array( 'Technology & Automation', 'technology' ), array( 'Quality & HSE', 'quality' ), array( 'Certifications', 'certifications' ), array( 'Sustainability', 'sustainability' ) ),
		'Projects & Contact'           => array( array( 'Project Portfolio', 'projects' ), array( 'Office Locations', 'contact' ), array( 'Request a Quote', 'quote' ), array( 'Email Us', 'mailto' ), array( 'Call Us', 'tel' ) ),
	);
}

/** General contact details (copy doc: Shared footer copy). */
function mb_contact() {
	return array(
		'email'     => 'sales@mabanisteel.com',
		'phone'     => '+971 7 244 7464',
		'tel'       => '+97172447464',
		'address'   => 'Plot 152–163, Al Jazeerah Al Hamra, Ras Al Khaimah, United Arab Emirates',
		'brand'     => 'Steel engineering, manufacturing and installation expertise, based in the UAE and serving projects around the world.',
		'maps'      => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( 'Mabani Steel, Al Jazeerah Al Hamra, Ras Al Khaimah' ),
	);
}

/**
 * Office directory (Figma: Contact / Office Locations).
 * TODO: Confirm Dubai design office and India design office details with Mabani.
 */
function mb_offices() {
	return array(
		array(
			'id' => 'dubai-sales', 'function' => 'Sales Office', 'name' => 'Dubai', 'city' => 'Dubai, United Arab Emirates',
			'address' => 'Al Barsha 1, Dusseldorf Business Point Building, Office no. 303',
			'tel' => '+971 4 422 6019', 'email' => 'dubai@mabanisteel.com', 'img' => 'office-dubai',
		),
		array(
			'id' => 'dubai-design', 'function' => 'Design Office', 'name' => 'Dubai', 'city' => 'Dubai, United Arab Emirates',
			'address' => '', 'tel' => '', 'email' => '', 'img' => 'office-dubai', 'todo' => 'Dubai design office address and contact details to be confirmed by Mabani.',
		),
		array(
			'id' => 'india-design', 'function' => 'Design Office', 'name' => 'India', 'city' => 'India',
			'address' => '', 'tel' => '', 'email' => '', 'img' => 'peb', 'todo' => 'India design office city, address and contact details to be confirmed by Mabani.',
		),
		array(
			'id' => 'abu-dhabi', 'function' => 'Sales Office', 'name' => 'Abu Dhabi', 'city' => 'Abu Dhabi, United Arab Emirates',
			'address' => 'Office No. M3, Al Maqtaa Building – 2, Zone 1, Sultan Bin Zayed the First Street, Al Murror',
			'tel' => '+971 2 667 8922', 'email' => 'abudhabi@mabanisteel.com', 'img' => 'office-abudhabi',
		),
		array(
			'id' => 'al-khobar', 'function' => 'Sales Office', 'name' => 'Al Khobar', 'city' => 'Al Khobar, Saudi Arabia',
			'address' => 'Prince Fawaz Street, Cross 21, Fawaz Building, 2nd floor, Office No. 207, Al Khobar Shamaliya',
			'tel' => '', 'email' => 'khobar@mabanisteel.com', 'img' => 'office-khobar',
		),
		array(
			'id' => 'manama', 'function' => 'Sales Office', 'name' => 'Manama', 'city' => 'Manama, Bahrain',
			'address' => 'Office No. 9035, Building No. 15, Road 3801, Block 338, Al Qudaybiyah Area',
			'tel' => '', 'email' => 'bahrain@mabanisteel.com', 'img' => 'office-bahrain',
		),
	);
}

/** Region cards (Figma: Home / Global Presence). */
function mb_regions() {
	return array(
		array( 'GCC', 'United Arab Emirates · Saudi Arabia · Qatar · Oman · Bahrain · Kuwait · Iraq', 'Head office and two manufacturing facilities in the UAE; sales offices in the UAE, Saudi Arabia and Bahrain.' ),
		array( 'Africa', 'Nigeria · Ethiopia · Ghana', 'Pre-engineered buildings supplied for food, packaging, agricultural and industrial facilities.' ),
		array( 'South Asia', 'India', 'Dedicated design office supporting engineering, modelling and detailing.' ),
		array( 'Far East & Asia', 'Indonesia', 'Hot-rolled steel structures supplied for industrial handling systems.' ),
	);
}

/** Filter vocabularies (handoff §6). */
function mb_industries() {
	return array( 'Industrial & Manufacturing', 'Warehousing & Logistics', 'Aviation', 'Commercial & Retail', 'Energy & Utilities' );
}
function mb_solutions() {
	return array( 'Pre-Engineered Buildings' => 'PEB', 'Hot-Rolled Steel Structures' => 'HRSS', 'Building Accessories' => 'Accessories' );
}

/**
 * Seed projects (handoff §6 — shown in the design).
 * TODO: Industry tags were assigned by the agency — confirm with Mabani. Remaining
 * projects from the old site (61 in total) must be added from Mabani's records.
 */
function mb_seed_projects() {
	return array(
		array( 'Jeddah Airport Aircraft Maintenance Hangars', 'Jeddah', 'Saudi Arabia', 'Aviation', 'Hot-Rolled Steel Structures', 'Saudi Aerospace Engineering Industries', array( 'jeddah-1', 'jeddah-2' ) ),
		array( 'Hamriyah Independent Power Project', 'Sharjah', 'United Arab Emirates', 'Energy & Utilities', 'Hot-Rolled Steel Structures', 'Shipco Power Company', array( 'hamriyah-1', 'hamriyah-2' ) ),
		array( 'Avenues Mall, Dubai Silicon Oasis', 'Dubai', 'United Arab Emirates', 'Commercial & Retail', 'Pre-Engineered Buildings', 'Line Investments & Property', array( 'avenues-1', 'avenues-2' ) ),
		array( 'Galvanizing Complex', 'Abu Dhabi', 'United Arab Emirates', 'Industrial & Manufacturing', 'Pre-Engineered Buildings', 'Al Ghurair Iron & Steel', array( 'pj-galvanizing', 'dsc0296' ) ),
		array( 'Dubai Noor Energy 1', 'Dubai', 'United Arab Emirates', 'Energy & Utilities', 'Pre-Engineered Buildings', 'DEWA', array( 'noor-1', 'noor-2' ) ),
		array( 'Cityland Mall', 'Dubai', 'United Arab Emirates', 'Commercial & Retail', 'Hot-Rolled Steel Structures', 'CATIC', array( 'pj-cityland' ) ),
		array( 'DEWA Solar Innovation Centre', 'Dubai', 'United Arab Emirates', 'Energy & Utilities', 'Pre-Engineered Buildings', 'DEWA', array( 'pj-dewa' ) ),
		array( 'King Abdullah Petroleum Studies & Research Center', 'Riyadh', 'Saudi Arabia', 'Commercial & Retail', 'Hot-Rolled Steel Structures', 'Saudi Aramco', array( 'pj-kapsarc' ) ),
		array( 'Wide Body Aircraft Hangar at DWC', 'Dubai', 'United Arab Emirates', 'Aviation', 'Pre-Engineered Buildings', 'Falcon Aviation', array( 'hangar-dwc-1', 'hangar-dwc-2' ) ),
		array( 'Emirates SkyCargo', 'Dubai', 'United Arab Emirates', 'Warehousing & Logistics', 'Pre-Engineered Buildings', 'Fly Emirates', array( 'skycargo-1', 'skycargo-2' ) ),
		array( 'Borouge Permanent Warehouse', 'Abu Dhabi', 'United Arab Emirates', 'Warehousing & Logistics', 'Pre-Engineered Buildings', 'Abu Dhabi Ports', array( 'borouge-1', 'borouge-2' ) ),
		array( 'Mageco Warehouses', 'Abu Dhabi', 'United Arab Emirates', 'Warehousing & Logistics', 'Pre-Engineered Buildings', 'MAGECO', array( 'mageco-1', 'mageco-2' ) ),
		array( 'IKEA', 'Manama', 'Bahrain', 'Commercial & Retail', 'Hot-Rolled Steel Structures', '', array( 'ikea-1', 'ikea-2' ) ),
	);
}

/** Seed certificates (Figma: Certifications). TODO: all fields to be confirmed by Mabani. */
function mb_seed_certificates() {
	return array(
		array( 'ISO 9001:2015', 'cert-iso9001', 'Quality Management System' ),
		array( 'ISO 14001', 'cert-iso14001', 'Environmental Management System' ),
		array( 'OHSAS 18001', 'cert-ohsas', 'Occupational Health & Safety Management' ),
	);
}
