<?php
/**
 * Mother Mary High School Kagadi - theme functions.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function mmhs_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 80, 'flex-width' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'gallery', 'caption' ) );
	register_nav_menus( array( 'primary' => __( 'Primary Menu', 'mmhs' ) ) );
	add_image_size( 'mmhs-card', 600, 380, true );
	add_image_size( 'mmhs-wide', 1200, 620, true );
}
add_action( 'after_setup_theme', 'mmhs_setup' );

function mmhs_assets() {
	wp_enqueue_style( 'mmhs-style', get_stylesheet_uri(), array(), filemtime( get_stylesheet_directory() . '/style.css' ) ); // new version number whenever the file changes, so browsers never keep an old copy
	wp_enqueue_script( 'mmhs-main', get_template_directory_uri() . '/assets/main.js', array(), filemtime( get_template_directory() . '/assets/main.js' ), true );
}
add_action( 'wp_enqueue_scripts', 'mmhs_assets' );

/* Customizer: contact details and homepage text, so staff can edit them without code. */
function mmhs_customize( $wp_customize ) {
	$wp_customize->add_section( 'mmhs_school', array( 'title' => __( 'School Details', 'mmhs' ), 'priority' => 30 ) );
	$fields = array(
		'mmhs_motto'   => array( 'Motto', 'Work and Pray' ),
		'mmhs_phone'   => array( 'Phone', '+256 000 000000' ),
		'mmhs_email'   => array( 'Email', 'mothermaryhighschool726@gmail.com' ),
		'mmhs_address' => array( 'Address', 'Kagadi, Uganda' ),
		'mmhs_hours'   => array( 'Opening hours', 'Mon - Fri: 8AM - 5PM' ),
		'mmhs_head_name'  => array( 'Headteacher name', '' ),
		'mmhs_head_phone' => array( 'Headteacher phone', '+256 782 637632' ),
		'mmhs_sps_title'  => array( 'SPS title shown on the Contact page', 'School Director (SPS)' ),
		'mmhs_sps_name'   => array( 'School Director (SPS) name', '' ),
		'mmhs_sps_phone'  => array( 'School Director (SPS) phone', '+256 772 319179' ),
		'mmhs_dep_name'   => array( 'Deputy Headteacher name', '' ),
		'mmhs_dep_phone'  => array( 'Deputy Headteacher phone', '+256 787 238412' ),
		'mmhs_map_query'  => array( 'Map location (school name and place, as you would type in Google Maps)', 'Mother Mary High School, Kagadi, Uganda' ),
		'mmhs_dev_name'   => array( 'Developer credit: your name or business (leave empty to hide the credit)', '' ),
		'mmhs_dev_phone'  => array( 'Developer credit: your phone / WhatsApp number', '' ),
		'mmhs_dev_email'  => array( 'Developer credit: your email', '' ),
		'mmhs_vision'  => array( 'Vision', 'To be a leading school in producing academicians of high Christian and moral values, both at district and national level.' ),
		'mmhs_mission' => array( 'Mission', 'Producing academicians with high Christian moral values.' ),
		'mmhs_hero_h'  => array( 'Homepage headline', 'Welcome to Mother Mary High School Kagadi' ),
		'mmhs_hero_p'  => array( 'Homepage intro', 'Academic excellence grounded in Christian moral values.' ),
	);
	$socials = array(
		'mmhs_facebook' => 'Facebook page URL',
		'mmhs_tiktok'   => 'TikTok URL',
		'mmhs_whatsapp' => 'WhatsApp number or link (e.g. +256 772 319179)',
		'mmhs_sms'      => 'SMS number (e.g. +256 772 319179)',
	);
	foreach ( $socials as $id => $label ) {
		$default = 'mmhs_tiktok' === $id ? 'https://www.tiktok.com/@mothermaryhighschool' : '';
		$wp_customize->add_setting( $id, array( 'default' => $default, 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( $id, array( 'label' => $label, 'section' => 'mmhs_school', 'type' => 'text' ) );
	}
	$photos = array( 'mmhs_head_photo' => 'Headteacher photo', 'mmhs_sps_photo' => 'School Director (SPS) photo', 'mmhs_dep_photo' => 'Deputy Headteacher photo', 'mmhs_about_image' => 'About page photo (school building or students)', 'mmhs_banner_default' => 'Default photo for page title banners (all pages)', 'mmhs_slide_1' => 'Homepage slider image 1', 'mmhs_slide_2' => 'Homepage slider image 2', 'mmhs_slide_3' => 'Homepage slider image 3', 'mmhs_slide_4' => 'Homepage slider image 4', 'mmhs_slide_5' => 'Homepage slider image 5' );
	foreach ( $photos as $id => $label ) {
		$wp_customize->add_setting( $id, array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
		$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, $id, array( 'label' => $label, 'section' => 'mmhs_school' ) ) );
	}
	$wp_customize->add_setting( 'mmhs_slider_style', array( 'default' => 'fade', 'sanitize_callback' => function ( $v ) { return 'strip' === $v ? 'strip' : 'fade'; } ) );
	$wp_customize->add_control( 'mmhs_slider_style', array( 'label' => 'Home page photo style', 'section' => 'mmhs_school', 'type' => 'select', 'choices' => array( 'strip' => 'Sliding strip (photos move sideways)', 'fade' => 'One photo fading into the next' ) ) );
	foreach ( $fields as $id => $f ) {
		$wp_customize->add_setting( $id, array( 'default' => $f[1], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( $id, array( 'label' => $f[0], 'section' => 'mmhs_school', 'type' => 'text' ) );
	}
}
add_action( 'customize_register', 'mmhs_customize' );

function mmhs_opt( $key, $default = '' ) {
	return esc_html( get_theme_mod( $key, $default ) );
}

/* Collect image IDs from parsed block data (core/image, core/gallery and nested blocks). */
function mmhs_block_image_ids( $blocks ) {
	$ids = array();
	foreach ( (array) $blocks as $b ) {
		if ( ! empty( $b['attrs']['id'] ) && 'core/image' === ( $b['blockName'] ?? '' ) ) { $ids[] = (int) $b['attrs']['id']; }
		if ( ! empty( $b['attrs']['ids'] ) && is_array( $b['attrs']['ids'] ) ) {
			foreach ( $b['attrs']['ids'] as $i ) { $ids[] = (int) $i; }
		}
		if ( ! empty( $b['innerBlocks'] ) ) { $ids = array_merge( $ids, mmhs_block_image_ids( $b['innerBlocks'] ) ); }
	}
	return $ids;
}

/* Photos for the homepage slider: the Customizer slider images first, else the photos on the Gallery page, else none. */
function mmhs_slider_images( $key = 'home' ) {
	$urls = array();
	// 1. Photos added under "Slider Photos" in the dashboard.
	$posts = get_posts( array( 'post_type' => 'mmhs_slide', 'post_status' => 'publish', 'numberposts' => 8, 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'DESC' ) ) );
	foreach ( $posts as $p ) {
		$show = get_post_meta( $p->ID, '_mmhs_show', true );
		if ( is_array( $show ) && ! in_array( $key, $show, true ) ) { continue; }
		$u = get_the_post_thumbnail_url( $p->ID, 'full' );
		if ( $u ) { $urls[] = $u; }
	}
	if ( $urls ) { return $urls; }
	// Inner pages with no photo ticked for them: use all published slider photos.
	if ( 'home' !== $key ) {
		foreach ( $posts as $p ) {
			$u = get_the_post_thumbnail_url( $p->ID, 'full' );
			if ( $u ) { $urls[] = $u; }
		}
		if ( $urls ) { return $urls; }
	}

	// 2. The five Customizer slots.
	for ( $n = 1; $n <= 5; $n++ ) {
		$u = get_theme_mod( 'mmhs_slide_' . $n, '' );
		if ( $u ) { $urls[] = $u; }
	}
	if ( $urls ) { return $urls; }

	$page = get_page_by_path( 'gallery' );
	if ( ! $page ) { return mmhs_default_photos( $key ); }
	$ids = array_values( array_unique( array_filter( mmhs_block_image_ids( parse_blocks( $page->post_content ) ) ) ) );
	if ( ! $ids ) {
		foreach ( get_attached_media( 'image', $page->ID ) as $m ) { $ids[] = (int) $m->ID; }
	}
	foreach ( array_slice( $ids, 0, 5 ) as $id ) {
		$u = wp_get_attachment_image_url( $id, 'full' );
		if ( $u ) { $urls[] = $u; }
	}
	return $urls ? $urls : mmhs_default_photos( $key );
}

/* Built-in pictures, used for the whole-site background when no photos have been added. */
function mmhs_default_photos( $key ) {
	$d = get_template_directory_uri() . '/assets/img/';
	return array( $d . 'banner-campus.jpg', $d . 'banner-learning.jpg', $d . 'banner-sports.jpg' );
}

/* ---------- Whole-site fixed background slider (everything except the Gallery page) ---------- */
function mmhs_site_bg_urls() {
	static $u = null;
	if ( null === $u ) {
		$u = array(); // whole-page faint background retired: photo headers are used instead
	}
	return $u;
}
add_filter( 'body_class', function ( $c ) {
	if ( mmhs_site_bg_urls() ) { $c[] = 'has-site-bg'; }
	return $c;
} );
function mmhs_site_bg() {
	$slides = mmhs_site_bg_urls();
	if ( ! $slides ) { return; }
	echo '<div class="site-bg" aria-hidden="true"><div class="slides">';
	foreach ( $slides as $i => $u ) {
		echo '<img class="slide' . ( 0 === $i ? ' is-active' : '' ) . '" src="' . esc_url( $u ) . '" alt="" ' . ( 0 === $i ? 'fetchpriority="high"' : 'loading="lazy"' ) . '>';
	}
	echo '</div></div>';
}

/* Style attribute for a page-title banner: the page's Featured Image, else the default banner photo, else the red/grey gradient. */
function mmhs_banner_attr( $post_id = 0 ) {
	$bg = $post_id ? get_the_post_thumbnail_url( $post_id, 'full' ) : '';
	if ( ! $bg ) { $bg = get_theme_mod( 'mmhs_banner_default', '' ); }
	if ( ! $bg ) { return ''; }
	return ' style="background-image:linear-gradient(135deg,rgba(138,16,21,.78),rgba(43,45,49,.68)),url(\'' . esc_url( $bg ) . '\')"';
}

/* Keep only digits and + so a number can be used in tel: and WhatsApp links. */
function mmhs_tel( $n ) {
	return preg_replace( '/[^0-9+]/', '', (string) $n );
}

/* Social icons: WhatsApp, Facebook, TikTok and SMS only. Returns ready-to-print HTML. */
function mmhs_social_links() {
	$fb = trim( (string) get_theme_mod( 'mmhs_facebook', '' ) );
	$tt = trim( (string) get_theme_mod( 'mmhs_tiktok', 'https://www.tiktok.com/@mothermaryhighschool' ) );
	$wa = trim( (string) get_theme_mod( 'mmhs_whatsapp', '' ) );
	$sm = trim( (string) get_theme_mod( 'mmhs_sms', '' ) );

	// WhatsApp: accept a wa.me link or just a phone number.
	if ( $wa && false === stripos( $wa, 'wa.me' ) && false === stripos( $wa, 'whatsapp.com' ) ) {
		$digits = preg_replace( '/\D/', '', rawurldecode( $wa ) );
		$wa     = $digits ? 'https://wa.me/' . $digits : '';
	}

	$items = array(
		array( 'whatsapp', 'WhatsApp', $wa ),
		array( 'facebook', 'Facebook', $fb ),
		array( 'tiktok', 'TikTok', $tt ),
		array( 'sms', 'SMS', $sm ? 'sms:' . mmhs_tel( $sm ) : '' ),
	);
	$out = '';
	foreach ( $items as $it ) {
		if ( ! $it[2] ) { continue; }
		$ext  = 'sms' === $it[0] ? '' : ' target="_blank" rel="noopener"';
		$out .= '<a href="' . esc_url( $it[2], array( 'http', 'https', 'sms' ) ) . '"' . $ext . ' aria-label="' . esc_attr( $it[1] ) . '">' . mmhs_icon( $it[0] ) . '</a>';
	}
	return $out;
}

/* Custom post type: Programmes / Facilities shown on the homepage. */
function mmhs_register_cpt() {
	register_post_type( 'mmhs_program', array(
		'labels'       => array( 'name' => 'Programmes', 'singular_name' => 'Programme', 'add_new_item' => 'Add Programme' ),
		'public'       => true,
		'has_archive'  => true,
		'menu_icon'    => 'dashicons-welcome-learn-more',
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'rewrite'      => array( 'slug' => 'programmes' ),
		'show_in_rest' => true,
	) );
}
add_action( 'init', 'mmhs_register_cpt' );

/* Slider photos: the school adds them under "Slider Photos" in the dashboard. */
function mmhs_register_slides() {
	register_post_type( 'mmhs_slide', array(
		'labels'          => array(
			'name'                  => 'Slider Photos',
			'singular_name'         => 'Slider Photo',
			'add_new'               => 'Add Photo',
			'add_new_item'          => 'Add Slider Photo',
			'edit_item'             => 'Edit Slider Photo',
			'all_items'             => 'All Slider Photos',
			'featured_image'        => 'Slider photo',
			'set_featured_image'    => 'Choose slider photo',
			'remove_featured_image' => 'Remove photo',
			'use_featured_image'    => 'Use as slider photo',
		),
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_position'   => 21,
		'menu_icon'       => 'dashicons-images-alt2',
		'supports'        => array( 'title', 'thumbnail', 'page-attributes' ),
		'show_in_rest'    => false, // Classic screen: the photo box is easy to find.
	) );
}
add_action( 'init', 'mmhs_register_slides' );

add_filter( 'manage_mmhs_slide_posts_columns', function ( $c ) {
	return array( 'cb' => $c['cb'], 'mmhs_thumb' => 'Photo', 'title' => 'Name (for your reference)', 'mmhs_order' => 'Order', 'date' => 'Date' );
} );
add_action( 'manage_mmhs_slide_posts_custom_column', function ( $col, $id ) {
	if ( 'mmhs_thumb' === $col ) {
		$img = get_the_post_thumbnail( $id, array( 120, 70 ) );
		echo $img ? $img : '<em>No photo chosen</em>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	if ( 'mmhs_order' === $col ) { echo (int) get_post( $id )->menu_order; }
}, 10, 2 );
add_action( 'admin_notices', function () {
	$s = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( $s && 'mmhs_slide' === $s->post_type && in_array( $s->base, array( 'edit', 'post' ), true ) ) {
		echo '<div class="notice notice-info"><p><strong>Homepage slider:</strong> click <em>Add Photo</em>, type a name, choose the picture in the <em>Slider photo</em> box on the right, then click <em>Publish</em>. Use wide landscape photos (about 1600 &times; 700 pixels, under 300 KB). The <em>Order</em> box decides which photo shows first (0 comes first).</p></div>';
	}
} );

/* Light hardening. */
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'xmlrpc_enabled', '__return_false' );

/* Inline SVG icons (no external library, keeps the site fast). */
function mmhs_icon( $name ) {
	$icons = array(
		'facebook'  => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
		'instagram' => '<rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/>',
		'youtube'   => '<path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><path d="M9.75 15.02 15.5 11.75 9.75 8.48z"/>',
		'whatsapp'  => '<path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>',
		'phone'     => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>',
		'mail'      => '<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><path d="M22 6 12 13 2 6"/>',
		'clock'     => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
		'book'      => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>',
		'cap'       => '<path d="M22 10 12 5 2 10l10 5 10-5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>',
		'home'      => '<path d="M3 9.5 12 3l9 6.5V20a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/><path d="M9 21v-7h6v7"/>',
		'award'     => '<circle cx="12" cy="8" r="6"/><path d="M15.48 12.89 17 22l-5-3-5 3 1.52-9.11"/>',
		'users'     => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
		'cross'     => '<path d="M12 2v20"/><path d="M5 8h14"/>',
		'heart'     => '<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>',
		'star'      => '<path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>',
		'tiktok'    => '<path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"/>',
		'sms'       => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/><path d="M8 9h8M8 13h5"/>',
		'pin'       => '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>',
	);
	if ( ! isset( $icons[ $name ] ) ) { return ''; }
	return '<svg class="mmhs-icon" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $icons[ $name ] . '</svg>';
}


/* ---------- News ---------- */
add_filter( 'excerpt_length', function () { return 24; } );
add_filter( 'excerpt_more', function () { return '&hellip;'; } );
add_action( 'pre_get_posts', function ( $q ) {
	if ( ! is_admin() && $q->is_main_query() && ( $q->is_home() || $q->is_category() || $q->is_tag() || $q->is_search() ) ) {
		$q->set( 'posts_per_page', 10 );
	}
} );

/** Small news card (used on the News page and under each article). */
function mmhs_post_card( $featured = false ) {
	$cats = get_the_category();
	$cat  = $cats ? $cats[0] : null;
	$size = $featured ? 'mmhs-wide' : 'mmhs-card';
	?>
	<article class="news-card<?php echo $featured ? ' news-featured' : ''; ?>">
		<a class="news-thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php if ( has_post_thumbnail() ) {
				the_post_thumbnail( $size, array( 'loading' => $featured ? 'eager' : 'lazy', 'alt' => '' ) );
			} else {
				echo '<span class="news-ph">' . mmhs_icon( 'book' ) . '</span>'; // phpcs:ignore
			} ?>
			<?php if ( $cat ) : ?><span class="news-tag"><?php echo esc_html( $cat->name ); ?></span><?php endif; ?>
			<?php if ( get_post_meta( get_the_ID(), '_mmhs_tiktok', true ) ) : ?><span class="news-play">&#9654; Video</span><?php endif; ?>
		</a>
		<div class="news-body">
			<div class="post-meta"><?php echo esc_html( get_the_date() ); ?> &middot; <?php echo (int) mmhs_reading_time(); ?> min read</div>
			<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
			<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), $featured ? 40 : 22 ) ); ?></p>
			<a class="news-more" href="<?php the_permalink(); ?>">Read more &rarr;</a>
		</div>
	</article>
	<?php
}


