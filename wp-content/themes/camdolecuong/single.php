<?php
/**
 * @author LiemLe<le.buu.liem@gmail.com>
 * @copyright LiemLe
 */
?>
<?php get_header(); ?>

<main class="wp-block-group container py-8">
	<?php
	if ( have_posts() ) :
		while ( have_posts() ) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <h1 class="text-3xl font-bold mb-4 text-primary"><?php the_title(); ?></h1>
                <div class="wysiwyg prose max-w-none">
					<?php the_content(); ?>
                </div>
            </article>

		<?php endwhile;
	else : ?>
        <p>No posts found.</p>
	<?php endif; ?>
</main>

<?php get_footer(); ?>
