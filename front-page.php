<?php
get_header();
$slides = mmhs_slider_images();
$count = count( $slides );
$strip = $count && 'strip' === get_theme_mod( 'mmhs_slider_style', 'fade' );
?>
<section class="hero<?php echo $count ? ' hero-slider' : ''; ?><?php echo $strip ? ' hero-strip' : ''; ?>">
	<?php if ( $strip ) :
		// Sliding strip: repeat the photos until the row is long enough, then play it twice for a seamless loop.
		$row = $slides;
		while ( count( $row ) < 4 ) { $row = array_merge( $row, $slides ); }
		$secs = max( 30, count( $row ) * 9 ); ?>
		<div class="strip" aria-hidden="true">
			<div class="strip-track" style="animation-duration:<?php echo (int) $secs; ?>s">
				<?php foreach ( array( 0, 1 ) as $pass ) : foreach ( $row as $i => $u ) : ?>
					<img class="strip-img" src="<?php echo esc_url( $u ); ?>" alt="" <?php echo ( 0 === $pass && $i < 3 ) ? 'fetchpriority="high"' : 'loading="lazy"'; ?>>
				<?php endforeach; endforeach; ?>
			</div>
		</div>
		<div class="hero-overlay"></div>
	<?php elseif ( $count ) : ?>
		<div class="slides" aria-hidden="true">
			<?php foreach ( $slides as $i => $u ) : ?>
				<img class="slide<?php echo 0 === $i ? ' is-active' : ''; ?>" src="<?php echo esc_url( $u ); ?>" alt="" <?php echo 0 === $i ? 'fetchpriority="high"' : 'loading="lazy"'; ?>>
			<?php endforeach; ?>
		</div>
		<div class="hero-overlay"></div>
	<?php endif; ?>
	<div class="container hero-content">
		<h1><?php echo mmhs_opt( 'mmhs_hero_h', 'Welcome to Mother Mary High School Kagadi' ); ?></h1>
		<p><?php echo mmhs_opt( 'mmhs_hero_p', 'Academic excellence grounded in Christian moral values.' ); ?></p>
		<a class="btn hero-btn" href="<?php echo esc_url( home_url( '/admissions/' ) ); ?>">Apply Now</a>
		<a class="btn hero-btn hero-btn-outline" href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About Us</a>
		<p class="hero-explore">Explore our school</p>
		<div class="hero-badges">
			<a href="<?php echo esc_url( mmhs_feature_url( 'o-level-a-level' ) ); ?>"><?php echo mmhs_icon( 'cap' ); // phpcs:ignore ?><span>O-Level &amp; A-Level</span><i aria-hidden="true">&rarr;</i></a>
			<a href="<?php echo esc_url( mmhs_feature_url( 'boarding-day' ) ); ?>"><?php echo mmhs_icon( 'home' ); // phpcs:ignore ?><span>Boarding &amp; Day</span><i aria-hidden="true">&rarr;</i></a>
			<a href="<?php echo esc_url( mmhs_feature_url( 'library' ) ); ?>"><?php echo mmhs_icon( 'book' ); // phpcs:ignore ?><span>Library</span><i aria-hidden="true">&rarr;</i></a>
			<a href="<?php echo esc_url( mmhs_feature_url( 'professional-staff' ) ); ?>"><?php echo mmhs_icon( 'users' ); // phpcs:ignore ?><span>Professional Staff</span><i aria-hidden="true">&rarr;</i></a>
		</div>
		<p class="hero-approval"><?php echo mmhs_icon( 'award' ); // phpcs:ignore ?> <?php echo esc_html( MMHS_APPROVAL ); ?></p>
	</div>
	<?php if ( $count > 1 && ! $strip ) : ?>
		<div class="slider-progress"><span></span></div>
		<button type="button" class="slider-arrow prev" aria-label="Previous photo">&#10094;</button>
		<button type="button" class="slider-arrow next" aria-label="Next photo">&#10095;</button>
		<div class="slider-dots">
			<?php for ( $i = 0; $i < $count; $i++ ) : ?>
				<button type="button" class="dot<?php echo 0 === $i ? ' is-active' : ''; ?>" aria-label="Show photo <?php echo (int) ( $i + 1 ); ?>"></button>
			<?php endfor; ?>
		</div>
	<?php endif; ?>
