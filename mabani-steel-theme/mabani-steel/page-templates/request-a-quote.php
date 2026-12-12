<?php
/**
 * Template Name: Mabani — Request a Quote
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;
get_header();
$c       = mb_contact();
$privacy = mb_opt( 'privacy_url', get_privacy_policy_url() );

echo mb_hero( // phpcs:ignore
	array(
		'label' => 'Request a Quote',
		'title' => 'Tell Us What | You Need to Build.',
		'text'  => 'Share your project details and available drawings so our team can review the scope and requirements.',
		'img'   => 'landing2',
		'alt'   => 'Large steel structure under construction',
	)
);
?>
<section class="mb-section mb-section--surface">
	<div class="mb-container mb-quote">
		<div class="mb-quote__main">
			<form class="mb-form mb-form--card" data-form enctype="multipart/form-data" novalidate>
				<?php echo mb_form_security( 'quote' ); // phpcs:ignore ?>
				<div class="mb-quote__intro">
					<h2 class="mb-form__title mb-form__title--lg" data-split>Start With the Information You Have.</h2>
					<p class="mb-body">If your project is still being developed, describe what you know so far. You can identify requirements that are yet to be confirmed in the project notes.</p>
				</div>

				<fieldset class="mb-fieldset">
					<legend>Contact Details</legend>
					<div class="mb-form__grid">
						<?php
						echo mb_field( 'Full Name', 'text', array( 'placeholder' => 'Your name', 'required' => true ) ); // phpcs:ignore
						echo mb_field( 'Company', 'text', array( 'placeholder' => 'Company name', 'required' => true ) ); // phpcs:ignore
						echo mb_field( 'Job Title', 'text', array( 'placeholder' => 'Your role' ) ); // phpcs:ignore
						echo mb_field( 'Email Address', 'email', array( 'placeholder' => 'name@company.com', 'required' => true ) ); // phpcs:ignore
						echo mb_field( 'Phone Number', 'tel', array( 'placeholder' => '+971', 'required' => true ) ); // phpcs:ignore
						echo mb_field( 'Country', 'select', array( 'placeholder' => 'Select country', 'options' => mb_countries(), 'required' => true ) ); // phpcs:ignore
						?>
					</div>
				</fieldset>

				<fieldset class="mb-fieldset">
					<legend>Project Details</legend>
					<div class="mb-form__grid">
						<?php
						echo mb_field( 'Project Name', 'text', array( 'placeholder' => 'Project name' ) ); // phpcs:ignore
						echo mb_field( 'Project Location', 'text', array( 'placeholder' => 'City / Country', 'required' => true ) ); // phpcs:ignore
						echo mb_field( 'Industry', 'select', array( 'placeholder' => 'Select industry', 'options' => array_merge( mb_industries(), array( 'Other' ) ) ) ); // phpcs:ignore
						echo mb_field( 'Required Solution', 'select', array( 'placeholder' => 'Select solution', 'options' => array( 'Pre-Engineered Buildings', 'Hot-Rolled Steel Structures', 'Building Accessories', 'Not Yet Confirmed' ) ) ); // phpcs:ignore
						echo mb_field( 'Required Services', 'select', array( 'placeholder' => 'Select services', 'options' => array( 'Engineering & Design', 'Fabrication & Supply', 'Blasting & Painting', 'Erection / Installation', 'Scope to Be Discussed' ) ) ); // phpcs:ignore
						echo mb_field( 'Project Stage', 'select', array( 'placeholder' => 'Select stage', 'options' => array( 'Concept / Feasibility', 'Tender', 'Design Development', 'Construction Planning', 'Other' ) ) ); // phpcs:ignore
						echo mb_field( 'Proposed Programme', 'text', array( 'placeholder' => 'Target dates', 'help' => 'Tell us any target dates and whether these are fixed or provisional.', 'full' => true ) ); // phpcs:ignore
						echo mb_field( 'Project Notes', 'textarea', array( 'placeholder' => 'Describe what you know so far', 'help' => 'Include dimensions, intended use, loads, coating requirements or site constraints where available.', 'full' => true ) ); // phpcs:ignore
						?>
					</div>
				</fieldset>

				<fieldset class="mb-fieldset">
					<legend>Supporting Files</legend>
					<div class="mb-field mb-field--full" data-field="files">
						<span class="mb-flabel">Add Drawings &amp; Specifications</span>
						<label class="mb-drop mb-drop--input" data-drop><input type="file" name="files[]" accept=".pdf,.dwg,.dxf,.zip,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx" multiple><span class="mb-drop__text" data-drop-text>Drag &amp; drop or browse</span></label>
						<p class="mb-help">Attach the available drawings, specifications or scope documents relevant to your enquiry.</p>
						<p class="mb-error" role="alert"></p>
					</div>
				</fieldset>

				<div class="mb-field mb-field--full" data-field="f_consent">
					<label class="mb-check"><input type="checkbox" name="f_consent" value="Agreed" required><span>I agree to Mabani Steel processing my details to respond to this enquiry.<?php echo $privacy ? ' <a href="' . esc_url( $privacy ) . '" target="_blank" rel="noopener">Privacy information</a>' : ''; // phpcs:ignore ?></span></label>
					<p class="mb-error" role="alert"></p>
				</div>

				<button class="mb-btn mb-btn--primary" type="submit"><span class="mb-btn__label">Submit Quote Request</span><?php echo mb_arrow(); // phpcs:ignore ?></button>
				<p class="mb-form__status" role="status" aria-live="polite"></p>
			</form>
			<div class="mb-form__done mb-form--card" hidden>
				<h2 class="mb-quote__done-title">Your Request Has Been Submitted.</h2>
				<p class="mb-quote__done-text" data-done-msg>Thank you for sharing your project with Mabani Steel. Our team will review the information provided and contact you to discuss the next steps.</p>
				<p class="mb-quote__done-note">Prefer to speak to our team? Call <a href="<?php echo esc_url( mb_url( 'tel' ) ); ?>"><?php echo esc_html( $c['phone'] ); ?></a> or email <a href="<?php echo esc_url( mb_url( 'mailto' ) ); ?>"><?php echo esc_html( $c['email'] ); ?></a>.</p>
			</div>
		</div>
		<aside class="mb-quote__side">
			<div class="mb-darkcard mb-darkcard--sticky" data-anim="fade">
				<h2 class="mb-quote__side-title">Prefer to speak to our team?</h2>
				<dl class="mb-dl mb-dl--light">
					<dt>Phone</dt><dd><a href="<?php echo esc_url( mb_url( 'tel' ) ); ?>"><?php echo esc_html( $c['phone'] ); ?></a></dd>
					<dt>Email</dt><dd><a href="<?php echo esc_url( mb_url( 'mailto' ) ); ?>"><?php echo esc_html( $c['email'] ); ?></a></dd>
				</dl>
			</div>
		</aside>
	</div>
</section>
<?php
get_footer();
