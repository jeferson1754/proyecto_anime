<?php

require '../bd.php';

include '../update_emision.php';


setlocale(LC_ALL, "es_ES");
$año_actual = date("Y");
$mes = date("F");

// Determinar la temporada según el mes actual
$temporadas = [
    'January' => ['Invierno', 1],
    'February' => ['Invierno', 1],
    'March' => ['Invierno', 1],
    'April' => ['Primavera', 2],
    'May' => ['Primavera', 2],
    'June' => ['Primavera', 2],
    'July' => ['Verano', 3],
    'August' => ['Verano', 3],
    'September' => ['Verano', 3],
    'October' => ['Otoño', 4],
    'November' => ['Otoño', 4],
    'December' => ['Otoño', 4]
];

$temporada_actual = $temporadas[$mes][0] ?? 'Desconocido';

// --- OBTENER EL ANIME ACTUAL DEL CICLO (Estado = 'Viendo') ---
$sql_anime_ciclo = "SELECT 
    anime.id AS ID_Anime,
    CONCAT_WS(' ', anime.Nombre, pendientes.Temporada) AS Nombre,
    pendientes.Temporada AS detalle,
    pendientes.Vistos AS vistos,
    pendientes.Total AS total
FROM anime
INNER JOIN pendientes ON anime.id = pendientes.ID_Anime
WHERE anime.Estado = 'Viendo'
ORDER BY pendientes.orden_historia ASC
LIMIT 1;";

$res_anime_ciclo = mysqli_query($conexion, $sql_anime_ciclo);
$anime_ciclo_actual = ($res_anime_ciclo && mysqli_num_rows($res_anime_ciclo) > 0)
    ? mysqli_fetch_assoc($res_anime_ciclo)
    : null;
