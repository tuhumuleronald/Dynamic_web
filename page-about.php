<?php
/**
 * Template Name: About Page
 * Used automatically by the page whose slug is "about".
 */
get_header();
while ( have_posts() ) : the_post();
	// Banner background = the page's Featured Image (falls back to a red/grey gradient).
	$style = mmhs_banner_attr( get_the_ID() );
	$story_img = get_theme_mod( 'mmhs_about_image', '' );

	$leaders = array(
		array( 'Headteacher', 'mmhs_head_name', get_theme_mod( 'mmhs_head_photo', '' ) ),
		array( get_theme_mod( 'mmhs_sps_title', 'School Director (SPS)' ), 'mmhs_sps_name', get_theme_mod( 'mmhs_sps_photo', '' ) ),
		array( 'Deputy Headteacher', 'mmhs_dep_name', get_theme_mod( 'mmhs_dep_photo', '' ) ),
	);
	$offers = array(
		array( 'cap', 'O-Level', 'Senior One to Senior Four.' ),
		array( 'book', 'A-Level', 'Senior Five and Senior Six.' ),
		array( 'home', 'Day &amp; Boarding', 'A mixed school for day and boarding learners.' ),
		array( 'book', 'School Library', 'Space for reading, research and study.' ),
		array( 'award', 'Own UNEB Centre', 'Learners sit national exams at the school itself.' ),
		array( 'users', 'Professional Staff', 'Qualified, dedicated teachers.' ),
	);
	?>
<?php mmhs_banner_open( 'about', get_the_ID(), 'about-banner' ); ?>
	<div class="container">
		<h1><?php the_title(); ?></h1>
		<p>Academic excellence grounded in Christian moral values, since 2016.</p>
		<div class="hero-badges">
			<span>Established 2016</span>
			<span>O-Level &amp; A-Level</span>
			<span>Day &amp; Boarding</span>
		</div>
	</div>
</section>

<section class="highlights">
	<div class="container">
		<div class="highlight-grid">
			<div class="stat"><strong>2016</strong><span>Year founded</span></div>
			<div class="stat"><strong>52</strong><span>Students on opening</span></div>
			<div class="stat"><strong>12</strong><span>Teachers on opening</span></div>
			<div class="stat"><strong>S1&ndash;S6</strong><span>Classes today</span></div>
		</div>
	</div>
</section>

<section class="section">
	<div class="container about-split">
		<div class="about-text">
			<h2 class="section-title title-left">Our Story</h2>
			<p>Mother Mary High School Kagadi opened in January 2016 with <strong>52 students and 12 teachers</strong>, teaching Senior One to Senior Four.</p>
			<p>The school came up to bridge a gap in the community. Many parents were investing heavily in search of quality education for their children, and MMHS was founded to give them that service close to home.</p>
			<p>In 2019 the pioneer class, who had joined in Senior One, sat the Uganda Certificate of Education (UCE) for the first time, at the school's own UNEB centre.</p>
			<p>After ten years of existence the school began A-Level with one class. Today it runs Senior Five and Senior Six too, and it remains one of the best performing schools in the Bunyoro sub-region in academic excellence and a top-notch institution in Kagadi district.</p>
			<p>MMHS is a mixed day and boarding school, with a plan to become fully boarding over time.</p>
			<?php if ( trim( get_the_content() ) ) { the_content(); } ?>
		</div>
		<div class="about-visual">
			<?php if ( $story_img ) : ?>
				<img class="about-photo" src="<?php echo esc_url( $story_img ); ?>" alt="Mother Mary High School Kagadi" loading="lazy">
			<?php else : ?>
				<div class="about-est"><strong>Est. 2016</strong><span>Work and Pray</span></div>
			<?php endif; ?>
		</div>
	</div>
</section>

