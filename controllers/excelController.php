<?php

require_once __DIR__ . '/../models/Reserva.php';

class ExcelController {

    public function generarExcel() {

        // VALIDAR SESIÓN
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?action=getFormLoginUser');
            exit;
        }

        // OBTENER USUARIO
        $user_id = $_SESSION['user']['id'];

        // OBTENER RESERVAS
        $reservaModel = new Reserva();
        $reservas = $reservaModel->obtenerPorUsuario($user_id);

        // ENVIAR DATOS A LA VISTA
        require_once __DIR__ . '/../views/reportes/excel.php';
    }
}