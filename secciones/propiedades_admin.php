<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '../configuraciones/bd.php';
$conexionBD = bd::crearInstancia();
      
    session_start();
    $correo = isset($_SESSION['correo']) ? $_SESSION['correo'] : 'No hay usuario';
    $tipo = isset($_SESSION['tipo']) ? $_SESSION['tipo'] : 'No definido';
    


    $accion = isset($_POST['accion']) ? $_POST['accion'] : null;

    if ($accion) {
            switch ($accion) {
                case 'agregar':

                    if (isset($_POST['titulo'], $_POST['direccion'], $_POST['precio'], $_POST['habitaciones'])) {
                        $titulo = $_POST['titulo'];
                        $direccion = $_POST['direccion'];
                        $precio = $_POST['precio'];
                        $habitaciones = $_POST['habitaciones'];
        
                        // Verificar si se subió una imagen
                        $ruta_imagen = null;
                        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
                            $directorio_subida = "/app/uploads/";
                            $nombre_archivo = basename($_FILES['imagen']['name']);
                            $ruta_imagen = $directorio_subida . $nombre_archivo;
        
                            move_uploaded_file($_FILES['imagen']['tmp_name'], $_SERVER['DOCUMENT_ROOT'] . $ruta_imagen);
                        }
    
                        // Query preparada
                        $query = $conexionBD->prepare("
                            INSERT INTO propiedades (titulo, direccion, precio, habitaciones, imagen, fk_correo, fk_tipo) 
                            VALUES (:titulo, :direccion, :precio, :habitaciones, :imagen, :correo, :tipo)
                        ");
    
                        // Enlazar parámetros
                        $query->bindParam(':titulo', $titulo, PDO::PARAM_STR);
                        $query->bindParam(':direccion', $direccion, PDO::PARAM_STR);
                        $query->bindParam(':precio', $precio, PDO::PARAM_INT);
                        $query->bindParam(':habitaciones', $habitaciones, PDO::PARAM_INT);
                        $query->bindParam(':imagen', $ruta_imagen, PDO::PARAM_STR);
                        $query->bindParam(':correo', $correo, PDO::PARAM_STR);
                        $query->bindParam(':tipo', $tipo, PDO::PARAM_STR);

                        $query->execute();}
                        break;
                    
                   
                case 'actualizar':
                    if (isset($_POST['cod_propiedad'], $_POST['titulo'], $_POST['direccion'], $_POST['precio'], $_POST['habitaciones'])) {
                        $cod_propiedad = $_POST['cod_propiedad'];
                        $titulo = $_POST['titulo'];
                        $direccion = $_POST['direccion'];
                        $precio = $_POST['precio'];
                        $habitaciones = $_POST['habitaciones'];
        
                        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
                            $directorio_subida = "uploads/";
                            $nombre_archivo = basename($_FILES['imagen']['name']);
                            $ruta_imagen = $directorio_subida . $nombre_archivo;
                            move_uploaded_file($_FILES['imagen']['tmp_name'], $_SERVER['DOCUMENT_ROOT'] . $ruta_imagen);
        
                            $query = $conexionBD->prepare("UPDATE propiedades SET 
                                titulo = :titulo, 
                                direccion = :direccion, 
                                precio = :precio, 
                                habitaciones = :habitaciones, 
                                imagen = :imagen
                                WHERE cod_propiedad = :cod_propiedad");
        
                            $query->bindParam(':imagen', $ruta_imagen, PDO::PARAM_STR);
                        } else {
                            $query = $conexionBD->prepare("UPDATE propiedades SET 
                                titulo = :titulo, 
                                direccion = :direccion, 
                                precio = :precio, 
                                habitaciones = :habitaciones
                                WHERE cod_propiedad = :cod_propiedad");
                        }
        
                        $query->bindParam(':titulo', $titulo, PDO::PARAM_STR);
                        $query->bindParam(':direccion', $direccion, PDO::PARAM_STR);
                        $query->bindParam(':precio', $precio, PDO::PARAM_INT);
                        $query->bindParam(':habitaciones', $habitaciones, PDO::PARAM_INT);
                        $query->bindParam(':cod_propiedad', $cod_propiedad, PDO::PARAM_INT);
        
                        $query->execute();
                    }
                    break;

                case 'borrar':
                    if (isset($_POST['cod_propiedad_borrar'])) {
                        $cod_propiedad = $_POST['cod_propiedad_borrar'];
                        $query = $conexionBD->prepare("DELETE FROM propiedades WHERE cod_propiedad = :cod_propiedad");
                        $query->bindParam(':cod_propiedad', $cod_propiedad, PDO::PARAM_INT);
                        $query->execute();
                    }
                    break;
                
            }};
    
    $query = $conexionBD->prepare("SELECT cod_propiedad, titulo,direccion,precio,habitaciones, imagen FROM propiedades WHERE fk_correo= :correo and fk_tipo= :tipo "); //datos quemados hay que recuperar
    $query->bindParam(':correo', $correo, PDO::PARAM_STR);
    $query->bindParam(':tipo', $tipo, PDO::PARAM_STR); 
    $query->execute();
    $lista_propiedades = $query->fetchAll();
    
    ?>

    