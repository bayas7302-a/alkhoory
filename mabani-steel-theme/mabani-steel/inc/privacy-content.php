<?php
/**
 * Default Privacy Policy text, seeded into the Privacy Policy page on install.
 * Editors can change it afterwards in Pages → Privacy Policy (block editor);
 * the theme never overwrites edited content.
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;

function mb_privacy_default_content() {
	$email = 'sales@mabanisteel.com';
	$addr  = 'Plot 152–163, Al Jazeerah Al Hamra, Ras Al Khaimah, United Arab Emirates';
	ob_start();
	?>
<!-- wp:paragraph -->
<p>Mabani Steel LLC (“Mabani Steel”, “we”, “us”) respects your privacy. This policy explains what personal information we collect through this website, how we use it, who we share it with and the choices you have. It applies to visitors to this website, people who contact us or request a quote, and people who apply for a role with us.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2>Who We Are</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Mabani Steel LLC is a steel engineering, manufacturing and installation company with its head office at <?php echo esc_html( $addr ); ?>. We are responsible for the personal information collected through this website. You can contact us about privacy at <a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2>Information We Collect</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>We collect only the information needed to respond to you and run this website:</p>
<!-- /wp:paragraph -->
<!-- wp:list -->
<ul>
<li><strong>Enquiries and quote requests:</strong> your name, company, job title, email address, phone number, country, and the project details, drawings or documents you choose to send us.</li>
<li><strong>Job applications:</strong> your name, contact details, the role you are applying for, your CV and any other information you include in your application.</li>
<li><strong>Correspondence:</strong> the content of emails, calls and messages you exchange with our team.</li>
<li><strong>Website usage:</strong> technical information such as your IP address, browser type, device, pages visited and the time of your visit, collected through server logs and cookies.</li>
</ul>
<!-- /wp:list -->
<!-- wp:paragraph -->
<p>Please do not send us sensitive personal information (such as health, religious or biometric data) unless we specifically ask for it.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2>How We Use Your Information</h2>
<!-- /wp:heading -->
<!-- wp:list -->
<ul>
<li>To respond to your enquiry, prepare quotations and discuss your project.</li>
<li>To deliver and manage projects and contracts with our clients.</li>
<li>To assess job applications and communicate with candidates.</li>
<li>To operate, secure and improve this website, including preventing spam and misuse of our forms.</li>
<li>To meet our legal, regulatory and accounting obligations.</li>
</ul>
<!-- /wp:list -->
<!-- wp:paragraph -->
<p>We will not add you to marketing communications without your separate consent, and submitting a form on this website does not sign you up for any.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2>Legal Basis</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>We process personal information in line with applicable data protection law, including the UAE Federal Decree-Law No. 45 of 2021 on the Protection of Personal Data. We rely on your consent when you submit a form, on the need to take steps before or under a contract with you, on our legitimate interest in running our business and website, and on compliance with our legal obligations.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2>Sharing Your Information</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>We do not sell your personal information. We share it only where needed:</p>
<!-- /wp:paragraph -->
<!-- wp:list -->
<ul>
<li>With Mabani Steel offices and design teams in the UAE, Saudi Arabia, Bahrain and India that handle your enquiry, project or application.</li>
<li>With service providers who host this website, deliver email or provide IT support, under contracts that require them to protect your information.</li>
<li>With authorities, courts or professional advisers where the law requires it or to protect our legal rights.</li>
</ul>
<!-- /wp:list -->

<!-- wp:heading -->
<h2>International Transfers</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Because we work with offices and service providers in several countries, your information may be transferred outside the country where you are. When this happens we take reasonable steps to make sure it continues to be protected in line with this policy and applicable law.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2>How Long We Keep It</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>We keep personal information only for as long as we need it for the purposes above. Enquiry and project records are kept for as long as needed to manage the relationship and meet legal and accounting requirements. Job applications are kept for the recruitment process and, if you are not appointed, for a limited period afterwards in case a suitable role arises, unless you ask us to delete them sooner.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2>Keeping It Secure</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>We use appropriate technical and organisational measures to protect personal information against loss, misuse and unauthorised access, including encrypted connections to this website and restricted access to submitted information. No method of transmission over the internet is completely secure, so we cannot guarantee absolute security.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2>Your Rights</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Subject to applicable law, you can ask us to:</p>
<!-- /wp:paragraph -->
<!-- wp:list -->
<ul>
<li>tell you what personal information we hold about you and provide a copy;</li>
<li>correct information that is inaccurate or incomplete;</li>
<li>delete your information, or restrict how we use it;</li>
<li>stop processing based on your consent, by withdrawing that consent at any time.</li>
</ul>
<!-- /wp:list -->
<!-- wp:paragraph -->
<p>To make a request, email <a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>. We may need to confirm your identity before acting on it. You also have the right to complain to the relevant data protection authority.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2>Cookies</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>This website uses cookies and similar technologies that are needed for it to work and stay secure. If we use analytics or other optional cookies, we will tell you and, where required, ask for your consent. You can block or delete cookies in your browser settings, although some parts of the website may then not work as intended.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2>Other Websites</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>This website may link to other websites and social media platforms, such as LinkedIn, YouTube and Instagram. Those sites have their own privacy policies, and we are not responsible for how they handle your information.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2>Changes to This Policy</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>We may update this policy from time to time. The latest version will always be on this page, with the date it was last updated.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2>Contact Us</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Mabani Steel LLC<br><?php echo esc_html( $addr ); ?><br>Email: <a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a><br>Phone: <a href="tel:+97172447464">+971 7 244 7464</a></p>
<!-- /wp:paragraph -->
	<?php
	return trim( ob_get_clean() );
}
