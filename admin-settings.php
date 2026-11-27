<?php
/**
 * Interfaz administrativa y gestión de ajustes para el plugin de SEO.
 *
 * @package Servitechnology_SEO_Suite
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

// 1. Agregar el menú lateral de nivel superior en la administración
add_action( 'admin_menu', 'servitech_seo_register_admin_menu' );
function servitech_seo_register_admin_menu() {
    add_menu_page(
        'Servitech SEO Suite',
        'Servitech SEO',
        'manage_options',
        'servitech-seo-settings',
        'servitech_seo_render_settings_page',
        'dashicons-welcome-view-site',
        81
    );
}

// 2. Registrar ajustes globales con sanitizadores estrictos
add_action( 'admin_init', 'servitech_seo_register_settings' );
function servitech_seo_register_settings() {
    register_setting( 'servitech_seo_options_group', 'servitech_seo_home_title', 'sanitize_text_field' );
    register_setting( 'servitech_seo_options_group', 'servitech_seo_home_desc', 'sanitize_textarea_field' );
    register_setting( 'servitech_seo_options_group', 'servitech_seo_og_fallback', 'esc_url_raw' );
    register_setting( 'servitech_seo_options_group', 'servitech_seo_sitemap_enabled', 'servitech_seo_sanitize_checkbox' );
    register_setting( 'servitech_seo_options_group', 'servitech_seo_language', 'servitech_seo_sanitize_language' );
}

function servitech_seo_sanitize_checkbox( $value ) {
    return ( 'yes' === $value ) ? 'yes' : 'no';
}

function servitech_seo_sanitize_language( $value ) {
    return in_array( $value, array( 'auto', 'es', 'en' ), true ) ? $value : 'auto';
}

// 3. Renderizado de la página administrativa
function servitech_seo_render_settings_page() {
    // Comprobaciones de diagnóstico SEO
    $blog_public     = get_option( 'blog_public' ) === '1';
    $home_title      = get_option( 'servitech_seo_home_title' );
    $home_desc       = get_option( 'servitech_seo_home_desc' );
    $og_fallback     = get_option( 'servitech_seo_og_fallback' );
    $sitemap_enabled = get_option( 'servitech_seo_sitemap_enabled', 'yes' );
    $language        = get_option( 'servitech_seo_language', 'auto' );

    $diagnostics_passed = 0;
    if ( $blog_public ) $diagnostics_passed++;
    if ( ! empty( $home_title ) ) $diagnostics_passed++;
    if ( ! empty( $home_desc ) ) $diagnostics_passed++;
    if ( 'yes' === $sitemap_enabled ) $diagnostics_passed++;
    
    $score_class = 'score-low';
    if ( $diagnostics_passed >= 3 ) {
        $score_class = 'score-high';
    } elseif ( $diagnostics_passed >= 2 ) {
        $score_class = 'score-medium';
    }

    ?>
    <div class="wrap servitech-seo-wrap">
        <h1 class="wp-heading-inline">Servitechnology SEO Suite</h1>
        <hr class="wp-header-end">

        <!-- Distribución en dos columnas -->
        <div class="servitech-layout-container">
            
            <!-- Columna Principal -->
            <div class="servitech-main-content">
                
                <!-- 1. Panel de Diagnóstico -->
                <div class="servitech-card status-card <?php echo $score_class; ?>">
                    <div class="status-header">
                        <h3><?php esc_html_e( 'Site SEO Health', 'servitechnology-seo-suite' ); ?></h3>
                        <span class="badge"><?php echo esc_html( $diagnostics_passed ); ?> / 4 <?php esc_html_e( 'Diagnostics Passed', 'servitechnology-seo-suite' ); ?></span>
                    </div>
                    <div class="status-grid">
                        <div class="status-item">
                            <strong><?php esc_html_e( 'Site Visibility:', 'servitechnology-seo-suite' ); ?></strong> 
                            <span><?php echo $blog_public ? esc_html__( 'Indexable by Search Engines 🟢', 'servitechnology-seo-suite' ) : esc_html__( 'Blocked (Reading Settings) 🔴', 'servitechnology-seo-suite' ); ?></span>
                        </div>
                        <div class="status-item">
                            <strong><?php esc_html_e( 'Home Title:', 'servitechnology-seo-suite' ); ?></strong> 
                            <span><?php echo ! empty( $home_title ) ? esc_html__( 'Configured 🟢', 'servitechnology-seo-suite' ) : esc_html__( 'Not configured 🔴', 'servitechnology-seo-suite' ); ?></span>
                        </div>
                        <div class="status-item">
                            <strong><?php esc_html_e( 'Home Meta Description:', 'servitechnology-seo-suite' ); ?></strong> 
                            <span><?php echo ! empty( $home_desc ) ? esc_html__( 'Configured 🟢', 'servitechnology-seo-suite' ) : esc_html__( 'Not configured 🔴', 'servitechnology-seo-suite' ); ?></span>
                        </div>
                        <div class="status-item">
                            <strong><?php esc_html_e( 'XML Sitemap:', 'servitechnology-seo-suite' ); ?></strong> 
                            <span><?php echo 'yes' === $sitemap_enabled ? esc_html__( 'Active and Ready 🟢', 'servitechnology-seo-suite' ) : esc_html__( 'Disabled 🔴', 'servitechnology-seo-suite' ); ?></span>
                        </div>
                    </div>
                    
                    <?php if ( ! $blog_public ) : ?>
                        <div class="alert-warning">
                            <strong>⚠️ <?php esc_html_e( 'INDEXING WARNING:', 'servitechnology-seo-suite' ); ?></strong> <?php esc_html_e( 'Your WordPress site is set to "Discourage search engines from indexing this site". Google will not save your website in its index. You can change this in', 'servitechnology-seo-suite' ); ?> <strong><?php esc_html_e( 'Settings -> Reading', 'servitechnology-seo-suite' ); ?></strong>.
                        </div>
                    <?php endif; ?>
                </div>

                <!-- 2. Menú de Pestañas -->
                <h2 class="nav-tab-wrapper">
                    <a href="#tab-home" class="nav-tab nav-tab-active" onclick="switchTab(event, 'tab-home')"><?php esc_html_e( 'Home SEO', 'servitechnology-seo-suite' ); ?></a>
                    <a href="#tab-social" class="nav-tab" onclick="switchTab(event, 'tab-social')"><?php esc_html_e( 'Social Media', 'servitechnology-seo-suite' ); ?></a>
                    <a href="#tab-sitemap" class="nav-tab" onclick="switchTab(event, 'tab-sitemap')"><?php esc_html_e( 'XML Sitemap', 'servitechnology-seo-suite' ); ?></a>
                </h2>

                <form method="post" action="options.php">
                    <?php settings_fields( 'servitech_seo_options_group' ); ?>

                    <!-- Pestaña 1: SEO de Portada -->
                    <div id="tab-home" class="tab-content" style="display: block;">
                        <div class="servitech-card">
                            <h3><?php esc_html_e( 'Home Page Metadata', 'servitechnology-seo-suite' ); ?></h3>
                            <p class="description"><?php esc_html_e( 'Define the main metadata for the home page of your website.', 'servitechnology-seo-suite' ); ?></p>
                            
                            <table class="form-table">
                                <tr valign="top">
                                    <th scope="row"><?php esc_html_e( 'Home SEO Title', 'servitechnology-seo-suite' ); ?></th>
                                    <td>
                                        <input type="text" name="servitech_seo_home_title" id="seo_home_title" value="<?php echo esc_attr( $home_title ); ?>" class="large-text" placeholder="<?php bloginfo('name'); ?>" />
                                        <span id="seo-home-title-counter" class="seo-counter">0 / 60</span>
                                        <p class="description"><?php esc_html_e( 'The title that will appear in search engines and in the browser tab (Recommended max: 60 characters).', 'servitechnology-seo-suite' ); ?></p>
                                    </td>
                                </tr>
                                <tr valign="top">
                                    <th scope="row"><?php esc_html_e( 'Home Meta Description', 'servitechnology-seo-suite' ); ?></th>
                                    <td>
                                        <textarea name="servitech_seo_home_desc" id="seo_home_desc" rows="4" class="large-text" placeholder="<?php bloginfo('description'); ?>"><?php echo esc_textarea( $home_desc ); ?></textarea>
                                        <span id="seo-home-desc-counter" class="seo-counter">0 / 160</span>
                                        <p class="description"><?php esc_html_e( 'A brief description of what your website offers (Recommended: 120 to 160 characters).', 'servitechnology-seo-suite' ); ?></p>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Pestaña 2: Redes Sociales -->
                    <div id="tab-social" class="tab-content" style="display: none;">
                        <div class="servitech-card">
                            <h3><?php esc_html_e( 'Default Social Media Image', 'servitechnology-seo-suite' ); ?></h3>
                            <p class="description"><?php esc_html_e( 'This image will be used as a fallback on Facebook, LinkedIn, or Twitter if you share a URL that does not have an assigned featured image.', 'servitechnology-seo-suite' ); ?></p>
                            
                            <table class="form-table">
                                <tr valign="top">
                                    <th scope="row"><?php esc_html_e( 'Social Fallback Image', 'servitechnology-seo-suite' ); ?></th>
                                    <td>
                                        <div style="display: flex; flex-direction: column; gap: 10px; align-items: flex-start;">
                                            <input type="hidden" name="servitech_seo_og_fallback" id="servitech_seo_og_fallback" value="<?php echo esc_url( $og_fallback ); ?>" />
                                            
                                            <div style="display: flex; gap: 10px;">
                                                <button type="button" class="button" id="seo_select_image_btn"><?php esc_html_e( 'Select Image', 'servitechnology-seo-suite' ); ?></button>
                                                <button type="button" class="button" id="seo_clear_image_btn" style="color: #ef4444; border-color: #fca5a5; <?php echo empty( $og_fallback ) ? 'display: none;' : ''; ?>"><?php esc_html_e( 'Remove Image', 'servitechnology-seo-suite' ); ?></button>
                                            </div>
                                            
                                            <img id="seo_image_preview" src="<?php echo esc_url( $og_fallback ); ?>" style="max-width: 300px; max-height: 180px; border: 1px solid #ccd0d4; border-radius: 6px; background: #f1f5f9; object-fit: contain; <?php echo empty( $og_fallback ) ? 'display: none;' : ''; ?>" />
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Pestaña 3: Sitemap XML -->
                    <div id="tab-sitemap" class="tab-content" style="display: none;">
                        <div class="servitech-card">
                            <h3><?php esc_html_e( 'XML Sitemap', 'servitechnology-seo-suite' ); ?></h3>
                            <p class="description"><?php esc_html_e( 'The dynamic XML Sitemap helps search engines like Google index all the pages of your website efficiently.', 'servitechnology-seo-suite' ); ?></p>
                            
                            <table class="form-table">
                                <tr valign="top">
                                    <th scope="row"><?php esc_html_e( 'Enable XML Sitemap', 'servitechnology-seo-suite' ); ?></th>
                                    <td>
                                        <label>
                                            <input type="checkbox" name="servitech_seo_sitemap_enabled" value="yes" <?php checked( $sitemap_enabled, 'yes' ); ?> />
                                            <?php esc_html_e( 'Enable dynamic generation of sitemap.xml on your site.', 'servitechnology-seo-suite' ); ?>
                                        </label>
                                    </td>
                                </tr>
                                <?php if ( 'yes' === $sitemap_enabled ) : ?>
                                    <tr valign="top">
                                        <th scope="row"><?php esc_html_e( 'Sitemap URL', 'servitechnology-seo-suite' ); ?></th>
                                        <td>
                                            <a href="<?php echo esc_url( home_url( '/sitemap.xml' ) ); ?>" target="_blank" class="button button-secondary" style="display: inline-flex; align-items: center; gap: 5px;">
                                                <span class="dashicons dashicons-external" style="font-size: 16px; width: 16px; height: 16px; margin-top: 3px;"></span> 
                                                <?php esc_html_e( 'View Active XML Sitemap ↗', 'servitechnology-seo-suite' ); ?>
                                            </a>
                                            <p class="description"><?php esc_html_e( 'You can copy this link and send it to your Google Search Console to optimize indexing.', 'servitechnology-seo-suite' ); ?></p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </table>
                        </div>
                    </div>

                    <div class="servitech-card" style="margin-top: 20px;">
                        <h3><?php esc_html_e( 'Plugin Language', 'servitechnology-seo-suite' ); ?></h3>
                        <table class="form-table">
                            <tr valign="top">
                                <th scope="row"><?php esc_html_e( 'Select Language', 'servitechnology-seo-suite' ); ?></th>
                                <td>
                                    <select name="servitech_seo_language">
                                        <option value="auto" <?php selected( $language, 'auto' ); ?>><?php esc_html_e( 'Auto (Site Default)', 'servitechnology-seo-suite' ); ?></option>
                                        <option value="es" <?php selected( $language, 'es' ); ?>>Español</option>
                                        <option value="en" <?php selected( $language, 'en' ); ?>>English</option>
                                    </select>
                                    <p class="description"><?php esc_html_e( 'Force the plugin UI to display in English or Spanish.', 'servitechnology-seo-suite' ); ?></p>
                                </td>
                            </tr>
                        </table>
                    </div>

                    <div style="margin-top: 20px;">
                        <?php submit_button( __('Save SEO Settings', 'servitechnology-seo-suite'), 'primary button-large' ); ?>
                    </div>
                </form>
            </div>

            <!-- Barra Lateral con la Tarjeta del Desarrollador -->
            <div class="servitech-sidebar">
                <div class="servitech-card dev-card">
                    <div class="dev-header">
                        <div class="dev-avatar">CR</div>
                        <div class="dev-titles">
                            <h3>Christopher Rivera</h3>
                            <span class="dev-company">Servitechnology</span>
                        </div>
                    </div>
                    
                    <p class="dev-bio">
                        Desarrollador de software especializado en la creación de soluciones a medida, integraciones avanzadas de WooCommerce y optimización de rendimiento web.
                    </p>
                    
                    <hr class="dev-divider">
                    
                    <div class="dev-links">
                        <a href="https://www.servitechnology.cl/" target="_blank" rel="noopener noreferrer" class="dev-link-btn portfolio-btn">
                            <span class="dashicons dashicons-admin-links"></span> Mi Portafolio
                        </a>
                        <a href="https://www.linkedin.com/in/christopher-rivera-a07107260/" target="_blank" rel="noopener noreferrer" class="dev-link-btn linkedin-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg> Perfil de LinkedIn
                        </a>
                        <a href="https://github.com/ChristopherRivera" target="_blank" rel="noopener noreferrer" class="dev-link-btn github-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.332-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg> Perfil de GitHub
                        </a>
                        <a href="mailto:cris.orwen@gmail.com" class="dev-link-btn email-btn">
                            <span class="dashicons dashicons-email"></span> Correo de Contacto
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Estilos de Ajustes -->
    <style>
        .servitech-seo-wrap {
            max-width: 1200px;
            margin-top: 20px;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }
        .servitech-layout-container {
            display: flex;
            flex-direction: column;
            gap: 20px;
            margin-top: 20px;
        }
        .servitech-main-content {
            flex: 3;
        }
        .servitech-sidebar {
            flex: 1;
            min-width: 300px;
        }
        @media (min-width: 960px) {
            .servitech-layout-container {
                flex-direction: row;
            }
        }
        .servitech-card {
            background: #fff;
            border: 1px solid #ccd0d4;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            padding: 24px;
            margin-bottom: 24px;
        }
        .status-card {
            border-left: 5px solid #10b981;
        }
        .status-card.score-medium {
            border-left: 5px solid #f59f00;
        }
        .status-card.score-low {
            border-left: 5px solid #ef4444;
        }
        
        .status-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        .status-header h3 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
        }
        .status-header .badge {
            background: #e6fcf5;
            color: #0ca678;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 4px 8px;
            border-radius: 6px;
        }
        .status-card.score-medium .status-header .badge {
            background: #fff9db;
            color: #f08c00;
        }
        .status-card.score-low .status-header .badge {
            background: #fff5f5;
            color: #f03e3e;
        }
        .status-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 15px;
        }
        .status-item {
            font-size: 13px;
        }
        .alert-warning {
            background: #fff9db;
            border-left: 4px solid #f59f00;
            padding: 12px 16px;
            margin-top: 15px;
            border-radius: 4px;
            font-size: 13px;
            line-height: 1.5;
            color: #664d03;
        }
        
        .nav-tab-wrapper {
            margin-bottom: 20px;
            border-bottom: 1px solid #ccd0d4;
        }
        .tab-content {
            animation: fadeIn 0.3s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(5px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .seo-counter {
            font-size: 11px;
            color: #64748b;
            font-weight: bold;
            margin-top: 4px;
            display: inline-block;
        }
        .seo-counter.success { color: #10b981; }
        .seo-counter.warning { color: #f59f00; }
        .seo-counter.error { color: #ef4444; }

        /* Estilo tarjeta desarrollador */
        .dev-card {
            border-top: 4px solid #10b981;
            background: #fafafa;
        }
        .dev-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }
        .dev-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #10b981;
            color: #fff;
            font-weight: 900;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(16, 185, 129, 0.2);
        }
        .dev-titles h3 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            color: #1e293b;
        }
        .dev-company {
            font-size: 12px;
            color: #10b981;
            font-weight: 600;
        }
        .dev-bio {
            font-size: 13px;
            color: #475569;
            line-height: 1.5;
            margin-bottom: 15px;
        }
        .dev-divider {
            border: 0;
            height: 1px;
            background: #e2e8f0;
            margin: 15px 0;
        }
        .dev-links {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .dev-link-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }
        .dev-link-btn span, .dev-link-btn svg {
            font-size: 18px;
            width: 18px;
            height: 18px;
        }
        .portfolio-btn { background: #10b981; color: #fff !important; }
        .portfolio-btn:hover { background: #059669; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3); }
        
        .linkedin-btn { background: #0077b5; color: #fff !important; }
        .linkedin-btn:hover { background: #005f92; box-shadow: 0 4px 12px rgba(0, 119, 181, 0.3); }
        
        .github-btn { background: #1f2937; color: #fff !important; }
        .github-btn:hover { background: #111827; box-shadow: 0 4px 12px rgba(31, 41, 55, 0.3); }
        
        .email-btn { background: #fff; color: #334155 !important; border: 1px solid #cbd5e1; }
        .email-btn:hover { background: #f8fafc; color: #0f172a !important; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); }
    </style>

    <!-- JavaScript del Tab e Imagen de Fallback -->
    <script>
        function switchTab(event, tabId) {
            event.preventDefault();
            document.querySelectorAll('.nav-tab').forEach(function(tab) {
                tab.classList.remove('nav-tab-active');
            });
            document.querySelectorAll('.tab-content').forEach(function(content) {
                content.style.display = 'none';
            });
            event.currentTarget.classList.add('nav-tab-active');
            document.getElementById(tabId).style.display = 'block';
            window.location.hash = tabId;
        }

        // Cargar pestaña correcta desde el Hash
        document.addEventListener('DOMContentLoaded', function() {
            var hash = window.location.hash;
            if (hash) {
                var activeTab = document.querySelector('a[href="' + hash + '"]');
                if (activeTab) {
                    activeTab.click();
                }
            }

            // Contador de Portada en tiempo real
            var titleInput = document.getElementById('seo_home_title');
            var descInput = document.getElementById('seo_home_desc');
            var titleCounter = document.getElementById('seo-home-title-counter');
            var descCounter = document.getElementById('seo-home-desc-counter');

            function checkTitleCount() {
                var len = titleInput.value.length;
                titleCounter.textContent = len + ' / 60';
                titleCounter.className = 'seo-counter';
                if (len === 0) {
                    titleCounter.classList.add('warning');
                } else if (len >= 50 && len <= 60) {
                    titleCounter.classList.add('success');
                } else if (len > 60) {
                    titleCounter.classList.add('error');
                } else {
                    titleCounter.classList.add('warning');
                }
            }

            function checkDescCount() {
                var len = descInput.value.length;
                descCounter.textContent = len + ' / 160';
                descCounter.className = 'seo-counter';
                if (len === 0) {
                    descCounter.classList.add('warning');
                } else if (len >= 120 && len <= 160) {
                    descCounter.classList.add('success');
                } else if (len > 160) {
                    descCounter.classList.add('error');
                } else {
                    descCounter.classList.add('warning');
                }
            }

            if (titleInput && titleCounter) {
                titleInput.addEventListener('input', checkTitleCount);
                checkTitleCount();
            }
            if (descInput && descCounter) {
                descInput.addEventListener('input', checkDescCount);
                checkDescCount();
            }

            // --- Lógica de la Biblioteca de Medios (Fallback OG Image) ---
            var selectImgBtn = document.getElementById('seo_select_image_btn');
            var clearImgBtn = document.getElementById('seo_clear_image_btn');
            var imgPreview = document.getElementById('seo_image_preview');
            var imgInput = document.getElementById('servitech_seo_og_fallback');

            if (selectImgBtn) {
                selectImgBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    var frame = wp.media({
                        title: 'Seleccionar Imagen Social por Defecto',
                        button: { text: 'Usar esta imagen' },
                        multiple: false,
                        library: { type: 'image' }
                    });

                    frame.on('select', function() {
                        var attachment = frame.state().get('selection').first().toJSON();
                        imgInput.value = attachment.url;
                        imgPreview.src = attachment.url;
                        imgPreview.style.display = 'block';
                        clearImgBtn.style.display = 'inline-block';
                    });

                    frame.open();
                });
            }

            if (clearImgBtn) {
                clearImgBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    imgInput.value = '';
                    imgPreview.src = '';
                    imgPreview.style.display = 'none';
                    clearImgBtn.style.display = 'none';
                });
            }
        });
    </script>
    <?php
}