$id_anime_ciclo = $anime_ciclo_actual ? (int)$anime_ciclo_actual['ID_Anime'] : 0;

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emisión de Anime</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" rel="stylesheet">
    <style>
        /* Mobile adaptations */
        @media (max-width: 768px) {
            .table-card {
                display: block;
                margin-bottom: 1rem;
                background: #fff;
                border-radius: 8px;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
                padding: 1rem;
            }

            .table-responsive {
                border: none;
            }

            .table thead {
                display: none;
            }

            .table tbody tr {
                text-align: center !important;
                display: block;
                margin-bottom: 1rem;
                border: 1px solid #e5e7eb;
                border-radius: 8px;
                padding: 1rem;
            }

            .table td {
                display: flex;
                justify-content: center;
                padding: 0.5rem;
                border: none;
            }

            .table td:before {

                font-weight: 600;
            }

            .table td[data-label="Acciones"] {
                justify-content: flex-end;
                align-items: center;
            }

            .action-buttons {
                width: 100%;
                justify-content: flex-start;
                /* Alineación hacia el inicio de la columna */
                flex-direction: column;
                /* Apila los botones verticalmente */
            }

            .action-button {
                height: 35px;
                /* Los botones ocupan todo el ancho disponible */
                justify-content: center;
                /* Centra los botones dentro de su contenedor */

                /* Asegura que el contenido dentro del botón esté alineado correctamente */
            }


            .custom-table thead th {
                border: none;
            }

            .custom-table tbody td {
                border: none !important;
            }

            .form-select {
                max-width: 100% !important;
            }

            .progress-cell {
                display: none !important;
            }
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        :root {
            --primary-color: #2563eb;
            --secondary-color: #4f46e5;
            --success-color: #16a34a;
            --warning-color: #ca8a04;
            --danger-color: #dc2626;
            --background-color: #f8fafc;
            --card-background: #ffffff;
        }

        body {
            background-color: var(--background-color);
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            color: #1f2937;
        }

        .main-container {
            max-width: 100%;
            padding: 0 1rem;
        }

        .actions-panel {
            background: var(--card-background);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .button-group {
            padding: 1rem;
            border-radius: 12px;
            background: #f8f9fa;
            margin-bottom: 1.5rem;
        }

        .btn-custom {
            padding: 0.6rem 1.2rem;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: none;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        .btn-custom:active {
            transform: translateY(0);
        }

        .btn-custom i {
            font-size: 1rem;
        }

        /* Estilos específicos para cada botón */
        .btn-custom.btn-primary {
            background: linear-gradient(135deg, #2196F3, #1976D2);
            color: white;
        }

        .btn-custom.btn-secondary {
            background: linear-gradient(135deg, #757575, #616161);
            color: white;
        }

        .btn-custom.btn-warning {
            background: linear-gradient(135deg, #FFA726, #F57C00);
            color: white;
        }

        .btn-custom.btn-info {
            background: linear-gradient(135deg, #26C6DA, #00ACC1);
            color: white;
        }

        .btn-custom.btn-success {
            background: linear-gradient(135deg, #66BB6A, #43A047);
            color: white;
        }

        /* Efectos hover específicos */
        .btn-custom.btn-primary:hover {
            background: linear-gradient(135deg, #1976D2, #1565C0);
        }

        .btn-custom.btn-secondary:hover {
            background: linear-gradient(135deg, #616161, #424242);
        }

        .btn-custom.btn-warning:hover {
            background: linear-gradient(135deg, #F57C00, #EF6C00);
        }

        .btn-custom.btn-info:hover {
            background: linear-gradient(135deg, #00ACC1, #0097A7);
        }

        .btn-custom.btn-success:hover {
            background: linear-gradient(135deg, #43A047, #388E3C);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .button-group {
                padding: 0.75rem;
            }

            .btn-custom {
                padding: 0.5rem 1rem;
                font-size: 0.9rem;
            }

            .d-flex.gap-2 {
                gap: 0.5rem !important;
            }
        }

        /* Animación de ripple */
        .btn-custom {
            position: relative;
            overflow: hidden;
        }

        .btn-custom::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.3s ease-out, height 0.3s ease-out;
        }

        .btn-custom:active::after {
            width: 200%;
            height: 200%;
        }

        .content-card {
            background: var(--card-background);
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .table-container {
            overflow-x: auto;
            margin: 1rem 0;
        }

        .custom-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .custom-table thead th {
            background-color: #f8fafc;
            padding: 1rem;
            font-weight: 600;
            color: #374151;
            border-bottom: 2px solid #e5e7eb;
        }

        .custom-table tbody td {
            padding: 1rem;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: middle;
        }

        .progress-cell {
            width: 150px;
        }

        .progress {
            height: 0.75rem;
            border-radius: 9999px;
            background-color: #e5e7eb;
        }

        .progress-bar {
            border-radius: 9999px;
            transition: width 0.3s ease;
        }

        .episode-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .episode-watched {
            background-color: #dcfce7;
            color: #166534;
        }

        .episode-pending {
            background-color: #fef3c7;
            color: #92400e;
        }

        .day-badge {
            background-color: #e0e7ff;
            color: #4338ca;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .filter-section {
            background: #f8fafc;
            border-radius: 8px;
            padding: 1rem;
            margin-top: 1rem;
        }

        .form-select {
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            padding: 0.5rem;
            max-width: 200px;
        }

        /* Mobile Optimizations */
        @media (max-width: 768px) {
            .main-container {
                padding: 0 0.75rem;
                margin: 1rem auto;
            }

            .button-group {
                flex-direction: column;
            }

            .btn-custom {
                width: 100%;
                justify-content: center;
            }

            .content-card {
                padding: 1rem;
            }

            .episode-badge {
                font-size: 0.75rem;
            }

            .progress-cell {
                width: 100px;
            }
        }

        /* DataTables Customization */
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 1rem;
        }

        .dataTables_wrapper .dataTables_filter input {
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            padding: 0.5rem;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--primary-color);
            color: white !important;
            border: none;
            border-radius: 6px;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .action-button {
            padding: 0.5rem;
            border-radius: 6px;
            color: white;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            font-size: 0.875rem;
        }

        .modal-content {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            background: linear-gradient(135deg, #6366F1 0%, #4F46E5 100%);
            color: white;
            border-radius: 16px 16px 0 0;
            padding: 1.5rem;
            border: none;
        }

        .modal-title {
            font-size: 1.25rem;
            font-weight: 600;
        }

        .close {
            color: white;
            opacity: 0.8;
            transition: opacity 0.3s;
            background: none;
            border: none;
            font-size: 1.5rem;
            padding: 0.5rem;
        }

        .close:hover {
            opacity: 1;
        }

        .anime-item {
            background: #f8fafc;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            transition: transform 0.2s;
        }

        .anime-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .anime-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }

        .episodes-watched {
            font-size: 1.1rem;
            color: #64748b;
            margin-bottom: 1rem;
        }

        .form-group {
            margin-bottom: 0;
        }

        .form-control-number {
            max-width: 120px;
            margin: 0 auto;
            padding: 0.5rem;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            text-align: center;
            font-size: 1.1rem;
            transition: border-color 0.3s;
        }

        .form-control-number:focus {
            border-color: #6366F1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
            outline: none;
        }

        .form-label {
            font-weight: 500;
            color: #475569;
            margin-bottom: 0.5rem;
        }

        .modal-footer {
            border-top: 1px solid #e2e8f0;
            padding: 1.5rem;
            gap: 1rem;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .btn-secondary {
            background-color: #94a3b8;
            border: none;
        }

        .btn-secondary:hover {
            background-color: #64748b;
        }

        .btn-primary {
            background: linear-gradient(135deg, #6366F1 0%, #4F46E5 100%);
            border: none;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #4F46E5 0%, #4338CA 100%);
            transform: translateY(-1px);
        }

        .progress-celu {
            display: none !important;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .modal-dialog {
                margin: 0.5rem;
            }

            .anime-item {
                padding: 1rem;
            }

            .anime-title {
                font-size: 1.25rem;
            }

            .progress-celu {
                display: block !important;
            }
        }
    </style>
</head>

<body>
    <?php include '../menu.php'; ?>

    <div class="main-container">
        <!-- Panel de Acciones -->
        <div class="actions-panel button-group">
            <form action="" method="GET" class="d-flex gap-2 flex-wrap">
                <button class="btn btn-custom btn-primary" type="submit" name="enviar">
                    <i class="fas fa-calendar"></i>
                    <span>Hoy</span>
                </button>

                <button class="btn btn-custom btn-warning" type="submit" name="faltantes">
                    <i class="fas fa-clock"></i>
                    <span>Pendientes</span>
                </button>

                <button type="button" class="btn btn-custom btn-info" onclick="myFunction()">
                    <i class="fas fa-filter"></i>
                    <span>Filtrar</span>
                </button>

                <button class="btn btn-custom btn-secondary" type="submit" name="borrar">
                    <i class="fas fa-eraser"></i>
                    <span>Borrar Filtros</span>
                </button>

                <button type="button" class="btn btn-custom btn-info ocultar" data-toggle="modal" data-target="#ModalTotal">
                    <i class="fas fa-sync"></i>
                    <span>Actualizar Capítulos</span>
                </button>

                <button class="btn btn-custom btn-success" type="button" id="miBoton">
                    <i class="fas fa-check"></i>
                    <span>Marcar Todos Vistos</span>
                </button>

                <input type="hidden" name="accion" value="HOY">
            </form>
        </div>

        <!-- Sección de Filtros -->
        <div id="myDIV" class="filter-section" style="display:none;">
            <form action="" method="GET" class="d-flex gap-3 align-items-center flex-wrap">
                <select name="dias" class="form-select">
                    <option value="">Seleccionar día</option>
                    <?php
                    $query = $conexion->query("SELECT DISTINCT(e.Dia) FROM emision e INNER JOIN dias ot ON e.Dia = ot.Dia ORDER BY ot.ID ASC;");
                    while ($valores = mysqli_fetch_array($query)) {
                        echo '<option value="' . $valores['Dia'] . '">' . $valores['Dia'] . '</option>';
                    }
                    ?>
                </select>
                <button class="btn btn-custom btn-primary" type="submit" name="enviar2">
                    <i class="fas fa-search"></i> Buscar
                </button>
                <input type="hidden" name="accion" value="Filtro">
            </form>
        </div>

        <?php
        include('Modal-Caps-Total.php');
        $busqueda = "";

        $where = "WHERE emision.dia LIKE '%" . $busqueda . "%' AND anime.Estado = 'Viendo' AND emision.ID > 1 GROUP BY emision.ID";

        if (isset($_GET['enviar'])) {
            $accion1 = $_REQUEST['accion'];
            $busqueda = $day;
            $where = "WHERE emision.dia LIKE '%" . $busqueda . "%' AND anime.Estado = 'Viendo' AND emision.ID > 1 GROUP BY emision.ID";
        } elseif (isset($_GET['borrar'])) {
            $busqueda = "";
            $where = "WHERE emision.dia LIKE '%" . $busqueda . "%' AND anime.Estado = 'Viendo' AND emision.ID > 1 GROUP BY emision.ID";
        } else if (isset($_GET['enviar2'])) {
            $dia   = $_REQUEST['dias'];
            $accion2 = $_REQUEST['accion'];
            $busqueda = $dia;
            $where = "WHERE emision.dia LIKE '%" . $busqueda . "%' AND anime.Estado = 'Viendo' AND emision.ID > 1 GROUP BY emision.ID";
        } else if (isset($_GET['faltantes'])) {
            $where = "WHERE emision.Faltantes > emision.Capitulos AND anime.Estado = 'Viendo' AND emision.ID > 1 GROUP BY emision.ID";
        }


        ?>

        <!-- Tabla de Anime -->
        <div class="content-card">
            <div class="table-container table-responsive">
                <table id="animeTable" class="table custom-table">
                    <thead>
                        <tr>
                            <th>Anime</th>
                            <th>Progreso</th>
                            <th>Estado</th>
                            <th>Día</th>
                            <th>Duración</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql1 = "SELECT 
    emision.ID,
    emision.ID_Anime,
    CONVERT(emision.Temporada USING utf8mb4) COLLATE utf8mb4_general_ci AS Temporada,
    emision.Capitulos,
    emision.Totales,
    emision.Faltantes,
    CONVERT(emision.Dia USING utf8mb4) COLLATE utf8mb4_general_ci AS Dia,
    CONVERT(emision.Duracion USING utf8mb4) COLLATE utf8mb4_general_ci AS Duracion,
    emision.Descargados,
    emision.No_Descargados,
    CONVERT(CONCAT(anime.Nombre, ' ', emision.Temporada) USING utf8mb4) COLLATE utf8mb4_general_ci AS Nombre_Anime, 
    CONVERT(anime.Estado USING utf8mb4) COLLATE utf8mb4_general_ci AS Estado, 
    CONVERT(anime.Nombre USING utf8mb4) COLLATE utf8mb4_general_ci AS Nombre,
    MAX(op.Ano) AS Ano,
    CONVERT(MAX(op.Temporada_Emision) USING utf8mb4) COLLATE utf8mb4_general_ci AS Temporada_Emision,
    CONVERT('' USING utf8mb4) COLLATE utf8mb4_general_ci AS Link
FROM `emision`
INNER JOIN anime ON emision.ID_Anime = anime.id 
LEFT JOIN op ON op.ID_Anime = anime.id                        
$where

UNION ALL

SELECT 
    0 AS ID,
    anime.id AS ID_Anime,
    CONVERT(pendientes.Temporada USING utf8mb4) COLLATE utf8mb4_general_ci AS Temporada,
    pendientes.Vistos AS Capitulos,
    pendientes.Total AS Totales,
    pendientes.Total AS Faltantes,
    CONVERT('Ciclo' USING utf8mb4) COLLATE utf8mb4_general_ci AS Dia,
    CONVERT('00:24' USING utf8mb4) COLLATE utf8mb4_general_ci AS Duracion,
    0 AS Descargados,
    0 AS No_Descargados,
    CONVERT(CONCAT_WS(' ', anime.Nombre, pendientes.Temporada) USING utf8mb4) COLLATE utf8mb4_general_ci AS Nombre_Anime,
    CONVERT(anime.Estado USING utf8mb4) COLLATE utf8mb4_general_ci AS Estado,
    CONVERT(anime.Nombre USING utf8mb4) COLLATE utf8mb4_general_ci AS Nombre,
    MAX(op.Ano) AS Ano,
    CONVERT(MAX(op.Temporada_Emision) USING utf8mb4) COLLATE utf8mb4_general_ci AS Temporada_Emision,
    CONVERT(COALESCE(pendientes.Link, '') USING utf8mb4) COLLATE utf8mb4_general_ci AS Link
FROM anime
INNER JOIN pendientes ON anime.id = pendientes.ID_Anime
LEFT JOIN op ON op.ID_Anime = anime.id
WHERE anime.Estado = 'Viendo'
  AND NOT EXISTS (SELECT 1 FROM emision e WHERE e.ID_Anime = anime.id)
GROUP BY anime.id, pendientes.Temporada, pendientes.Vistos, pendientes.Total, pendientes.Link

UNION ALL

SELECT 
    0 AS ID,
    COALESCE(peliculas.ID_Anime, 0) AS ID_Anime,
    CONVERT('' USING utf8mb4) COLLATE utf8mb4_general_ci AS Temporada,
    0 AS Capitulos,
    1 AS Totales,
    1 AS Faltantes,
    CONVERT('Película' USING utf8mb4) COLLATE utf8mb4_general_ci AS Dia,
    CONVERT('00:00' USING utf8mb4) COLLATE utf8mb4_general_ci AS Duracion,
    0 AS Descargados,
    0 AS No_Descargados,
    CONVERT(CONCAT_WS(' ', anime.Nombre, peliculas.Nombre) USING utf8mb4) COLLATE utf8mb4_general_ci AS Nombre_Anime,
    CONVERT(peliculas.Estado USING utf8mb4) COLLATE utf8mb4_general_ci AS Estado,
    CONVERT(CONCAT_WS(' ', anime.Nombre, peliculas.Nombre) USING utf8mb4) COLLATE utf8mb4_general_ci AS Nombre,
    NULL AS Ano,
    NULL AS Temporada_Emision,
    CONVERT(COALESCE(peliculas.Link, '') USING utf8mb4) COLLATE utf8mb4_general_ci AS Link
FROM peliculas
LEFT JOIN anime ON peliculas.ID_Anime = anime.id
WHERE peliculas.Estado = 'Viendo'
ORDER BY Nombre ASC";

                        $result = mysqli_query($conexion, $sql1);
                        if (!$result) {
                            die("Error en consulta SQL: " . mysqli_error($conexion));
                        }

                        while ($mostrar = mysqli_fetch_array($result)) {
                            // --- NUEVA LÓGICA PARA EL OPENING ---

                            // Inicializamos asumiendo que no tiene opening NUEVO para esta temporada
                            $tieneOpeningCurrentSeason = false;

                            if ($mostrar['Ano'] == $año_actual && $mostrar['Temporada_Emision'] == $temporada_actual) {
                                $tieneOpeningCurrentSeason = true;
                            } else {
                                // Si entra aquí, significa que tiene un opening en la base de datos, pero es VIEJO (de una temporada pasada)
                                $tieneOpeningCurrentSeason = false;
                            }

                            // Verificar si este anime es el anime actual del ciclo
                            $es_anime_ciclo = ($id_anime_ciclo > 0 && (int)$mostrar['ID_Anime'] === $id_anime_ciclo);

                            // ------------------------------------

                            if ($mostrar['Totales'] > 0) {
                                $faltantes = $mostrar['Faltantes'] - $mostrar['Capitulos'];
                                $porcentaje = ($mostrar['Capitulos'] / $mostrar['Totales']) * 100;
                            } else {
                                $faltantes = $mostrar['Faltantes'] - $mostrar['Capitulos'];
                                $porcentaje = 0;
                            }
                        ?>
                            <tr>
                                <td class="fw-500">
                                    <?php if (!empty($mostrar['Link'])): ?>
                                        <a href="<?php echo htmlspecialchars($mostrar['Link']); ?>" class="text-decoration-none text-dark">
                                            <?php echo htmlspecialchars($mostrar['Nombre_Anime'] ?? $mostrar['Temporada']); ?>
                                        </a>
                                    <?php else: ?>
                                        <?php echo htmlspecialchars($mostrar['Nombre_Anime'] ?? $mostrar['Temporada']); ?>
                                    <?php endif; ?>
                                    <?php if ($es_anime_ciclo): ?>
                                        <span class="badge text-white" style="font-size: 0.7em; margin-left: 5px; background-color: #f8961e;" title="Anime actual en tu Ciclo de Pendientes (<?php echo $anime_ciclo_actual['vistos'] . '/' . $anime_ciclo_actual['total']; ?>)">
                                            <i class="fas fa-dragon"></i> En ciclo
                                        </span>
                                    <?php endif; ?>

                                    <?php
                                    // --- 1. Lógica para la alerta "Sin OP" ---
                                    $mostrar_alerta_op = false;
                                    if (!$tieneOpeningCurrentSeason) {
                                        $residuo = ($mostrar['Capitulos'] ?? 0) % 12;
                                        if ($residuo == 1 || $residuo == 2) {
                                            $mostrar_alerta_op = true;
                                        }
                                    }

                                    // --- 2. Lógica para la alerta de Descargados Pendientes (Puntito Naranjo) ---
                                    $descargados    = intval($mostrar['Descargados'] ?? 0);
                                    $no_descargados = intval($mostrar['No_Descargados'] ?? 0);
                                    $faltantes_descarga      = $descargados - $no_descargados;
                                    ?>

                                    <!-- Renderizado de Alerta: Sin OP -->
                                    <?php if ($mostrar_alerta_op): ?>
                                        <span class="badge bg-info text-white" style="font-size: 0.7em; margin-left: 5px;">
                                            <i class="fas fa-music"></i> Sin OP
                                        </span>
                                    <?php endif; ?>

                                    <!-- Renderizado de Alerta: Descargados Pendientes (Puntito Naranjo) -->
                                    <?php if ($faltantes_descarga != 0): ?>
                                        <?php
                                        // Cambia el color si es positivo o negativo
                                        $bg_badge = ($faltantes_descarga > 0) ? 'bg-warning text-dark' : 'bg-danger text-white';
                                        $dot_color = ($faltantes_descarga > 0) ? '#fd7e14' : '#dc3545';
                                        $texto_signo = ($faltantes_descarga > 0) ? "+{$faltantes_descarga}" : $faltantes_descarga;
                                        ?>
                                        <span class="badge rounded-pill <?php echo $bg_badge; ?>" style="font-size: 0.7em; margin-left: 5px;" title="<?php echo $faltantes_descarga; ?> episodio(s)">
                                            <span style="height: 7px; width: 7px; background-color: <?php echo $dot_color; ?>; border-radius: 50%; display: inline-block; margin-right: 3px;"></span>
                                            <?php echo $texto_signo; ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="progress-cell">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress flex-grow-1">
                                                <div class="progress-bar bg-<?php echo $porcentaje == 100 ? 'success' : 'primary' ?>"
                                                    role="progressbar"
                                                    style="width: <?php echo $porcentaje ?>%"
                                                    aria-valuenow="<?php echo $porcentaje ?>"
                                                    aria-valuemin="0"
                                                    aria-valuemax="100">
                                                </div>
                                            </div>
                                            <span class="small"><?php echo $mostrar['Capitulos'] ?>/<?php echo $mostrar['Totales'] ?></span>
                                        </div>
                                    </div>
                                    <div class="progress-celu">
                                        <span class="small"><?php echo $mostrar['Capitulos'] ?>/<?php echo $mostrar['Totales'] ?></span>
                                    </div>
                                </td>
                                <td>
                                    <span class="episode-badge <?php echo $faltantes > 0 ? 'episode-pending' : 'episode-watched' ?>">
                                        <?php echo $faltantes > 0 ? $faltantes . ' pendientes' : 'Al día' ?>
                                    </span>
                                </td>
                                <td><span class="day-badge"><?php echo $mostrar['Dia'] ?></span></td>
                                <td><?php echo substr($mostrar['Duracion'], 3); ?> min</td>
                                <td data-label="Acciones">
                                    <div class="action-buttons">
                                        <button type="button"
                                            class="action-button bg-success"
                                            data-toggle="modal"
                                            data-target="#editChildresn7<?php echo $mostrar['ID']; ?>"
                                            aria-label="Aprobar">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button type="button"
                                            class="action-button bg-primary"
                                            data-tooltip="Editar"
                                            data-toggle="modal"
                                            data-target="#editChildresn5<?php echo $mostrar['ID']; ?>"
                                            aria-label="Editar">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button"
                                            class="action-button bg-danger"
                                            data-tooltip="Eliminar"
                                            data-toggle="modal"
                                            data-target="#editChildresn6<?php echo $mostrar['ID']; ?>"
                                            aria-label="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php
                            include('Modal-Caps.php');
                            include('ModalEditar-Emision.php');
                            include('ModalDelete-Emision.php');
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            $('#animeTable').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/es-ES.json'
                },
                responsive: true,
                order: [],
                pageLength: 25
            });
        });

        function myFunction() {
            const filterSection = document.getElementById("myDIV");
            filterSection.style.display = filterSection.style.display === "none" ? "block" : "none";
        }

        // Tu código existente para el botón de marcar todos como vistos
        document.getElementById('miBoton').addEventListener('click', function() {
            Swal.fire({
                icon: 'info',
                title: 'Consulta!',
                text: '¿Desea marcar como vistos todos los animes del dia <?php echo $day ?> en Emision?',
                showCancelButton: true,
                cancelButtonColor: '#d33',
                confirmButtonText: "SI",
                cancelButtonText: "NO"
            }).then((result) => {
                if (result.isConfirmed) {

                    Swal.fire({
                        title: 'Mensaje importante',
                        text: 'Serás redirigido en 3 segundos...',
                        icon: 'warning',
                        showConfirmButton: false, // Oculta los botones
                        timer: 3000, // Tiempo en milisegundos (5 segundos en este caso)
                        timerProgressBar: true,
                        allowOutsideClick: false,
                        onBeforeOpen: () => {
                            Swal.showLoading();
                        },
                        onClose: () => {
                            // Redirige a otra página después de que termine el temporizador
                            window.location.href = 'vistos.php';
                        }
                    });

                    // Redirige a otra página después de 5 segundos incluso si el usuario no cierra la alerta
                    setTimeout(() => {
                        window.location.href = 'vistos.php';
                    }, 3000);
                }
            })
        });
    </script>
</body>



</html>