</section>

<section class="highlights">
	<div class="container">
		<div class="highlight-grid">
			<div class="highlight"><span class="feature-icon"><?php echo mmhs_icon( 'award' ); // phpcs:ignore ?></span><div><h3>Top Performance</h3><p>Among the best results, year after year.</p></div></div>
			<div class="highlight"><span class="feature-icon"><?php echo mmhs_icon( 'users' ); // phpcs:ignore ?></span><div><h3>Professional Staff</h3><p>Qualified, dedicated teachers who guide every learner.</p></div></div>
			<div class="highlight"><span class="feature-icon"><?php echo mmhs_icon( 'cross' ); // phpcs:ignore ?></span><div><h3>Christian Values</h3><p>Faith and discipline in everything we do.</p></div></div>
			<div class="highlight"><span class="feature-icon"><?php echo mmhs_icon( 'heart' ); // phpcs:ignore ?></span><div><h3>Holistic Education</h3><p>Developing the mind, character and talents.</p></div></div>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="grid">
			<div class="card"><h3>Our Vision</h3><p><?php echo mmhs_opt( 'mmhs_vision', 'To be a leading school in producing academicians of high Christian and moral values, both at district and national level.' ); ?></p></div>
			<div class="card"><h3>Our Mission</h3><p><?php echo mmhs_opt( 'mmhs_mission', 'Producing academicians with high Christian moral values.' ); ?></p></div>
			<div class="card"><h3>Our Motto</h3><p><?php echo mmhs_opt( 'mmhs_motto', 'Work and Pray' ); ?></p></div>
		</div>
	</div>
</section>

<section class="section alt">
	<div class="container">
		<h2 class="section-title">Our Programmes</h2>
		<p class="section-sub">A complete secondary education for day and boarding learners, from Senior One to Senior Six.</p>
		<div class="grid">
		<?php
		$programs = new WP_Query( array( 'post_type' => 'mmhs_program', 'posts_per_page' => 6 ) );
		if ( $programs->have_posts() ) :
			while ( $programs->have_posts() ) : $programs->the_post(); ?>
				<div class="programme">
					<span class="feature-icon"><?php echo mmhs_icon( 'cap' ); // phpcs:ignore ?></span>
					<h3><?php the_title(); ?></h3>
					<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
					<a class="more" href="<?php the_permalink(); ?>">Learn more &rarr;</a>
				</div>
			<?php endwhile; wp_reset_postdata();
		else :
			$defaults = array(
				array( 'cap', 'O-Level', 'o-level-a-level', 'Senior One to Senior Four. A strong academic foundation in sciences, arts and languages, built on discipline and Christian values.' ),
				array( 'book', 'A-Level', 'o-level-a-level', 'Senior Five and Six. Focused preparation for university and professional careers under experienced, qualified teachers.' ),
				array( 'home', 'Boarding &amp; Day', 'boarding-day', 'Supervised boarding and convenient day schooling, so every family can choose what suits them.' ),
				array( 'book', 'School Library', 'library', 'A library that supports reading, research and independent study for every class.' ),
			);
			foreach ( $defaults as $d ) : ?>
				<div class="programme">
					<span class="feature-icon"><?php echo mmhs_icon( $d[0] ); // phpcs:ignore ?></span>
					<h3><?php echo $d[1]; // phpcs:ignore ?></h3>
					<p><?php echo esc_html( $d[3] ); ?></p>
					<a class="more" href="<?php echo esc_url( mmhs_feature_url( $d[2] ) ); ?>">Learn more &rarr;</a>
				</div>
			<?php endforeach;
		endif; ?>
		</div>
	</div>
</section>

<section class="cta-band">
	<div class="container">
		<h2>Give your child a place among the best</h2>
		<p>Applications are open for O-Level and A-Level, boarding and day.</p>
		<a class="btn" href="<?php echo esc_url( home_url( '/admissions/' ) ); ?>">Apply Online</a>
		<a class="btn" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Contact Us</a>
	</div>
</section>

<?php get_footer(); ?>
