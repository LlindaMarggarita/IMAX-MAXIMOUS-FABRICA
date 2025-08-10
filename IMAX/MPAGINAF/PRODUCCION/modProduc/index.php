<?php
// Incluir la configuración de la base de datos (si aplica)
// include_once 'db/config.php';

// Definir el módulo a cargar (puedes pasarlo por URL, por ejemplo: index.php?module=produccion)
$module = isset($_GET['module']) ? $_GET['module'] : 'produccion'; // Por defecto, cargar producción

// Incluir la cabecera
//include_once 'includes/header.php';
?>

<div class="main-container">
    <?php
    // Incluir la barra lateral (si aplica)
    include_once 'includes/sidebar.php';
    ?>

    <div class="content">
        <?php
        // Cargar el módulo solicitado
        $modulePath = 'modules/' . $module . '.php';
        if (file_exists($modulePath)) {
            include_once $modulePath;
        } else {
            echo "<h1>Módulo no encontrado</h1><p>El módulo solicitado no existe.</p>";
        }
        ?>
    </div>
</div>

<?php
// Incluir el pie de página
include_once 'includes/footer.php';
?>