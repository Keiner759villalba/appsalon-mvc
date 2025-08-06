<?php

namespace Classes;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Email {
    public $email;
    public $nombre;
    public $token;

    public function __construct($email, $nombre, $token) {
        $this->email = $email;
        $this->nombre = $nombre;
        $this->token = $token;
    }

    public function enviarConfirmacion() {
            $mail = new PHPMailer(true);

        
            

            $mail->isSMTP();
            $mail->Host = $_ENV['EMAIL_HOST'];
            $mail->SMTPAuth = true;
            $mail->Port = $_ENV['EMAIL_PORT'];
            $mail->Username = $_ENV['EMAIL_USER'];
            $mail->Password = $_ENV['EMAIL_PASSWORD'];

            // **AGREGA ESTA LÍNEA PARA FORZAR EL MÉTODO DE AUTENTICACIÓN**
            $mail->SMTPSecure = 'tls'; // Mailtrap soporta STARTTLS en el puerto 2525.
                                     // Tu log muestra STARTTLS, así que esto es correcto.
            $mail->AuthType = 'PLAIN'; // <-- FUERZA LA AUTENTICACIÓN A PLAIN O LOGIN

            $mail->setFrom('kjvillalbal@ufpso.edu.co', 'AppSalon');
            $mail->addAddress($this->email, $this->nombre);

            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';
            $mail->Subject = 'Confirma tu cuenta';

            $contenido = "<html>";
            $contenido .= "<p><strong>Hola " . $this->nombre  . "</strong>, has creado tu cuenta y solo debes confirmarla presionando el siguiente enlace:</p>";
            $contenido .= "<p><a href='" . $_ENV['APP_URL']    ."/confirmar-cuenta?token=". $this->token ."'>Confirmar Cuenta</a></p>";
            $contenido .= "</html>";

            $mail->Body = $contenido;

            $exito = $mail->send();

            

        
    }
    public function enviarIntrucciones(){
        $mail = new PHPMailer(true);

        
            

            $mail->isSMTP();
            $mail->Host = $_ENV['EMAIL_HOST'];
            $mail->SMTPAuth = true;
            $mail->Port = $_ENV['EMAIL_PORT'];
            $mail->Username = $_ENV['EMAIL_USER'];
            $mail->Password = $_ENV['EMAIL_PASSWORD'];

            // **AGREGA ESTA LÍNEA PARA FORZAR EL MÉTODO DE AUTENTICACIÓN**
            $mail->SMTPSecure = 'tls'; // Mailtrap soporta STARTTLS en el puerto 2525.
                                     // Tu log muestra STARTTLS, así que esto es correcto.
            $mail->AuthType = 'PLAIN'; // <-- FUERZA LA AUTENTICACIÓN A PLAIN O LOGIN

            $mail->setFrom('kjvillalbal@ufpso.edu.co', 'AppSalon');
            $mail->addAddress($this->email, $this->nombre);

            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';
            $mail->Subject = 'Reestablece tu password';

            $contenido = "<html>";
            $contenido .= "<p><strong>Hola " . $this->nombre  . "</strong>, has solicitado reestablecer tu password, sigue el siguiente enlace para hacerlo</p>";
            $contenido .= "<p><a href='" . $_ENV['APP_URL']    ."/recuperar?token=". $this->token ."'>Reestablacer Password</a></p>";
            $contenido .= "</html>";

            $mail->Body = $contenido;

            $exito = $mail->send();
    }
}