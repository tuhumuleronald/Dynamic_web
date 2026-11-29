<?php
/**
 * Feature pages: O-Level & A-Level, Boarding & Day, School Library, Professional Staff.
 * Content lives here; each page is created automatically and opens at /<slug>/.
 */

const MMHS_APPROVAL = 'Approved by the Ministry of Education & Sports';

function mmhs_features() {
	return array(
		'o-level-a-level' => array(
			'title'  => 'O-Level & A-Level',
			'short'  => 'O-Level & A-Level',
			'kicker' => 'Academics',
			'icon'   => 'cap',
			'lead'   => 'A complete secondary education from Senior One to Senior Six, built on academic excellence and Christian moral values.',
			'paras'  => array(
				'Our O-Level programme (Senior One to Senior Four) gives learners a strong foundation in languages, mathematics, the sciences and the humanities. It prepares them for the Uganda Certificate of Education (UCE). Since our first candidates sat UCE in 2019, learners have done so at the school\'s own UNEB centre.',
				'Our A-Level programme (Senior Five and Senior Six) prepares learners for the Uganda Advanced Certificate of Education (UACE), and for university, tertiary study and professional careers.',
				'In every class we keep to our motto, Work and Pray: hard work in the classroom, and faith and good character in everything we do.',
			),
			'glance' => array( array( 'Classes', 'Senior One to Senior Six' ), array( 'O-Level', 'Senior One to Four (UCE)' ), array( 'A-Level', 'Senior Five and Six (UACE)' ), array( 'Learners', 'Day and boarding' ) ),
			'features' => array(
				array( 'book', 'Strong academic foundation', 'Clear teaching of the national curriculum, so that learners understand, not just memorise.' ),
				array( 'award', 'UNEB exam preparation', 'Regular tests, mid-term and end-of-term examinations and revision, so candidates are ready for UCE and UACE.' ),
				array( 'users', 'Dedicated teachers', 'Trained teachers who know their subjects and know their learners by name.' ),
				array( 'star', 'Feedback and support', 'Assessment results are used to help each learner improve, with extra support where it is needed.' ),
				array( 'heart', 'Guidance and counselling', 'Learners receive advice on subject choices, careers and personal growth.' ),
				array( 'cross', 'Beyond the classroom', 'Football, volleyball, music, dance and drama, and school clubs that build confidence and teamwork.' ),
			),
			'extra'  => array( 'type' => 'compare', 'title' => 'Two levels, one school', 'cols' => array(
				array( 'O-Level', 'cap', array( 'Classes: Senior One to Senior Four', 'Examination: Uganda Certificate of Education (UCE), set by UNEB', 'Focus: languages, mathematics, sciences and humanities', 'Admission: mainly into Senior One' ) ),
				array( 'A-Level', 'book', array( 'Classes: Senior Five and Senior Six', 'Examination: Uganda Advanced Certificate of Education (UACE), set by UNEB', 'Focus: subject combinations chosen with teachers\' guidance', 'Next steps: university, tertiary study and careers' ) ),
			) ),
			'faq'    => array(
				array( 'Which classes does the school offer?', 'We teach Senior One to Senior Six: O-Level (Senior One to Four) and A-Level (Senior Five and Six).' ),
				array( 'How do I apply?', 'Use the online Admissions form on this website. You will be asked to attach your child\'s previous class report. The school will contact you after your application is received.' ),
				array( 'Which exams do learners sit?', 'The Uganda Certificate of Education (UCE) at the end of Senior Four, and the Uganda Advanced Certificate of Education (UACE) at the end of Senior Six, both set by UNEB.' ),
				array( 'Which A-Level subject combinations are offered?', 'Please contact the school office for the current list of combinations before you apply.' ),
			),
		),

		'boarding-day' => array(
			'title'  => 'Boarding & Day',
			'short'  => 'Boarding & Day',
			'kicker' => 'School life',
			'icon'   => 'home',
			'lead'   => 'Learners can join as boarders or day scholars. Both enjoy the same teaching, the same care and the same values.',
			'paras'  => array(
				'Mother Mary High School Kagadi is a day and boarding school. Families choose the option that suits them best, and every learner is treated as part of one school family.',
				'Our boarders live in a supervised, caring environment where study time, rest, prayer and recreation each have their place. Our day scholars follow the same timetable, take part in the same clubs and activities, and receive the same attention from their teachers.',
				'The school intends, with time, to become a fully boarding school, so that every learner can benefit from a structured routine and more time for study and personal growth.',
			),
			'glance' => array( array( 'Options', 'Boarding or day' ), array( 'Supervision', 'Teachers and staff on duty' ), array( 'Values', 'Work and Pray' ), array( 'Future', 'Moving towards full boarding' ) ),
			'features' => array(
				array( 'home', 'Safe, supervised environment', 'Staff look after learners, so parents can be confident that their children are in good hands.' ),
				array( 'book', 'Prep and study time', 'Set time for evening study and revision helps boarders keep up with their work and prepare for examinations.' ),
				array( 'cross', 'Spiritual life', 'Prayer and devotion are part of school life, in keeping with our Christian values.' ),
				array( 'heart', 'Welfare and health', 'Meals, cleanliness and basic care are looked after, and parents are informed quickly if a learner is unwell.' ),
				array( 'award', 'Discipline and character', 'Clear rules, respect and responsibility are taught and expected from every learner, day or boarding.' ),
				array( 'users', 'One school family', 'Day scholars and boarders learn, play and pray together, and join the same clubs and sports.' ),
			),
			'extra'  => array( 'type' => 'steps', 'title' => 'How a school day flows', 'steps' => array(
				array( 'cross', 'Morning devotion', 'The day begins with prayer and a word of guidance.' ),
				array( 'book', 'Lessons', 'Learners attend classes in all subjects with their teachers.' ),
				array( 'star', 'Games and clubs', 'Football, volleyball, music, dance, drama and other activities.' ),
				array( 'home', 'Evening study and rest', 'Boarders have supervised prep time, then rest.' ),
			) ),
			'faq'    => array(
				array( 'How do I choose between boarding and day?', 'You choose when you apply. Boarding suits families who want a fully supervised routine; day schooling suits families living near the school. If you are unsure, call the school office for advice.' ),
				array( 'What does a boarder need to bring?', 'The school gives parents the list of requirements at admission. Please contact the office for the current list.' ),
				array( 'Is the school becoming fully boarding?', 'Yes. The school intends to become a fully boarding school over time. Parents will be informed of any change in advance.' ),
				array( 'Can parents visit?', 'Parents are welcome. The administration will share the arrangements for visiting days; please ask the office.' ),
			),
		),

		'library' => array(
			'title'  => 'School Library',
			'short'  => 'Library',
			'kicker' => 'Learning resources',
			'icon'   => 'book',
			'lead'   => 'A quiet place to read, research and grow. Our library supports every learner from Senior One to Senior Six.',
			'paras'  => array(
				'A good school builds readers. Our library gives learners a calm space to read, revise and do independent study, away from the noise of the classroom.',
				'It supports classwork and examination preparation with textbooks, revision and reference materials, and it encourages a lifelong reading culture, which is one of the best habits a learner can take to university and work.',
				'Teachers and library staff guide learners in finding information, taking notes and using what they read.',
			),
			'glance' => array( array( 'Open to', 'All learners, Senior One to Six' ), array( 'Use', 'Reading, research and revision' ), array( 'Atmosphere', 'Quiet and supervised' ), array( 'Support', 'Library and teaching staff' ) ),
			'features' => array(
				array( 'book', 'Quiet study space', 'A calm place where learners can concentrate on reading and revision.' ),
				array( 'cap', 'Textbooks and references', 'Course books and reference materials that support the national curriculum.' ),
				array( 'award', 'Exam revision', 'Learners revise key topics and prepare for tests and UNEB examinations.' ),
				array( 'star', 'Reading culture', 'We encourage learners to read widely for knowledge, language and pleasure.' ),
				array( 'users', 'Guided research', 'Teachers and library staff help learners find and use information properly.' ),
				array( 'heart', 'Open to everyone', 'Every class, from Senior One to Senior Six, is welcome to use the library.' ),
			),
			'extra'  => array( 'type' => 'steps', 'title' => 'Using the library', 'steps' => array(
				array( 'book', 'Find', 'Ask the library staff for the book or topic you need.' ),
				array( 'cap', 'Read and research', 'Study quietly and take notes in your own words.' ),
				array( 'star', 'Revise', 'Use what you read to prepare for lessons and exams.' ),
				array( 'award', 'Return', 'Return books on time and in good condition so others can use them.' ),
			) ),
			'faq'    => array(
				array( 'Who can use the library?', 'All learners of Mother Mary High School Kagadi, from Senior One to Senior Six.' ),
				array( 'How do learners borrow books?', 'Learners ask the library staff, who explain how borrowing and returning works. Books must be returned on time and in good condition.' ),
				array( 'Can we donate books?', 'Yes. Donations of suitable books are welcome. Please contact the school office.' ),
			),
		),

		'professional-staff' => array(
			'title'  => 'Professional Staff',
			'short'  => 'Professional Staff',
			'kicker' => 'Our people',
			'icon'   => 'users',
			'lead'   => 'Trained, committed teachers who care about both good results and good character.',
			'paras'  => array(
				'The strength of a school is its teachers. Mother Mary High School Kagadi is guided by professional, qualified staff who know their subjects, know their learners and take their responsibility seriously.',
				'Year after year the school has built a name as one of the best-performing schools in the Bunyoro sub-region, and a leading school in Kagadi district. That reputation is the result of hard work by our teachers, learners and parents together.',
				'Our teachers do more than teach lessons. They guide, correct, encourage and pray with learners, so that each one grows in knowledge and in moral values.',
			),
			'glance' => array( array( 'Leadership', 'Headteacher, School Director and Deputy' ), array( 'Focus', 'Results and character' ), array( 'Approach', 'Guidance and discipline' ), array( 'Partners', 'Parents and community' ) ),
			'features' => array(
				array( 'cap', 'Qualified teachers', 'Professional teachers trained to teach the national curriculum.' ),
				array( 'book', 'Subject knowledge', 'Teachers who know their subjects well and explain them clearly.' ),
				array( 'heart', 'Mentorship and guidance', 'Teachers advise learners on studies, behaviour and future plans.' ),
				array( 'cross', 'Moral formation', 'Discipline and Christian values are taught by word and by example.' ),
				array( 'users', 'Teamwork with parents', 'Regular communication so that school and home work together for the learner.' ),
				array( 'award', 'Commitment to results', 'Supervision, assessment and support to keep academic standards high.' ),
			),
			'extra'  => array( 'type' => 'leaders', 'title' => 'School leadership' ),
			'faq'    => array(
				array( 'How can I speak to a teacher or the headteacher?', 'Call the school leaders using the numbers on the Contact Us page, or send a message through the contact form. They will respond as soon as they can.' ),
				array( 'How does the school keep its standards high?', 'Through qualified teachers, regular assessment, supervision by school leadership, and close cooperation with parents.' ),
				array( 'Are the teachers qualified?', 'Our staff are professional teachers. For details about a particular subject or class, please ask the school office.' ),
			),
		),
	);
}

