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
        $mailer->Host       = $_ENV['MAIL_HOST'];
        $mailer->SMTPAuth   = true;
        $mailer->Username   = $_ENV['MAIL_USERNAME'];
        $mailer->Password   = $_ENV['MAIL_PASSWORD'];
        $mailer->setFrom($_ENV['MAIL_FROM_ADRESS'], $_ENV['MAIL_FROM_NAME']);
        $mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mailer->Port       = $_ENV['MAIL_PORT'];
        $mailer->CharSet = 'UTF-8';
        $mailer->Encoding = 'base64';
        $this->mailer = $mailer;
    }

    public function send(string $usuario, string $endereco, string $assunto, string $conteudo){
        try {
            $mailer = $this->mailer;
            // Destinatário
            $mailer->addAddress($endereco, $usuario);

            // Conteúdo
            $mailer->Subject = $assunto;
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