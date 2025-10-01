<?php
// Definir un título específico para esta página
$page_title = "Lectura y Distribución - Edenorte";
include '_header.php';
?>

<section class="downloads-section">
    <div class="container">
        <h1 class="section-title">Descargas de Lectura y Distribución</h1>

        <div class="downloads-list">
            <?php
            // Lista de archivos para mostrar
            $files_to_show = [
                [
                    'path' => 'assets/files/Facturacion.xlsm',
                    'title' => 'Facturación'
                ],
                [
                    'path' => 'assets/files/Anomalias Facturacion.xlsm',
                    'title' => 'Anomalías de Facturación'
                ],
                [
                    'path' => 'assets/files/Lectura Diaria.xlsm',
                    'title' => 'Lectura Diaria'
                ],
                [
                    'path' => 'assets/files/Consumo 0.xlsm',
                    'title' => 'Clientes Consumo 0'
                ]
            ];

            // Establecer la zona horaria para la fecha
            date_default_timezone_set('America/Santo_Domingo');

            foreach ($files_to_show as $file) {
                echo '<div class="download-item">';
                if (file_exists($file['path'])) {
                    $mod_time = filemtime($file['path']);
                    $formatted_time = date('d/m/Y h:i A', $mod_time);

                    echo '<div class="download-item__info">';
                    echo '<h3 class="download-item__title">' . htmlspecialchars($file['title']) . '</h3>';
                    echo '<p class="download-item__meta">Última actualización: ' . $formatted_time . '</p>';
                    echo '</div>';
                    echo '<a href="' . $file['path'] . '" download class="btn btn--primary">Descargar</a>';

                } else {
                    echo '<div class="download-item__info">';
                    echo '<h3 class="download-item__title">' . htmlspecialchars($file['title']) . '</h3>';
                    echo '<p class="download-item__meta">Archivo no disponible.</p>';
                    echo '</div>';
                    echo '<button class="btn btn--primary" disabled>Descargar</button>';
                }
                echo '</div>';
            }
            ?>
        </div>
    </div>
</section>

<section class="links-section">
    <div class="container">
        <h2 class="section-title">Indicadores y Informes</h2>
        <div class="links-list">
            <div class="link-item">
                <a href="#" target="_blank" class="link-item__title">Indicador 1</a>
            </div>
            <div class="link-item">
                <a href="#" target="_blank" class="link-item__title">Indicador 2</a>
            </div>
            <div class="link-item">
                <a href="#" target="_blank" class="link-item__title">Informe 1</a>
            </div>
        </div>
    </div>
</section>

<?php include '_footer.php'; ?>