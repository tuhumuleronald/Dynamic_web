<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php mmhs_site_bg(); ?>
<div class="topbar">
	<div class="container">
		<span><?php echo mmhs_opt( 'mmhs_address', 'Kagadi, Uganda' ); ?></span>
		<span><?php echo mmhs_opt( 'mmhs_phone', '+256 000 000000' ); ?> &middot; <a href="mailto:<?php echo esc_attr( get_theme_mod( 'mmhs_email', 'mothermaryhighschool726@gmail.com' ) ); ?>"><?php echo mmhs_opt( 'mmhs_email', 'mothermaryhighschool726@gmail.com' ); ?></a></span>
	</div>
</div>
<header class="site-header">
	<div class="container">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php if ( has_custom_logo() ) { echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'full' ); } ?>
			<span class="brand-name"><?php bloginfo( 'name' ); ?><span class="brand-motto"><?php echo mmhs_opt( 'mmhs_motto', 'Work and Pray' ); ?></span></span>
		</a>
		<button class="menu-toggle" aria-expanded="false" aria-controls="primary-menu">Menu</button>
		<nav class="main-nav" aria-label="Primary">
			<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_id' => 'primary-menu', 'fallback_cb' => 'wp_page_menu' ) ); ?>
		</nav>
	</div>
</header>
