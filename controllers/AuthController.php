<?php

class AuthController {

    public function getFormLoginUser() {
        require 'views/auth/login.php';
    }


    public function getFormRegisterUser() {

        $user = new User();
        $_SESSION['documentTypes'] = $user->getDocumentTypes();

        require 'views/auth/register.php';
    }


    public function registerUser($datos) {

        $user = new User();

        $errores = $user->validarRegistro($datos);

        if (!empty($errores)) {
            $_SESSION['errors'] = $errores;
            $_SESSION['old'] = $datos;

            header('Location: index.php?action=getFormRegisterUser');
            exit;
        }

        if ($user->validateUser($datos['email'])) {
            $_SESSION['errors'] = ['general' => 'El usuario ya existe'];
            $_SESSION['old'] = $datos;

            header('Location: index.php?action=getFormRegisterUser');
            exit;
        }

        $user->registerUser($datos);

        $_SESSION['success'] = "Usuario registrado correctamente";

        header('Location: index.php?action=getFormLoginUser');
        exit;
    }


    public function loginUser($datos) {

        $user = new User();

        $result = $user->loginUser(
            $datos['email'],
            $datos['password']
        );

        if ($result) {
            $_SESSION['user'] = $result;

            header('Location: index.php?action=interfaz');
            exit;
        }

        $_SESSION['errors'] = ['general' => 'Credenciales incorrectas'];

        header('Location: index.php?action=getFormLoginUser');
        exit;
    }


    public function logoutUser() {
        session_destroy();
        header('Location: index.php?action=getFormLoginUser');
        exit;
    }
}