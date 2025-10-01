<?php
// Definir un título específico para esta página
$page_title = "Gestión Cobranza - Edenorte";
include '_header.php';
?>

<section class="downloads-section">
    <div class="container">
        <h1 class="section-title">Descargas de Gestión Cobranza</h1>

        <div class="downloads-list">
            <?php
            // Lista de archivos para mostrar
            $files_to_show = [
                [
                    'path' => 'assets/files/Deuda Mao.xlsm',
                    'title' => 'Deuda'
                ],
                [
                    'path' => 'assets/files/Cobro Mao.xlsm',
                    'title' => 'Cobro'
                ],
                [
                    'path' => 'assets/files/Cartera de deuda Mao.xlsm',
                    'title' => 'Cartera de deuda'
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
                <a href="http://ensrpts03/ReportServer/Pages/ReportViewer.aspx?%2fProcesos+Automatizados%2fCtrT%2finicio&rc%3ashowbackbutton=true" target="_blank" class="link-item__title">Link Cobranza 1</a>
            </div>
            <div class="link-item">
                <a href="http://ensglassfish:8080/CampanaEdicionCliente/login.xhtml" target="_blank" class="link-item__title">Actualizacion de Datos</a>
            </div>
            <div class="link-item">
                <a href="http://ensrpts02/reports/browse/Procesos%20Automatizados/Fallidos" target="_blank" class="link-item__title">PFT</a>
            </div>
            <div class="link-item">
                <a href="https://app.powerbi.com/view?r=eyJrIjoiMWZlZWUzZmMtMjQ1NS00NTVjLWEwOTAtNjY0MGU5OWMzNTE5IiwidCI6IjBhYzdjOTJjLWMyNmMtNDlhMy1hMGMzLTdjNzJkMTQwYjhjMSIsImMiOjF9" target="_blank" class="link-item__title">Informe Deuda ampliado</a>
            </div>
            <div class="link-item">
                <a href="https://app.powerbi.com/view?r=eyJrIjoiYWYyNWFiZDItMDZiYS00MjA2LTgxNjUtNWI4MWVhZjRjMTZiIiwidCI6IjBhYzdjOTJjLWMyNmMtNDlhMy1hMGMzLTdjNzJkMTQwYjhjMSIsImMiOjF9" target="_blank" class="link-item__title">Objetivo CUED</a>
            </div>
            <div class="link-item">
                <a href="http://ensgigapp:8080/WebGIG/faces/visor.jsp"_blank" class="link-item__title">Impresión de mapas. PFT</a>
            </div>
            <div class="link-item">
                <a href="http://enscontrolgestion:82/" target="_blank" class="link-item__title">Gestion Social Validacion de Casos Resueltos y Pendientes</a>
            </div>
            <div class="link-item">
                <a href="http://ensrpts02/Reports/browse/Procesos%20Automatizados" target="_blank" class="link-item__title">Procesos Automatizados</a>
            </div>
            <div class="link-item">
                <a href="http://ensrpts02/Reports/report/Indicadores/Inicio" target="_blank" class="link-item__title">ndicadores de Cobranza 2</a>
            </div>
        </div>
    </div>
</section>

<?php include '_footer.php'; ?>