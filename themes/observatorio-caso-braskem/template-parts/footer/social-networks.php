<?php
/**
 * Social networks block for the footer.
 *
 * Replaces the former "logo + social networks" block widget that lived in the
 * `footer_widgets` sidebar (option `widget_block`, block-11), whose heading
 * "Nos siga em nossas redes sociais" was stored in the database and therefore
 * rendered in Portuguese on every language (#87).
 *
 * The markup mirrors the original block markup so the layout is unchanged;
 * the heading is now a translatable theme string. Remove the corresponding
 * block widget from the footer sidebar when deploying this theme version.
 *
 * @package hacklabr
 */
?>
<div class="main-footer__widget">
    <div class="wp-block-columns alignwide" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
        <div class="wp-block-column" style="flex-basis:70%">
            <figure class="wp-block-image size-full">
                <img src="https://observatoriocasobraskem.org.br/wp-content/uploads/2025/04/logo-observatorio-braskem-1.svg" alt="logo observatório do caso braskem" class="wp-image-111"/>
            </figure>
        </div>

        <div class="wp-block-column is-vertically-aligned-center redes" style="flex-basis:35%">
            <h4 class="wp-block-heading siga-nas-redes has-primary-dark-color has-text-color has-link-color has-helper-font-family has-large-font-size" style="padding-right:0;padding-left:0;font-style:normal;font-weight:600">
                <?php _e( 'Follow us on our social media', 'hacklabr' ); ?>
            </h4>

            <div class="wp-block-columns are-vertically-aligned-center is-not-stacked-on-mobile redes-icons">
                <div class="wp-block-column is-vertically-aligned-center instagram" style="flex-basis:8%">
                    <figure class="wp-block-image size-full is-resized has-lightbox">
                        <a href="https://www.instagram.com/observatoriocasobraskem/">
                            <img src="https://observatoriocasobraskem.org.br/wp-content/uploads/2025/04/instagram-pos-1.svg" alt="Instagram" class="wp-image-112" style="width:23px"/>
                        </a>
                    </figure>
                </div>

                <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:8%">
                    <figure class="wp-block-image size-full is-resized has-lightbox">
                        <a href="https://www.youtube.com/@Observat%C3%B3rioCasoBraskem">
                            <img src="https://observatoriocasobraskem.org.br/wp-content/uploads/2025/04/youtube-pos-1.svg" alt="Youtube" class="wp-image-114" style="width:30px"/>
                        </a>
                    </figure>
                </div>
            </div>
        </div>
    </div>
</div>
