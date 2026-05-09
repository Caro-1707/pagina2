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

    $errores = [];

    $fecha_inicio = $datos['fecha_inicio'] ?? '';
    $fecha_final  = $datos['fecha_final'] ?? '';
    $habitacion_id = $datos['habitacion_id'] ?? '';

    //  VALIDACIONES
    if (empty($fecha_inicio)) {
        $errores[] = "La fecha de inicio es obligatoria";
    }

    if (empty($fecha_final)) {
        $errores[] = "La fecha final es obligatoria";
    }

    if (empty($habitacion_id)) {
        $errores[] = "Debe seleccionar una habitación";
    }

    $hoy = date('Y-m-d');

    if ($fecha_inicio < $hoy) {
        $errores[] = "La fecha de inicio no puede ser menor a hoy";
    }

    if ($fecha_final <= $fecha_inicio) {
        $errores[] = "La fecha final debe ser mayor a la inicial";
    }

    if (!empty($errores)) {
        $_SESSION['errors'] = $errores;
        header('Location: index.php?action=crearReserva');
        exit;
    }

    
    $reserva = new Reserva();
    $user_id = $_SESSION['user']['id'];

    $reserva->guardar($datos, $user_id);
    

    header('Location: index.php?action=interfaz');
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