/* ---------- Slider photos: choose which pages each photo appears on ---------- */
function mmhs_show_pages() {
	return array( 'home' => 'Home page', 'news' => 'News page', 'about' => 'About Us page', 'contact' => 'Contact Us page', 'other' => 'Other pages', 'site' => 'Whole-site background (behind all pages)' );
}
add_action( 'add_meta_boxes', function () {
	add_meta_box( 'mmhs_show', 'Show this photo on', function ( $post ) {
		$saved = get_post_meta( $post->ID, '_mmhs_show', true );
		wp_nonce_field( 'mmhs_show', 'mmhs_show_nonce' );
		foreach ( mmhs_show_pages() as $k => $label ) {
			printf( '<p><label><input type="checkbox" name="mmhs_show[]" value="%s"%s> %s</label></p>', esc_attr( $k ), checked( ! is_array( $saved ) || in_array( $k, $saved, true ), true, false ), esc_html( $label ) );
		}
	}, 'mmhs_slide', 'side' );
} );
add_action( 'save_post_mmhs_slide', function ( $id ) {
	if ( ! isset( $_POST['mmhs_show_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mmhs_show_nonce'] ) ), 'mmhs_show' ) ) { return; }
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }
	if ( ! current_user_can( 'edit_post', $id ) ) { return; }
	$ok  = array_keys( mmhs_show_pages() );
	$sel = isset( $_POST['mmhs_show'] ) ? array_values( array_intersect( array_map( 'sanitize_key', (array) wp_unslash( $_POST['mmhs_show'] ) ), $ok ) ) : array();
	update_post_meta( $id, '_mmhs_show', $sel );
} );

