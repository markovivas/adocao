<?php

defined( 'ABSPATH' ) || exit;

class AdocaoPets_Assets {

    public static function init() {
        add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_frontend' ) );
        add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_admin' ) );
    }

    public static function enqueue_frontend() {
        wp_enqueue_style(
            'adocao-pets',
            ADOCAO_PETS_URL . 'public/css/adocao-pets.css',
            array(),
            ADOCAO_PETS_VERSION
        );

        wp_enqueue_style(
            'font-awesome',
            'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
            array(),
            '6.5.1'
        );

        wp_enqueue_script(
            'adocao-pets',
            ADOCAO_PETS_URL . 'public/js/adocao-pets.js',
            array( 'jquery' ),
            ADOCAO_PETS_VERSION,
            true
        );

        wp_localize_script( 'adocao-pets', 'adocaoPetsAjax', array(
            'ajaxurl'  => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'adocao_pets_nonce' ),
            'ajax_loader' => ADOCAO_PETS_URL . 'public/images/spinner.svg',
        ) );

        $primary_color   = AdocaoPets_Settings::get( 'primary_color', '#4CAF50' );
        $secondary_color = AdocaoPets_Settings::get( 'secondary_color', '#2196F3' );

        wp_add_inline_style( 'adocao-pets', "
            :root {
                --adocao-primary: {$primary_color};
                --adocao-secondary: {$secondary_color};
            }
        " );
    }

