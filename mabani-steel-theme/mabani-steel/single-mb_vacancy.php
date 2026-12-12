<?php
/**
 * Vacancy (role detail) + application form.
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	$id       = get_the_ID();
	$sections = array(
		'About the Role'              => get_post_meta( $id, '_mb_about', true ),
		'Key Responsibilities'        => get_post_meta( $id, '_mb_responsibilities', true ),
		'Experience & Qualifications' => get_post_meta( $id, '_mb_experience', true ),
		'Location'                    => get_post_meta( $id, '_mb_location', true ),
		'How to Apply'                => get_post_meta( $id, '_mb_apply', true ),
	);
	$roles = get_posts( array( 'post_type' => 'mb_vacancy', 'posts_per_page' => -1, 'post_status' => 'publish', 'fields' => 'ids' ) );
	$role  = get_post_field( 'post_title', $id );
	$roles = array_map(
		function ( $r ) {
			return get_post_field( 'post_title', $r );
		},
		$roles
	);
	if ( ! in_array( $role, $roles, true ) ) {
		$roles[] = $role;
	}
	?>
	<section class="mb-section mb-role-section">
		<div class="mb-container mb-role">
			<div class="mb-role__detail">
				<?php echo mb_eyebrow( 'Role Detail' ); // phpcs:ignore ?>
				<h1 class="mb-role__title" data-split><?php echo esc_html( get_the_title() ); ?></h1>
				<?php foreach ( $sections as $label => $content ) : ?>
					<?php if ( ! $content ) { continue; } ?>
					<div class="mb-role__block" data-anim="fade">
						<h2 class="mb-role__h"><?php echo esc_html( $label ); ?></h2>
						<?php
						$lines = array_filter( array_map( 'trim', explode( "\n", $content ) ) );
						if ( count( $lines ) > 1 && in_array( $label, array( 'Key Responsibilities', 'Experience & Qualifications' ), true ) ) {
							echo '<ul class="mb-list">';
							foreach ( $lines as $line ) {
								echo '<li>' . esc_html( $line ) . '</li>';
							}
							echo '</ul>';
						} else {
							echo wp_kses_post( wpautop( $content ) );
						}
						?>
					</div>
				<?php endforeach; ?>
			</div>
			<aside class="mb-role__apply" id="apply">
				<form class="mb-form" data-form enctype="multipart/form-data" novalidate>
					<h2 class="mb-form__title">Apply for This Role</h2>
					<?php echo mb_form_security( 'application' ); // phpcs:ignore ?>
					<div class="mb-form__grid mb-form__grid--1">
						<?php
						echo mb_field( 'Full Name', 'text', array( 'placeholder' => 'Your name', 'required' => true ) ); // phpcs:ignore
						echo mb_field( 'Email Address', 'email', array( 'placeholder' => 'name@email.com', 'required' => true ) ); // phpcs:ignore
						echo mb_field( 'Phone Number', 'tel', array( 'placeholder' => '+971', 'required' => true ) ); // phpcs:ignore
						echo mb_field( 'Role Applied For', 'select', array( 'options' => $roles, 'value' => $role, 'required' => true ) ); // phpcs:ignore
						?>
						<div class="mb-field mb-field--full" data-field="files">
							<span class="mb-flabel">CV Upload</span>
							<label class="mb-drop mb-drop--input" data-drop><input type="file" name="files[]" accept=".pdf,.doc,.docx"><span class="mb-drop__text" data-drop-text>Upload your CV</span></label>
							<p class="mb-error" role="alert"></p>
						</div>
						<?php
						echo mb_field( 'Cover Note', 'textarea', array( 'placeholder' => 'Tell us briefly why you are applying' ) ); // phpcs:ignore
						?>
					</div>
					<button class="mb-btn mb-btn--primary" type="submit"><span class="mb-btn__label">Submit Application</span><?php echo mb_arrow(); // phpcs:ignore ?></button>
					<p class="mb-form__status" role="status" aria-live="polite"></p>
				</form>
				<div class="mb-form__done" hidden><p class="mb-eyebrow"><span class="mb-eyebrow__bar"></span>Submitted</p><p data-done-msg></p></div>
			</aside>
		</div>
	</section>
	<?php
endwhile;
get_footer();