/** Opens a page-title banner. With slider photos for this page it becomes an animated photo slider; otherwise a still photo/gradient. Caller prints the .container and </section>. */
function mmhs_banner_open( $key, $post_id = 0, $extra = '' ) {
	$slides = array(); // photo sliders are on the home page only
	$class  = trim( 'contact-banner page-banner ' . $extra . ( $slides ? ' banner-slider' : '' ) );
	echo '<section class="' . esc_attr( $class ) . '"' . ( $slides ? '' : mmhs_banner_attr( $post_id ) ) . '>'; // phpcs:ignore WordPress.Security.EscapeOutput
	if ( $slides ) {
		echo '<div class="slides" aria-hidden="true">';
		foreach ( $slides as $i => $u ) {
			echo '<img class="slide' . ( 0 === $i ? ' is-active' : '' ) . '" src="' . esc_url( $u ) . '" alt="" ' . ( 0 === $i ? 'fetchpriority="high"' : 'loading="lazy"' ) . '>';
		}
		echo '</div><div class="hero-overlay"></div>';
	}
}


/* ---------- Starter news articles (created once, then yours to edit or delete) ---------- */
function mmhs_reading_time() {
	return max( 1, (int) ceil( str_word_count( wp_strip_all_tags( get_the_content() ) ) / 200 ) );
}

