<?php get_header(); the_post(); ?>

<div class="custom-storymap-header"><h2><?php the_title(); ?></h2></div>

<?php get_template_part('template-parts/share-links'); // rail desktop (estilo global) ?>

<div class="content">
    <h1 class="sr-only"><?php the_title(); ?></h1>
    <?php the_content(); ?>
</div>

<div class="share-links-post-content"><?php get_template_part('template-parts/share-links'); ?></div>

<?php get_footer();
