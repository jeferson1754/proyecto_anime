<?php
// Aseguramos que $estado sea siempre texto antes de armar el enlace
$estado_filtro = is_string($estado ?? '') ? $estado : '';

if (isset($_GET['borrar'])) {
   $link = "./?estado=&accion=Filtro&borrar=";
} else if (isset($_GET['filtrar'])) {
   $link = "./?estado=" . urlencode($estado_filtro) . "&accion=Filtro&filtrar=";
} else if (isset($_GET['buscar'])) {
   $link = "./?busqueda_anime=" . urlencode($busqueda ?? '') . "&estado=" . urlencode($estado_filtro) . "&temporada=" . urlencode($temporada ?? '') . "&buscar=";
} else {
   $link = "./";
}

echo "<input type='hidden' name='link' value='" . htmlspecialchars($link, ENT_QUOTES, 'UTF-8') . "'>";
?>