add_action( 'init', function () {
	if ( get_option( 'mmhs_news_seeded' ) || wp_installing() ) { return; }
	update_option( 'mmhs_news_seeded', '1' ); // set first so a failure never loops

	$items = array(
		array(
			'title' => 'End of Term Examinations Begin',
			'cat'   => 'Academics',
			'img'   => 'news-exams.jpg',
			'days'  => 0,
			'body'  => "<p>The <strong>End of Term examinations</strong> are here. All learners, from Senior One to Senior Six, are asked to report on time, with their full scholastic materials, and to be well rested.</p>\n<h3>What students should remember</h3>\n<ul>\n<li>Report to school on time and in the proper uniform.</li>\n<li>Carry your own pens, pencils, mathematical set and calculator where needed.</li>\n<li>Read every instruction on the paper carefully before you begin.</li>\n<li>Clear all outstanding school requirements with the administration.</li>\n</ul>\n<p>Parents and guardians are kindly asked to support their children at home with a quiet place to revise and to encourage them to give their very best. We wish every candidate success.</p>\n<p><em>For the examination timetable and any queries, please contact the school office.</em></p>",
		),
		array(
			'title' => 'Our New School Site Is Nearly Complete',
			'cat'   => 'School Development',
			'img'   => 'news-building.jpg',
			'days'  => 3,
			'body'  => "<p>We are glad to share that construction of the <strong>new Mother Mary High School site</strong> is now close to completion. The new site is designed to give our learners more space, a better learning environment and room for the school to keep growing.</p>\n<h3>What the new site means for us</h3>\n<ul>\n<li>More comfortable classrooms and learning spaces.</li>\n<li>Improved facilities for boarding and day scholars.</li>\n<li>Space for our library, clubs and sports.</li>\n</ul>\n<p>We thank the parents, the school management and everyone who has supported this work. We will announce the opening date and moving arrangements here as soon as they are confirmed.</p>",
		),
		array(
			'title' => 'A Message of Inspiration from the School Program Supervisor',
			'cat'   => 'Inspiration',
			'img'   => 'news-inspire.jpg',
			'days'  => 6,
			'body'  => "<blockquote><p>Every great achievement begins with the decision to try. Work hard, stay humble, and never forget to pray.</p></blockquote>\n<p>To our dear students: school is more than books and examinations. It is where character is built. Be disciplined in your studies, respectful to your teachers and kind to one another. Let our motto guide you every day: <strong>Work and Pray</strong>.</p>\n<p>To our parents and guardians: thank you for trusting us with your children. Together we will keep producing academicians with high Christian moral values.</p>\n<p><strong>The School Program Supervisor</strong><br>Mother Mary High School, Kagadi</p>",
		),
		array(
			'title' => 'School Clubs: Football and Volleyball Are Back in Action',
			'cat'   => 'Clubs & Sports',
			'img'   => 'news-clubs.jpg',
			'days'  => 9,
			'body'  => "<p>Life at Mother Mary High School is not only about the classroom. Our <strong>football</strong> and <strong>volleyball</strong> clubs are training and welcoming new members, because sport builds teamwork, discipline and healthy bodies.</p>\n<h3>How to join</h3>\n<ul>\n<li>Football club: speak to the games teacher.</li>\n<li>Volleyball club: speak to the games teacher.</li>\n<li>Training takes place after classes, as announced by the school.</li>\n</ul>\n<p>We also encourage students to join other clubs and societies. Watch this page for match results and club news.</p>",
		),
	);

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	// Remove WordPress's sample "Hello world!" post so it doesn't clutter the News page.
	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello && 'Welcome to WordPress.' === substr( wp_strip_all_tags( $hello->post_content ), 0, 21 ) ) { wp_delete_post( $hello->ID, true ); }

	foreach ( $items as $it ) {
		if ( get_page_by_title( $it['title'], OBJECT, 'post' ) ) { continue; }
		$cat = term_exists( $it['cat'], 'category' );
		if ( ! $cat ) { $cat = wp_insert_term( $it['cat'], 'category' ); }
		$cid = is_array( $cat ) ? (int) $cat['term_id'] : 0;
		$when = gmdate( 'Y-m-d H:i:s', time() - $it['days'] * DAY_IN_SECONDS - 600 );
		$id = wp_insert_post( array(
			'post_title'    => $it['title'],
			'post_content'  => $it['body'],
			'post_status'   => 'publish',
			'post_type'     => 'post',
			'post_category' => $cid ? array( $cid ) : array(),
			'post_date_gmt' => $when,
			'post_date'     => get_date_from_gmt( $when ),
		) );
		if ( is_wp_error( $id ) || ! $id ) { continue; }
		$src = get_template_directory() . '/assets/img/' . $it['img'];
		if ( file_exists( $src ) ) {
			$tmp = wp_tempnam( $it['img'] );
			if ( $tmp && copy( $src, $tmp ) ) {
				$att = media_handle_sideload( array( 'name' => $it['img'], 'tmp_name' => $tmp ), $id, $it['title'] );
				if ( ! is_wp_error( $att ) ) { set_post_thumbnail( $id, $att ); } else { @unlink( $tmp ); }
			}
		}
	}
} );


