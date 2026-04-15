<?php
class Turno {

    public static function obtenerPorFecha($conn, $barberia_id, $fecha) {

        $stmt = $conn->prepare("
            SELECT 
                t.id,
                t.barbero_id,
                t.cliente_id,
                u.nombre AS cliente,
                t.servicio_id,
                s.nombre AS servicio,
                t.hora,
                t.fecha,
                t.estado,
                t.precio
            FROM turnos t
            JOIN usuarios u ON t.cliente_id = u.id
            JOIN servicios s ON t.servicio_id = s.id
            WHERE t.barberia_id = ?
              AND t.fecha = ?
              AND t.estado != 'cancelado'
            ORDER BY t.hora ASC
        ");

        $stmt->bind_param("is", $barberia_id, $fecha);
        $stmt->execute();

        $result = $stmt->get_result();
        $turnos = [];

        while ($row = $result->fetch_assoc()) {
            $turnos[] = $row;
        }

        return $turnos;
    }


    public static function obtenerPorBarbero($conn, $barbero_id, $barberia_id = null) {

        if ($barberia_id) {
            $stmt = $conn->prepare("
                SELECT 
                    t.id,
                    t.barbero_id,
                    t.cliente_id,
                    u.nombre AS cliente,
                    t.servicio_id,
                    s.nombre AS servicio,
                    t.hora,
                    t.fecha,
                    t.estado,
                    t.precio
                FROM turnos t
                JOIN usuarios u ON t.cliente_id = u.id
                JOIN servicios s ON t.servicio_id = s.id
                WHERE t.barbero_id = ?
                  AND t.barberia_id = ?
                ORDER BY t.fecha ASC, t.hora ASC
            ");
            $stmt->bind_param("ii", $barbero_id, $barberia_id);

        } else {
            $stmt = $conn->prepare("
                SELECT 
                    t.id,
                    t.barbero_id,
                    t.cliente_id,
                    u.nombre AS cliente,
                    t.servicio_id,
                    s.nombre AS servicio,
                    t.hora,
                    t.fecha,
                    t.estado,
                    t.precio
                FROM turnos t
                JOIN usuarios u ON t.cliente_id = u.id
                JOIN servicios s ON t.servicio_id = s.id
                WHERE t.barbero_id = ?
                ORDER BY t.fecha ASC, t.hora ASC
            ");
            $stmt->bind_param("i", $barbero_id);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        $turnos = [];
        while ($row = $result->fetch_assoc()) {
            $turnos[] = $row;
        }

        return $turnos;
    }


    public static function crear($conn, $cliente_id, $barbero_id, $barberia_id, $fecha, $hora, $servicio_id = null, $precio = null) {

        $precio = $precio ?? 0;

        $stmt = $conn->prepare("
            INSERT INTO turnos 
            (cliente_id, barbero_id, barberia_id, fecha, hora, servicio_id, precio, estado)
            VALUES (?, ?, ?, ?, ?, ?, ?, 'pendiente')
        ");

        $stmt->bind_param(
            "iiissii",
            $cliente_id,
            $barbero_id,
            $barberia_id,
            $fecha,
            $hora,
            $servicio_id,
            $precio
        );

        return $stmt->execute();
    }
}
?>