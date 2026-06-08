<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="2.0" 
                xmlns:html="http://www.w3.org/TR/REC-html40"
                xmlns:sitemap="http://www.sitemaps.org/schemas/sitemap/0.9"
                xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
    <xsl:output method="html" version="1.0" encoding="UTF-8" indent="yes"/>
    <xsl:template match="/">
        <html xmlns="http://www.w3.org/1999/xhtml">
            <head>
                <title>XML Sitemap - Servitechnology SEO Suite</title>
                <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
                <style type="text/css">
                    body {
                        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
                        color: #1e293b;
                        background-color: #f8fafc;
                        margin: 0;
                        padding: 30px;
                    }
                    .container {
                        max-width: 1000px;
                        margin: 0 auto;
                        background: #fff;
                        padding: 30px;
                        border-radius: 12px;
                        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -1px rgba(0,0,0,0.03);
                        border: 1px solid #e2e8f0;
                    }
                    h1 {
                        font-size: 24px;
                        margin: 0 0 10px 0;
                        color: #0f172a;
                        font-weight: 800;
                    }
                    p {
                        font-size: 14px;
                        color: #64748b;
                        margin: 0 0 20px 0;
                        line-height: 1.5;
                    }
                    p a {
                        color: #10b981;
                        text-decoration: none;
                        font-weight: bold;
                    }
                    table {
                        width: 100%;
                        border-collapse: collapse;
                        margin-top: 10px;
                    }
                    th {
                        background-color: #f1f5f9;
                        color: #475569;
                        text-align: left;
                        padding: 12px 10px;
                        font-size: 12px;
                        font-weight: bold;
                        text-transform: uppercase;
                        letter-spacing: 0.5px;
                        border-bottom: 2px solid #e2e8f0;
                    }
                    td {
                        padding: 12px 10px;
                        font-size: 13px;
                        color: #334155;
                        border-bottom: 1px solid #f1f5f9;
                        word-break: break-all;
                    }
                    tr:hover td {
                        background-color: #faf5ff;
                    }
                    .priority-badge {
                        background-color: #d1fae5;
                        color: #065f46;
                        padding: 2px 6px;
                        border-radius: 4px;
                        font-weight: bold;
                        font-size: 11px;
                    }
                </style>
            </head>
            <body>
                <div class="container">
                    <h1>XML Sitemap</h1>
                    <p>Este mapa del sitio XML ha sido generado automáticamente por la <a href="https://www.servitechnology.cl/" target="_blank">Servitechnology SEO Suite</a> para que motores de búsqueda como Google o Bing indexen tu contenido.</p>
                    
                    <table>
                        <thead>
                            <tr>
                                <th>Dirección URL</th>
                                <th>Última Modificación</th>
                                <th>Frecuencia</th>
                                <th>Prioridad</th>
                            </tr>
                        </thead>
                        <tbody>
                            <xsl:for-each select="sitemap:urlset/sitemap:url">
                                <tr>
                                    <td>
                                        <a href="{sitemap:loc}" target="_blank" style="color: #6366f1; text-decoration: none; font-weight: 500;">
                                            <xsl:value-of select="sitemap:loc"/>
                                        </a>
                                    </td>
                                    <td>
                                        <xsl:value-of select="sitemap:lastmod"/>
                                    </td>
                                    <td>
                                        <xsl:value-of select="sitemap:changefreq"/>
                                    </td>
                                    <td>
                                        <span class="priority-badge">
                                            <xsl:value-of select="sitemap:priority"/>
                                        </span>
                                    </td>
                                </tr>
                            </xsl:for-each>
                        </tbody>
                    </table>
                </div>
            </body>
        </html>
    </xsl:template>
</xsl:stylesheet>
