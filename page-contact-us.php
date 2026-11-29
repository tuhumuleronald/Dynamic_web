<?php
/**
 * Template Name: Contact Page
 * Used automatically by the page whose slug is "contact-us".
 */
get_header();
while ( have_posts() ) : the_post();
	// Banner background = the page's Featured Image (falls back to a red/grey gradient).
	$style = mmhs_banner_attr( get_the_ID() );

	$query = get_theme_mod( 'mmhs_map_query', 'Mother Mary High School, Kagadi, Uganda' );
	$map   = 'https://maps.google.com/maps?q=' . rawurlencode( $query ) . '&z=15&output=embed';
	$dirs  = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $query );

	$people = array(
		array( 'Headteacher', 'mmhs_head_name', get_theme_mod( 'mmhs_head_phone', '+256 782 637632' ), get_theme_mod( 'mmhs_head_photo', '' ) ),
		array( get_theme_mod( 'mmhs_sps_title', 'School Director (SPS)' ), 'mmhs_sps_name', get_theme_mod( 'mmhs_sps_phone', '+256 772 319179' ), get_theme_mod( 'mmhs_sps_photo', '' ) ),
		array( 'Deputy Headteacher', 'mmhs_dep_name', get_theme_mod( 'mmhs_dep_phone', '+256 787 238412' ), get_theme_mod( 'mmhs_dep_photo', '' ) ),
	);
	$email = get_theme_mod( 'mmhs_email', 'mothermaryhighschool726@gmail.com' );
	?>
<?php mmhs_banner_open( 'contact', get_the_ID() ); ?>
	<div class="container">
		<h1><?php the_title(); ?></h1>
		<p>We would love to hear from you. Call, email or visit the school.</p>
		<div class="hero-badges">
			<span><?php echo mmhs_opt( 'mmhs_hours', 'Mon - Fri: 8AM - 5PM' ); ?></span>
			<span><?php echo mmhs_opt( 'mmhs_address', 'Kagadi, Uganda' ); ?></span>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<?php if ( trim( get_the_content() ) ) : ?>
			<div class="contact-intro"><?php the_content(); ?></div>
		<?php endif; ?>
		<h2 class="section-title">Speak to the School Leadership</h2>
		<div class="grid">
			<?php foreach ( $people as $p ) :
				$name = get_theme_mod( $p[1], '' );
				$tel  = mmhs_tel( $p[2] );
				$wa   = ltrim( $tel, '+' ); ?>
				<div class="programme person">
					<?php if ( $p[3] ) : ?>
						<img class="person-photo" src="<?php echo esc_url( $p[3] ); ?>" alt="<?php echo esc_attr( trim( $p[0] . ' ' . $name ) ); ?>" loading="lazy">
					<?php else : ?>
						<span class="person-photo placeholder"><?php echo mmhs_icon( 'users' ); // phpcs:ignore ?></span>
					<?php endif; ?>
					<h3><?php echo esc_html( $p[0] ); ?></h3>
					<?php if ( $name ) : ?><p class="person-name"><?php echo esc_html( $name ); ?></p><?php endif; ?>
					<a class="person-phone" href="tel:<?php echo esc_attr( $tel ); ?>"><?php echo esc_html( $p[2] ); ?></a>
					<div class="person-actions">
						<a class="btn btn-red" href="tel:<?php echo esc_attr( $tel ); ?>">Call</a>
						<a class="btn btn-outline" href="https://wa.me/<?php echo esc_attr( $wa ); ?>" target="_blank" rel="noopener">WhatsApp</a>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section alt">
	<div class="container contact-split">
		<div class="contact-form-box" id="contact-form">
			<h2>Send us a message</h2>
			<?php
			if ( shortcode_exists( 'mmhs_contact_form' ) ) {
				echo do_shortcode( '[mmhs_contact_form]' );
			} else {
				echo '<p>Please activate the MMHS Admissions plugin to show the contact form.</p>';
			}
			?>
		</div>
		<aside class="contact-info">
			<h2>Get in touch</h2>
			<ul class="contact-list">
				<li><?php echo mmhs_icon( 'mail' ); // phpcs:ignore ?><span><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></span></li>
				<li><?php echo mmhs_icon( 'phone' ); // phpcs:ignore ?><span><?php echo mmhs_opt( 'mmhs_phone', '+256 000 000000' ); ?></span></li>
				<li><?php echo mmhs_icon( 'clock' ); // phpcs:ignore ?><span><?php echo mmhs_opt( 'mmhs_hours', 'Mon - Fri: 8AM - 5PM' ); ?></span></li>
				<li><?php echo mmhs_icon( 'pin' ); // phpcs:ignore ?><span><?php echo mmhs_opt( 'mmhs_address', 'Kagadi, Uganda' ); ?></span></li>
			</ul>
			<p><a class="btn btn-red" href="<?php echo esc_url( $dirs ); ?>" target="_blank" rel="noopener">Get Directions</a></p>
			<div class="social">
				<?php echo mmhs_social_links(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>
		</aside>
	</div>
</section>

<section class="section">
	<div class="container">
		<h2 class="section-title">Find Us</h2>
		<div class="map-wrap">
			<iframe src="<?php echo esc_url( $map ); ?>" title="Map showing the location of the school" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
		</div>
	</div>
</section>

<?php endwhile; ?>
<?php get_footer(); ?>
