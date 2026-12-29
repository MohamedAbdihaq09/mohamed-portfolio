<?php get_header(); ?>
<main class="band"><div class="page-body"><p><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Til forsiden</a></p>
<?php while ( have_posts() ) : the_post(); ?><article><h2><?php the_title(); ?></h2><?php the_content(); ?></article><?php endwhile; ?>
</div></main>
<?php get_footer(); ?>
