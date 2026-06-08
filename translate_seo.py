import os

file_path = r"c:\xampp\htdocs\wordpress\wp-content\plugins\servitechnology-seo-suite\admin-settings.php"

with open(file_path, 'r', encoding='utf-8') as f:
    content = f.read()

replacements = {
    "<h3>Salud SEO del Sitio</h3>": "<h3><?php esc_html_e( 'Site SEO Health', 'servitechnology-seo-suite' ); ?></h3>",
    " / 4 Diagnósticos Pasados</span>": " / 4 <?php esc_html_e( 'Diagnostics Passed', 'servitechnology-seo-suite' ); ?></span>",
    "<strong>Visibilidad del Sitio:</strong>": "<strong><?php esc_html_e( 'Site Visibility:', 'servitechnology-seo-suite' ); ?></strong>",
    "Indexable por Buscadores 🟢": "<?php esc_html_e( 'Indexable by Search Engines 🟢', 'servitechnology-seo-suite' ); ?>",
    "Bloqueado (Ajustes de Lectura) 🔴": "<?php esc_html_e( 'Blocked (Reading Settings) 🔴', 'servitechnology-seo-suite' ); ?>",
    "<strong>Título de Portada:</strong>": "<strong><?php esc_html_e( 'Home Title:', 'servitechnology-seo-suite' ); ?></strong>",
    "Configurado 🟢": "<?php esc_html_e( 'Configured 🟢', 'servitechnology-seo-suite' ); ?>",
    "Falta configurar 🔴": "<?php esc_html_e( 'Not configured 🔴', 'servitechnology-seo-suite' ); ?>",
    "<strong>Meta Descripción de Portada:</strong>": "<strong><?php esc_html_e( 'Home Meta Description:', 'servitechnology-seo-suite' ); ?></strong>",
    "<strong>Sitemap XML:</strong>": "<strong><?php esc_html_e( 'XML Sitemap:', 'servitechnology-seo-suite' ); ?></strong>",
    "Activo y Listo 🟢": "<?php esc_html_e( 'Active and Ready 🟢', 'servitechnology-seo-suite' ); ?>",
    "Desactivado 🔴": "<?php esc_html_e( 'Disabled 🔴', 'servitechnology-seo-suite' ); ?>",
    "<strong>⚠️ ADVERTENCIA DE INDEXACIÓN:</strong> Tu sitio WordPress está configurado como \"Disuadir a los motores de búsqueda de indexar este sitio\". Google no guardará tu web en su índice. Puedes cambiar esto en <strong>Ajustes -> Lectura</strong>.": "<strong>⚠️ <?php esc_html_e( 'INDEXING WARNING:', 'servitechnology-seo-suite' ); ?></strong> <?php esc_html_e( 'Your WordPress site is set to \"Discourage search engines from indexing this site\". Google will not save your website in its index. You can change this in', 'servitechnology-seo-suite' ); ?> <strong><?php esc_html_e( 'Settings -> Reading', 'servitechnology-seo-suite' ); ?></strong>.",
    "SEO de Portada (Home)</a>": "<?php esc_html_e( 'Home SEO', 'servitechnology-seo-suite' ); ?></a>",
    "Redes Sociales</a>": "<?php esc_html_e( 'Social Media', 'servitechnology-seo-suite' ); ?></a>",
    "Sitemap XML</a>": "<?php esc_html_e( 'XML Sitemap', 'servitechnology-seo-suite' ); ?></a>",
    "<h3>Metadatos de la Página de Inicio</h3>": "<h3><?php esc_html_e( 'Home Page Metadata', 'servitechnology-seo-suite' ); ?></h3>",
    "Define los metadatos principales para la página de inicio de tu sitio web.": "<?php esc_html_e( 'Define the main metadata for the home page of your website.', 'servitechnology-seo-suite' ); ?>",
    "<th scope=\"row\">Título SEO de la Portada</th>": "<th scope=\"row\"><?php esc_html_e( 'Home SEO Title', 'servitechnology-seo-suite' ); ?></th>",
    "El título que aparecerá en los buscadores y en la pestaña del navegador (Máx. recomendado: 60 caracteres).": "<?php esc_html_e( 'The title that will appear in search engines and in the browser tab (Recommended max: 60 characters).', 'servitechnology-seo-suite' ); ?>",
    "<th scope=\"row\">Meta Descripción de la Portada</th>": "<th scope=\"row\"><?php esc_html_e( 'Home Meta Description', 'servitechnology-seo-suite' ); ?></th>",
    "Una descripción resumida de lo que ofrece tu sitio web (Recomendado: 120 a 160 caracteres).": "<?php esc_html_e( 'A brief description of what your website offers (Recommended: 120 to 160 characters).', 'servitechnology-seo-suite' ); ?>",
    "<h3>Imagen por Defecto para Redes Sociales</h3>": "<h3><?php esc_html_e( 'Default Social Media Image', 'servitechnology-seo-suite' ); ?></h3>",
    "Esta imagen se usará como fallback en Facebook, LinkedIn o Twitter si compartes una URL que no tiene una imagen destacada asignada.": "<?php esc_html_e( 'This image will be used as a fallback on Facebook, LinkedIn, or Twitter if you share a URL that does not have an assigned featured image.', 'servitechnology-seo-suite' ); ?>",
    "<th scope=\"row\">Imagen Social de Fallback</th>": "<th scope=\"row\"><?php esc_html_e( 'Social Fallback Image', 'servitechnology-seo-suite' ); ?></th>",
    "Seleccionar Imagen</button>": "<?php esc_html_e( 'Select Image', 'servitechnology-seo-suite' ); ?></button>",
    "Quitar Imagen</button>": "<?php esc_html_e( 'Remove Image', 'servitechnology-seo-suite' ); ?></button>",
    "<h3>Mapa del Sitio XML (Sitemap)</h3>": "<h3><?php esc_html_e( 'XML Sitemap', 'servitechnology-seo-suite' ); ?></h3>",
    "El Sitemap XML dinámico ayuda a que motores de búsqueda como Google indexen todas las páginas de tu web de manera eficiente.": "<?php esc_html_e( 'The dynamic XML Sitemap helps search engines like Google index all the pages of your website efficiently.', 'servitechnology-seo-suite' ); ?>",
    "<th scope=\"row\">Activar Sitemap XML</th>": "<th scope=\"row\"><?php esc_html_e( 'Enable XML Sitemap', 'servitechnology-seo-suite' ); ?></th>",
    "Habilitar generación dinámica de sitemap.xml en tu sitio.": "<?php esc_html_e( 'Enable dynamic generation of sitemap.xml on your site.', 'servitechnology-seo-suite' ); ?>",
    "<th scope=\"row\">URL del Sitemap</th>": "<th scope=\"row\"><?php esc_html_e( 'Sitemap URL', 'servitechnology-seo-suite' ); ?></th>",
    "Ver Sitemap XML Activo ↗": "<?php esc_html_e( 'View Active XML Sitemap ↗', 'servitechnology-seo-suite' ); ?>",
    "Puedes copiar este enlace y enviarlo a tu consola de Google Search Console para optimizar la indexación.": "<?php esc_html_e( 'You can copy this link and send it to your Google Search Console to optimize indexing.', 'servitechnology-seo-suite' ); ?>",
    "Guardar Ajustes SEO": "Save SEO Settings"
}

for k, v in replacements.items():
    content = content.replace(k, v)

# Re-wrap submit button
content = content.replace("'Save SEO Settings'", "__('Save SEO Settings', 'servitechnology-seo-suite')")

with open(file_path, 'w', encoding='utf-8') as f:
    f.write(content)

print('SEO Suite translation script executed successfully.')
