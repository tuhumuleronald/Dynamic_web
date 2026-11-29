<?php get_header(); ?>
<?php while ( have_posts() ) : the_post();
	$cats = get_the_category();
	$url  = rawurlencode( get_permalink() );
	$ttl  = rawurlencode( get_the_title() );
	?>
<?php mmhs_banner_open( 'news', 0 ); ?>
	<div class="container">
		<?php if ( $cats ) : ?><p class="post-cat"><a href="<?php echo esc_url( get_category_link( $cats[0] ) ); ?>"><?php echo esc_html( $cats[0]->name ); ?></a></p><?php endif; ?>
		<h1><?php the_title(); ?></h1>
		<p><?php echo esc_html( get_the_date() ); ?></p>
	</div>
</section>

<section class="section">
	<div class="container article">
		<?php $tt = get_post_meta( get_the_ID(), '_mmhs_tiktok', true );
		if ( $tt ) {
			echo mmhs_tiktok_embed( $tt ); // phpcs:ignore WordPress.Security.EscapeOutput
		} elseif ( has_post_thumbnail() ) {
			the_post_thumbnail( 'mmhs-wide', array( 'class' => 'article-hero' ) );
		} ?>
		<div class="article-body"><?php the_content(); ?></div>

		<div class="article-share">
			<strong>Share:</strong>
			<a class="btn btn-outline" href="https://wa.me/?text=<?php echo $ttl . '%20' . $url; // phpcs:ignore ?>" target="_blank" rel="noopener">WhatsApp</a>
			<a class="btn btn-outline" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $url; // phpcs:ignore ?>" target="_blank" rel="noopener">Facebook</a>
		</div>

		<div class="article-nav">
			<span><?php previous_post_link( '%link', '&larr; %title' ); ?></span>
			<span><?php next_post_link( '%link', '%title &rarr;' ); ?></span>
		</div>
	</div>
</section>

<?php
$rel = new WP_Query( array( 'post__not_in' => array( get_the_ID() ), 'posts_per_page' => 3, 'ignore_sticky_posts' => true,
	'category__in' => $cats ? wp_list_pluck( $cats, 'term_id' ) : array() ) );
if ( ! $rel->have_posts() ) {
	$rel = new WP_Query( array( 'post__not_in' => array( get_the_ID() ), 'posts_per_page' => 3, 'ignore_sticky_posts' => true ) );
}
if ( $rel->have_posts() ) : ?>
<section class="section alt">
	<div class="container">
		<h2 class="section-title">More News</h2>
		<div class="news-grid">
			<?php while ( $rel->have_posts() ) : $rel->the_post(); mmhs_post_card(); endwhile; wp_reset_postdata(); ?>
		</div>
	</div>
</section>
<?php endif; ?>
<?php endwhile; ?>
<?php get_footer(); ?>
