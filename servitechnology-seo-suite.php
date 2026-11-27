<?php
/**
 * Plugin Name: Servitechnology SEO Suite
 * Description: Optimiza el SEO técnico de tu sitio WordPress: gestiona títulos y meta descripciones por página, genera de forma automática un Sitemap XML dinámico e inyecta metadatos Open Graph y Twitter Cards.
 * Version: 1.1.0
 * Author: Christopher Rivera
 * License: GPLv2 or later
 * Text Domain: servitechnology-seo-suite
 *
 * @package Servitechnology_SEO_Suite
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

// Definir constantes del plugin
define( 'SERVITECH_SEO_PATH', plugin_dir_path( __FILE__ ) );
define( 'SERVITECH_SEO_URL', plugin_dir_url( __FILE__ ) );
define( 'SERVITECH_SEO_VERSION', '1.1.0' );

// 1. Cargar archivos requeridos
require_once SERVITECH_SEO_PATH . 'seo-helper.php';
require_once SERVITECH_SEO_PATH . 'admin-settings.php';

// 1.5. Cargar dominio de texto y traducciones personalizadas
add_action( 'plugins_loaded', 'servitech_seo_load_textdomain' );
function servitech_seo_load_textdomain() {
    load_plugin_textdomain( 'servitechnology-seo-suite', false, dirname( plugin_basename( __FILE__ ) ) . '/languages/' );
}

add_filter( 'gettext', 'servitech_seo_custom_translations', 10, 3 );
function servitech_seo_custom_translations( $translated_text, $text, $domain ) {
    if ( $domain !== 'servitechnology-seo-suite' ) {
        return $translated_text;
    }

    static $resolved_lang = null;
    if ( $resolved_lang === null ) {
        $lang = get_option( 'servitech_seo_language', 'auto' );
        if ( $lang === 'auto' ) {
            $locale = get_locale();
            $resolved_lang = ( strpos( $locale, 'es_' ) === 0 ) ? 'es' : 'en';
        } else {
            $resolved_lang = $lang;
        }
    }

    if ( $resolved_lang === 'es' ) {
        static $translations = null;
        if ( $translations === null ) {
            $dict_path = plugin_dir_path( __FILE__ ) . 'languages/translations.php';
            if ( file_exists( $dict_path ) ) {
                $dict = include $dict_path;
                $translations = isset( $dict['es'] ) ? $dict['es'] : array();
            } else {
                $translations = array();
            }
        }
        if ( isset( $translations[ $text ] ) ) {
            return $translations[ $text ];
        }
    }

    return $translated_text;
}

// 2. Encolar estilos y scripts para el selector de medios en la administración
add_action( 'admin_enqueue_scripts', 'servitech_seo_admin_enqueue_assets' );
function servitech_seo_admin_enqueue_assets( $hook ) {
    // Cargar sólo en pantallas de edición de post/página/producto o en la página de ajustes del plugin
    $allowed_screens = array( 'post.php', 'post-new.php', 'toplevel_page_servitech-seo-settings' );
    if ( in_array( $hook, $allowed_screens, true ) ) {
        wp_enqueue_media();
        
        // Estilos para el metabox de SEO
        wp_register_style( 'servitech-seo-admin-styles', false );
        wp_enqueue_style( 'servitech-seo-admin-styles' );
        
        $custom_css = '
            .servitech-seo-metabox {
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
                padding: 10px 0;
            }
            .servitech-seo-field-group {
                margin-bottom: 15px;
            }
            .servitech-seo-field-group label {
                display: block;
                font-weight: bold;
                margin-bottom: 5px;
                color: #2c3338;
            }
            .servitech-seo-field-group input[type="text"],
            .servitech-seo-field-group textarea {
                width: 100%;
                max-width: 100%;
                border-radius: 4px;
                border: 1px solid #8c8f94;
                padding: 8px;
            }
            .servitech-seo-counter {
                font-size: 11px;
                color: #64748b;
                margin-top: 4px;
                font-weight: 600;
                display: inline-block;
            }
            .servitech-seo-counter.success {
                color: #10b981;
            }
            .servitech-seo-counter.warning {
                color: #f59f00;
            }
            .servitech-seo-counter.error {
                color: #ef4444;
            }
            .servitech-seo-image-preview {
                max-width: 250px;
                max-height: 150px;
                border: 1px solid #ccc;
                border-radius: 4px;
                display: block;
                margin-top: 10px;
                background: #f1f5f9;
                object-fit: contain;
            }
        ';
        wp_add_inline_style( 'servitech-seo-admin-styles', $custom_css );
    }
}
