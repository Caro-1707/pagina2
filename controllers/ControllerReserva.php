<?php
class ReservaController {

    public function formReserva() {

        if (!isset($_SESSION['user'])) {
            header('Location: index.php?action=getFormLoginUser');
            exit;
        }

        $reserva = new Reserva();
        $_SESSION['habitaciones'] = $reserva->obtenerHabitaciones();

        require 'views/reserva/formularioReserva.php';
    }

   public function guardarReserva($datos) {

    if (!isset($_SESSION['user'])) {
        header('Location: index.php?action=getFormLoginUser');
        exit;
    }

    $reserva = new Reserva();

    $user_id = $_SESSION['user']['id'];

    
    $guardar = $reserva->guardar($datos, $user_id);

    
    if ($guardar > 0) {

        
        require_once 'controllers/emailController.php';

        $email = new EmailController();
        $email->enviarCorreo();

        $_SESSION['success'] = "Reserva realizada correctamente";
    }

    header('Location: index.php?action=interfaz');
    exit;
}

    public function interfaz() {

        if (!isset($_SESSION['user'])) {
            header('Location: index.php?action=getFormLoginUser');
            exit;
        }

        $reserva = new Reserva();
        $user_id = $_SESSION['user']['id'];

        $_SESSION['reservas'] = $reserva->obtenerPorUsuario($user_id);

        require 'views/interfaz.php';
    }

    public function eliminarReserva($id) {
        $reserva = new Reserva();
        $reserva->eliminar($id);

        header('Location: index.php?action=interfaz');
    }

    public function editarReserva($id) {
        $reserva = new Reserva();
        $_SESSION['reserva'] = $reserva->obtenerPorId($id);

        require 'views/reserva/editar.php';
    }

    public function actualizarReserva($datos) {
        $reserva = new Reserva();
        $reserva->actualizar($datos);

        header('Location: index.php?action=interfaz');
    }

    //  AJAX (categorías → habitaciones)
    public function getRoomsByType() {

        header('Content-Type: application/json');

        $categoria_id = $_GET['categoria_id'] ?? 0;

        $reserva = new Reserva();
        $data = $reserva->obtenerHabitacionesPorCategoria($categoria_id);

        echo json_encode([
            "ok" => true,
            "data" => $data
        ]);
    }

    
       

        }
?>