<?php
// Definir un título específico para esta página
$page_title = "Gestión Comercial - Edenorte";
include '_header.php';
?>

<section class="downloads-section">
    <div class="container">
        <h1 class="section-title">Descargas de Gestión Comercial</h1>

        <div class="downloads-list">
            <?php
            // Lista de archivos para mostrar
            $files_to_show = [
                [
                    'path' => 'assets/files/Expedientes Pendiente Mao.xlsx',
                    'title' => 'Reporte Expedientes pendientes'
                ],
                [
                    'path' => 'assets/files/Reclamaciones Pendientes Mao.xlsx',
                    'title' => 'Reporte Reclamaciones Pendientes'
                ],
                [
                    'path' => 'assets/files/Altas Diario.xlsm',
                    'title' => 'Altas Diario'
                ],
                [
                    'path' => 'assets/files/Cambio de Tarifa Diario.xlsm',
                    'title' => 'Cambio de Tarifa Diario'
                ],
                [
                    'path' => 'assets/files/Bajas Contratos.xlsm',
                    'title' => 'Bajas Diario'
                ],
                [
                    'path' => 'assets/files/Informe semanal.xlsm',
                    'title' => 'Informe Semanal'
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

<?php include '_footer.php'; ?>
