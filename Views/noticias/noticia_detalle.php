<?php
// noticia_detalle.php
require_once __DIR__ . '/NoticiaDetallePage.php';

// Obtener ID de la URL
$id = $_GET['id'] ?? 0;

// Instanciar la página y renderizar
$page = new NoticiaDetallePage($id);
$page->render();
