<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/configuraciones/bd.php';
$conexionBD=BD::crearInstancia();

$query = $conexionBD->prepare("SELECT cod_propiedad, titulo, direccion, precio, habitaciones, imagen FROM propiedades");
$query->execute();
$lista_propiedades = $query->fetchAll(PDO::FETCH_ASSOC); // <-- Aquí está la corrección

// Verifica que los datos se obtengan correctamente
//echo "<pre>";//print_r($lista_propiedades);
//echo "</pre>";

?>