    public static function enqueue_admin( $hook ) {
        if ( 'pet' === get_post_type() || false !== strpos( $hook, 'adocao-pets' ) ) {
            wp_enqueue_style(
                'adocao-pets-admin',
                ADOCAO_PETS_URL . 'public/css/adocao-pets.css',
                array(),
                ADOCAO_PETS_VERSION
            );

            wp_add_inline_style( 'adocao-pets-admin', "
                .adocao-status {
                    display: inline-block;
                    padding: 3px 10px;
                    border-radius: 12px;
                    font-size: 12px;
                    font-weight: 600;
                }
                .adocao-status--disponivel {
                    background: #E8F5E9;
                    color: #2E7D32;
                }
                .adocao-status--em_processo {
                    background: #FFF3E0;
                    color: #E65100;
                }
                .adocao-status--adotado {
                    background: #E3F2FD;
                    color: #1565C0;
                }
                .column-photo img {
                    border-radius: 50%;
                    width: 40px;
                    height: 40px;
                    object-fit: cover;
                }
                .adocao-dashboard__subtitle {
                    font-size: 14px;
                    color: #646970;
                    margin-top: -8px;
                    margin-bottom: 24px;
                }
                .adocao-stats-grid {
                    display: grid;
                    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                    gap: 16px;
                    margin-bottom: 32px;
                }
                .adocao-stat-card {
                    display: flex;
                    align-items: center;
                    gap: 16px;
                    padding: 20px;
                    background: #fff;
                    border-radius: 8px;
                    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
                    border-left: 4px solid #ddd;
                }
                .adocao-stat-card--total { border-left-color: #607D8B; }
                .adocao-stat-card--disponivel { border-left-color: #4CAF50; }
                .adocao-stat-card--processo { border-left-color: #FF9800; }
                .adocao-stat-card--adotado { border-left-color: #2196F3; }
                .adocao-stat-card__icon .dashicons {
                    font-size: 36px;
                    width: 36px;
                    height: 36px;
                    color: #646970;
                }
                .adocao-stat-card--total .adocao-stat-card__icon .dashicons { color: #607D8B; }
                .adocao-stat-card--disponivel .adocao-stat-card__icon .dashicons { color: #4CAF50; }
                .adocao-stat-card--processo .adocao-stat-card__icon .dashicons { color: #FF9800; }
                .adocao-stat-card--adotado .adocao-stat-card__icon .dashicons { color: #2196F3; }
                .adocao-stat-card__body {
                    display: flex;
                    flex-direction: column;
                }
                .adocao-stat-card__number {
                    font-size: 28px;
                    font-weight: 700;
                    line-height: 1.2;
                    color: #1d2327;
                }
                .adocao-stat-card__label {
                    font-size: 13px;
                    color: #646970;
                }
                .adocao-dashboard__bottom {
                    display: grid;
                    grid-template-columns: 2fr 1fr;
                    gap: 24px;
                }
                .adocao-dashboard__section h2 {
                    font-size: 18px;
                    margin-top: 0;
                }
                .adocao-dashboard__section .button {
                    margin-top: 16px;
                }
                .adocao-quick-links {
                    list-style: none;
                    padding: 0;
                    margin: 0;
                }
                .adocao-quick-links li {
                    margin-bottom: 8px;
                }
                .adocao-quick-link {
                    display: flex;
                    align-items: center;
                    gap: 8px;
                    padding: 10px 14px;
                    background: #fff;
                    border-radius: 6px;
                    text-decoration: none;
                    color: #1d2327;
                    box-shadow: 0 1px 2px rgba(0,0,0,0.06);
                    transition: all 0.2s;
                }
                .adocao-quick-link:hover {
                    background: #f0f0f1;
                    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
                }
                .adocao-quick-link .dashicons {
                    color: #2271b1;
                }
                @media (max-width: 782px) {
                    .adocao-dashboard__bottom {
                        grid-template-columns: 1fr;
                    }
                }
                .adocao-meta-grid {
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 16px;
                }
                .adocao-meta-field--full {
                    grid-column: 1 / -1;
                }
                .adocao-meta-field label {
                    display: block;
                    font-weight: 600;
                    margin-bottom: 4px;
                    color: #1d2327;
                }
                .adocao-meta-field input:not([type='radio']),
                .adocao-meta-field select {
                    width: 100%;
                    padding: 6px 10px;
                    border: 1px solid #8c8f94;
                    border-radius: 4px;
                    line-height: 1.5;
                }
                .adocao-meta-field input:focus,
                .adocao-meta-field select:focus {
                    border-color: #2271b1;
                    box-shadow: 0 0 0 1px #2271b1;
                    outline: 2px solid transparent;
                }
                .adocao-meta-status-group {
                    display: flex;
                    gap: 12px;
                    flex-wrap: wrap;
                }
                .adocao-meta-status-option {
                    flex: 1;
                    min-width: 140px;
                    cursor: pointer;
                }
                .adocao-meta-status-option input {
                    position: absolute;
                    opacity: 0;
                    pointer-events: none;
                }
                .adocao-meta-status-label {
                    display: flex;
                    align-items: center;
                    gap: 8px;
                    padding: 12px 16px;
                    border: 2px solid #ddd;
                    border-radius: 8px;
                    background: #f6f7f7;
                    transition: all 0.2s;
                    font-weight: 600;
                }
                .adocao-meta-status-option input:checked + .adocao-meta-status-label {
                    border-color: #2271b1;
                    box-shadow: 0 0 0 1px #2271b1;
                }
                .adocao-meta-status-option--disponivel .adocao-meta-status-label .dashicons { color: #4CAF50; }
                .adocao-meta-status-option--processo .adocao-meta-status-label .dashicons { color: #FF9800; }
                .adocao-meta-status-option--adotado .adocao-meta-status-label .dashicons { color: #2196F3; }
                .adocao-meta-status-option input:checked + .adocao-meta-status-label {
                    border-color: currentColor;
                }
                .adocao-meta-status-option--disponivel input:checked + .adocao-meta-status-label {
                    border-color: #4CAF50;
                    background: #E8F5E9;
                }
                .adocao-meta-status-option--processo input:checked + .adocao-meta-status-label {
                    border-color: #FF9800;
                    background: #FFF3E0;
                }
                .adocao-meta-status-option--adotado input:checked + .adocao-meta-status-label {
                    border-color: #2196F3;
                    background: #E3F2FD;
                }
                @media (max-width: 782px) {
                    .adocao-meta-grid {
                        grid-template-columns: 1fr;
                    }
                    .adocao-meta-status-group {
                        flex-direction: column;
                    }
                }
            " );
        }
    }
}
