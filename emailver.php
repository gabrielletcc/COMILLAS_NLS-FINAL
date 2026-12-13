<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader
require 'vendor/autoload.php';
require_once 'config.php';

function send_verification($nlsfullname, $nlsemail, $nlsotp) {

    $mail = new PHPMailer(true);                              // Passing true enables exceptions
    try {
        
        $mail->isSMTP();                                      // Set mailer to use SMTP
        $mail->Host = 'smtp.gmail.com';  // Specify main and backup SMTP servers
        $mail->SMTPAuth = true;                               // Enable SMTP authentication
        $mail->Username = SMTP_USER;
        $mail->Password = SMTP_PASS;                // SMTP password
        $mail->SMTPSecure = 'tls';                            // Enable TLS encryption, ssl also accepted
        $mail->Port = 587;                                    // TCP port to connect to
    
        //Recipients
        $mail->setFrom('info.nextlevelsmiles@gmail.com','Next Level Smiles');
        $mail->addAddress($nlsemail);     // Add a recipient
        //Content
        $mail->isHTML(true);  // Set email format to HTML
        $mail->Subject = "OTP Verification";
        $mail->Body    = "Hello ".$nlsfullname."<br> This your account verification code: ".$nlsotp;

        $mail->send();
        ?>
            <script>
                alert("Email Successfully Send!!")     
            </script>
        <?php
    } catch (Exception $e) {
        echo 'Message could not be sent. Mailer Error: ', $mail->ErrorInfo;
    }
}

?>