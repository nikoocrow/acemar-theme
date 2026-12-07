<?php
/**
 * Top Menu - Acemar Theme
 * Menú superior: links visibles en desktop, hamburguesa en mobile/tablet
 *
 * @package Acemar
 * @author GetReady
 */

$header_style  = get_field('estilo_de_header');
$top_bar_class = 'top-bar';

if ( $header_style === 'transparent' ) {
    $top_bar_class .= ' top-bar--transparent';
}

// La barra no tiene color propio: es transparente y lo único que puede
// oscurecerla es este overlay negro. Ajuste GLOBAL del tema, igual para todas
// las páginas: Apariencia → Personalizar → Top Bar (inc/theme-options.php).
// En reposo el default es 0 = transparente; al hacer scroll, 92 = casi negro.
$overlay        = acemar_topbar_overlay_value( 'acemar_topbar_overlay', 0 );
$overlay_scroll = acemar_topbar_overlay_value( 'acemar_topbar_overlay_scroll', 92 );

// Idiomas de Polylang para el toggle ES | EN (vacío si el plugin no está activo)
$languages = function_exists( 'pll_the_languages' ) ? pll_the_languages( array( 'raw' => 1 ) ) : array();
?>

<div id="top-bar" class="<?php echo esc_attr( $top_bar_class ); ?>" style="--top-bar-overlay: <?php echo esc_attr( $overlay ); ?>; --top-bar-overlay-scroll: <?php echo esc_attr( $overlay_scroll ); ?>;">
    <?php if ( count( $languages ) > 1 ) : ?>
    <!-- Toggle de idioma — siempre visible en la esquina izquierda, fuera del menú -->
    <nav class="top-bar__lang" aria-label="<?php esc_attr_e('Idioma', 'acemar'); ?>">
        <?php foreach ( $languages as $lang ) : ?>
            <?php if ( $lang['current_lang'] ) : ?>
                <span class="top-bar__lang-item is-current" lang="<?php echo esc_attr( $lang['locale'] ); ?>" aria-current="true"><?php echo esc_html( $lang['slug'] ); ?></span>
            <?php else : ?>
                <a class="top-bar__lang-item" href="<?php echo esc_url( $lang['url'] ); ?>" hreflang="<?php echo esc_attr( $lang['locale'] ); ?>" lang="<?php echo esc_attr( $lang['locale'] ); ?>" aria-label="<?php echo esc_attr( $lang['name'] ); ?>"><?php echo esc_html( $lang['slug'] ); ?></a>
            <?php endif; ?>
        <?php endforeach; ?>
    </nav>
    <?php endif; ?>

    <!-- Trigger hamburguesa — solo mobile/tablet (≤ $breakpoint-nav); en desktop los links van siempre visibles -->
    <button class="top-bar__trigger" id="top-bar-trigger" aria-expanded="false" aria-controls="top-bar-nav" aria-label="<?php esc_attr_e('Abrir menú informativo', 'acemar'); ?>">
        <span class="top-bar__icon-wrap">
            <!-- Ícono hamburguesa -->
            <svg class="icon-menu" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="26" height="26" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
            </svg>
            <!-- Ícono X -->
            <svg class="icon-close" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="26" height="26" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </span>
    </button>

    <!-- Nav: links siempre visibles en desktop; overlay a pantalla completa en mobile/tablet -->
    <nav id="top-bar-nav" class="top-bar__nav" aria-label="<?php esc_attr_e('Menú informativo', 'acemar'); ?>">
        <?php
        wp_nav_menu(array(
            'theme_location' => 'top_bar',
            'menu_id'        => 'top-bar-menu',
            'container'      => false,
            'fallback_cb'    => false,
        ));
        ?>
    </nav>
</div>