/* ---------- TikTok video for a news post ---------- */
add_action( 'add_meta_boxes', function () {
	add_meta_box( 'mmhs_tiktok', 'TikTok video (top of the article)', function ( $post ) {
		wp_nonce_field( 'mmhs_tiktok', 'mmhs_tiktok_nonce' );
		printf( '<p>Paste the full link of the TikTok video. It will play at the top of this article.</p><input type="url" name="mmhs_tiktok" value="%s" placeholder="https://www.tiktok.com/@username/video/1234567890" style="width:100%%">', esc_attr( get_post_meta( $post->ID, '_mmhs_tiktok', true ) ) );
	}, 'post', 'side', 'high' );
} );
add_action( 'save_post_post', function ( $id ) {
	if ( ! isset( $_POST['mmhs_tiktok_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mmhs_tiktok_nonce'] ) ), 'mmhs_tiktok' ) ) { return; }
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $id ) ) { return; }
	$u = isset( $_POST['mmhs_tiktok'] ) ? esc_url_raw( trim( wp_unslash( $_POST['mmhs_tiktok'] ) ) ) : '';
	if ( $u && false === strpos( wp_parse_url( $u, PHP_URL_HOST ) ?: '', 'tiktok.com' ) ) { $u = ''; } // TikTok links only
	if ( $u ) { update_post_meta( $id, '_mmhs_tiktok', $u ); } else { delete_post_meta( $id, '_mmhs_tiktok' ); }
} );

