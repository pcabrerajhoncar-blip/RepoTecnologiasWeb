<?php
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';

    if (!empty($id)) {
        try {
            // Ajustamos a la nueva tabla 'anuncio' y la columna 'idAnuncio'
            $sql = "DELETE FROM anuncio WHERE idAnuncio = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$id]);

            // Redirigir de vuelta con éxito
            header("Location: ../AnunciosCreados.php?mensaje=eliminado");
            exit();
        } catch (Exception $e) {
            die("Error al eliminar: " . $e->getMessage());
        }
    }
}