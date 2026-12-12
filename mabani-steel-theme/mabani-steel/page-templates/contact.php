<?php
/**
 * Template Name: Mabani — Office Locations
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;
get_header();
$c = mb_contact();

echo mb_hero( // phpcs:ignore
	array(
		'label' => 'Contact Mabani Steel',
		'title' => 'Find the Right Team for Your Project.',
		'text'  => 'Contact our head office or select an office to discuss your project requirements.',
		'img'   => 'office-rak',
		'alt'   => 'Aerial view of the Mabani Steel Ras Al Khaimah campus',
	)
);
?>
<section class="mb-section mb-section--surface">
	<div class="mb-container mb-contact-top" data-stagger>
		<div class="mb-darkcard" data-item>
			<?php echo mb_eyebrow( 'General Enquiries', true ); // phpcs:ignore ?>
			<h2 class="mb-h3 mb-h3--light">Let’s Start the Conversation.</h2>
			<dl class="mb-dl mb-dl--light">
				<dt>Email</dt><dd><a href="<?php echo esc_url( mb_url( 'mailto' ) ); ?>"><?php echo esc_html( $c['email'] ); ?></a></dd>
				<dt>Phone</dt><dd><a href="<?php echo esc_url( mb_url( 'tel' ) ); ?>"><?php echo esc_html( $c['phone'] ); ?></a></dd>
			</dl>
			<div class="mb-btns"><?php echo mb_btn( 'Email Our Team', 'mailto', 'primary' ) . mb_btn( 'Request a Quote', 'quote', 'outline-light' ); // phpcs:ignore ?></div>
		</div>
		<div class="mb-hocard" data-item>
			<div class="mb-hocard__media"><?php echo mb_img( 'office-rak', 'Mabani Steel head office, Ras Al Khaimah', array( 'class' => 'mb-hocard__img' ) ); // phpcs:ignore ?></div>
			<div class="mb-hocard__body">
				<?php echo mb_eyebrow( 'Head Office' ); // phpcs:ignore ?>
				<h2 class="mb-h3">Ras Al Khaimah.</h2>
				<address>Mabani Steel Head Office<br>Plot 152–163, Al Jazeerah Al Hamra<br>Ras Al Khaimah, United Arab Emirates</address>
				<p><strong>Phone:</strong> <a href="<?php echo esc_url( mb_url( 'tel' ) ); ?>"><?php echo esc_html( $c['phone'] ); ?></a></p>
				<?php echo mb_btn( 'Get Directions', $c['maps'], 'link', 'target="_blank" rel="noopener"' ); // phpcs:ignore ?>
			</div>
		</div>
	</div>
</section>

<section class="mb-section" id="offices">
	<div class="mb-container">
		<div class="mb-head mb-head--split">
			<div class="mb-head__main"><?php echo mb_eyebrow( 'Office Directory' ) . mb_h( 'Connect with a Local Team.' ); // phpcs:ignore ?></div>
			<div class="mb-head__side">
				<label class="mb-select mb-select--sm">
					<span class="screen-reader-text">Select an Office</span>
					<select data-office-select>
						<option value="">Select an Office</option>
						<?php foreach ( mb_offices() as $o ) : ?>
							<option value="<?php echo esc_attr( $o['id'] ); ?>"><?php echo esc_html( $o['name'] . ' — ' . $o['function'] ); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
			</div>
		</div>
		<div class="mb-grid mb-grid--3" data-stagger>
			<?php foreach ( mb_offices() as $o ) : ?>
				<?php $maps = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( trim( 'Mabani Steel ' . $o['address'] . ' ' . $o['city'] ) ); ?>
				<article class="mb-office" id="office-<?php echo esc_attr( $o['id'] ); ?>" data-item data-office>
					<div class="mb-office__media"><?php echo mb_img( $o['img'], $o['city'], array( 'class' => 'mb-office__img' ) ); // phpcs:ignore ?></div>
					<div class="mb-office__body">
						<p class="mb-office__fn"><?php echo esc_html( $o['function'] ); ?></p>
						<h3 class="mb-office__name"><?php echo esc_html( $o['name'] ); ?></h3>
						<p class="mb-office__city"><?php echo esc_html( $o['city'] ); ?></p>
						<?php if ( $o['address'] ) : ?>
							<p class="mb-office__addr"><?php echo esc_html( $o['address'] ); ?></p>
						<?php else : ?>
							<p class="mb-office__addr">Please contact our head office for details.</p>
							<?php echo mb_todo( $o['todo'] ); // phpcs:ignore ?>
						<?php endif; ?>
						<?php if ( $o['tel'] ) : ?><p class="mb-office__tel">Tel: <?php echo esc_html( $o['tel'] ); ?></p><?php endif; ?>
						<?php if ( $o['email'] ) : ?><p><a class="mb-office__mail" href="mailto:<?php echo esc_attr( $o['email'] ); ?>"><?php echo esc_html( $o['email'] ); ?></a></p><?php endif; ?>
						<div class="mb-office__actions">
							<?php
							$email = $o['email'] ? $o['email'] : $c['email'];
							$tel   = $o['tel'] ? preg_replace( '/[^0-9+]/', '', $o['tel'] ) : $c['tel'];
							if ( $o['address'] ) {
								echo mb_btn( 'Get Directions', $maps, 'link', 'target="_blank" rel="noopener"' ); // phpcs:ignore
							}
							echo mb_btn( 'Email Office', 'mailto:' . $email, 'link' ); // phpcs:ignore
							echo mb_btn( 'Call Office', 'tel:' . $tel, 'link' ); // phpcs:ignore
							?>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="mb-section mb-section--surface" id="enquiry">
	<div class="mb-container mb-formwrap">
		<div class="mb-formwrap__intro">
			<?php echo mb_eyebrow( 'General Enquiry Form' ) . mb_h( 'How Can We Help?' ); // phpcs:ignore ?>
			<p class="mb-lead mb-lead--dark" data-anim="fade">Send us a message and select the subject most relevant to your enquiry.</p>
		</div>
		<div class="mb-formwrap__form">
			<form class="mb-form mb-form--card" data-form novalidate>
				<?php echo mb_form_security( 'enquiry' ); // phpcs:ignore ?>
				<div class="mb-form__grid">
					<?php
					echo mb_field( 'Full Name', 'text', array( 'placeholder' => 'Your name', 'required' => true ) ); // phpcs:ignore
					echo mb_field( 'Company', 'text', array( 'placeholder' => 'Company name' ) ); // phpcs:ignore
					echo mb_field( 'Email Address', 'email', array( 'placeholder' => 'name@company.com', 'required' => true ) ); // phpcs:ignore
					echo mb_field( 'Phone Number', 'tel', array( 'placeholder' => '+971' ) ); // phpcs:ignore
					echo mb_field( 'Country', 'select', array( 'placeholder' => 'Select country', 'options' => mb_countries() ) ); // phpcs:ignore
					echo mb_field( 'Enquiry Subject', 'select', array( 'placeholder' => 'Select a subject', 'options' => array( 'Project Enquiry', 'Technical Enquiry', 'Certificates & Documentation', 'Other' ), 'required' => true ) ); // phpcs:ignore
					echo mb_field( 'Message', 'textarea', array( 'placeholder' => 'How can we help?', 'required' => true, 'full' => true ) ); // phpcs:ignore
					?>
				</div>
				<p class="mb-consent-note">Your details are used to respond to this enquiry. See our <?php echo mb_privacy_link(); // phpcs:ignore ?>.</p>
				<button class="mb-btn mb-btn--primary" type="submit"><span class="mb-btn__label">Send Enquiry</span><?php echo mb_arrow(); // phpcs:ignore ?></button>
				<p class="mb-form__status" role="status" aria-live="polite"></p>
			</form>
			<div class="mb-form__done mb-form--card" hidden><p class="mb-eyebrow"><span class="mb-eyebrow__bar"></span>Enquiry sent</p><p class="mb-h3" data-done-msg></p></div>
		</div>
	</div>
</section>
<?php
get_footer();
