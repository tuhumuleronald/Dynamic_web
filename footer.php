<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<footer class="site-footer">
	<div class="container">
		<div class="footer-grid">
			<div>
				<div class="footer-brand-row">
					<?php if ( has_custom_logo() ) : ?>
					<a class="footer-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
						<?php echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'medium', false, array( 'alt' => get_bloginfo( 'name' ) . ' logo', 'loading' => 'lazy' ) ); // phpcs:ignore ?>
					</a>
					<?php endif; ?>
					<h4 class="footer-brand"><?php bloginfo( 'name' ); ?></h4>
				</div>
				<p class="footer-tagline"><?php echo mmhs_opt( 'mmhs_mission', 'Producing academicians with high Christian moral values.' ); ?></p>
				<div class="social">
					<?php echo mmhs_social_links(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</div>
			</div>
			<div>
				<h4>Quick Links</h4>
				<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'depth' => 1, 'fallback_cb' => false ) ); ?>
			</div>
			<div>
				<h4>Programmes</h4>
				<ul class="footer-list">
				<?php
				$fp = new WP_Query( array( 'post_type' => 'mmhs_program', 'posts_per_page' => 5 ) );
				if ( $fp->have_posts() ) :
					while ( $fp->have_posts() ) : $fp->the_post(); ?>
						<li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
					<?php endwhile; wp_reset_postdata();
				else : ?>
					<?php foreach ( mmhs_features() as $fs => $ft ) : ?>
						<li><a href="<?php echo esc_url( mmhs_feature_url( $fs ) ); ?>"><?php echo esc_html( $ft['short'] ); ?></a></li>
					<?php endforeach; ?>
				<?php endif; ?>
				</ul>
			</div>
			<div>
				<h4>Contact Info</h4>
				<ul class="contact-list">
					<li><?php echo mmhs_icon( 'phone' ); // phpcs:ignore ?><span><?php echo mmhs_opt( 'mmhs_phone', '+256 000 000000' ); ?></span></li>
					<li><?php echo mmhs_icon( 'mail' ); // phpcs:ignore ?><span><a href="mailto:<?php echo esc_attr( get_theme_mod( 'mmhs_email', 'mothermaryhighschool726@gmail.com' ) ); ?>"><?php echo mmhs_opt( 'mmhs_email', 'mothermaryhighschool726@gmail.com' ); ?></a></span></li>
					<li><?php echo mmhs_icon( 'clock' ); // phpcs:ignore ?><span><?php echo mmhs_opt( 'mmhs_hours', 'Mon - Fri: 8AM - 5PM' ); ?></span></li>
					<li><?php echo mmhs_icon( 'pin' ); // phpcs:ignore ?><span><?php echo mmhs_opt( 'mmhs_address', 'Kagadi, Uganda' ); ?></span></li>
				</ul>
			</div>
		</div>
		<div class="copyright">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. All rights reserved. | <?php echo mmhs_opt( 'mmhs_motto', 'Work and Pray' ); ?></div>
		<?php $dn = trim( (string) get_theme_mod( 'mmhs_dev_name', '' ) );
		if ( $dn ) :
			$dp = trim( (string) get_theme_mod( 'mmhs_dev_phone', '' ) );
			$de = trim( (string) get_theme_mod( 'mmhs_dev_email', '' ) ); ?>
			<div class="dev-credit">
				Website designed &amp; developed by <strong><?php echo esc_html( $dn ); ?></strong>
				<?php if ( $dp ) : ?>&middot; <a href="tel:<?php echo esc_attr( mmhs_tel( $dp ) ); ?>"><?php echo esc_html( $dp ); ?></a> &middot; <a href="https://wa.me/<?php echo esc_attr( ltrim( mmhs_tel( $dp ), '+' ) ); ?>" target="_blank" rel="noopener">WhatsApp</a><?php endif; ?>
				<?php if ( is_email( $de ) ) : ?>&middot; <a href="mailto:<?php echo esc_attr( $de ); ?>"><?php echo esc_html( $de ); ?></a><?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
