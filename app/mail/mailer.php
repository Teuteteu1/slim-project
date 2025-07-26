<?php

declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


class Mailer{

    private PHPMailer $mailer;

    public function __construct(){
        $mailer = new PHPMailer(true);
        $mailer->isSMTP();
        $mailer->Host       = 'smtp.gmail.com';
        $mailer->SMTPAuth   = true;
        $mailer->Username   = 'emaildeteste40028922@gmail.com';
        $mailer->Password   = 'gtaa hnej rkbr zmtb';
        $mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mailer->Port       = 587;
        $mailer->CharSet = 'UTF-8';
        $mailer->Encoding = 'base64';
        $this->mailer = $mailer;
    }

    public function send(string $endereco, string $usuario, string $conteudo){
        try {
            // Config SMTP
            $mailer = $this->mailer;


            // Destinatário e remetente
            $mailer->setFrom('emaildeteste40028922@gmail.com', 'Destinatário');
            $mailer->addAddress($endereco, $usuario);

            // Conteúdo
            $mailer->Subject = 'Assunto';
            $mailer->Body    = $conteudo;
            $mailer->AltBody = 'Mensagem em texto simples';

            $mailer->send();
            return true;
        } catch (Exception $e) {
            $_SESSION['mailerError'] = $e->getMessage();
            return false;
        }
    }

}

return new Mailer;