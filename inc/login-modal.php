<?php
// Login / Register modals (Juniper redirect)
if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * Base URL for the Juniper login page.
 * Override via filter `imp_juniper_login_url`.
 */
function imp_get_juniper_login_url_base() {
    $default = 'https://imperatoretravelworld.juniperbetemp.com/login/';
    return apply_filters( 'imp_juniper_login_url', $default );
}

/**
 * Base URL for the Juniper registration / agency page.
 * Override via filter `imp_juniper_register_url`.
 */
function imp_get_juniper_register_url_base() {
    $default = 'https://imperatoretravelworld.juniperbetemp.com/users/agency.aspx';
    return apply_filters( 'imp_juniper_register_url', $default );
}

/**
 * Render the modal markup in footer.
 */
function imp_render_auth_modals() {
    if ( is_admin() ) return;

    $login_base    = esc_url( imp_get_juniper_login_url_base() );
    $register_base = esc_url( imp_get_juniper_register_url_base() );

    // LOGIN MODAL
    echo '<div id="imp-login-modal" class="imp-login-modal" aria-hidden="true" data-login-base="' . $login_base . '">';
    echo '  <div class="imp-login-overlay" data-imp-login-close></div>';
    echo '  <div class="imp-login-dialog" role="dialog" aria-modal="true" aria-label="Accedi">';
    echo '    <button type="button" class="imp-login-close" data-imp-login-close aria-label="Chiudi">×</button>';
    echo '    <div class="imp-login-card">';
    echo '      <div class="imp-login-card__header">';
    echo '        <div class="imp-login-card__brand" aria-hidden="true">';
    echo '          <span class="imp-login-card__brand-mark">';
    echo '            <svg viewBox="0 0 24 24" width="18" height="18" role="img" aria-label="Sicuro"><path fill="currentColor" d="M12 1l8 4v6c0 5-3.5 9.7-8 11-4.5-1.3-8-6-8-11V5l8-4zm0 4.2L7 7.3V11c0 3.7 2.3 7.1 5 8 2.7-.9 5-4.3 5-8V7.3l-5-2.1zm0 4.3a1 1 0 011 1v4a1 1 0 11-2 0v-4a1 1 0 011-1zm0 7a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z"/></svg>';
    echo '          </span>';
    echo '          <span class="imp-login-card__brand-text">Imperatore Travel World</span>';
    echo '        </div>';
    echo '        <div class="imp-login-card__title">Accedi</div>';
    echo '        <div class="imp-login-card__subtitle">Area riservata partner</div>';
    echo '      </div>';
    echo '      <div class="imp-login-card__body">';
    echo '        <div class="imp-login-redirect">';
    echo '          <div class="imp-login-loader" aria-hidden="true"><span class="imp-login-loader__dot" aria-hidden="true"></span></div>';
    echo '          <div class="imp-login-progress" aria-hidden="true"><span></span></div>';
    echo '          <div class="imp-login-redirect__text">Stiamo aprendo l’Area Partner…</div>';
    echo '          <div class="imp-login-redirect__sub">Verrai reindirizzato al sistema sicuro di autenticazione.</div>';
    echo '          <div class="imp-login-redirect__actions">';
    echo '            <a class="imp-btn imp-btn--primary imp-login-continue" href="#" data-imp-login-continue>Continua</a>';
    echo '            <a class="imp-btn imp-btn--outline imp-login-cancel" href="#" data-imp-login-close>Annulla</a>';
    echo '          </div>';
    echo '          <div class="imp-login-redirect__hint">Se non succede nulla, clicca “Continua”.</div>';
    echo '        </div>';
    echo '      </div>';
    echo '    </div>';
    echo '  </div>';
    echo '</div>';

    // REGISTER MODAL (same look & feel)
    echo '<div id="imp-register-modal" class="imp-login-modal" aria-hidden="true" data-register-base="' . $register_base . '">';
    echo '  <div class="imp-login-overlay" data-imp-register-close></div>';
    echo '  <div class="imp-login-dialog" role="dialog" aria-modal="true" aria-label="Registrati">';
    echo '    <button type="button" class="imp-login-close" data-imp-register-close aria-label="Chiudi">×</button>';
    echo '    <div class="imp-login-card">';
    echo '      <div class="imp-login-card__header">';
    echo '        <div class="imp-login-card__brand" aria-hidden="true">';
    echo '          <span class="imp-login-card__brand-mark">';
    echo '            <svg viewBox="0 0 24 24" width="18" height="18" role="img" aria-label="Sicuro"><path fill="currentColor" d="M12 1l8 4v6c0 5-3.5 9.7-8 11-4.5-1.3-8-6-8-11V5l8-4zm0 4.2L7 7.3V11c0 3.7 2.3 7.1 5 8 2.7-.9 5-4.3 5-8V7.3l-5-2.1zm0 4.3a1 1 0 011 1v4a1 1 0 11-2 0v-4a1 1 0 011-1zm0 7a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z"/></svg>';
    echo '          </span>';
    echo '          <span class="imp-login-card__brand-text">Imperatore Travel World</span>';
    echo '        </div>';
    echo '        <div class="imp-login-card__title">Registrati</div>';
    echo '        <div class="imp-login-card__subtitle">Richiedi l’accesso partner</div>';
    echo '      </div>';
    echo '      <div class="imp-login-card__body">';
    echo '        <div class="imp-login-redirect">';
    echo '          <div class="imp-login-loader" aria-hidden="true"><span class="imp-login-loader__dot" aria-hidden="true"></span></div>';
    echo '          <div class="imp-login-progress" aria-hidden="true"><span></span></div>';
    echo '          <div class="imp-login-redirect__text">Stiamo aprendo la registrazione…</div>';
    echo '          <div class="imp-login-redirect__sub">Verrai reindirizzato al sistema sicuro di richiesta accesso.</div>';
    echo '          <div class="imp-login-redirect__actions">';
    echo '            <a class="imp-btn imp-btn--primary imp-login-continue" href="#" data-imp-register-continue>Continua</a>';
    echo '            <a class="imp-btn imp-btn--outline imp-login-cancel" href="#" data-imp-register-close>Annulla</a>';
    echo '          </div>';
    echo '          <div class="imp-login-redirect__hint">Se non succede nulla, clicca “Continua”.</div>';
    echo '        </div>';
    echo '      </div>';
    echo '    </div>';
    echo '  </div>';
    echo '</div>';
}
add_action( 'wp_footer', 'imp_render_auth_modals' );

/**
 * Shortcodes for placing buttons anywhere.
 * Usage:
 *  [imp_login_button label="Login"]
 *  [imp_register_button label="Registrati"]
 */
function imp_login_button_shortcode( $atts ) {
    $atts = shortcode_atts(
        array(
            'label' => 'Login',
            'class' => 'imp-btn imp-btn--outline',
        ),
        $atts,
        'imp_login_button'
    );
    $label = esc_html( $atts['label'] );
    $class = esc_attr( $atts['class'] );
    return '<a href="#" class="' . $class . ' imp-login-trigger" data-imp-login-trigger>' . $label . '</a>';
}
add_shortcode( 'imp_login_button', 'imp_login_button_shortcode' );

function imp_register_button_shortcode( $atts ) {
    $atts = shortcode_atts(
        array(
            'label' => 'Registrati',
            'class' => 'imp-btn imp-btn--primary',
        ),
        $atts,
        'imp_register_button'
    );
    $label = esc_html( $atts['label'] );
    $class = esc_attr( $atts['class'] );
    return '<a href="#" class="' . $class . ' imp-register-trigger" data-imp-register-trigger>' . $label . '</a>';
}
add_shortcode( 'imp_register_button', 'imp_register_button_shortcode' );
