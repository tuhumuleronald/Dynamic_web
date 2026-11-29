<?php get_header(); ?>
<?php while ( have_posts() ) : the_post(); ?>
<?php mmhs_banner_open( 'other', get_the_ID() ); ?>
	<div class="container"><h1><?php the_title(); ?></h1></div>
</section>
<div class="content"><div class="container">
	<?php the_content(); ?>
</div></div>
<?php endwhile; ?>
<?php get_footer(); ?>