/* ---------- Create the four pages once, so the links work straight away ---------- */
add_action( 'init', function () {
	if ( get_option( 'mmhs_feature_pages' ) || wp_installing() ) { return; }
	update_option( 'mmhs_feature_pages', '1' );
	foreach ( mmhs_features() as $slug => $f ) {
		if ( get_page_by_path( $slug ) ) { continue; }
		wp_insert_post( array( 'post_title' => $f['title'], 'post_name' => $slug, 'post_status' => 'publish', 'post_type' => 'page', 'post_content' => '' ) );
	}
} );

function mmhs_feature_url( $slug ) { return home_url( '/' . $slug . '/' ); }

/* ---------- Page renderer ---------- */
function mmhs_feature_page( $slug ) {
	$all = mmhs_features();
	if ( ! isset( $all[ $slug ] ) ) { return; }
	$f = $all[ $slug ];
	get_header();
	while ( have_posts() ) : the_post();
		mmhs_banner_open( 'feature', get_the_ID(), 'feature-banner' ); ?>
			<div class="container">
				<span class="banner-kicker"><?php echo esc_html( $f['kicker'] ); ?></span>
				<h1><?php echo esc_html( $f['title'] ); ?></h1>
				<p><?php echo esc_html( $f['lead'] ); ?></p>
				<span class="approval-pill"><?php echo mmhs_icon( 'award' ); // phpcs:ignore ?> <?php echo esc_html( MMHS_APPROVAL ); ?></span>
			</div>
		</section>

		<div class="container">
			<nav class="ft-tabs" aria-label="More about our school">
				<?php foreach ( $all as $s => $t ) : ?>
					<a href="<?php echo esc_url( mmhs_feature_url( $s ) ); ?>" class="<?php echo $s === $slug ? 'is-on' : ''; ?>"<?php echo $s === $slug ? ' aria-current="page"' : ''; ?>>
						<?php echo mmhs_icon( $t['icon'] ); // phpcs:ignore ?><span><?php echo esc_html( $t['short'] ); ?></span>
					</a>
				<?php endforeach; ?>
			</nav>
		</div>

		<section class="section">
			<div class="container ft-intro">
				<div class="ft-text reveal">
					<h2 class="section-title left"><?php echo esc_html( $f['title'] ); ?> at Mother Mary</h2>
					<?php foreach ( $f['paras'] as $p ) : ?><p><?php echo esc_html( $p ); ?></p><?php endforeach; ?>
					<p class="ft-actions">
						<a class="btn btn-red" href="<?php echo esc_url( home_url( '/admissions/' ) ); ?>">Apply now</a>
						<a class="btn btn-outline" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Talk to us</a>
					</p>
				</div>
				<aside class="ft-glance reveal">
					<h3>At a glance</h3>
					<ul>
						<li class="ok"><?php echo mmhs_icon( 'award' ); // phpcs:ignore ?><span><strong>Status</strong><?php echo esc_html( MMHS_APPROVAL ); ?></span></li>
						<?php foreach ( $f['glance'] as $g ) : ?>
							<li><?php echo mmhs_icon( 'star' ); // phpcs:ignore ?><span><strong><?php echo esc_html( $g[0] ); ?></strong><?php echo esc_html( $g[1] ); ?></span></li>
						<?php endforeach; ?>
					</ul>
				</aside>
			</div>
		</section>

		<section class="section alt">
			<div class="container">
				<h2 class="section-title">What you can expect</h2>
				<div class="ft-grid">
					<?php foreach ( $f['features'] as $i => $it ) : ?>
						<div class="ft-card reveal" style="--d:<?php echo (int) ( $i * 70 ); ?>ms">
							<span class="ft-ic"><?php echo mmhs_icon( $it[0] ); // phpcs:ignore ?></span>
							<h3><?php echo esc_html( $it[1] ); ?></h3>
							<p><?php echo esc_html( $it[2] ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<?php $x = $f['extra'];
		if ( 'compare' === $x['type'] ) : ?>
		<section class="section">
			<div class="container">
				<h2 class="section-title"><?php echo esc_html( $x['title'] ); ?></h2>
				<div class="ft-compare">
					<?php foreach ( $x['cols'] as $c ) : ?>
						<div class="ft-col reveal">
							<h3><span class="ft-ic"><?php echo mmhs_icon( $c[1] ); // phpcs:ignore ?></span><?php echo esc_html( $c[0] ); ?></h3>
							<ul><?php foreach ( $c[2] as $li ) : ?><li><?php echo esc_html( $li ); ?></li><?php endforeach; ?></ul>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php elseif ( 'steps' === $x['type'] ) : ?>
		<section class="section">
			<div class="container">
				<h2 class="section-title"><?php echo esc_html( $x['title'] ); ?></h2>
				<ol class="ft-steps">
					<?php foreach ( $x['steps'] as $n => $s ) : ?>
						<li class="reveal" style="--d:<?php echo (int) ( $n * 90 ); ?>ms">
							<span class="ft-num"><?php echo (int) ( $n + 1 ); ?></span>
							<span class="ft-ic"><?php echo mmhs_icon( $s[0] ); // phpcs:ignore ?></span>
							<h3><?php echo esc_html( $s[1] ); ?></h3>
							<p><?php echo esc_html( $s[2] ); ?></p>
						</li>
					<?php endforeach; ?>
				</ol>
			</div>
		</section>
		<?php elseif ( 'leaders' === $x['type'] ) :
			$people = array(
				array( 'Headteacher', 'mmhs_head_name', 'mmhs_head_phone', '+256 782 637632', 'mmhs_head_photo' ),
				array( get_theme_mod( 'mmhs_sps_title', 'School Director (SPS)' ), 'mmhs_sps_name', 'mmhs_sps_phone', '+256 772 319179', 'mmhs_sps_photo' ),
				array( 'Deputy Headteacher', 'mmhs_dep_name', 'mmhs_dep_phone', '+256 787 238412', 'mmhs_dep_photo' ),
			); ?>
		<section class="section">
			<div class="container">
				<h2 class="section-title"><?php echo esc_html( $x['title'] ); ?></h2>
				<div class="ft-leaders">
					<?php foreach ( $people as $p ) :
						$photo = get_theme_mod( $p[4], '' ); $name = get_theme_mod( $p[1], '' ); $ph = get_theme_mod( $p[2], $p[3] ); ?>
						<div class="ft-leader reveal">
							<?php if ( $photo ) : ?><img class="person-photo" src="<?php echo esc_url( $photo ); ?>" alt="<?php echo esc_attr( $p[0] ); ?>" loading="lazy"><?php else : ?><span class="person-photo placeholder"><?php echo mmhs_icon( 'users' ); // phpcs:ignore ?></span><?php endif; ?>
							<h3><?php echo esc_html( $p[0] ); ?></h3>
							<?php if ( $name ) : ?><p class="person-name"><?php echo esc_html( $name ); ?></p><?php endif; ?>
							<a class="person-phone" href="tel:<?php echo esc_attr( mmhs_tel( $ph ) ); ?>"><?php echo esc_html( $ph ); ?></a>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php endif; ?>

		<section class="ft-band">
			<div class="container">
				<blockquote class="reveal"><?php echo esc_html( get_theme_mod( 'mmhs_motto', 'Work and Pray' ) ); ?></blockquote>
				<p class="reveal">Academic excellence grounded in Christian moral values. <?php echo esc_html( MMHS_APPROVAL ); ?>.</p>
			</div>
		</section>

		<section class="section">
			<div class="container ft-faq-wrap">
				<h2 class="section-title">Common questions</h2>
				<div class="ft-faq">
					<?php foreach ( $f['faq'] as $q ) : ?>
						<details class="reveal"><summary><?php echo esc_html( $q[0] ); ?></summary><p><?php echo esc_html( $q[1] ); ?></p></details>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<?php if ( trim( get_the_content() ) ) : ?>
		<section class="section alt"><div class="container ft-extra"><?php the_content(); ?></div></section>
		<?php endif; ?>

		<section class="cta-band">
			<div class="container">
				<h2>Ready to join Mother Mary High School?</h2>
				<p>Applications are open. Start online in a few minutes, or call us.</p>
				<a class="btn" href="<?php echo esc_url( home_url( '/admissions/' ) ); ?>">Apply Online</a>
				<a class="btn" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Contact Us</a>
			</div>
		</section>
	<?php endwhile;
	get_footer();
}