/** HTML for the TikTok player (or a "Watch on TikTok" button when the link can't be embedded). */
function mmhs_tiktok_embed( $url ) {
	if ( ! $url ) { return ''; }
	$btn = '<p class="tiktok-link"><a class="btn btn-outline" href="' . esc_url( $url ) . '" target="_blank" rel="noopener">&#9654; Open this video on TikTok</a></p>';
	if ( preg_match( '#^(https?://[^/]*tiktok\.com/@[^/]+/video/(\d+))#i', $url, $m ) ) {
		// TikTok's official embed (blockquote + embed.js).
		return '<div class="tiktok-wrap"><blockquote class="tiktok-embed" cite="' . esc_url( $m[1] ) . '" data-video-id="' . esc_attr( $m[2] ) . '" style="max-width:605px;min-width:325px;"><section><a href="' . esc_url( $m[1] ) . '" target="_blank" rel="noopener">Watch on TikTok</a></section></blockquote><script async src="https://www.tiktok.com/embed.js"></script></div>' . $btn;
	}
	$html = wp_oembed_get( $url, array( 'width' => 325 ) ); // short links such as vm.tiktok.com
	if ( $html ) { return '<div class="tiktok-wrap tiktok-oembed">' . $html . '</div>' . $btn; }
	return '<p class="tiktok-link"><a class="btn btn-red" href="' . esc_url( $url ) . '" target="_blank" rel="noopener">&#9654; Watch the video on TikTok</a></p>';
}

require_once get_template_directory() . '/inc/features.php';
