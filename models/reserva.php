<?php

class Reserva {

    // 🔹 Obtener todas las habitaciones
    public function obtenerHabitaciones() {

        $conexion = new Conexion();
        $conexion->conectar();

        $sql = "SELECT 
                    h.id,
                    h.numero_camas,
                    h.descripcion,
                    h.precio,
                    c.nombre AS categoria
                FROM habitaciones h
                INNER JOIN categorias c 
                    ON h.categoria_id = c.id";

        $conexion->query($sql);

        $result = $conexion->getResult();

        $data = $result->fetch_all(MYSQLI_ASSOC);

        $conexion->desconectar();

        return $data;
    }


    // 🔹 Habitaciones por categoría
    public function obtenerHabitacionesPorCategoria($categoria_id) {

        $conexion = new Conexion();
        $conexion->conectar();

        $sql = "SELECT 
                    id,
                    numero_camas,
                    descripcion,
                    precio
                FROM habitaciones
                WHERE categoria_id = ?";

        $stmt = $conexion->prepare($sql);

        $stmt->bind_param("i", $categoria_id);

        $stmt->execute();

        $result = $stmt->get_result();

        $data = $result->fetch_all(MYSQLI_ASSOC);

        $conexion->desconectar();

        return $data;
    }


    // 🔹 Guardar reserva
    public function guardar($datos, $user_id) {

    $conexion = new Conexion();
    $conexion->conectar();

    $sql = "INSERT INTO reservas 
    (
        fecha_inicio,
        fecha_final,
        habitacion_id,
        n_personas,
        precio,
        user_id
    )
    
    VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conexion->prepare($sql);

    $stmt->bind_param(
        "ssiidi",

        $datos['fecha_inicio'],
        $datos['fecha_final'],
        $datos['habitacion_id'],
        $datos['persona'],
        $datos['precio'],
        $user_id
    );

    $stmt->execute();

    $filas = $stmt->affected_rows;

    $conexion->desconectar();

    return $filas;
}

    // 🔹 Obtener reservas por usuario
    public function obtenerPorUsuario($user_id) {

        $conexion = new Conexion();
        $conexion->conectar();

        $sql = "SELECT 
                    r.id,
                    r.fecha_inicio,
                    r.fecha_final,
                    r.n_personas,
                    r.precio,
                    h.numero_camas,
                    c.nombre AS categoria
                FROM reservas r
                INNER JOIN habitaciones h 
                    ON r.habitacion_id = h.id
                INNER JOIN categorias c 
                    ON h.categoria_id = c.id
                WHERE r.user_id = ?";

        $stmt = $conexion->prepare($sql);

        $stmt->bind_param("i", $user_id);

        $stmt->execute();

        $result = $stmt->get_result();

        $data = $result->fetch_all(MYSQLI_ASSOC);

        $conexion->desconectar();

        return $data;
    }


    // 🔹 Obtener reserva por ID
    public function obtenerPorId($id) {

    $conexion = new Conexion();
    $conexion->conectar();

    $sql = "SELECT 
                r.*,
                h.numero_camas,
                h.precio,
                c.nombre AS categoria
            FROM reservas r
            INNER JOIN habitaciones h 
                ON r.habitacion_id = h.id
            INNER JOIN categorias c 
                ON h.categoria_id = c.id
            WHERE r.id = ?";

    $stmt = $conexion->prepare($sql);

    $stmt->bind_param("i", $id);

    $stmt->execute();

    $result = $stmt->get_result();

    $data = $result->fetch_assoc();

    $conexion->desconectar();

    return $data;
}


    // 🔹 Actualizar reserva
    public function actualizar($datos) {

        $conexion = new Conexion();
        $conexion->conectar();

        $sql = "UPDATE reservas 
                SET fecha_inicio = ?,
                    fecha_final = ?
                WHERE id = ?";

        $stmt = $conexion->prepare($sql);

        $stmt->bind_param(
            "ssi",
            $datos['fecha_inicio'],
            $datos['fecha_final'],
            $datos['id']
        );

        $stmt->execute();

        $filas = $stmt->affected_rows;

        $conexion->desconectar();

        return $filas;
    }


    // 🔹 Eliminar reserva
    public function eliminar($id) {

        $conexion = new Conexion();
        $conexion->conectar();

        $sql = "DELETE FROM reservas WHERE id = ?";

        $stmt = $conexion->prepare($sql);

        $stmt->bind_param("i", $id);

        $stmt->execute();

        $filas = $stmt->affected_rows;

        $conexion->desconectar();

        return $filas;
    }


    // 🔹 Categorías por piso
    public function getCategoriesByFloor($piso) {

        $conexion = new Conexion();
        $conexion->conectar();

        $sql = "SELECT DISTINCT c.id, c.nombre
                FROM habitaciones h
                INNER JOIN categorias c 
                    ON h.categoria_id = c.id
                WHERE h.piso = ?";

        $stmt = $conexion->prepare($sql);

        $stmt->bind_param("i", $piso);

        $stmt->execute();

        $result = $stmt->get_result();

        $data = $result->fetch_all(MYSQLI_ASSOC);

        $conexion->desconectar();

        header('Content-Type: application/json');

        echo json_encode([
            "data" => $data
        ]);
    }


    // 🔹 Obtener reservas para PDF
    public function getReservas() {

        $conexion = new Conexion();
        $conexion->conectar();

        $sql = "SELECT 
                    u.name,
                    h.numero_camas,
                    r.fecha_inicio,
                    r.fecha_final
                FROM reservas r
                INNER JOIN users u 
                    ON r.user_id = u.id
                INNER JOIN habitaciones h 
                    ON r.habitacion_id = h.id";

        $conexion->query($sql);

        $result = $conexion->getResult();

        $reservas = $result->fetch_all(MYSQLI_ASSOC);

        $conexion->desconectar();

        return $reservas;
    }

}

?>