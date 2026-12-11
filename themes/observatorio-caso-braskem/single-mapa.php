<?php get_header(); the_post(); ?>

<div class="custom-storymap-header"><h2><?php the_title(); ?></h2></div>

<div class="content">
    <h1 class="sr-only"><?php the_title(); ?></h1>
    <?php the_content(); ?>
</div>

<div class="share-links-post-content">
    <?php echo do_shortcode('[addtoany]'); ?>
</div>

<?php get_footer();
