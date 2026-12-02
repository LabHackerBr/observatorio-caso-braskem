<?php get_header(); ?>

<div class="archive-title">
    <h1 class="sr-only"></h1>
    <h1 class="container container--wide">
        <img src="<?php echo get_stylesheet_directory_uri() ?>/assets/images/exclamation-point.png" alt="exclamation-point" class="exclamation-icon">

        <?php
        if (is_post_type_archive('mapa')) {
            _e('Maps', 'hacklabr');
        }
        ?>
    </h1>
</div>

<div class="container container--wide">



    <div class="post-grid-filters">
        <main class="posts-grid__content">
            <?php
            $paged = get_query_var('paged') ? get_query_var('paged') : 1;
            $featured_id = null;

            $args_posts = [
                'post_type'           => 'mapa',
                'posts_per_page'      => 9,
                'paged'               => $paged,
                'post__not_in'        => $featured_id ? [$featured_id] : [],
                'ignore_sticky_posts' => true,
            ];

            $posts_query = new WP_Query($args_posts);
            if ($posts_query->have_posts()) :
                while ($posts_query->have_posts()) : $posts_query->the_post();
                    get_template_part('template-parts/post-card', 'cover');
                endwhile;
            else :
                echo '<p>' . __('Nenhum post encontrado.', 'escola-de-dados') . '</p>';
            endif;
            ?>
        </main>


    </div>

    <?php
    the_posts_pagination([
        'prev_text' => hacklabr_pagination_arrow( 'previous' ),
        'next_text' => hacklabr_pagination_arrow( 'next' ),
    ]);
    ?>


</div><!-- /.container -->

<?php get_footer(); ?>
