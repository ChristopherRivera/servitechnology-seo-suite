import os

file_path = r"c:\xampp\htdocs\wordpress\wp-content\plugins\servitechnology-core\translations.php"

with open(file_path, 'r', encoding='utf-8') as f:
    content = f.read()

seo_dict = """
    // ----------------------------------------
    // SEO SUITE
    // ----------------------------------------
    'servitechnology-seo-suite' => array(
        'Site SEO Health' => 'Salud SEO del Sitio',
        'Diagnostics Passed' => 'Diagnósticos Pasados',
        'Site Visibility:' => 'Visibilidad del Sitio:',
        'Indexable by Search Engines 🟢' => 'Indexable por Buscadores 🟢',
        'Blocked (Reading Settings) 🔴' => 'Bloqueado (Ajustes de Lectura) 🔴',
        'Home Title:' => 'Título de Portada:',
        'Configured 🟢' => 'Configurado 🟢',
        'Not configured 🔴' => 'Falta configurar 🔴',
        'Home Meta Description:' => 'Meta Descripción de Portada:',
        'XML Sitemap:' => 'Sitemap XML:',
        'Active and Ready 🟢' => 'Activo y Listo 🟢',
        'Disabled 🔴' => 'Desactivado 🔴',
        'INDEXING WARNING:' => 'ADVERTENCIA DE INDEXACIÓN:',
        'Your WordPress site is set to "Discourage search engines from indexing this site". Google will not save your website in its index. You can change this in' => 'Tu sitio WordPress está configurado como "Disuadir a los motores de búsqueda de indexar este sitio". Google no guardará tu web en su índice. Puedes cambiar esto en',
        'Settings -> Reading' => 'Ajustes -> Lectura',
        'Home SEO' => 'SEO de Portada (Home)',
        'Social Media' => 'Redes Sociales',
        'XML Sitemap' => 'Sitemap XML',
        'Home Page Metadata' => 'Metadatos de la Página de Inicio',
        'Define the main metadata for the home page of your website.' => 'Define los metadatos principales para la página de inicio de tu sitio web.',
        'Home SEO Title' => 'Título SEO de la Portada',
        'The title that will appear in search engines and in the browser tab (Recommended max: 60 characters).' => 'El título que aparecerá en los buscadores y en la pestaña del navegador (Máx. recomendado: 60 caracteres).',
        'Home Meta Description' => 'Meta Descripción de la Portada',
        'A brief description of what your website offers (Recommended: 120 to 160 characters).' => 'Una descripción resumida de lo que ofrece tu sitio web (Recomendado: 120 a 160 caracteres).',
        'Default Social Media Image' => 'Imagen por Defecto para Redes Sociales',
        'This image will be used as a fallback on Facebook, LinkedIn, or Twitter if you share a URL that does not have an assigned featured image.' => 'Esta imagen se usará como fallback en Facebook, LinkedIn o Twitter si compartes una URL que no tiene una imagen destacada asignada.',
        'Social Fallback Image' => 'Imagen Social de Fallback',
        'Select Image' => 'Seleccionar Imagen',
        'Remove Image' => 'Quitar Imagen',
        'The dynamic XML Sitemap helps search engines like Google index all the pages of your website efficiently.' => 'El Sitemap XML dinámico ayuda a que motores de búsqueda como Google indexen todas las páginas de tu web de manera eficiente.',
        'Enable XML Sitemap' => 'Activar Sitemap XML',
        'Enable dynamic generation of sitemap.xml on your site.' => 'Habilitar generación dinámica de sitemap.xml en tu sitio.',
        'Sitemap URL' => 'URL del Sitemap',
        'View Active XML Sitemap ↗' => 'Ver Sitemap XML Activo ↗',
        'You can copy this link and send it to your Google Search Console to optimize indexing.' => 'Puedes copiar este enlace y enviarlo a tu consola de Google Search Console para optimizar la indexación.',
        'Save SEO Settings' => 'Guardar Ajustes SEO',
    ),
"""

if "'servitechnology-seo-suite'" not in content:
    content = content.replace(");", seo_dict + ");")

    with open(file_path, 'w', encoding='utf-8') as f:
        f.write(content)
    print("Updated translations.php with SEO Suite")
else:
    print("SEO Suite already in translations.php")
