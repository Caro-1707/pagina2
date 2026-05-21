<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';

class EmailController {

    public function enviarCorreo() {

        // 🔹 VALIDAR SESIÓN
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=getFormLoginUser");
            exit;
        }

        $usuario = $_SESSION['user'];

        $mail = new PHPMailer(true);

        try {

            // 🔹 CONFIGURACIÓN SMTP
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;

            // 🔹 TU CORREO
            $mail->Username   = 'angiecarolinacastanotrujillo@gmail.com';

            // 🔹 CONTRASEÑA DE APLICACIÓN
            $mail->Password   = 'mndx dqgr ngpv ssbk';

            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            // 🔹 REMITENTE
            $mail->setFrom(
                'angiecarolinacastanotrujillo@gmail.com',
                'Hotel Paraiso'
            );

            // 🔹 DESTINATARIO
            $mail->addAddress(
                $usuario['email'],
                $usuario['name']
            );

            // 🔹 CONTENIDO
            $mail->isHTML(true);

            $mail->Subject = 'Reserva realizada correctamente';

            ob_start();

            include __DIR__ . '/../views/reportes/email.php';

            $contenido = ob_get_clean();

            $mail->Body = $contenido;

            // 🔹 ENVIAR
            $mail->send();

            $_SESSION['success'] = "Correo enviado correctamente";

        } catch (Exception $e) {

            $_SESSION['errors']['general'] =
                "Error al enviar correo: {$mail->ErrorInfo}";
        }

       
    }
}