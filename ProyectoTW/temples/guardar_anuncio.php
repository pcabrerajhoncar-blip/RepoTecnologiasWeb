<?php
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $estado = $_POST['estado'] ?? 'Disponible';
    $ubicacion = $_POST['ubicacion'] ?? '';
    $pago = $_POST['pago'] ?? 0;
    $modalidad = $_POST['modalidad'] ?? 'Presencial';
    $tipo = $_POST['tipo'] ?? 'Trabajo';

    if (!empty($titulo) && !empty($descripcion)) {
        try {
            // Ajustamos a la nueva tabla 'anuncio' y usamos el idUsuario 1 por ahora
            
            $sql = "INSERT INTO anuncio (titulo, descripcion, estado, ubicacion, pagoReferencia, modalidad, tipoAnuncio, idUsuario) VALUES (?, ?, ?, ?, ?, ?, ?, 1)";
            $stmt = $conn->prepare($sql);
            
            // En PDO, pasamos los datos directamente en un arreglo dentro de execute
            if ($stmt->execute([$titulo, $descripcion, $estado, $ubicacion, $pago, $modalidad, $tipo])) {
                header("Location: ../AnunciosCreados.php?mensaje=guardado");
                exit();
            } else {
                throw new Exception("Error al insertar el anuncio");
            }   
        } catch (Exception $e) {
            die("Error al guardar: " . $e->getMessage());
        }
    }
}
