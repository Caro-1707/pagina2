<?php
class Conexion {

    private $mySQLI;
    private $sql;          
    private $result;
    private $filasAfectadas;

    public function conectar() {
        $host = 'localhost';
        $db  = 'pagina';
        $user = 'root';
        $password = '';

        $this->mySQLI = new mysqli($host, $user, $password, $db);

        if ($this->mySQLI->connect_error) {
            throw new Exception('Error de conexión: ' . $this->mySQLI->connect_error);
        }
    }

    public function desconectar() {
        $this->mySQLI->close();
    }

    public function query($sql) {
        $this->sql = $sql;
        $this->result = $this->mySQLI->query($sql);
        $this->filasAfectadas = $this->mySQLI->affected_rows;
    }

    public function prepare($sql) {
        return $this->mySQLI->prepare($sql);
    }

    public function getResult() {
        return $this->result;
    }

    public function getFilasAfectadas() {
        return $this->filasAfectadas;
    }

    //  IMPORTANTE: acceso directo a mysqli
    public function getConnection() {
        return $this->mySQLI;
    }
}