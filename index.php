<?php

session_start();

require_once 'config/config.php';
require_once 'models/conexion.php';

// Controllers
require_once 'controllers/AuthController.php';
require_once 'controllers/ControllerReserva.php';
require_once 'controllers/pdfController.php';
require_once 'controllers/excelController.php';
require_once 'controllers/emailController.php'; 

// Models
require_once 'models/user.php';
require_once 'models/reserva.php';


$auth = new AuthController();
$reserva = new ReservaController();
$pdf = new pdfController();
$excel = new excelController();
$email = new emailController(); 


$action = $_GET['action'] ?? 'home';

switch ($action) {

    // 🔹 AUTH
    case 'getFormRegisterUser':
        $auth->getFormRegisterUser();
        break;

    case 'getFormLoginUser':
        $auth->getFormLoginUser();
        break;

    case 'registerUser':
        $auth->registerUser($_POST);
        break;

    case 'loginUser':
        $auth->loginUser($_POST);
        break;

    case 'logout':
        $auth->logoutUser();
        break;


    // 🔹 INTERFAZ
    case 'interfaz':
        $reserva->interfaz();
        break;


    // 🔹 RESERVAS
    case 'crearReserva':
        $reserva->formReserva();
        break;

    case 'guardarReserva':
        $reserva->guardarReserva($_POST);
        break;

    case 'eliminarReserva':
        $reserva->eliminarReserva($_GET['id']);
        break;

    case 'editarReserva':
        $reserva->editarReserva($_GET['id']);
        break;

    case 'actualizarReserva':
        $reserva->actualizarReserva($_POST);
        break;

    case 'getRoomsByType':
        $reserva->getRoomsByType();
        break;


    // 🔹 PDF
    case 'generarPDF':
        $pdf->generarPDF($_GET['id']);
        break;


    // 🔹 EXCEL
    case 'generarExcel':
        $excel->generarExcel();
        break;


    // 🔹 EMAIL
    case 'enviarCorreo':
        $email->enviarCorreo();
        break;


    // 🔹 DEFAULT
    case 'home':
    default:
        require 'views/home.php';
        break;
}