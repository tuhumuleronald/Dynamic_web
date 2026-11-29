<?php
get_header();
$is_news = is_home();
$page_id = (int) get_option( 'page_for_posts' );
$title   = $is_news ? 'School News' : wp_strip_all_tags( get_the_archive_title() );
$blog    = $page_id ? get_permalink( $page_id ) : home_url( '/' );
$cats    = get_categories( array( 'hide_empty' => true ) );
?>
<?php mmhs_banner_open( 'news', $page_id ); ?>
	<div class="container">
		<span class="banner-kicker">Mother Mary High School Kagadi</span>
		<h1><?php echo esc_html( $title ); ?></h1>
		<p>Announcements, events, achievements and inspiration from our school family.</p>
	</div>
	<?php if ( $slides_n = count( mmhs_slider_images( 'news' ) ) ) : if ( $slides_n > 1 ) : ?>
		<div class="slider-progress"><span></span></div>
	<?php endif; endif; ?>
</section>

<section class="section news-section">
	<div class="container news-layout">
		<main class="news-main">
			<?php if ( have_posts() ) :
				$paged = max( 1, (int) get_query_var( 'paged' ) );
				if ( 1 === $paged ) : the_post();
					$fc = get_the_category(); ?>
					<article class="top-story">
						<a class="top-story-img" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
							<?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'mmhs-wide', array( 'alt' => '', 'loading' => 'eager' ) ); } ?>
						</a>
						<div class="top-story-text">
							<span class="news-tag static"><?php echo $fc ? esc_html( $fc[0]->name ) : 'Latest'; ?></span>
							<span class="top-label">Top story</span>
							<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 32 ) ); ?></p>
							<div class="post-meta"><?php echo esc_html( get_the_date() ); ?> &middot; <?php echo (int) mmhs_reading_time(); ?> min read</div>
							<a class="btn btn-red" href="<?php the_permalink(); ?>">Read the story</a>
						</div>
					</article>
				<?php endif; ?>
				<?php if ( have_posts() ) : ?>
					<h2 class="news-heading">More from the school</h2>
					<div class="news-grid two">
						<?php while ( have_posts() ) : the_post(); mmhs_post_card(); endwhile; ?>
					</div>
				<?php endif; ?>
				<?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => '&larr; Newer', 'next_text' => 'Older &rarr;' ) ); ?>
			<?php else : ?>
				<div class="news-empty">
					<h2>No news yet</h2>
					<p>Please check back soon for the latest from the school.</p>
				</div>
			<?php endif; ?>
		</main>

		<aside class="news-side">
			<form class="side-box side-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<h3>Search news</h3>
				<input type="search" name="s" placeholder="Type and press Enter" aria-label="Search news" value="<?php echo esc_attr( get_search_query() ); ?>">
			</form>

			<?php if ( $cats ) : ?>
			<div class="side-box">
				<h3>Categories</h3>
				<ul class="side-cats">
					<li><a href="<?php echo esc_url( $blog ); ?>" class="<?php echo $is_news ? 'is-on' : ''; ?>">All news</a></li>
					<?php foreach ( $cats as $c ) : ?>
						<li><a href="<?php echo esc_url( get_category_link( $c ) ); ?>" class="<?php echo is_category( $c->term_id ) ? 'is-on' : ''; ?>"><?php echo esc_html( $c->name ); ?> <span><?php echo (int) $c->count; ?></span></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<?php endif; ?>

			<?php $recent = get_posts( array( 'numberposts' => 4, 'ignore_sticky_posts' => true ) );
			if ( $recent ) : ?>
			<div class="side-box">
				<h3>Latest updates</h3>
				<ul class="side-recent">
					<?php foreach ( $recent as $r ) : ?>
						<li>
							<a href="<?php echo esc_url( get_permalink( $r ) ); ?>"><?php echo esc_html( get_the_title( $r ) ); ?></a>
							<small><?php echo esc_html( get_the_date( '', $r ) ); ?></small>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
			<?php endif; ?>

			<div class="side-box side-cta">
				<h3>Stay connected</h3>
				<p>Follow us for updates, photos and announcements.</p>
				<div class="social"><?php echo mmhs_social_links(); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
				<a class="btn" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Contact the school</a>
			</div>
		</aside>
	</div>
</section>
<?php get_footer(); ?>