<section class="section alt">
	<div class="container">
		<h2 class="section-title">Our Journey</h2>
		<div class="timeline">
			<div class="tl-item"><span class="when">January 2016</span><h3>Doors open</h3><p>52 students and 12 teachers begin classes from Senior One to Senior Four.</p></div>
			<div class="tl-item"><span class="when">2019</span><h3>First UCE candidates</h3><p>The pioneer Senior Four class sits UCE at the school's own UNEB centre for the first time.</p></div>
			<div class="tl-item"><span class="when">After ten years</span><h3>A-Level begins</h3><p>The school starts A-Level with one class.</p></div>
			<div class="tl-item"><span class="when">Today</span><h3>Senior One to Senior Six</h3><p>O-Level and A-Level, day and boarding, among the best performing schools in the Bunyoro sub-region.</p></div>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<h2 class="section-title">Vision, Mission &amp; Motto</h2>
		<div class="grid">
			<div class="programme"><span class="feature-icon"><?php echo mmhs_icon( 'award' ); // phpcs:ignore ?></span><h3>Our Vision</h3><p><?php echo mmhs_opt( 'mmhs_vision', 'To be a leading school in producing academicians of high Christian and moral values, both at district and national level.' ); ?></p></div>
			<div class="programme"><span class="feature-icon"><?php echo mmhs_icon( 'cap' ); // phpcs:ignore ?></span><h3>Our Mission</h3><p><?php echo mmhs_opt( 'mmhs_mission', 'Producing academicians with high Christian moral values.' ); ?></p></div>
			<div class="programme"><span class="feature-icon"><?php echo mmhs_icon( 'cross' ); // phpcs:ignore ?></span><h3>Our Motto</h3><p><?php echo mmhs_opt( 'mmhs_motto', 'Work and Pray' ); ?></p></div>
		</div>
	</div>
</section>

<section class="section alt">
	<div class="container">
		<h2 class="section-title">What We Offer</h2>
		<div class="grid offer-grid">
			<?php foreach ( $offers as $o ) : ?>
				<div class="programme">
					<span class="feature-icon"><?php echo mmhs_icon( $o[0] ); // phpcs:ignore ?></span>
					<h3><?php echo $o[1]; // phpcs:ignore ?></h3>
					<p><?php echo esc_html( $o[2] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="recognition">
	<div class="container">
		<div class="recog-grid">
			<div class="recog"><span class="feature-icon"><?php echo mmhs_icon( 'award' ); // phpcs:ignore ?></span><div><h3>Bunyoro Sub-region</h3><p>One of the best performing schools in academic excellence.</p></div></div>
			<div class="recog"><span class="feature-icon"><?php echo mmhs_icon( 'star' ); // phpcs:ignore ?></span><div><h3>Kagadi District</h3><p>A top-notch institution in the district.</p></div></div>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<h2 class="section-title">Our Leadership</h2>
		<div class="grid">
			<?php foreach ( $leaders as $l ) :
				$name = get_theme_mod( $l[1], '' ); ?>
				<div class="programme person">
					<?php if ( $l[2] ) : ?>
						<img class="person-photo" src="<?php echo esc_url( $l[2] ); ?>" alt="<?php echo esc_attr( trim( $l[0] . ' ' . $name ) ); ?>" loading="lazy">
					<?php else : ?>
						<span class="person-photo placeholder"><?php echo mmhs_icon( 'users' ); // phpcs:ignore ?></span>
					<?php endif; ?>
					<h3><?php echo esc_html( $l[0] ); ?></h3>
					<?php if ( $name ) : ?><p class="person-name"><?php echo esc_html( $name ); ?></p><?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="cta-band">
	<div class="container">
		<h2>Become part of the Mother Mary family</h2>
		<p>Applications are open for O-Level and A-Level, boarding and day.</p>
		<a class="btn" href="<?php echo esc_url( home_url( '/admissions/' ) ); ?>">Apply Online</a>
		<a class="btn" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Contact Us</a>
	</div>
</section>
<?php endwhile; ?>
<?php get_footer(); ?>
