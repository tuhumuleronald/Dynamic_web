<?php
/**
 * Template Name: Gallery Page
 * Used automatically by the page whose slug is "gallery".
 * Add photos by editing the page (Pages > Gallery) and adding a Gallery block.
 */
get_header();
while ( have_posts() ) : the_post();
	$blocks = parse_blocks( get_the_content() );

	// 1. Photo IDs from Gallery / Image blocks, in the order you placed them.
	$ids = mmhs_block_image_ids( $blocks );
	// 2. Classic [gallery ids="1,2,3"] shortcodes.
	if ( preg_match_all( '/\[gallery[^\]]*ids=["\']([\d,\s]+)["\']/i', get_the_content(), $m ) ) {
		foreach ( $m[1] as $list ) { foreach ( explode( ',', $list ) as $i ) { $ids[] = (int) trim( $i ); } }
	}
	// 3. Anything uploaded straight onto this page.
	if ( ! $ids ) { foreach ( get_attached_media( 'image', get_the_ID() ) as $a ) { $ids[] = (int) $a->ID; } }
	$ids = array_values( array_unique( array_filter( $ids ) ) );

	// Any text you wrote on the page (everything that is not a photo) becomes the intro.
	$intro = '';
	foreach ( $blocks as $b ) {
		if ( empty( $b['blockName'] ) || in_array( $b['blockName'], array( 'core/gallery', 'core/image' ), true ) ) { continue; }
		$intro .= render_block( $b );
	}
	?>
<?php mmhs_banner_open( 'gallery', get_the_ID(), 'gallery-banner' ); ?>
	<div class="container">
		<span class="banner-kicker">Life at Mother Mary</span>
		<h1><?php the_title(); ?></h1>
		<p>Smiles, achievements and everyday moments from our school family.</p>
	</div>
</section>

<section class="section gallery-section">
	<div class="container">
		<div class="gallery-intro">
			<?php if ( trim( wp_strip_all_tags( $intro ) ) ) : echo $intro; // phpcs:ignore WordPress.Security.EscapeOutput
			else : ?>
				<h2 class="section-title">Moments We Treasure</h2>
				<p class="section-sub">A little window into classrooms, sports, events and boarding life at Mother Mary High School Kagadi.</p>
			<?php endif; ?>
			<?php if ( $ids ) : ?><span class="gallery-count"><?php echo (int) count( $ids ); ?> photos</span><?php endif; ?>
		</div>

		<?php if ( $ids ) : ?>
			<div class="gallery-grid" id="gallery-grid">
				<?php foreach ( $ids as $n => $id ) :
					$full = wp_get_attachment_image_url( $id, 'full' );
					if ( ! $full ) { continue; }
					$cap = wp_get_attachment_caption( $id );
					$alt = get_post_meta( $id, '_wp_attachment_image_alt', true );
					$lbl = $cap ? $cap : $alt;
					?>
					<a class="g-item" href="<?php echo esc_url( $full ); ?>" data-caption="<?php echo esc_attr( $lbl ); ?>" style="--d:<?php echo (int) ( $n % 8 ) * 60; ?>ms">
						<?php echo wp_get_attachment_image( $id, 'large', false, array( 'loading' => $n < 6 ? 'eager' : 'lazy', 'alt' => $alt ? $alt : ( $cap ? $cap : 'School photo' ) ) ); ?>
						<span class="g-over">
							<span class="g-zoom"><?php echo mmhs_icon( 'star' ); // phpcs:ignore ?></span>
							<?php if ( $lbl ) : ?><span class="g-cap"><?php echo esc_html( $lbl ); ?></span><?php endif; ?>
						</span>
					</a>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<div class="gallery-empty">
				<?php echo mmhs_icon( 'star' ); // phpcs:ignore ?>
				<h3>Photos coming soon</h3>
				<p>We are preparing our best moments to share with you.</p>
				<?php if ( current_user_can( 'edit_pages' ) ) : ?>
					<p class="gallery-hint"><strong>Admin tip:</strong> go to <em>Pages &rarr; Gallery &rarr; Edit</em>, click <strong>+</strong>, add a <strong>Gallery</strong> block, upload your photos and click <strong>Update</strong>.</p>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<section class="cta-band">
	<div class="container">
		<h2>Come and see it for yourself</h2>
		<p>Visit Mother Mary High School Kagadi, or talk to us about admissions.</p>
		<a class="btn btn-red" href="<?php echo esc_url( home_url( '/admissions/' ) ); ?>">Apply Now</a>
		<a class="btn btn-outline" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Contact Us</a>
	</div>
</section>
<?php endwhile; ?>
<?php get_footer(); ?>
