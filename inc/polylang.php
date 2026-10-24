<?php
/**
 * Integración con Polylang
 *
 * Hace que los textos del tema aparezcan en Idiomas → Traducciones (grupo
 * "Acemar Theme") para poder traducirlos sin tocar código:
 *  - Textos del Customizer (footer, blog).
 *  - Textos fijos de las plantillas: __(), esc_html_e()… con dominio 'acemar'.
 *
 * Los textos fijos no se registran a mano: se extraen de las plantillas del
 * frontend y se traducen con el filtro gettext, así las plantillas siguen
 * usando las funciones estándar de WordPress. Un texto nuevo en una plantilla
 * aparece solo en la pantalla de Polylang.
 *
 * Sin Polylang activo, nada de esto se ejecuta.
 *
 * @package Acemar
 */

if ( ! defined( 'ABSPATH' ) ) exit;

const ACEMAR_PLL_GROUP = 'Acemar Theme';

/**
 * Textos del Customizer traducibles: theme_mod => valor por defecto.
 * Los defaults deben coincidir con los de las plantillas.
 *
 * @return array
 */
function acemar_pll_theme_mods() {
    return [
        'acemar_footer_siguenos_text' => __( 'Síguenos', 'acemar' ),
        'acemar_footer_copyright'     => '© ' . date( 'Y' ) . ' Acemar. Todos los derechos reservados.',
        'acemar_footer_col1_title'    => __( 'Acemar', 'acemar' ),
        'acemar_footer_col2_title'    => __( 'Información Legal', 'acemar' ),
        'acemar_footer_col3_title'    => __( 'Centro de Descargas', 'acemar' ),
        'blog_hero_title'             => 'BLOG',
        'blog_load_more_text'         => 'Ver más',
    ];
}

/**
 * Plantillas del frontend de donde se extraen los textos fijos.
 * inc/ queda fuera: son textos del admin (Customizer, ACF, CPTs).
 *
 * @return string[]
 */
function acemar_pll_template_files() {
    $dir = get_template_directory();
    return array_merge(
        glob( $dir . '/*.php' ) ?: [],
        glob( $dir . '/template-parts/*.php' ) ?: [],
        glob( $dir . '/template-parts/*/*.php' ) ?: []
    );
}

/**
 * Extrae los textos de __(), _e(), esc_html__(), esc_html_e(), esc_attr__()
 * y esc_attr_e() con el dominio indicado.
 *
 * @param string[] $files
 * @param string   $domain
 * @return string[]
 */
function acemar_pll_extract_strings( array $files, $domain ) {
    $pattern = '/\b(?:__|_e|esc_html__|esc_html_e|esc_attr__|esc_attr_e)\(\s*\'((?:[^\'\\\\]|\\\\.)*)\'\s*,\s*\'' . preg_quote( $domain, '/' ) . '\'\s*\)/';
    $strings = [];
    foreach ( $files as $file ) {
        if ( preg_match_all( $pattern, (string) file_get_contents( $file ), $matches ) ) {
            foreach ( $matches[1] as $string ) {
                $strings[] = stripcslashes( $string );
            }
        }
    }
    return array_values( array_unique( $strings ) );
}

// ============================================================
// Registro en Idiomas → Traducciones (solo admin)
// ============================================================
add_action( 'admin_init', 'acemar_pll_register_strings' );
function acemar_pll_register_strings() {
    if ( ! function_exists( 'pll_register_string' ) ) {
        return;
    }

    foreach ( acemar_pll_theme_mods() as $mod => $default ) {
        $value = get_theme_mod( $mod, $default );
        if ( $value ) {
            pll_register_string( $mod, $value, ACEMAR_PLL_GROUP, 'acemar_footer_copyright' === $mod );
        }
    }

    foreach ( acemar_pll_extract_strings( acemar_pll_template_files(), 'acemar' ) as $string ) {
        pll_register_string( $string, $string, ACEMAR_PLL_GROUP );
    }
}

// ============================================================
// Traducción en el frontend
// ============================================================
add_action( 'after_setup_theme', 'acemar_pll_add_frontend_filters' );
function acemar_pll_add_frontend_filters() {
    if ( ! function_exists( 'pll__' ) || ( is_admin() && ! wp_doing_ajax() ) ) {
        return;
    }

    // Textos fijos: el original en español es la clave en Polylang.
    add_filter( 'gettext_acemar', function ( $translation, $text ) {
        return pll__( $text );
    }, 10, 2 );

    foreach ( array_keys( acemar_pll_theme_mods() ) as $mod ) {
        add_filter( "theme_mod_{$mod}", 'pll__' );
    }
}
