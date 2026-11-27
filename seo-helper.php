<?php
/**
 * Lógica funcional para metadatos SEO en frontend, metaboxes en el editor y sitemap XML.
 *
 * @package Servitechnology_SEO_Suite
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

// =========================================================================
// 1. REGISTRO Y GUARDADO DEL METABOX SEO
// =========================================================================

add_action( 'add_meta_boxes', 'servitech_seo_add_metabox' );
function servitech_seo_add_metabox() {
    $screens = array( 'post', 'page', 'product' );
    foreach ( $screens as $screen ) {
        add_meta_box(
            'servitech_seo_metabox',
            'Ajustes de SEO - Servitech',
            'servitech_seo_render_metabox',
            $screen,
            'normal',
            'high'
        );
    }
}

function servitech_seo_render_metabox( $post ) {
    // Generar nonce de seguridad
    wp_nonce_field( 'servitech_seo_save_meta', 'servitech_seo_nonce' );

    // Obtener valores guardados
    $seo_title = get_post_meta( $post->ID, '_servitech_seo_title', true );
    $seo_desc  = get_post_meta( $post->ID, '_servitech_seo_desc', true );
    $seo_image = get_post_meta( $post->ID, '_servitech_seo_og_image', true );

    ?>
    <div class="servitech-seo-metabox">
        
        <!-- Campo: Título SEO -->
        <div class="servitech-seo-field-group">
            <label for="servitech_seo_title">Título SEO Personalizado</label>
            <input type="text" id="servitech_seo_title" name="servitech_seo_title" value="<?php echo esc_attr( $seo_title ); ?>" placeholder="<?php echo esc_attr( $post->post_title ); ?>" />
            <span id="servitech-seo-title-counter" class="servitech-seo-counter">0 / 60 caracteres</span>
            <p class="description">El título de la página en la pestaña del navegador (Ideal: 50 a 60 caracteres).</p>
        </div>

        <!-- Campo: Meta Descripción -->
        <div class="servitech-seo-field-group">
            <label for="servitech_seo_desc">Meta Descripción</label>
            <textarea id="servitech_seo_desc" name="servitech_seo_desc" rows="3" placeholder="Ingresa una descripción para los buscadores..."><?php echo esc_textarea( $seo_desc ); ?></textarea>
            <span id="servitech-seo-desc-counter" class="servitech-seo-counter">0 / 160 caracteres</span>
            <p class="description">Extracto para los resultados de búsqueda de Google (Ideal: 120 a 160 caracteres).</p>
        </div>

        <!-- Campo: Imagen Compartida (Open Graph) -->
        <div class="servitech-seo-field-group">
            <label>Imagen para Redes Sociales (Open Graph)</label>
            <div style="display: flex; flex-direction: column; gap: 8px; align-items: flex-start;">
                <input type="hidden" id="servitech_seo_og_image" name="servitech_seo_og_image" value="<?php echo esc_url( $seo_image ); ?>" />
                
                <div style="display: flex; gap: 10px;">
                    <button type="button" class="button" id="servitech_seo_upload_btn">Seleccionar Imagen</button>
                    <button type="button" class="button" id="servitech_seo_clear_btn" style="color: #ef4444; border-color: #fca5a5; <?php echo empty( $seo_image ) ? 'display: none;' : ''; ?>">Quitar Imagen</button>
                </div>
                
                <img id="servitech_seo_img_preview" class="servitech-seo-image-preview" src="<?php echo esc_url( $seo_image ); ?>" style="<?php echo empty( $seo_image ) ? 'display: none;' : ''; ?>" />
            </div>
            <p class="description" style="margin-top: 6px;">Imagen para Facebook, LinkedIn o Twitter cuando se comparta el enlace. Si no se sube, se usará la imagen destacada o la global del sitio.</p>
        </div>

    </div>

    <!-- Script en tiempo real para contar caracteres e interactuar con la biblioteca de medios -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var titleInput = document.getElementById('servitech_seo_title');
            var descInput = document.getElementById('servitech_seo_desc');
            var titleCounter = document.getElementById('servitech-seo-title-counter');
            var descCounter = document.getElementById('servitech-seo-desc-counter');

            // Funciones de actualización de contadores
            function updateTitleCounter() {
                var len = titleInput.value.length;
                titleCounter.textContent = len + ' / 60 caracteres';
                titleCounter.className = 'servitech-seo-counter'; // reset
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

            function updateDescCounter() {
                var len = descInput.value.length;
                descCounter.textContent = len + ' / 160 caracteres';
                descCounter.className = 'servitech-seo-counter'; // reset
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

            // Escuchar cambios
            if (titleInput && titleCounter) {
                titleInput.addEventListener('input', updateTitleCounter);
                updateTitleCounter();
            }
            if (descInput && descCounter) {
                descInput.addEventListener('input', updateDescCounter);
                updateDescCounter();
            }

            // --- Lógica del selector de medios de WP ---
            var uploadBtn = document.getElementById('servitech_seo_upload_btn');
            var clearBtn = document.getElementById('servitech_seo_clear_btn');
            var imgPreview = document.getElementById('servitech_seo_img_preview');
            var imgInput = document.getElementById('servitech_seo_og_image');

            if (uploadBtn) {
                uploadBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    var frame = wp.media({
                        title: 'Seleccionar Imagen para Redes Sociales',
                        button: { text: 'Usar esta imagen' },
                        multiple: false,
                        library: { type: 'image' }
                    });

                    frame.on('select', function() {
                        var attachment = frame.state().get('selection').first().toJSON();
                        
                        imgInput.value = attachment.url;
                        imgPreview.src = attachment.url;
                        imgPreview.style.display = 'block';
                        clearBtn.style.display = 'inline-block';
                    });

                    frame.open();
                });
            }

            if (clearBtn) {
                clearBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    imgInput.value = '';
                    imgPreview.src = '';
                    imgPreview.style.display = 'none';
                    clearBtn.style.display = 'none';
                });
            }
        });
    </script>
    <?php
}

// Guardar los datos del metabox
add_action( 'save_post', 'servitech_seo_save_metabox_data' );
function servitech_seo_save_metabox_data( $post_id ) {
    // Verificar nonce
    if ( ! isset( $_POST['servitech_seo_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['servitech_seo_nonce'] ) ), 'servitech_seo_save_meta' ) ) {
        return;
    }

    // Verificar autosave o revisión
    if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
        return;
    }

    // Verificar permisos
    if ( isset( $_POST['post_type'] ) && 'page' === $_POST['post_type'] ) {
        if ( ! current_user_can( 'edit_page', $post_id ) ) {
            return;
        }
    } else {
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }
    }

    // Guardar campos con wp_unslash() para evitar barras invertidas en comillas
    if ( isset( $_POST['servitech_seo_title'] ) ) {
        update_post_meta( $post_id, '_servitech_seo_title', sanitize_text_field( wp_unslash( $_POST['servitech_seo_title'] ) ) );
    }
    if ( isset( $_POST['servitech_seo_desc'] ) ) {
        update_post_meta( $post_id, '_servitech_seo_desc', sanitize_textarea_field( wp_unslash( $_POST['servitech_seo_desc'] ) ) );
    }
    if ( isset( $_POST['servitech_seo_og_image'] ) ) {
        update_post_meta( $post_id, '_servitech_seo_og_image', esc_url_raw( wp_unslash( $_POST['servitech_seo_og_image'] ) ) );
    }
}


// =========================================================================
// 2. INYECCIÓN FRONTEND DE METADATOS EN <head>
// =========================================================================

// Modificar el título del documento (nativamente en WP)
add_filter( 'document_title_parts', 'servitech_seo_filter_title_parts' );
function servitech_seo_filter_title_parts( $title_parts ) {
    if ( is_front_page() || is_home() ) {
        $custom_title = get_option( 'servitech_seo_home_title' );
        if ( ! empty( $custom_title ) ) {
            $title_parts['title'] = $custom_title;
            // Opcionalmente remover el tagline si el título ya es largo
            if ( isset( $title_parts['tagline'] ) ) {
                unset( $title_parts['tagline'] );
            }
        }
    } elseif ( is_singular() ) {
        $post_id = get_the_ID();
        $custom_title = get_post_meta( $post_id, '_servitech_seo_title', true );
        if ( ! empty( $custom_title ) ) {
            $title_parts['title'] = $custom_title;
        }
    }
    return $title_parts;
}

// Inyección de Meta Descripción y Redes Sociales (Open Graph & Twitter)
add_action( 'wp_head', 'servitech_seo_inject_head_meta', 1 );
function servitech_seo_inject_head_meta() {
    $desc = '';
    $title = '';
    $img_url = '';
    $url = '';
    $type = 'website';
    $site_name = get_bloginfo( 'name' );

    if ( is_front_page() || is_home() ) {
        // Cargar ajustes globales de portada
        $title   = get_option( 'servitech_seo_home_title', get_bloginfo( 'name' ) );
        $desc    = get_option( 'servitech_seo_home_desc', get_bloginfo( 'description' ) );
        $img_url = get_option( 'servitech_seo_og_fallback' );
        $url     = home_url( '/' );
        $type    = 'website';
    } elseif ( is_singular() ) {
        $post_id = get_the_ID();
        $post    = get_post( $post_id );

        // Leer metadatos individuales
        $custom_title = get_post_meta( $post_id, '_servitech_seo_title', true );
        $custom_desc  = get_post_meta( $post_id, '_servitech_seo_desc', true );
        $custom_img   = get_post_meta( $post_id, '_servitech_seo_og_image', true );

        $title = ! empty( $custom_title ) ? $custom_title : get_the_title( $post_id );
        
        // Determinar descripción
        if ( ! empty( $custom_desc ) ) {
            $desc = $custom_desc;
        } else {
            // Fallback al extracto o primer fragmento de contenido limpio de shortcodes
            if ( ! empty( $post->post_excerpt ) ) {
                $desc = wp_strip_all_tags( strip_shortcodes( $post->post_excerpt ) );
            } else {
                $desc = wp_strip_all_tags( wp_trim_words( strip_shortcodes( $post->post_content ), 25 ) );
            }
        }

        // Determinar imagen
        if ( ! empty( $custom_img ) ) {
            $img_url = $custom_img;
        } elseif ( has_post_thumbnail( $post_id ) ) {
            $img_url = get_the_post_thumbnail_url( $post_id, 'large' );
        } else {
            $img_url = get_option( 'servitech_seo_og_fallback' ); // fallback global
        }

        $url  = get_permalink( $post_id );
        $type = 'article';
    } else {
        // Fallback limpio para archivos, categorías o búsquedas
        $title   = wp_get_document_title();
        $desc    = wp_strip_all_tags( get_the_archive_description() );
        $img_url = get_option( 'servitech_seo_og_fallback' );
        $type    = 'website';
    }

    // Imprimir meta descripción si existe
    if ( ! empty( $desc ) ) {
        echo '<meta name="description" content="' . esc_attr( $desc ) . '" />' . "\n";
    }

    // Imprimir Open Graph
    echo "<!-- Servitech SEO Suite Open Graph -->\n";
    echo '<meta property="og:site_name" content="' . esc_attr( $site_name ) . '" />' . "\n";
    echo '<meta property="og:type" content="' . esc_attr( $type ) . '" />' . "\n";
    if ( ! empty( $title ) ) {
        echo '<meta property="og:title" content="' . esc_attr( $title ) . '" />' . "\n";
    }
    if ( ! empty( $desc ) ) {
        echo '<meta property="og:description" content="' . esc_attr( $desc ) . '" />' . "\n";
    }
    if ( ! empty( $url ) ) {
        echo '<meta property="og:url" content="' . esc_url( $url ) . '" />' . "\n";
    }
    if ( ! empty( $img_url ) ) {
        echo '<meta property="og:image" content="' . esc_url( $img_url ) . '" />' . "\n";
    }

    // Imprimir Twitter Cards
    echo "<!-- Servitech SEO Suite Twitter Cards -->\n";
    echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
    if ( ! empty( $title ) ) {
        echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '" />' . "\n";
    }
    if ( ! empty( $desc ) ) {
        echo '<meta name="twitter:description" content="' . esc_attr( $desc ) . '" />' . "\n";
    }
    if ( ! empty( $img_url ) ) {
        echo '<meta name="twitter:image" content="' . esc_url( $img_url ) . '" />' . "\n";
    }
}


// =========================================================================
// 3. GENERADOR DINÁMICO DE SITEMAP XML
// =========================================================================

add_action( 'parse_request', 'servitech_seo_sitemap_parse_request' );
function servitech_seo_sitemap_parse_request( $wp ) {
    if ( empty( $_SERVER['REQUEST_URI'] ) ) {
        return;
    }

    $req_path  = trim( (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ), '/' );
    $home_path = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
    $expected  = ( '' === $home_path ) ? 'sitemap.xml' : $home_path . '/sitemap.xml';

    if ( strtolower( $req_path ) === strtolower( $expected ) ) {
        $sitemap_enabled = get_option( 'servitech_seo_sitemap_enabled', 'yes' );
        if ( 'yes' === $sitemap_enabled ) {
            servitech_seo_generate_sitemap_xml();
            exit;
        }
    }
}

function servitech_seo_generate_sitemap_xml() {
    // Asegurar HTTP 200 OK para Google Search Console y cabeceras XML limpias
    status_header( 200 );
    header( 'Content-Type: application/xml; charset=utf-8' );
    header( 'X-Robots-Tag: noindex, follow', true );
    echo '<?xml version="1.0" encoding="UTF-8"?>';
    echo '<?xml-stylesheet type="text/xsl" href="' . esc_url( SERVITECH_SEO_URL . 'assets/sitemap.xsl' ) . '"?>';
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

    // 1. Portada (Home)
    $home_url = home_url( '/' );
    echo '<url>';
    echo '<loc>' . esc_url( $home_url ) . '</loc>';
    echo '<changefreq>daily</changefreq>';
    echo '<priority>1.0</priority>';
    echo '</url>';

    // 2. Query de Publicaciones Públicas (Páginas, Entradas, Productos)
    $post_types = array( 'post', 'page' );
    if ( class_exists( 'WooCommerce' ) ) {
        $post_types[] = 'product';
    }

    $args = array(
        'post_type'      => $post_types,
        'post_status'    => 'publish',
        'posts_per_page' => 500, // Límite razonable para sitemap dinámico ligero
        'orderby'        => 'modified',
        'order'          => 'DESC',
    );

    $query = new WP_Query( $args );

    if ( $query->have_posts() ) {
        while ( $query->have_posts() ) {
            $query->the_post();
            $id = get_the_ID();
            $permalink = get_permalink( $id );
            
            // Excluir la página configurada como front page si ya se agregó
            if ( $permalink === $home_url ) {
                continue;
            }

            // Calcular prioridad básica según tipo de post
            $type = get_post_type( $id );
            $priority = '0.6';
            $changefreq = 'weekly';

            if ( 'product' === $type ) {
                $priority = '0.8';
                $changefreq = 'daily';
            } elseif ( 'page' === $type ) {
                $priority = '0.7';
                $changefreq = 'monthly';
            }

            $modified_date = get_the_modified_date( 'c' );

            echo '<url>';
            echo '<loc>' . esc_url( $permalink ) . '</loc>';
            echo '<lastmod>' . esc_html( $modified_date ) . '</lastmod>';
            echo '<changefreq>' . esc_html( $changefreq ) . '</changefreq>';
            echo '<priority>' . esc_html( $priority ) . '</priority>';
            echo '</url>';
        }
        wp_reset_postdata();
    }

    echo '</urlset>';
}
