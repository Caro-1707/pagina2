<?php
class EmailController{
    public function sendEmail(){
        echo"enviando email desde el controlador";
        require_once 'views/reportes/email.php';
    }
}