<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once $_SERVER['DOCUMENT_ROOT'] . '/quanlyphongyte/PHPMailer-master/src/Exception.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/quanlyphongyte/PHPMailer-master/src/PHPMailer.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/quanlyphongyte/PHPMailer-master/src/SMTP.php';

class MailService {

    private $mail;

    public function __construct() {

        $this->mail = new PHPMailer(true);

        $this->mail->isSMTP();
        $this->mail->Host = 'smtp.gmail.com';
        $this->mail->SMTPAuth = true;
        $this->mail->Username = 'lephuongthao14072005@gmail.com';
        $this->mail->Password = 'opoyhgijmtwyktdx';
        $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $this->mail->Port = 587;

        $this->mail->CharSet = 'UTF-8';
        $this->mail->setFrom('lephuongthao14072005@gmail.com', 'Hệ thống Quản lý Bệnh viện');
        $this->mail->isHTML(true);
    }

    public function send($to, $subject, $body) {

        try {
            $this->mail->clearAllRecipients();
            $this->mail->addAddress($to);
            $this->mail->Subject = $subject;
            $this->mail->Body = $body;

            return $this->mail->send();
        } catch (Exception $e) {
            return false;
        }
    }
}