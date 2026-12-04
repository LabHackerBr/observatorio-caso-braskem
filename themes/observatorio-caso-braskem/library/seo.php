<?php

namespace hacklabr;

/**
 * SEO (Yoast): título do <head> do archive do CPT `mapa`.
 *
 * O título do archive vem do template salvo no banco
 * (wpseo_titles['title-ptarchive-mapa'] = 'Arquivo %%pt_plural%% %%page%% %%sep%%
 * %%sitename%%'), em que o label %%pt_plural%% do CPT não é traduzido pelo WPML:
 * em inglês/espanhol o Yoast entrega "Mapas Archive" (ordem ainda invertida pelo
 * string translation do template). Aqui substituímos o trecho referente ao
 * archive pelo título localizado no textdomain do tema (`hacklabr`), preservando
 * o sufixo (%%sep%% %%sitename%%) e a paginação (%%page%%) gerados pelo Yoast.
 *
 * Escopo: apenas o CPT `mapa` (archive `/mapas/`, `/en/mapas/`, `/es/mapas/`).
 * O CPT `map` (`/maps/`) fica para follow-up.
 */

add_filter( 'wpseo_title', 'hacklabr\mapa_archive_seo_title', 10, 2 );

function mapa_archive_seo_title( $title, $presentation = null ) {
    if ( ! \is_post_type_archive( 'mapa' ) ) {
        return $title;
    }

    $archive_title = \__( 'Arquivo Mapas', 'hacklabr' );

    // $title gerado pelo Yoast: "<label do archive>[ Page N of M] <sep> <sitename>".
    // Capturamos a paginação e o sufixo tal como renderizados, para não
    // endurecer separador/sufixo de site neste filtro.
    if ( 1 === \preg_match( '/(?<page>\s*Page\s+\d+(?:\s+of\s+\d+)?\s*)?(?<suffix>\s*[-–—·|•]\s*.+)$/u', (string) $title, $m ) ) {
        return $archive_title . ( $m['page'] ?? '' ) . $m['suffix'];
    }

    // Fallback: composição manual do sufixo padrão.
    return $archive_title . ' - ' . \get_bloginfo( 'name' );
}
