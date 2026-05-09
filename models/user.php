<?php

class User {

    // 🔹 validar si existe usuario
    public function validateUser($email) {

        $conexion = new Conexion();
        $conexion->conectar();

        $sql = "SELECT id FROM users WHERE email = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        $exists = $result->num_rows > 0;

        $conexion->desconectar();
        return $exists;
    }


    // 🔹 registrar usuario
    public function registerUser($data) {

        $conexion = new Conexion();
        $conexion->conectar();

        $hash = password_hash($data['password'], PASSWORD_DEFAULT);

        $sql = "INSERT INTO users 
        (document_type_id, document_number, name, last_name, phone, email, password)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conexion->prepare($sql);
        $stmt->bind_param(
            "iisssss",
            $data['document_type_id'],
            $data['document_number'],
            $data['name'],
            $data['last_name'],
            $data['phone'],
            $data['email'],
            $hash
        );

        $stmt->execute();

        $filas = $stmt->affected_rows;

        $conexion->desconectar();
        return $filas;
    }


    // 🔹 login
    public function loginUser($email, $password) {

        $conexion = new Conexion();
        $conexion->conectar();

        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                $conexion->desconectar();
                return $user;
            }
        }

        $conexion->desconectar();
        return null;
    }


    // 🔹 tipos de documento (ESTO FALTABA)
    public function getDocumentTypes() {

        $conexion = new Conexion();
        $conexion->conectar();

        $sql = "SELECT * FROM document";
        $conexion->query($sql);

        $result = $conexion->getResult();
        $data = $result->fetch_all(MYSQLI_ASSOC);

        $conexion->desconectar();
        return $data;
    }


    // 🔹 validar registro (aquí estaba el error)
    public function validarRegistro($data) {

        $errores = [];

        if (empty($data['email'])) {
            $errores[] = "Email requerido";
        }

        if (empty($data['password']) || strlen($data['password']) < 6) {
            $errores[] = "Password mínimo 6 caracteres";
        }

        if (empty($data['name'])) {
            $errores[] = "Nombre requerido";
        }

        return $errores;
    }
}